<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up(): void
{
    Schema::create('why_choose_us_sections', function (Blueprint $table) {
        $table->id();

        // Section Header
        $table->string('badge_text')->default('Why Choose Us');
        $table->string('heading_line1')->default('Why Choose Our');
        $table->string('heading_highlight')->default('Private Sri Lanka Tours?');
        $table->string('subheading')->default('Designed for international travelers — clear communication, flexible planning, reliable service.');

        // Card 1
        $table->string('card_1_icon')->default('fas fa-dollar-sign');
        $table->string('card_1_title')->default('Transparent $85 Per Day Pricing');
        $table->text('card_1_description');

        // Card 2
        $table->string('card_2_icon')->default('fas fa-route');
        $table->string('card_2_title')->default('Personalized Itineraries');
        $table->text('card_2_description');

        // Card 3
        $table->string('card_3_icon')->default('fas fa-hotel');
        $table->string('card_3_title')->default('Total Hotel Freedom');
        $table->text('card_3_description');

        // Card 4
        $table->string('card_4_icon')->default('fas fa-plane-arrival');
        $table->string('card_4_title')->default('Airport Pickup Included');
        $table->text('card_4_description');

        // Card 5
        $table->string('card_5_icon')->default('fas fa-globe-asia');
        $table->string('card_5_title')->default('Designed for International Travelers');
        $table->text('card_5_description');

        // Card 6
        $table->string('card_6_icon')->default('fas fa-headset');
        $table->string('card_6_title')->default('24/7 Support');
        $table->text('card_6_description');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('why_choose_us_sections');
    }
};
