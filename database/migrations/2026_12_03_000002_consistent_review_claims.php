<?php

use App\Support\ReviewClaims;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('pages')->select('id', 'content', 'data')->get() as $page) {
            $changes = [];
            if ($page->content !== null && ($new = ReviewClaims::text($page->content)) !== $page->content) {
                $changes['content'] = $new;
            }
            $data = json_decode((string) $page->data, true);
            if (is_array($data) && ($new = ReviewClaims::data($data)) !== $data) {
                $changes['data'] = json_encode($new);
            }
            if ($changes) {
                DB::table('pages')->where('id', $page->id)->update($changes);
            }
        }
    }

    public function down(): void {}
};
