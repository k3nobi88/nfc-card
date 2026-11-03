<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DigitalCard;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class DigitalCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */

public function index(Request $request)
{
$cards = DigitalCard::query()
    ->where(function ($query) use ($request) {
        $userId = $request->user()->id;

        // Legacy cards without an account
        $query->where(function ($legacy) use ($userId) {
            $legacy->whereNull('account_id')
                ->where('user_id', $userId);
        })

        // Active account owners/admins can list account cards
        ->orWhereHas('account', function ($account) use ($userId) {
            $account->where('status', 'active')
                ->whereHas('users', function ($users) use ($userId) {
                    $users->where('users.id', $userId)
                        ->whereIn('account_user.role', ['owner', 'admin']);
                });
        })

        // Employees can list only their own cards
        ->orWhere(function ($employeeCards) use ($userId) {
            $employeeCards->where('user_id', $userId)
                ->whereHas('account', function ($account) use ($userId) {
                    $account->where('status', 'active')
                        ->whereHas('users', function ($users) use ($userId) {
                            $users->where('users.id', $userId)
                                ->where('account_user.role', 'employee');
                        });
                });
        });
    })
    ->latest()
    ->get();


    return response()->json([
        'success' => true,
        'data' => $cards,
    ]);
}


    /**
     * Store a newly created resource in storage.
     */


public function store(Request $request)
{
    $validated = $request->validate([
        'account_id' => 'sometimes|required|integer|exists:accounts,id',
        'user_id' => 'sometimes|required|integer|exists:users,id',
        'slug' => [
            'required',
            'string',
            'max:255',
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            'unique:digital_cards,slug',
        ],
        'display_name' => 'required|string|max:255',
        'job_title' => 'nullable|string|max:255',
        'company' => 'nullable|string|max:255',
        'bio' => 'nullable|string|max:2000',
        'contact_email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:30',
        'website' => 'nullable|url|max:2048',
        'theme' => 'nullable|string|max:100',
    ]);

    $user = $request->user();

    if (isset($validated['account_id'])) {
        // User must belong to the requested account
        $account = $user->accounts()
            ->whereKey($validated['account_id'])
            ->first();

        abort_unless($account, 403, 'Account access denied.');

        // Suspended accounts cannot create cards
        abort_unless(
            $account->status === 'active',
            403,
            'Account is suspended.'
        );

        $role = $account->pivot->role;
        $targetUserId = $validated['user_id'] ?? $user->id;

        // Target user must belong to the same account
        abort_unless(
            $account->users()->whereKey($targetUserId)->exists(),
            403,
            'Target user is not an account member.'
        );

        if ($account->type === 'business') {
            // Owner/admin can create cards for employees.
            // Employees can create cards only for themselves.
            $allowed = in_array(
                $role,
                ['owner', 'admin'],
                true
            ) || (
                $role === 'employee'
                && $targetUserId === $user->id
            );
        } else {
            // Personal account: owner creates own card only
            $allowed = $account->type === 'personal'
                && $role === 'owner'
                && $targetUserId === $user->id;
        }

        abort_unless($allowed, 403, 'Permission denied.');

if (
    $account->type === 'personal'
    && $account->digitalCards()->exists()
) {
    abort(
        422,
        'Personal workspace is limited to one digital card.'
    );
}


        $validated['user_id'] = $targetUserId;
        $validated['account_id'] = $account->id;

    } else {
        // Existing accounts must use account-based creation.
        // Legacy users without accounts remain supported.
        abort_if(
            $user->accounts()->exists(),
            422,
            'account_id is required.'
        );

        abort_if(
            isset($validated['user_id'])
                && $validated['user_id'] !== $user->id,
            403,
            'Cannot create a card for another user.'
        );

        $validated['user_id'] = $user->id;
    }

    // Create card with verified ownership
    $card = DigitalCard::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Digital card created successfully.',
        'data' => $card,
    ], 201);
}



    /**
     * Display the specified resource.
     */

public function show(Request $request, string $id)
{
$card = DigitalCard::query()
    ->where(function ($query) use ($request) {
        $query->where('user_id', $request->user()->id)
            ->orWhereHas('account.users', function ($userQuery) use ($request) {
                $userQuery->where('users.id', $request->user()->id);
            });
    })
    ->findOrFail($id);

Gate::authorize('view', $card);


    return response()->json([
        'success' => true,
        'data' => $card,
    ]);
}

    /**
     * Update the specified resource in storage.
     */

public function update(Request $request, string $id)
{

    // Find cards owned by the user or belonging
    // to an account where the user is a member.
    $card = DigitalCard::query()
        ->where(function ($query) use ($request) {
            $query->where('user_id', $request->user()->id)
                ->orWhereHas('account.users', function ($userQuery) use ($request) {
                    $userQuery->where('users.id', $request->user()->id);
                });
        })
        ->findOrFail($id);

    // Check the user's role and permission.
    Gate::authorize('update', $card);



    // Validate updated information
    $validated = $request->validate([
        'slug' => [
            'sometimes',
            'required',
            'string',
            'max:255',
            'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            Rule::unique('digital_cards', 'slug')->ignore($card->id),
        ],
        'display_name' => 'sometimes|required|string|max:255',
        'job_title' => 'nullable|string|max:255',
        'company' => 'nullable|string|max:255',
        'bio' => 'nullable|string|max:2000',
        'contact_email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:30',
        'website' => 'nullable|url|max:2048',
        'theme' => 'nullable|string|max:100',
        'is_active' => 'sometimes|boolean',
    ]);

    // Update digital card
    $card->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Digital card updated successfully.',
        'data' => $card->fresh(),
    ]);
}


    /**
     * Remove the specified resource from storage.
     */

public function destroy(Request $request, string $id)
{

$card = DigitalCard::query()
    ->where(function ($query) use ($request) {
        $query->where('user_id', $request->user()->id)
            ->orWhereHas('account.users', function ($userQuery) use ($request) {
                $userQuery->where('users.id', $request->user()->id);
            });
    })
    ->findOrFail($id);


Gate::authorize('delete', $card);

// Prevent deleting a profile linked to an NFC card
if ($card->nfcCards()->exists()) {
    return response()->json([
        'success' => false,
        'message' => 'Cannot delete this profile because it is linked to an NFC card. Unlink the NFC card first.',
    ], 422);
}

// Delete digital card
$card->delete();


    return response()->json([
        'success' => true,
        'message' => 'Digital card deleted successfully.',
    ]);
}

}
