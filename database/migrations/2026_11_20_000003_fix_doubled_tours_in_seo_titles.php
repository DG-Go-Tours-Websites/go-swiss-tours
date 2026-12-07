<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** "Coach Tours Tours of Germany" -> "Coach Tours of Germany" (only the exact doubled wording is touched). */
    public function up(): void
    {
        // Go Germany data fix: not needed on a fresh Go Swiss install.
    }

    public function down(): void {}
};
