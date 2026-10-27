<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NfcCardController extends Controller
{
    // List NFC cards owned by the authenticated user
    public function index(Request $request)
    {
        $cards = $request->user()
            ->nfcCards()
            ->with('digitalCard')
            ->latest()
            ->get();

        return response()->json($cards);
    }

    // Register a new NFC card
    public function store(Request $request)
    {
        $validated = $request->validate([
            'digital_card_id' => [
                'nullable',
                'integer',
                Rule::exists('digital_cards', 'id')
                    ->where('user_id', $request->user()->id),
            ],
            'label' => ['nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $card = $request->user()
            ->nfcCards()
            ->create($validated);

        return response()->json(
            $card->load('digitalCard'),
            201
        );
    }

    // View a specific NFC card
    public function show(Request $request, string $nfc_card)
    {
        $card = $request->user()
            ->nfcCards()
            ->with('digitalCard')
            ->findOrFail($nfc_card);

        return response()->json($card);
    }

    // Update NFC card details or linked digital profile
    public function update(Request $request, string $nfc_card)
    {
        $card = $request->user()
            ->nfcCards()
            ->findOrFail($nfc_card);

        $validated = $request->validate([
            'digital_card_id' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('digital_cards', 'id')
                    ->where('user_id', $request->user()->id),
            ],
            'label' => ['sometimes', 'nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $card->update($validated);

        return response()->json(
            $card->refresh()->load('digitalCard')
        );
    }

    // Delete an NFC card record
    public function destroy(Request $request, string $nfc_card)
    {
        $card = $request->user()
            ->nfcCards()
            ->findOrFail($nfc_card);

        $card->delete();

        return response()->noContent();
    }
}
