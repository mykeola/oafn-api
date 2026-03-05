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
        Schema::create('member_profiles', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('organization_name');
    $table->enum('role', ['farmer', 'processor', 'input_producer', 'market_actor', 'cooperative']);
    $table->string('state'); // Kano, Lagos, etc.
    $table->string('lga');
    $table->text('bio')->nullable();
    $table->enum('certification_status', ['pending', 'in_conversion', 'pgs_certified'])->default('pending');
    $table->string('pgs_group_name')->nullable();
    $table->timestamp('certified_at')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('member_profiles');
    }
};
