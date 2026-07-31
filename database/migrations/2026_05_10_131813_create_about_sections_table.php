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
    Schema::create('about_sections', function (Blueprint $table) {
        $table->id();
        $table->string('section_label')->default('Who We Are');
        $table->string('heading_line1');
        $table->string('heading_line2');
        $table->text('paragraph_1');
        $table->text('paragraph_2');
        $table->string('paragraph_2_highlight')->default('meaningful journey'); // ✅ string = VARCHAR

        // Pillar 1
        $table->string('pillar1_icon')->default('fas fa-umbrella-beach');
        $table->string('pillar1_title')->default('Golden Beaches');
        $table->string('pillar1_text');

        // Pillar 2
        $table->string('pillar2_icon')->default('fas fa-cloud-sun');
        $table->string('pillar2_title')->default('Misty Highlands');
        $table->string('pillar2_text');

        // Pillar 3
        $table->string('pillar3_icon')->default('fas fa-landmark');
        $table->string('pillar3_title')->default('Ancient Heritage');
        $table->string('pillar3_text');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};
