<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin_users', function (Blueprint $t) {
            $t->text('two_factor_secret')->nullable();          // encrypted (model cast)
            $t->text('two_factor_recovery_codes')->nullable();  // encrypted JSON (model cast)
            $t->timestamp('two_factor_confirmed_at')->nullable();
        });

        Schema::create('admin_passkeys', function (Blueprint $t) {
            $t->id();
            $t->foreignId('admin_user_id')->constrained('admin_users')->cascadeOnDelete();
            $t->string('name', 100);
            $t->string('credential_id', 512)->unique(); // base64url of the credential id
            $t->longText('record');                      // serialized Webauthn CredentialRecord (public key, counter)
            $t->timestamp('last_used_at')->nullable();
            $t->timestamps();
        });

        Schema::create('blocked_ips', function (Blueprint $t) {
            $t->id();
            $t->string('ip', 45)->unique();
            $t->string('reason', 190)->nullable();
            $t->unsignedInteger('hits')->default(0);   // how many times this IP has been locked out
            $t->timestamp('blocked_until')->nullable();
            $t->timestamp('notified_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('admin_passkeys');
        Schema::table('admin_users', fn (Blueprint $t) => $t->dropColumn(['two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at']));
    }
};
