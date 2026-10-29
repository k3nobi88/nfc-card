<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_invitations', function (Blueprint $table) {
            $table->id();

            // Company sending the invitation
            $table->foreignId('account_id')
                ->constrained('accounts')
                ->cascadeOnDelete();

            // Person who sent the invitation
            $table->foreignId('invited_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Invitation details
            $table->string('email');
            $table->enum('role', ['admin', 'employee']);

            // Store a hash, never the raw invitation token
            $table->string('token_hash', 64)->unique();

            // Invitation lifecycle
            $table->timestamp('expires_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('revoked_at')->nullable();

            $table->timestamps();

            $table->index(['account_id', 'email']);
            $table->index(['account_id', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_invitations');
    }
};
