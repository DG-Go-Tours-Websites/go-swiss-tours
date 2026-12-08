<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Rail package pages on goswisstours.com show a short subtitle and the route (places with pin icons and arrows)
 *  under the "Package Itinerary" heading. Filled by `php artisan source:import`. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $t) {
            $t->text('route_title')->nullable()->after('map_image');
            $t->json('route')->nullable()->after('route_title');
        });
    }

    public function down(): void
    {
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['route_title', 'route']));
    }
};
