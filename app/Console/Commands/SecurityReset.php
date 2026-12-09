<?php

namespace App\Console\Commands;

use App\Models\BlockedIp;
use App\Models\Setting;
use Illuminate\Console\Command;

/** Escape hatch if you forget the custom login address or lock yourself out: back to /admin/login and every IP unblocked. */
class SecurityReset extends Command
{
    protected $signature = 'security:reset';

    protected $description = 'Reset the admin login address to /admin/login and unblock every locked-out IP address';

    public function handle(): int
    {
        Setting::put('admin_login_slug', null);
        BlockedIp::query()->update(['blocked_until' => null]);
        $this->info('Login address is /admin/login again and all IP blocks are cleared.');

        return self::SUCCESS;
    }
}
