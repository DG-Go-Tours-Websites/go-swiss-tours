<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Schema for the pages, packages and reviews copied from goswisstours.com (`php artisan source:import`):
 * pages get a public slug and a template (landing = typed sections in data.sections, content = rich text page),
 * packages can be outside Scotland (destination optional, region), carry overnights and day photos,
 * testimonials keep their photo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $t) {
            $t->string('slug')->nullable()->unique()->after('key');
            $t->string('template', 20)->nullable()->after('slug');
        });
        Schema::table('packages', function (Blueprint $t) {
            $t->string('region', 30)->nullable()->after('destination_id');   // scotland, england, wales, britain, scotland-ireland
            $t->json('overnights')->nullable()->after('itinerary');           // [{place, nights}]
            $t->string('source_url')->nullable()->after('noindex');
        });
        Schema::table('packages', function (Blueprint $t) {
            $t->foreignId('destination_id')->nullable()->change();
        });
        Schema::table('testimonials', function (Blueprint $t) {
            $t->string('photo')->nullable()->after('quote');
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', fn (Blueprint $t) => $t->dropColumn('photo'));
        Schema::table('packages', fn (Blueprint $t) => $t->dropColumn(['region', 'overnights', 'source_url']));
        Schema::table('pages', function (Blueprint $t) {
            $t->dropUnique(['slug']);
            $t->dropColumn(['slug', 'template']);
        });
    }
};
