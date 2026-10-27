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
        Schema::create('digital_cards', function (Blueprint $table) {
    $table->id();

    // Card owner
    $table->foreignId('user_id')
          ->constrained()
          ->cascadeOnDelete();

    // Public profile
    $table->string('slug')->unique();
    $table->string('display_name');
    $table->string('job_title')->nullable();
    $table->string('company')->nullable();
    $table->text('bio')->nullable();

    // Contact information
    $table->string('contact_email')->nullable();
    $table->string('phone')->nullable();
    $table->string('website')->nullable();

    // Profile customization
    $table->string('profile_photo')->nullable();
    $table->string('theme')->default('default');

    // Card status
    $table->boolean('is_active')->default(true);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('digital_cards');
    }
};
