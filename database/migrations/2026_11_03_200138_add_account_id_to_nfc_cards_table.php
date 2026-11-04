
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
            $table->foreignId('account_id')
                ->nullable()
                ->constrained('accounts');
        });

        // Assign existing linked NFC cards to their profile's workspace.
        DB::table('nfc_cards')
            ->whereNotNull('digital_card_id')
            ->orderBy('id')
            ->chunkById(100, function ($cards) {
                foreach ($cards as $card) {
                    $accountId = DB::table('digital_cards')
                        ->where('id', $card->digital_card_id)
                        ->value('account_id');

                    if ($accountId !== null) {
                        DB::table('nfc_cards')
                            ->where('id', $card->id)
                            ->update([
                                'account_id' => $accountId,
                            ]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('nfc_cards', function (Blueprint $table) {
            $table->dropConstrainedForeignId('account_id');
        });
    }
};
