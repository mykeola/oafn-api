<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('directory_profile_id')->constrained('directory_profiles')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique(); // Slug for routing
            $table->string('category'); // Crops, Inputs, Processed, Livestock
            $table->text('description')->nullable();
            
            // This is where the QR Core response will be stored
            $table->string('qr_short_url')->nullable(); 
            $table->longText('qr_image_svg')->nullable();
            
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};