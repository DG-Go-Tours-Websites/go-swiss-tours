<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // FAQ heading on the FAQs page ("General Information", "Booking & Payments" ...), as on goswisstours.com
        Schema::table('faqs', fn (Blueprint $t) => $t->string('group', 120)->nullable()->after('answer'));
    }

    public function down(): void
    {
        Schema::table('faqs', fn (Blueprint $t) => $t->dropColumn('group'));
    }
};
