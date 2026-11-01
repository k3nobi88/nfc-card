<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NfcCardClaimService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NfcCardClaimController extends Controller
{
    public function __invoke(
        Request $request,
        NfcCardClaimService $claimService
    ): JsonResponse {
        // Validate the submitted activation code.
        $validated = $request->validate([
            'activation_code' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        // The service verifies the code and assigns ownership.
        $card = $claimService->claim(
            $request->user(),
            $validated['activation_code']
        );

        return response()->json([
            'message' => 'NFC card claimed successfully.',
            'card' => [
                'id' => $card->id,
                'label' => $card->label,
                'is_active' => $card->is_active,
                'claimed_at' => $card->claimed_at,
            ],
        ], 200);
    }
}
