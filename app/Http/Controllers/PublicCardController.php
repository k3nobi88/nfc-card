<?php

namespace App\Http\Controllers;

use App\Models\DigitalCard;
use Illuminate\View\View;

class PublicCardController extends Controller
{
    public function show(string $slug): View
    {
        // Find an active digital card
        $card = DigitalCard::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Load active social links in display order
        $card->load([
            'socialLinks' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
        ]);

        // Display the public profile
        return view('cards.show', [
            'card' => $card,
        ]);
    }
}
