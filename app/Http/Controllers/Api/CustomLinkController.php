<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CustomLinkController extends Controller
{
    // List all custom links for a digital card
    public function index(Request $request, string $digital_card)
    {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        return response()->json(
            $card->customLinks()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
        );
    }

    // Create a new custom link
    public function store(Request $request, string $digital_card)
    {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $link = $card->customLinks()->create($validated);

        return response()->json($link, 201);
    }

    // View a single custom link
    public function show(
        Request $request,
        string $digital_card,
        string $custom_link
    ) {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $link = $card->customLinks()
            ->findOrFail($custom_link);

        return response()->json($link);
    }

    // Update an existing custom link
    public function update(
        Request $request,
        string $digital_card,
        string $custom_link
    ) {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $link = $card->customLinks()
            ->findOrFail($custom_link);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['sometimes', 'nullable', 'string', 'max:255'],
            'url' => ['sometimes', 'required', 'url:http,https', 'max:2048'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $link->update($validated);

        return response()->json($link->refresh());
    }

    // Delete a custom link
    public function destroy(
        Request $request,
        string $digital_card,
        string $custom_link
    ) {
        $card = $request->user()
            ->digitalCards()
            ->findOrFail($digital_card);

        $link = $card->customLinks()
            ->findOrFail($custom_link);

        $link->delete();

        return response()->noContent();
    }
}
