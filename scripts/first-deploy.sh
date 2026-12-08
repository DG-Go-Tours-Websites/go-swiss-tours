#!/usr/bin/env bash
# ONE-TIME first install on Hostinger. After this, use scripts/deploy.sh for every change.
# Usage (from the project root, Git Bash):
#   GST_SSH_PASSWORD='...' GST_DB_PASSWORD='...' bash scripts/first-deploy.sh
# Server and database names come from .deploy.env (git-ignored). Passwords only come from the environment and are
# never written to a local file. The production .env is written on the server only. The admin login is generated
# here and printed once at the end (change it in Admin > Admin users).
set -euo pipefail
cd "$(dirname "$0")/.."
source .deploy.env   # GST_SSH_HOST, GST_SSH_PORT, GST_SSH_USER, GST_REMOTE_APP, GST_URL, GST_REPO, GST_SERVER_REPO (optional), GST_DB_*
: "${GST_SSH_PASSWORD:?Set GST_SSH_PASSWORD}" "${GST_DB_PASSWORD:?Set GST_DB_PASSWORD}"

ASK="$(mktemp)"; trap 'rm -f "$ASK"' EXIT
printf '#!/bin/sh\necho "$GST_SSH_PASSWORD"\n' > "$ASK"; chmod +x "$ASK"
export SSH_ASKPASS="$ASK" SSH_ASKPASS_REQUIRE=force DISPLAY=x GST_SSH_PASSWORD
SSH=(ssh -p "$GST_SSH_PORT" -o PubkeyAuthentication=no "$GST_SSH_USER@$GST_SSH_HOST")
PHP=/opt/alt/php84/usr/bin/php
# Private GitHub repo: when GST_SERVER_REPO is set (a path under the server home, e.g. repos/go-swiss-tours.git), the code is
# also pushed over SSH to a bare repository on the server and the app pulls from there, so the server needs no GitHub access.
push_server_repo() {
  [ -n "${GST_SERVER_REPO:-}" ] || return 0
  "${SSH[@]}" "mkdir -p ~/$GST_SERVER_REPO && cd ~/$GST_SERVER_REPO && { [ -f HEAD ] || { git init -q --bare && git symbolic-ref HEAD refs/heads/main; }; }"
  GIT_SSH_COMMAND="ssh -p $GST_SSH_PORT -o PubkeyAuthentication=no" git push -q "ssh://$GST_SSH_USER@$GST_SSH_HOST:$GST_SSH_PORT/~/$GST_SERVER_REPO" main
}
URL="${GST_URL%/}"
DOMAIN_DIR="${GST_REMOTE_APP%/app}"
ADMIN_EMAIL="${GST_ADMIN_EMAIL:-admin@goswisstours.com}"
ADMIN_PASSWORD="$(openssl rand -base64 18 | tr -d '/+=' | cut -c1-20)"

echo "== build assets"; npm run build >/dev/null
[ -z "$(git status --porcelain)" ] || { echo "Commit your changes first (the server installs what is on GitHub)."; exit 1; }
git push -q origin main
push_server_repo
REPO="$GST_REPO"; [ -z "${GST_SERVER_REPO:-}" ] || REPO="\$HOME/$GST_SERVER_REPO"   # \$HOME is expanded on the server

echo "== clone, configure, install (server)"
# The production .env goes over stdin and is written on the server only.
cat <<ENV | "${SSH[@]}" "set -e
  if [ -e $GST_REMOTE_APP/.git ]; then echo 'App already installed: use scripts/deploy.sh'; exit 1; fi
  mkdir -p $DOMAIN_DIR && git clone -q $REPO $GST_REMOTE_APP
  cd $GST_REMOTE_APP && umask 077 && cat > .env && chmod 600 .env
  $PHP \$(which composer) install --no-dev -o -n -q
  $PHP artisan key:generate --force
  $PHP artisan migrate --force
  ADMIN_SEED_EMAIL='$ADMIN_EMAIL' ADMIN_SEED_PASSWORD='$ADMIN_PASSWORD' $PHP artisan db:seed --force
  $PHP artisan storage:link
  chmod -R 775 storage bootstrap/cache
  cd $DOMAIN_DIR
  if [ -d public_html ] && [ ! -L public_html ]; then mv public_html public_html.hostinger-default-\$(date +%Y%m%d%H%M%S); fi
  [ -L public_html ] || ln -s app/public public_html"
APP_NAME="Go Swiss Tours"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=$URL
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US
APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12
LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=warning
DB_CONNECTION=mysql
DB_HOST=$GST_DB_HOST
DB_PORT=3306
DB_DATABASE=$GST_DB_DATABASE
DB_USERNAME=$GST_DB_USERNAME
DB_PASSWORD="$GST_DB_PASSWORD"
SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
# sync until a cron queue worker is set up (dispatches are wrapped, so a failure never blocks an enquiry)
QUEUE_CONNECTION=sync
CACHE_STORE=database
MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@goswisstours.com"
MAIL_FROM_NAME="\${APP_NAME}"
# Google's public TEST keys until real ones are entered in Admin > reCAPTCHA
RECAPTCHA_SITE_KEY=6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI
RECAPTCHA_SECRET_KEY=6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe
GHL_API_TOKEN=
GHL_LOCATION_ID=
ENV

echo "== upload build + cache"
tar czf - public/build | "${SSH[@]}" "set -e; cd $GST_REMOTE_APP && tar xzf - && $PHP artisan optimize >/dev/null"
echo "== live check"; curl -s -o /dev/null -w "%{http_code}\n" "$URL/"
echo "Admin login: $URL/admin  $ADMIN_EMAIL / $ADMIN_PASSWORD  (shown once; change it in Admin > Admin users)"
