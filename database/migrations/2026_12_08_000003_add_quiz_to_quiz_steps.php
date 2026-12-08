<?php

use Database\Seeders\QuizSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Survey sets: 'main' (every page) and 'rail' (the Rail Tours page, as on goswisstours.com/rail-tours: season for Rail Travel,
 *  nights, budget, chances of booking). Same answer keys as the main survey, so GoHighLevel and the Sheet keep their fields.
 *  On a database that already has the main survey (the live site) the rail steps are added here; fresh installs get them from QuizSeeder. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_steps', function (Blueprint $t) {
            $t->string('quiz', 20)->default('main')->after('id')->index();
        });

        if (DB::table('quiz_steps')->where('quiz', 'main')->exists() && ! DB::table('quiz_steps')->where('quiz', 'rail')->exists()) {
            (new QuizSeeder)->seedRail();
        }
    }

    public function down(): void
    {
        DB::table('quiz_steps')->where('quiz', '!=', 'main')->delete();
        Schema::table('quiz_steps', fn (Blueprint $t) => $t->dropColumn('quiz'));
    }
};
