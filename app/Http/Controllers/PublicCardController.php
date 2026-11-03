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
    ->where(function ($query) {
        $query->whereNull('account_id')
            ->orWhereHas('account', function ($accountQuery) {
                $accountQuery->where('status', 'active');
            });
    })
    ->firstOrFail();


        // Load active social links and custom links
        $card->load([
            'socialLinks' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },

            'customLinks' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
        ]);

        return view('cards.show', [
            'card' => $card,
        ]);
    }
}
