<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nfc_cards', function (Blueprint $table) {
            // Unclaimed physical cards have no owner yet.
            $table->foreignId('user_id')
                ->nullable()
                ->change();

            // SHA-256 hash of the private activation code.
            $table->string('activation_code_hash', 64)
                ->nullable()
                ->unique();

            // Time when the card was claimed.
            $table->timestamp('claimed_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        // Prevent rollback from breaking unclaimed cards.
        if (DB::table('nfc_cards')->whereNull('user_id')->exists()) {
            throw new RuntimeException(
                'Cannot rollback while unclaimed NFC cards exist.'
            );
        }

        Schema::table('nfc_cards', function (Blueprint $table) {
            $table->dropUnique(['activation_code_hash']);

            $table->dropColumn([
                'activation_code_hash',
                'claimed_at',
            ]);

            $table->foreignId('user_id')
                ->nullable(false)
                ->change();
        });
    }
};
