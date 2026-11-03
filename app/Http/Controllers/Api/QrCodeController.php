<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DigitalCard;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCodeController extends Controller
{
    public function generate(string $slug)
    {
        // Find active digital card

$card = DigitalCard::where('slug', $slug)
    ->where('is_active', true)
    ->where(function ($query) {
        $query->whereNull('account_id')
            ->orWhereHas('account', function ($accountQuery) {
                $accountQuery->where('status', 'active');
            });
    })
    ->firstOrFail();


        // Generate public profile URL
        $profileUrl = url('/cards/' . $card->slug);

        // Configure SVG QR Code
        $renderer = new ImageRenderer(
            new RendererStyle(400, 4),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // Generate QR Code
        $qrCode = $writer->writeString($profileUrl);

        // Return SVG image
        return response($qrCode, 200, [
            'Content-Type' => 'image/svg+xml',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store',
        ]);
    }
}
