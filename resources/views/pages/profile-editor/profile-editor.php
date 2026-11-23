<?php

use App\Models\DigitalCard;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Layout('layouts::dashboard')] class extends Component
{
    use WithFileUploads;

    public int $cardId;
    public string $displayName = '';
    public string $slug = '';
    public string $jobTitle = '';
    public string $company = '';
    public string $bio = '';
    public string $contactEmail = '';
    public string $phone = '';
    public string $website = '';
    public string $location = '';
    public string $theme = 'forest';
    public ?string $existingPhoto = null;
    public $photo = null;
    public bool $removePhotoRequested = false;
    public string $notice = '';

    public ?int $editingSocialId = null;
    public ?int $editingCustomId = null;
    public string $socialPlatform = 'instagram';
    public string $socialLabel = '';
    public string $socialUrl = '';
    public string $customTitle = '';
    public string $customDescription = '';
    public string $customUrl = '';

    public function mount(int $card): void
    {
        $this->cardId = $card;
        $record = $this->authorizedCard();
        $this->reloadFields($record);
    }

    private function authorizedCard(): DigitalCard
    {
        $account = auth()->user()->accounts()
            ->whereKey(session('active_account_id'))
            ->where('status', 'active')
            ->firstOrFail();

        $record = $account->digitalCards()->findOrFail($this->cardId);
        Gate::authorize('update', $record);
        return $record;
    }

    private function reloadFields(DigitalCard $record): void
    {
        $this->displayName = $record->display_name;
        $this->slug = $record->slug;
        $this->jobTitle = $record->job_title ?? '';
        $this->company = $record->company ?? '';
        $this->bio = $record->bio ?? '';
        $this->contactEmail = $record->contact_email ?? '';
        $this->phone = $record->phone ?? '';
        $this->website = $record->website ?? '';
        $this->location = $record->location ?? '';
        $this->theme = in_array($record->theme, ['forest', 'coral', 'midnight'], true)
            ? $record->theme : 'forest';
        $this->existingPhoto = $record->profile_photo;
    }

    public function saveProfile(): void
    {
        $record = $this->authorizedCard();
        $data = $this->validate([
            'displayName' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'alpha_dash', 'max:100', Rule::unique('digital_cards', 'slug')->ignore($record->id)],
            'jobTitle' => ['nullable', 'string', 'max:150'],
            'company' => ['nullable', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'contactEmail' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url:http,https', 'max:2048'],
            'location' => ['nullable', 'string', 'max:150'],
            'theme' => ['required', Rule::in(['forest', 'coral', 'midnight'])],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'],
        ]);

        $update = [
            'display_name' => trim($data['displayName']),
            'slug' => $data['slug'],
            'job_title' => $data['jobTitle'] ?: null,
            'company' => $data['company'] ?: null,
            'bio' => $data['bio'] ?: null,
            'contact_email' => $data['contactEmail'] ?: null,
            'phone' => $data['phone'] ?: null,
            'website' => $data['website'] ?: null,
            'location' => $data['location'] ?: null,
            'theme' => $data['theme'],
        ];

        $oldPhoto = $record->profile_photo;
        $newPhoto = null;
        if ($this->photo) {
            $newPhoto = $this->photo->store('digital-profiles/'.$record->id, 'public');
            $update['profile_photo'] = $newPhoto;
        } elseif ($this->removePhotoRequested) {
            $update['profile_photo'] = null;
        }

        try {
            $record->update($update);
        } catch (\Throwable $e) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }
            throw $e;
        }

        if ($oldPhoto && ($newPhoto || $this->removePhotoRequested) && str_starts_with($oldPhoto, 'digital-profiles/')) {
            Storage::disk('public')->delete($oldPhoto);
        }
        $this->photo = null;
        $this->removePhotoRequested = false;
        $this->reloadFields($record->fresh());
        $this->notice = 'Profile changes saved successfully.';
        $this->dispatch('toast', type: 'success', message: $this->notice);
    }

    public function removePhoto(): void
    {
        $this->authorizedCard();
        $this->photo = null;
        $this->removePhotoRequested = true;
        $this->notice = 'Photo will be removed when you save.';
    }

    public function discardChanges(): void
    {
        $this->reloadFields($this->authorizedCard());
        $this->photo = null;
        $this->removePhotoRequested = false;
        $this->resetValidation();
        $this->notice = 'Unsaved changes discarded.';
    }

    public function addSocialLink(): void
    {
        $record = $this->authorizedCard();
        $data = $this->validate([
            'socialPlatform' => ['required', Rule::in(['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x','other'])],
            'socialLabel' => ['nullable', 'string', 'max:100'],
            'socialUrl' => ['required', 'url:http,https', 'max:2048'],
        ]);
        $values = [
            'platform' => $data['socialPlatform'],
            'label' => $data['socialLabel'] ?: ucfirst($data['socialPlatform']),
            'url' => $data['socialUrl'],
        ];
        if ($this->editingSocialId) {
            $record->socialLinks()->findOrFail($this->editingSocialId)->update($values);
            $this->notice = 'Social link updated.';
        } else {
            $record->socialLinks()->create($values + [
                'sort_order' => ((int) $record->socialLinks()->max('sort_order')) + 1,
                'is_active' => true,
            ]);
            $this->notice = 'Social link added.';
        }
        $this->reset('socialLabel', 'socialUrl', 'editingSocialId');
    }

    public function editSocialLink(int $id): void
    {
        $link = $this->authorizedCard()->socialLinks()->findOrFail($id);
        $this->editingSocialId = $id;
        $this->socialPlatform = in_array($link->platform, ['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x','other'], true) ? $link->platform : 'other';
        $this->socialLabel = $link->label ?? '';
        $this->socialUrl = $link->url;
        $this->resetValidation();
    }

    public function cancelSocialEdit(): void
    {
        $this->reset('socialLabel', 'socialUrl', 'editingSocialId');
        $this->resetValidation();
    }

    public function removeSocialLink(int $id): void
    {
        $this->authorizedCard()->socialLinks()->findOrFail($id)->delete();
        $this->notice = 'Social link removed.';
    }

    public function toggleSocialLink(int $id): void
    {
        $link = $this->authorizedCard()->socialLinks()->findOrFail($id);
        $link->update(['is_active' => ! $link->is_active]);
    }

    public function addCustomLink(): void
    {
        $record = $this->authorizedCard();
        $data = $this->validate([
            'customTitle' => ['required', 'string', 'max:150'],
            'customDescription' => ['nullable', 'string', 'max:255'],
            'customUrl' => ['required', 'url:http,https', 'max:2048'],
        ]);
        $values = [
            'title' => $data['customTitle'],
            'description' => $data['customDescription'] ?: null,
            'url' => $data['customUrl'],
        ];
        if ($this->editingCustomId) {
            $record->customLinks()->findOrFail($this->editingCustomId)->update($values);
            $this->notice = 'Custom link updated.';
        } else {
            $record->customLinks()->create($values + [
                'sort_order' => ((int) $record->customLinks()->max('sort_order')) + 1,
                'is_active' => true,
            ]);
            $this->notice = 'Custom link added.';
        }
        $this->reset('customTitle', 'customDescription', 'customUrl', 'editingCustomId');
    }

    public function editCustomLink(int $id): void
    {
        $link = $this->authorizedCard()->customLinks()->findOrFail($id);
        $this->editingCustomId = $id;
        $this->customTitle = $link->title;
        $this->customDescription = $link->description ?? '';
        $this->customUrl = $link->url;
        $this->resetValidation();
    }

    public function cancelCustomEdit(): void
    {
        $this->reset('customTitle', 'customDescription', 'customUrl', 'editingCustomId');
        $this->resetValidation();
    }

    public function removeCustomLink(int $id): void
    {
        $this->authorizedCard()->customLinks()->findOrFail($id)->delete();
        $this->notice = 'Custom link removed.';
    }

    public function toggleCustomLink(int $id): void
    {
        $link = $this->authorizedCard()->customLinks()->findOrFail($id);
        $link->update(['is_active' => ! $link->is_active]);
    }

    public function moveLink(string $kind, int $id, string $direction): void
    {
        abort_unless(in_array($kind, ['social', 'custom'], true) && in_array($direction, ['up', 'down'], true), 404);
        $record = $this->authorizedCard();
        $relationship = $kind === 'social' ? 'socialLinks' : 'customLinks';
        $links = $record->{$relationship}()->orderBy('sort_order')->orderBy('id')->get();
        $position = $links->search(fn ($link) => (int) $link->id === $id);
        abort_if($position === false, 404);
        $other = $direction === 'up' ? $position - 1 : $position + 1;
        if ($other < 0 || $other >= $links->count()) return;
        $ordered = $links->all();
        [$ordered[$position], $ordered[$other]] = [$ordered[$other], $ordered[$position]];
        foreach ($ordered as $index => $link) {
            $link->update(['sort_order' => $index + 1]);
        }
    }

    #[Computed]
    public function profile(): DigitalCard
    {
        return $this->authorizedCard()->load(['socialLinks', 'customLinks']);
    }
};
