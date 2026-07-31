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
    Schema::create('discover_sections', function (Blueprint $table) {
        $table->id();

        // Heading
        $table->string('badge_text')->default('Discover Sri Lanka');
        $table->string('heading_line1')->default('Discover the Magic of');
        $table->string('heading_highlight')->default('Sri Lanka');

        // Content
        $table->text('paragraph');
        $table->string('bullet_1');
        $table->string('bullet_2');
        $table->string('bullet_3');

        // Quote
        $table->text('quote_text');
        $table->string('quote_highlight');

        // CTA
        $table->string('cta_text')->default('Discover Our Story');
        $table->string('cta_url')->default('about');

        // Images
        $table->string('image_1')->nullable();
        $table->string('image_1_alt')->default('Sigiriya Rock Fortress, Sri Lanka');
        $table->string('image_2')->nullable();
        $table->string('image_2_alt')->default('Pristine beach in Sri Lanka');
        $table->string('image_3')->nullable();
        $table->string('image_3_alt')->default('Elephant at Yala National Park');
        $table->string('image_4')->nullable();
        $table->string('image_4_alt')->default('Tea plantations in Sri Lanka hill country');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discover_sections');
    }
};
