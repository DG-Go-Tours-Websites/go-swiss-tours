<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Hero quiz "How many nights?": a plain dropdown 1, 2, ... 20, 21+ (was 6 ranges). The step key "nights" stays the same. */
return new class extends Migration
{
    public function up(): void
    {
        $step = DB::table('quiz_steps')->where('key', 'nights')->first();
        if (! $step) {
            return; // fresh install: QuizSeeder creates it with these options
        }
        DB::table('quiz_steps')->where('id', $step->id)->update(['type' => 'dropdown', 'updated_at' => now()]);
        DB::table('quiz_options')->where('quiz_step_id', $step->id)->delete();
        $now = now();
        DB::table('quiz_options')->insert(collect([...range(1, 20), '21+'])->map(fn ($n, $i) => [
            'quiz_step_id' => $step->id, 'label' => (string) $n, 'icon' => null, 'sort' => $i, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
        ])->all());
    }

    public function down(): void {}
};
