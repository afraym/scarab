<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('ref')->unique();
            $table->string('type')->default('booking'); // booking | contact
            $table->string('status')->default('new'); // new | contacted | quoted | closed
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('country')->nullable();
            $table->string('style')->nullable();
            $table->string('boat')->nullable();
            $table->unsignedTinyInteger('days')->nullable();
            $table->unsignedTinyInteger('adults')->nullable();
            $table->unsignedTinyInteger('children')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('flexible')->default(false);
            $table->json('destinations')->nullable();
            $table->json('activities')->nullable();
            $table->string('tour_slug')->nullable();
            $table->decimal('estimate', 12, 2)->nullable();
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
