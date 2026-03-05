<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('directory_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('farm_name');
            $table->string('slug')->unique();
            $table->string('category'); // e.g., 'Organic Farmer', 'Processor', 'Cooperative'
            $table->string('state');
            $table->text('bio')->nullable();
            
            // Protected contact information
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            
            $table->string('certification_status')->default('in_conversion'); // 'in_conversion' or 'pgs_certified'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('directory_profiles');
    }
};