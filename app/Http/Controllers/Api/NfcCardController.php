<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DigitalCard;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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

        if (
            isset($validated['digital_card_id'])
        ) {
            $digitalCard = DigitalCard::findOrFail(
                $validated['digital_card_id']
            );

            // Prevent linking profiles from different workspaces.
            if (
                $card->account_id !== null
                && (int) $digitalCard->account_id !== (int) $card->account_id
            ) {
                throw ValidationException::withMessages([
                    'digital_card_id' => 'The selected digital profile belongs to a different workspace.',
                ]);
            }

            // Legacy profiles without a workspace remain supported.
            if ($digitalCard->account_id !== null) {
                $hasActiveWorkspace = $request->user()
                    ->accounts()
                    ->whereKey($digitalCard->account_id)
                    ->where('status', 'active')
                    ->exists();

                if (! $hasActiveWorkspace) {
                    throw ValidationException::withMessages([
                        'digital_card_id' => 'The selected digital profile belongs to an inactive or inaccessible workspace.',
                    ]);
                }
            }
        }

        $linkedProfileId = array_key_exists('digital_card_id', $validated)
            ? $validated['digital_card_id']
            : $card->digital_card_id;

        if (
            ($validated['is_active'] ?? false)
            && $linkedProfileId !== null
        ) {
            $linkedProfile = DigitalCard::find($linkedProfileId);

            if (! $linkedProfile || ! $linkedProfile->is_active) {
                throw ValidationException::withMessages([
                    'is_active' => 'Cannot activate NFC card because the linked digital profile is inactive.',
                ]);
            }
        }

        // NFC card must have a linked profile before activation.
        if (
            ($validated['is_active'] ?? false)
            && $linkedProfileId === null
        ) {
            throw ValidationException::withMessages([
                'is_active' => 'Please link a digital profile before activating this NFC card.',
            ]);
        }

        if (
            array_key_exists('digital_card_id', $validated)
            && $validated['digital_card_id'] === null
        ) {
            $validated['is_active'] = false;
        }

        if (
            ($validated['is_active'] ?? false)
            && $linkedProfileId !== null
        ) {
            $activationProfile = DigitalCard::find(
                $linkedProfileId
            );

            // Prevent activating an NFC card linked to another workspace.
            if (
                $card->account_id !== null
                && (
                    ! $activationProfile
                    || (int) $activationProfile->account_id !== (int) $card->account_id
                )
            ) {
                throw ValidationException::withMessages([
                    'is_active' => 'Cannot activate NFC card because the linked profile belongs to a different workspace.',
                ]);
            }

            if ($activationProfile && $activationProfile->account_id !== null) {
                $hasActiveWorkspace = $request->user()
                    ->accounts()
                    ->whereKey($activationProfile->account_id)
                    ->where('status', 'active')
                    ->exists();

                if (! $hasActiveWorkspace) {
                    throw ValidationException::withMessages([
                        'is_active' => 'Cannot activate NFC card because the linked workspace is suspended or inaccessible.',
                    ]);
                }
            }
        }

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
