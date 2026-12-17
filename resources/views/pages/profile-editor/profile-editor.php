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

public string $profileLayout = 'classic';
public string $profileStyle = 'gradient';
public string $primaryColor = '#043C34';
public string $secondaryColor = '#08725F';

    public ?string $existingPhoto = null;
public $photo = null;
public bool $removePhotoRequested = false;

// Immersive Hero Cover
public ?string $existingHeroCover = null;
public $heroCover = null;
public bool $removeHeroCoverRequested = false;

// Mobile Hero Cover Adjustment
public int $heroCoverMobileX = 50;
public int $heroCoverMobileY = 50;
public float $heroCoverMobileZoom = 1.0;

// Desktop Hero Cover Adjustment
public int $heroCoverDesktopX = 50;
public int $heroCoverDesktopY = 50;
public float $heroCoverDesktopZoom = 1.0;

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

$this->profileLayout = in_array(
    $record->profile_layout,
    ['classic', 'editorial', 'immersive_hero', 'bento'],
    true
) ? $record->profile_layout : 'classic';

$this->profileStyle = in_array(
    $record->profile_style,
    ['plain', 'gradient'],
    true
) ? $record->profile_style : 'gradient';

// Preserve the old theme colors for existing profiles.
$defaultColors = match ($this->theme) {
    'coral' => ['#69362F', '#C65F4A'],
    'midnight' => ['#101E2D', '#2D405B'],
    default => ['#043C34', '#08725F'],
};

$this->primaryColor = preg_match(
    '/^#[0-9A-Fa-f]{6}$/',
    (string) $record->custom_primary_color
)
    ? strtoupper($record->custom_primary_color)
    : $defaultColors[0];

$this->secondaryColor = preg_match(
    '/^#[0-9A-Fa-f]{6}$/',
    (string) $record->custom_secondary_color
)
    ? strtoupper($record->custom_secondary_color)
    : $defaultColors[1];

        $this->existingPhoto = $record->profile_photo;
$this->existingHeroCover = $record->hero_cover;

$this->heroCoverMobileX = (int) ($record->hero_cover_mobile_x ?? 50);
$this->heroCoverMobileY = (int) ($record->hero_cover_mobile_y ?? 50);
$this->heroCoverMobileZoom = (float) ($record->hero_cover_mobile_zoom ?? 1.0);

$this->heroCoverDesktopX = (int) ($record->hero_cover_desktop_x ?? 50);
$this->heroCoverDesktopY = (int) ($record->hero_cover_desktop_y ?? 50);
$this->heroCoverDesktopZoom = (float) ($record->hero_cover_desktop_zoom ?? 1.0);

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

'profileLayout' => [
    'required',
    Rule::in(['classic', 'editorial', 'immersive_hero', 'bento']),
],
'profileStyle' => [
    'required',
    Rule::in(['plain', 'gradient']),
],
'primaryColor' => [
    'required',
    'regex:/^#[0-9A-Fa-f]{6}$/',
],
'secondaryColor' => [
    'required',
    'regex:/^#[0-9A-Fa-f]{6}$/',
],

'heroCoverMobileX' => ['required', 'integer', 'between:0,100'],
'heroCoverMobileY' => ['required', 'integer', 'between:0,100'],
'heroCoverMobileZoom' => ['required', 'numeric', 'between:1,3'],

'heroCoverDesktopX' => ['required', 'integer', 'between:0,100'],
'heroCoverDesktopY' => ['required', 'integer', 'between:0,100'],
'heroCoverDesktopZoom' => ['required', 'numeric', 'between:1,3'],


            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=8000,max_height=8000'],
            'heroCover' => [
    'nullable',
    'image',
    'mimes:jpeg,jpg,png,webp',
    'max:5120',
    'dimensions:max_width=8000,max_height=8000',
],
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

'profile_layout' => $data['profileLayout'],


// Mobile Hero Cover Framing
'hero_cover_mobile_x' => (int) $data['heroCoverMobileX'],
'hero_cover_mobile_y' => (int) $data['heroCoverMobileY'],
'hero_cover_mobile_zoom' => round((float) $data['heroCoverMobileZoom'], 2),

// Desktop Hero Cover Framing
'hero_cover_desktop_x' => (int) $data['heroCoverDesktopX'],
'hero_cover_desktop_y' => (int) $data['heroCoverDesktopY'],
'hero_cover_desktop_zoom' => round((float) $data['heroCoverDesktopZoom'], 2),


        ];


        if ($data['profileLayout'] === 'classic') {
            $update['profile_style'] = $data['profileStyle'];
            $update['custom_primary_color'] = strtoupper($data['primaryColor']);
            $update['custom_secondary_color'] = strtoupper($data['secondaryColor']);
        }

$oldPhoto = $record->profile_photo;
$oldHeroCover = $record->hero_cover;

$newPhoto = null;
$newHeroCover = null;

try {
    // Existing profile photo
    if ($this->photo) {
        $newPhoto = $this->photo->store(
            'digital-profiles/'.$record->id,
            'public'
        );

        $update['profile_photo'] = $newPhoto;
    } elseif ($this->removePhotoRequested) {
        $update['profile_photo'] = null;
    }

    // New Immersive Hero cover
    if ($this->heroCover) {
        $newHeroCover = $this->heroCover->store(
            'digital-profiles/'.$record->id.'/covers',
            'public'
        );

        $update['hero_cover'] = $newHeroCover;
    } elseif ($this->removeHeroCoverRequested) {
        $update['hero_cover'] = null;
    }

    // Save profile changes
    $record->update($update);

} catch (\Throwable $e) {
    // Remove newly uploaded files if saving fails
    if ($newPhoto) {
        Storage::disk('public')->delete($newPhoto);
    }

    if ($newHeroCover) {
        Storage::disk('public')->delete($newHeroCover);
    }

    throw $e;
}

// Delete replaced or removed profile photo
if (
    $oldPhoto &&
    ($newPhoto || $this->removePhotoRequested) &&
    str_starts_with($oldPhoto, 'digital-profiles/')
) {
    Storage::disk('public')->delete($oldPhoto);
}

// Delete replaced or removed hero cover
if (
    $oldHeroCover &&
    ($newHeroCover || $this->removeHeroCoverRequested) &&
    str_starts_with(
        $oldHeroCover,
        'digital-profiles/'.$record->id.'/covers/'
    )
) {
    Storage::disk('public')->delete($oldHeroCover);
}

// Reset upload state
$this->photo = null;
$this->removePhotoRequested = false;

$this->heroCover = null;
$this->removeHeroCoverRequested = false;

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

    public function updatedHeroCover(): void
    {
        $this->removeHeroCoverRequested = false;
    }

    public function removeHeroCover(): void
    {
        $this->authorizedCard();

        $this->heroCover = null;
        $this->removeHeroCoverRequested = true;

        $this->notice = 'Hero cover will be removed when you save.';
    }

    public function discardChanges(): void
    {
        $this->reloadFields($this->authorizedCard());
        $this->photo = null;
        $this->removePhotoRequested = false;
        $this->heroCover = null;
        $this->removeHeroCoverRequested = false;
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
