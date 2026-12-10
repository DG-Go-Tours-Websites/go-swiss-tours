<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** History rollback: full before/after snapshots on activity_logs, and a Trash (soft delete) for versioned content. */
return new class extends Migration
{
    private const SOFT = ['tour_types', 'destinations', 'travel_styles', 'posts', 'testimonials', 'faqs', 'team_members', 'quiz_steps', 'code_snippets', 'media'];

    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $t) {
            $t->string('subject_class')->nullable()->after('subject_type');
            $t->longText('before')->nullable();
            $t->longText('after')->nullable();
            $t->unsignedBigInteger('restored_from_id')->nullable();
        });
        foreach (self::SOFT as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->softDeletes());
        }
    }

    public function down(): void
    {
        foreach (self::SOFT as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropSoftDeletes());
        }
        Schema::table('activity_logs', fn (Blueprint $t) => $t->dropColumn(['subject_class', 'before', 'after', 'restored_from_id']));
    }
};
