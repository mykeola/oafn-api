<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_speakers', function (Blueprint $table) {
            $table->id();
            // This links the speaker to a specific event. If the event is deleted, the speakers are too.
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            
            $table->string('name');
            $table->string('role')->nullable(); // e.g., "Keynote Speaker", "Agroecology Expert"
            $table->text('short_description');
            $table->string('image_url')->nullable(); // For their profile picture
            $table->json('social_links')->nullable(); // Flexible array for LinkedIn, X, etc.
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_speakers');
    }
};