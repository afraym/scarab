<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->string('stay_kind')->nullable()->after('boat');
            $table->string('stay_label')->nullable()->after('stay_kind');
        });

        DB::table('tours')
            ->whereNotNull('boat')
            ->where('boat', '!=', '')
            ->update(['stay_kind' => 'boat']);
    }

    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn(['stay_kind', 'stay_label']);
        });
    }
};
