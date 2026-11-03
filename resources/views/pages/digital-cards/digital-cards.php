<?php

use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\DigitalCard;
use Illuminate\Support\Facades\Gate;

new #[Layout('layouts::dashboard')] class extends Component
{
    // Create Digital Card
    public bool $showCreateForm = false;

    public string $displayName = '';
    public string $slug = '';
    public string $jobTitle = '';
    public string $company = '';

    // Edit Digital Card
    public ?int $editingCardId = null;

    public string $editDisplayName = '';
    public string $editSlug = '';
    public string $editJobTitle = '';
    public string $editCompany = '';

    public function createCard(): void
    {
        $validated = $this->validate([
            'displayName' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'alpha_dash',
                'max:100',
                Rule::unique('digital_cards', 'slug'),
            ],
            'jobTitle' => ['nullable', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
        ]);


$account = auth()->user()
    ->accounts()
    ->whereKey(session('active_account_id'))
    ->where('status', 'active')
    ->firstOrFail();

// Verify account type and membership role
$role = $account->pivot->role;

$allowed = (
    $account->type === 'personal'
    && $role === 'owner'
) || (
    $account->type === 'business'
    && in_array($role, ['owner', 'admin', 'employee'], true)
);

abort_unless($allowed, 403, 'Permission denied.');


if (
    $account->type === 'personal'
    && $account->digitalCards()->exists()
) {
    $this->dispatch(
        'toast',
        type: 'error',
        message: 'Personal workspace is limited to one digital card.'
    );

    return;
}

// Create card under the selected workspace
$account->digitalCards()->create([
    'user_id' => auth()->id(),
    'display_name' => $validated['displayName'],
    'slug' => $validated['slug'],
    'job_title' => $validated['jobTitle'] ?: null,
    'company' => $validated['company'] ?: null,
    'is_active' => true,
]);


        $this->reset(
            'displayName',
            'slug',
            'jobTitle',
            'company',
            'showCreateForm'
        );

        $this->dispatch(
    'toast',
    type: 'success',
    message: 'Digital card created successfully.'
);
    }


private function findAuthorizedCard(int $id): DigitalCard
{
    // Verify the selected workspace belongs to this user
    $account = auth()->user()
        ->accounts()
        ->whereKey(session('active_account_id'))
        ->where('status', 'active')
        ->firstOrFail();

    // Find the card inside this workspace only
    $card = $account->digitalCards()
        ->findOrFail($id);

    // Check permissions using DigitalCardPolicy
    Gate::authorize('update', $card);

    return $card;
}

    // Load existing profile information
    public function startEdit(int $id): void
    {
        $card = $this->findAuthorizedCard($id);

        $this->editingCardId = $card->id;
        $this->editDisplayName = $card->display_name;
        $this->editSlug = $card->slug;
        $this->editJobTitle = $card->job_title ?? '';
        $this->editCompany = $card->company ?? '';

        $this->showCreateForm = false;
        $this->resetValidation();
    }

    // Save updated profile information
    public function updateCard(): void
    {

abort_if($this->editingCardId === null, 404);

$card = $this->findAuthorizedCard(
    $this->editingCardId
);


        $validated = $this->validate([
            'editDisplayName' => [
                'required', 'string', 'max:150',
            ],
            'editSlug' => [
                'required',
                'alpha_dash',
                'max:100',
                Rule::unique('digital_cards', 'slug')
                    ->ignore($card->id),
            ],
            'editJobTitle' => [
                'nullable', 'string', 'max:150',
            ],
            'editCompany' => [
                'nullable', 'string', 'max:150',
            ],
        ]);

        $card->update([
            'display_name' => $validated['editDisplayName'],
            'slug' => $validated['editSlug'],
            'job_title' => $validated['editJobTitle'] ?: null,
            'company' => $validated['editCompany'] ?: null,
        ]);

        $this->cancelEdit();

        session()->flash(
            'success',
            'Digital card updated successfully.'
        );
    }

    // Close edit form
    public function cancelEdit(): void
    {
        $this->reset(
            'editingCardId',
            'editDisplayName',
            'editSlug',
            'editJobTitle',
            'editCompany'
        );

        $this->resetValidation();
    }


public function toggleCardStatus(int $id): void
{
    // Only access cards owned by the logged-in user
    $card = $this->findAuthorizedCard($id);

    // Toggle between active and inactive
    $card->update([
        'is_active' => ! $card->is_active,
    ]);

    session()->flash(
        'success',
        $card->is_active
            ? 'Digital card activated successfully.'
            : 'Digital card deactivated successfully.'
    );
}


public function deleteCard(int $id): void
{
    // Only allow the owner to delete their digital card
    $card = $this->findAuthorizedCard($id);

Gate::authorize('delete', $card);

    // Prevent deleting a card linked to physical NFC cards
    if ($card->nfcCards()->exists()) {
        session()->flash(
            'error',
            'Cannot delete this profile because it is linked to an NFC card. Unlink the NFC card first.'
        );

        return;
    }

    // Delete the digital card
    $card->delete();

    // Close edit form if this card was being edited
    if ($this->editingCardId === $id) {
        $this->cancelEdit();
    }

    session()->flash(
        'success',
        'Digital card deleted successfully.'
    );
}


};
