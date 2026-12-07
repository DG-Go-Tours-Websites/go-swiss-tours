#!/usr/bin/env bash
# Deploy to the live Hostinger site. Usage: GST_SSH_PASSWORD='...' bash scripts/deploy.sh
# Server details come from .deploy.env (git-ignored). The password is never stored.
set -euo pipefail
cd "$(dirname "$0")/.."
source .deploy.env   # GST_SSH_HOST, GST_SSH_PORT, GST_SSH_USER, GST_REMOTE_APP, GST_URL
: "${GST_SSH_PASSWORD:?Set GST_SSH_PASSWORD}"

ASK="$(mktemp)"; trap 'rm -f "$ASK"' EXIT
printf '#!/bin/sh\necho "$GST_SSH_PASSWORD"\n' > "$ASK"; chmod +x "$ASK"
export SSH_ASKPASS="$ASK" SSH_ASKPASS_REQUIRE=force DISPLAY=x GST_SSH_PASSWORD
SSH=(ssh -p "$GST_SSH_PORT" -o PubkeyAuthentication=no "$GST_SSH_USER@$GST_SSH_HOST")
PHP=/opt/alt/php84/usr/bin/php

echo "== build assets"; npm run build >/dev/null
if [ -n "$(git status --porcelain)" ]; then git add -A && git commit -q -m "${1:-Update site}

Co-Authored-By: Claude Opus 5.5 <noreply@anthropic.com>"; fi
echo "== push"; git push -q origin main
echo "== upload build + pull + migrate"
tar czf - public/build | "${SSH[@]}" "set -e; cd $GST_REMOTE_APP && git pull -q && tar xzf - && $PHP \$(which composer) install --no-dev -o -n -q && $PHP artisan migrate --force && $PHP artisan images:import-seed && $PHP artisan optimize >/dev/null && (pkill -f '[l]sphp' || true) && (setsid nohup $PHP artisan source:import < /dev/null >> storage/logs/source-import.log 2>&1 &)"
echo "== live check"; curl -s -o /dev/null -w "%{http_code}\n" "$GST_URL"
