<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->json('child_prices')->nullable()->after('price');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->json('party')->nullable()->after('children');
            $table->string('tour_title')->nullable()->after('tour_slug');
        });
    }

    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn('child_prices');
        });

        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn(['party', 'tour_title']);
        });
    }
};
