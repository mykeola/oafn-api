<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pgs_assessments', function (Blueprint $table) {
            $table->id();
            // Links to the member_profiles table (The Farmer)
            $table->foreignId('member_id')->constrained('member_profiles')->onDelete('cascade');
            // Links to the users table (The Reviewer)
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('reviewer_comments')->nullable();
            
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pgs_assessments');
    }
};