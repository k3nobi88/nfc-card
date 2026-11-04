<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NfcCardClaimService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
            'account_id' => [
                'required',
                'integer',
            ],
        ]);

        // Ensure the user belongs to an active workspace.
        $hasWorkspaceAccess = $request->user()
            ->accounts()
            ->whereKey($validated['account_id'])
            ->where('status', 'active')
            ->exists();

        if (! $hasWorkspaceAccess) {
            throw ValidationException::withMessages([
                'account_id' => 'Invalid or inaccessible workspace.',
            ]);
        }

        // Claim the NFC card under the selected workspace.
        $card = $claimService->claim(
            $request->user(),
            $validated['activation_code'],
            $validated['account_id']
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
