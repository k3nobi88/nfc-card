<?php

namespace App\Console\Commands;

use App\Services\NfcCardProvisioningService;
use Illuminate\Console\Command;

class ProvisionNfcCard extends Command
{
    protected $signature = 'nfc:provision
                            {label? : Optional label for the NFC card}';

    protected $description = 'Provision a new unclaimed physical NFC card';

    public function handle(
        NfcCardProvisioningService $provisioningService
    ): int {
        $result = $provisioningService->provision(
            $this->argument('label')
        );

        $card = $result['card'];

        $this->info('NFC card provisioned successfully!');

        $this->table(
            ['Field', 'Value'],
            [
                ['Card ID', $card->id],
                ['Label', $card->label ?? '-'],
                ['NFC Path', route('nfc.redirect', ['token' => $card->token], false)],
                ['Status', 'Unclaimed / Inactive'],
            ]
        );

        $this->newLine();

        $this->warn('ACTIVATION CODE (SAVE SECURELY):');
        $this->line($result['activation_code']);

        $this->newLine();

        $this->warn(
            'This activation code cannot be retrieved from the database.'
        );

        $this->warn(
            'Do not write the activation code onto the NFC tag.'
        );

        $this->info(
            'Use a public HTTPS domain before writing the NFC URL.'
        );

        return self::SUCCESS;
    }
}
