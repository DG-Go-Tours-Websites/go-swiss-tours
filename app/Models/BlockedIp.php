<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** An IP address locked out of the admin login after repeated failures (see App\Services\Security\LoginGuard). */
class BlockedIp extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['blocked_until' => 'datetime', 'notified_at' => 'datetime'];
    }

    public function active(): bool
    {
        return $this->blocked_until && $this->blocked_until->isFuture();
    }
}
