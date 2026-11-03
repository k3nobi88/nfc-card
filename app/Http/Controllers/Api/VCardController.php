<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DigitalCard;
use Sabre\VObject\Component\VCard;

class VCardController extends Controller
{
    public function download(string $slug)
    {
        // Only active cards can be downloaded

$card = DigitalCard::where('slug', $slug)
    ->where('is_active', true)
    ->where(function ($query) {
        $query->whereNull('account_id')
            ->orWhereHas('account', function ($accountQuery) {
                $accountQuery->where('status', 'active');
            });
    })
    ->firstOrFail();


        // Create vCard
        $vcard = new VCard([
            'FN' => $card->display_name,
        ]);

        // Add optional contact information
        if ($card->contact_email) {
            $vcard->add('EMAIL', $card->contact_email);
        }

        if ($card->phone) {
            $vcard->add('TEL', $card->phone);
        }

        if ($card->company) {
            $vcard->add('ORG', $card->company);
        }

        if ($card->job_title) {
            $vcard->add('TITLE', $card->job_title);
        }

        if ($card->website) {
            $vcard->add('URL', $card->website);
        }

        // Generate downloadable VCF response
        return response($vcard->serialize(), 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' =>
                'attachment; filename="' . $card->slug . '.vcf"',
            'Cache-Control' => 'no-store',
        ]);
    }
}
