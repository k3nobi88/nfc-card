<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nfc_cards', function (Blueprint $table) {
            $table->id();

            // Owner of the physical NFC card
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Connected digital business card
            $table->foreignId('digital_card_id')
                ->nullable()
                ->constrained('digital_cards')
                ->nullOnDelete();

            // Unique public NFC URL token
            $table->string('token', 64)->unique();

            // Optional card label
            $table->string('label', 100)->nullable();

            // Activate or deactivate NFC card
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['user_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nfc_cards');
    }
};
