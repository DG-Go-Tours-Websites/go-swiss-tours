<?php

use App\Support\DeadLinks;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('posts')->select('id', 'body')->get() as $post) {
            $body = DeadLinks::strip($post->body);
            if ($body !== $post->body) {
                DB::table('posts')->where('id', $post->id)->update(['body' => $body]);
            }
        }
    }

    public function down(): void {}
};
