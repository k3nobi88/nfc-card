<?php

namespace App\Http\Controllers;

use App\Models\DigitalCard;
use Illuminate\View\View;

class PublicCardController extends Controller
{
    public function show(string $slug): View
    {
        // Find an active digital card by its slug
        $card = DigitalCard::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Display the public profile page
        return view('cards.show', [
            'card' => $card,
        ]);
    }
}
