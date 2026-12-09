<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminPasskey extends Model
{
    protected $guarded = [];

    protected $hidden = ['record'];

    protected function casts(): array
    {
        return ['last_used_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(AdminUser::class, 'admin_user_id');
    }
}
