<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nfc_activation_invitations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nfc_card_id')
                ->unique()
                ->constrained('nfc_cards')
                ->cascadeOnDelete();

            $table->string('recipient_email')->index();

            $table->char('token_hash', 64)->unique();

            $table->timestamp('expires_at');
            $table->timestamp('claimed_at')->nullable();
            $table->timestamp('sent_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nfc_activation_invitations');
    }
};
