<?php

use Database\Seeders\QuizSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Survey updates (2026-12-08): "By train" leaves the main survey's travel-style question, and the Rail Tours survey gets the two dropdowns
 *  of goswisstours.com/rail-tours' form ("How many people are in your group?" after the season, the age range question last), in the
 *  source's order. Fresh installs get the same from QuizSeeder. */
return new class extends Migration
{
    public function up(): void
    {
        $style = DB::table('quiz_steps')->where('quiz', 'main')->where('key', 'travel_style')->value('id');
        if ($style) {
            DB::table('quiz_options')->where('quiz_step_id', $style)->where('label', 'By train')->delete();
        }

        if (! DB::table('quiz_steps')->where('quiz', 'rail')->exists()) {
            return; // fresh install: QuizSeeder adds the rail survey
        }
        (new QuizSeeder)->seedRail();
        foreach (['time_of_year', 'group_size', 'nights', 'budget', 'likelihood', 'age_range'] as $i => $key) {
            DB::table('quiz_steps')->where('quiz', 'rail')->where('key', $key)->update(['sort' => $i]);
        }
    }

    public function down(): void
    {
        DB::table('quiz_steps')->where('quiz', 'rail')->whereIn('key', ['group_size', 'age_range'])->delete();
    }
};
