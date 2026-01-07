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
        Schema::create('landing_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_title')->default('Navigate Corporate Travel Like a Captain.');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_cta_text')->default('Start Free Trial');
            $table->string('hero_cta_url')->nullable();
            
            $table->json('features')->nullable(); // Arrays of {title, description, icon}
            $table->json('stats')->nullable(); // Arrays of {value, label}
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_page_settings');
    }
};
