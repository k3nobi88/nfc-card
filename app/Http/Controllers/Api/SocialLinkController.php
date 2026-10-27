<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    // Get all social links for a digital card
    public function index(Request $request, string $digital_card)
    {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        return response()->json(
            $card->socialLinks()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
        );
    }

    // Create a new social link
    public function store(Request $request, string $digital_card)
    {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $validated = $request->validate([
            'platform' => ['required', 'string', 'max:50'],
            'label' => ['nullable', 'string', 'max:100'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $link = $card->socialLinks()->create($validated);

        return response()->json($link, 201);
    }

    // Get one social link
    public function show(
        Request $request,
        string $digital_card,
        string $social_link
    ) {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $link = $card->socialLinks()
            ->findOrFail($social_link);

        return response()->json($link);
    }

    // Update an existing social link
    public function update(
        Request $request,
        string $digital_card,
        string $social_link
    ) {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $link = $card->socialLinks()
            ->findOrFail($social_link);

        $validated = $request->validate([
            'platform' => ['sometimes', 'required', 'string', 'max:50'],
            'label' => ['sometimes', 'nullable', 'string', 'max:100'],
            'url' => ['sometimes', 'required', 'url:http,https', 'max:2048'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $link->update($validated);

        return response()->json($link->refresh());
    }

    // Delete a social link
    public function destroy(
        Request $request,
        string $digital_card,
        string $social_link
    ) {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $link = $card->socialLinks()
            ->findOrFail($social_link);

        $link->delete();

        return response()->noContent();
    }
}
