<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Package page tabs as on goswisstours.com: hero tagline, Tour Highlights per day, Overnights lines + note,
 *  grouped Package Includes and the route map (MAP tab). Filled by `php artisan source:import`. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->text('tagline')->nullable()->after('title');
            $t->json('day_highlights')->nullable()->after('highlights');
            $t->json('accommodations')->nullable()->after('overnights');
            $t->text('accommodation_note')->nullable()->after('accommodations');
            $t->json('inclusion_groups')->nullable()->after('inclusions');
            $t->string('map_image', 255)->nullable()->after('inclusion_groups');
        });
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['tagline', 'day_highlights', 'accommodations', 'accommodation_note', 'inclusion_groups', 'map_image']));
    }
};
