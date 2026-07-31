<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_hero_sections_table.php
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text');
            $table->string('heading_line1');
            $table->string('heading_line2');
            $table->text('subtitle');
            $table->text('description');
            $table->string('trust_badge_1')->default('No hidden fees');
            $table->string('trust_badge_2')->default('No forced bookings');
            $table->string('trust_badge_3')->default('No surprise charges');
            $table->string('btn_primary_text')->default('Plan Your Private Journey');
            $table->string('btn_whatsapp_number')->default('94XXXXXXXXX');
            $table->string('btn_whatsapp_text')->default('Speak with Our Consultant');
            $table->string('stat_rating')->default('4.9/5');
            $table->string('stat_travelers')->default('10,000+');
            $table->string('stat_years')->default('15+');
            $table->string('stat_destinations')->default('50+');
            $table->string('video_mp4')->nullable();
            $table->string('video_webm')->nullable();
            $table->string('bg_image')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_sections');
    }
};
