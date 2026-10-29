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
    $cards = $request->user()
        ->digitalCards()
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
    // Validate user input
    $validated = $request->validate([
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

    // Create card under authenticated user
    $card = $request->user()
        ->digitalCards()
        ->create($validated);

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
    // Find the card belonging to the authenticated user
    $card = $request->user()
        ->digitalCards()
        ->findOrFail($id);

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

    // Delete digital card
    $card->delete();

    return response()->json([
        'success' => true,
        'message' => 'Digital card deleted successfully.',
    ]);
}

}
