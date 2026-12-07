<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Coach Tours landing (page key tour-coach-tours): remove the testimonial cards section (owner, 2026-12-02).
 * The data file (landings/coach-tours.php) no longer has it either.
 */
return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('key', 'tour-coach-tours')->first();
        if (! $page) {
            return;
        }
        $data = json_decode($page->data ?? '[]', true) ?: [];
        $data['sections'] = array_values(array_filter($data['sections'] ?? [], fn ($s) => ($s['type'] ?? null) !== 'testimonials'));
        DB::table('pages')->where('id', $page->id)->update(['data' => json_encode($data)]);
    }

    public function down(): void
    {
    }
};
