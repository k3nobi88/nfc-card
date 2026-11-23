<div class="npe" x-data="{ tab:'profile', device:'mobile', desktopPreviewOpen:false }" x-on:keydown.escape.window="desktopPreviewOpen=false; device='mobile'; $refs.desktopToggle?.focus()">
    @include('pages.profile-editor.editor-styles')
    @include('pages.profile-editor.photo-crop-styles')
    @include('pages.profile-editor.desktop-preview-styles')
    @include('pages.profile-editor.ux-polish-styles')

<style>
/* NFC Connect — Obsidian Lime Profile Editor */

.npe {
    --ink: #171B25;
    --muted: #647084;
    --forest: #171B25;
    --coral: #D8FA53;
    --line: #E2E7EF;

    color: #171B25;
    background: #F4F6FA;
}

/* Header */
.npe .npe-top {
    background: #FFFFFF;
    border-color: #E2E7EF;
}

.npe .npe-breadcrumb {
    color: #647084;
}

.npe .npe-breadcrumb a {
    color: #2957D4;
}

.npe .npe-breadcrumb strong {
    color: #171B25;
}

.npe .npe-intro h1 {
    color: #171B25;
}

.npe .npe-intro h1 span {
    color: #D8FA53;
}

.npe .npe-intro p {
    color: #647084;
}

/* Sidebar & Content */
.npe .npe-tabs,
.npe .npe-edit-pane {
    background: #FFFFFF;
    border-color: #E2E7EF;
    box-shadow: 0 8px 28px rgba(23,27,37,.035);
}

.npe .npe-nav-item {
    color: #303747;
}

.npe .npe-nav-item:hover {
    background: #F4F6FA;
}

.npe .npe-nav-item.selected {
    background: #F0F6DB;
    color: #171B25;
    box-shadow: inset 0 0 0 1px #D8FA53;
}

.npe .npe-nav-icon {
    background: #E8EEFF;
    color: #2957D4;
}

.npe .npe-nav-item.selected .npe-nav-icon {
    background: #D8FA53;
    color: #171B25;
}

.npe .npe-nav-item small {
    color: #647084;
}

.npe .npe-section-header h2 {
    color: #171B25;
}

.npe .npe-section-header p {
    color: #647084;
}

/* Buttons */
.npe .npe-dark {
    background: #D8FA53;
    color: #171B25;
    border-color: #D8FA53;
    box-shadow: none;
}

.npe .npe-dark:hover {
    background: #C6ED35;
    border-color: #C6ED35;
}

.npe .npe-light {
    background: #FFFFFF;
    color: #171B25;
    border-color: #E2E7EF;
}

.npe .npe-light:hover {
    background: #F4F6FA;
}

/* Mobile / Desktop Toggle */
.npe .npe-device {
    border-color: #E2E7EF;
}

.npe .npe-device button.selected {
    background: #D8FA53;
    color: #171B25;
    box-shadow: none;
}

/* Forms */
.npe .npe-field input:not([type=radio]),
.npe .npe-field textarea,
.npe .npe-field select {
    color: #171B25;
    border-color: #E2E7EF;
    background: #FFFFFF;
}

.npe .npe-field input:focus,
.npe .npe-field textarea:focus,
.npe .npe-field select:focus {
    border-color: #5078F7;
    box-shadow: 0 0 0 3px rgba(80,120,247,.12);
}

/* Preview Container */
.npe .npe-preview-area {
    background: #EEF1F8;
    border-color: #E2E7EF;
}

.npe .npe-preview-label {
    color: #171B25;
}

.npe .npe-preview-note {
    color: #647084;
}

/* Accessible Focus */
.npe .npe-button:focus-visible,
.npe .npe-nav-item:focus-visible,
.npe .npe-device button:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 3px;
}

/* Profile Editor — Mobile Action Bar Fix */

@media (max-width: 760px) {

    /* Hide duplicate top buttons */
    .npe .npe-top {
        display: block;
        padding: 16px;
    }

    .npe .npe-top-actions {
        display: none;
    }

    /* Clean breadcrumb */
    .npe .npe-breadcrumb {
        display: flex;
        align-items: center;
        flex-wrap: nowrap;
        gap: 10px;
        font-size: 12px;
    }

    .npe .npe-breadcrumb a,
    .npe .npe-breadcrumb strong {
        white-space: nowrap;
    }

    /* Bottom action bar */
    .npe .npe-mobile-save {
        display: flex;
        align-items: center;
        gap: 10px;
        position: sticky;
        bottom: 0;
        z-index: 20;
        padding: 12px 14px;
        padding-bottom: calc(
            12px + env(safe-area-inset-bottom, 0px)
        );
        background: rgba(255,255,255,.97);
        border-top: 1px solid #E2E7EF;
        box-shadow: 0 -8px 24px rgba(23,27,37,.06);
    }

    .npe .npe-mobile-save .npe-button {
        width: auto;
        min-height: 46px;
        margin: 0;
        font-size: 12px;
        white-space: nowrap;
    }

    .npe .npe-mobile-discard {
        flex: 0 0 32%;
    }

    .npe .npe-mobile-submit {
        flex: 1;
    }
}

</style>

    <script defer src="{{ asset('js/nfc-profile-photo-adjust.js') }}"></script>
    @php
        $profile = $this->profile;
        $avatar = null;
        if ($photo) {
            try { $avatar = $photo->temporaryUrl(); } catch (\Throwable $e) { $avatar = null; }
        }
        if (! $avatar && ! $removePhotoRequested && $existingPhoto) {
            $avatar = \Illuminate\Support\Facades\Storage::disk('public')->url($existingPhoto);
        }
        $colors = match($theme) {
            'coral' => ['#69362f','#c65f4a'],
            'midnight' => ['#101e2d','#2d405b'],
            default => ['#043c34','#08725f'],
        };
    @endphp

    <div class="npe-top">
        <div class="npe-breadcrumb"><a href="{{ route('dashboard.digital-cards') }}">← Digital Profiles</a><span>/</span><strong>Edit Profile</strong></div>
        <div class="npe-top-actions">
            @if ($notice)<span class="npe-saved" role="status">✓ {{ $notice }}</span>@endif
            <button class="npe-button npe-light" type="button" wire:click="discardChanges">Discard</button>
            <button class="npe-button npe-dark" type="submit" form="npe-main-form" wire:loading.attr="disabled" wire:target="saveProfile,photo"><svg class="npe-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg><span wire:loading.remove wire:target="saveProfile">Save Changes</span><span wire:loading wire:target="saveProfile">Saving...</span></button>
        </div>
    </div>

    @if ($errors->any())
        <div class="npe-validation-summary" role="alert" aria-live="assertive">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 7v6M12 17h.01"/></svg>
            <div><strong>Please check your changes</strong><p>{{ $errors->first() }}</p></div>
        </div>
    @endif

    <div class="npe-intro">
        <div><h1>Edit Digital Profile<span>.</span></h1><p>Make your digital identity stand out. Customise how your profile looks when shared through QR codes, NFC cards or a direct link.</p></div>
        <div class="npe-device" role="group" aria-label="Choose preview size">
            <button type="button" :class="device === 'mobile' && 'selected'" :aria-pressed="device === 'mobile'" x-on:click="device='mobile'; desktopPreviewOpen=false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/></svg> Mobile</button>
            <button type="button" x-ref="desktopToggle" :class="device === 'desktop' && 'selected'" :aria-pressed="device === 'desktop'" x-on:click="device='desktop'; desktopPreviewOpen=true; $nextTick(() => $refs.closeDesktopPreview?.focus())"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg> Desktop</button>
        </div>
    </div>

    <div class="npe-content">
        <nav class="npe-tabs" aria-label="Edit profile sections">
            @foreach([
                ['profile','Profile Info','Your basic information'],
                ['contact','Contact Details','Email, phone, website'],
                ['social','Social Media','Connect your accounts'],
                ['links','Custom Links','Add your own links'],
                ['appearance','Appearance','Theme, colour and layout'],
                ['advanced','Advanced','Profile URL and visibility']
            ] as [$key,$title,$hint])
                <button type="button" class="npe-nav-item" :class="tab === '{{ $key }}' && 'selected'" x-on:click="tab='{{ $key }}'" :aria-current="tab === '{{ $key }}' ? 'step' : null">
                    <span class="npe-nav-icon" aria-hidden="true">
                        @switch($key)
                            @case('profile')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                                @break
                            @case('contact')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                                @break
                            @case('social')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg>
                                @break
                            @case('links')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                                @break
                            @case('appearance')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 22a10 10 0 1 1 10-10c0 2.5-2 4-4 4h-1.5a2 2 0 0 0-1.8 3c.8 1.5-.7 3-2.7 3Z"/></svg>
                                @break
                            @case('advanced')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h9m4 0h3M4 17h3m4 0h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/></svg>
                                @break
                        @endswitch
                    </span>
                    <span class="npe-nav-copy"><strong>{{ $title }}</strong><small>{{ $hint }}</small></span>
                </button>
            @endforeach
        </nav>

        <section class="npe-edit-pane">
            <form id="npe-main-form" wire:submit="saveProfile">
                <div x-show="tab === 'profile'" x-cloak>
                    <div class="npe-section-header"><h2>Profile Information</h2><p>Your basic details shown on your digital profile.</p></div>
                    <div class="npe-photo-row">
                        <div class="npe-avatar">
                            @if($avatar)<img src="{{ $avatar }}" alt="Profile photo preview">@else <span>{{ mb_strtoupper(mb_substr(trim($displayName ?: 'N'),0,1)) }}</span>@endif
                        </div>
                        <div class="npe-photo-detail"><h3>Profile Photo</h3><p>Upload a clear photo of yourself or your brand.<br>JPG, PNG or WebP. Max 5 MB.</p>
                            <div class="npe-photo-actions">
                                <label for="npe-upload" class="npe-button npe-dark"><svg class="npe-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 16V3m-5 5 5-5 5 5"/><path d="M4 16v4h16v-4"/></svg> Upload Photo</label>
                                <input type="file" id="npe-upload" accept="image/jpeg,image/png,image/webp" class="npe-visually-hidden">
                                <input type="file" id="npe-photo-upload" wire:model="photo" accept="image/jpeg" class="npe-visually-hidden" tabindex="-1" aria-hidden="true">
                                @if($avatar)<button type="button" id="npe-adjust-photo" class="npe-button npe-light"><svg class="npe-btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 7v10M7 12h10"/></svg> Adjust Photo</button>@endif
                                <button type="button" class="npe-button npe-light" wire:click="removePhoto">Remove</button>
                            </div>
                            <p id="npe-crop-status" class="npe-photo-feedback" role="status" aria-live="polite">Choose a picture, drag to position and zoom before saving.</p>
                            <div class="npe-hint" wire:loading wire:target="photo">Uploading preview...</div>
                            @error('photo')<p class="npe-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="npe-grid">
                        <div class="npe-field"><label for="npe-name">Full Name <em>*</em></label><input id="npe-name" wire:model.live.debounce.350ms="displayName" maxlength="150" required>@error('displayName')<small class="npe-error">{{ $message }}</small>@enderror</div>
                        <div class="npe-field"><label for="npe-job">Job Title</label><input id="npe-job" wire:model.live.debounce.350ms="jobTitle" maxlength="150">@error('jobTitle')<small class="npe-error">{{ $message }}</small>@enderror</div>
                        <div class="npe-field"><label for="npe-company">Company / Organisation</label><input id="npe-company" wire:model.live.debounce.350ms="company" maxlength="150">@error('company')<small class="npe-error">{{ $message }}</small>@enderror</div>
                        <div class="npe-field"><label for="npe-location">Location</label><input id="npe-location" wire:model.live.debounce.350ms="location" maxlength="150" placeholder="e.g. Kuala Lumpur, Malaysia">@error('location')<small class="npe-error">{{ $message }}</small>@enderror</div>
                        <div class="npe-field npe-full"><label for="npe-bio">Bio / About Me</label><textarea id="npe-bio" rows="5" maxlength="2000" wire:model.live.debounce.450ms="bio" placeholder="Tell people a little about yourself..."></textarea><div class="npe-counter">{{ mb_strlen($bio) }} / 2000</div>@error('bio')<small class="npe-error">{{ $message }}</small>@enderror</div>
                    </div>
                </div>

                <div x-show="tab === 'contact'" x-cloak>
                    <div class="npe-section-header"><h2>Contact Details</h2><p>Make it easy for people to reach you directly.</p></div>
                    <div class="npe-stack"><div class="npe-field"><label for="npe-email">Contact Email</label><input id="npe-email" type="email" wire:model.live.debounce.400ms="contactEmail" placeholder="hello@example.com">@error('contactEmail')<small class="npe-error">{{ $message }}</small>@enderror</div><div class="npe-field"><label for="npe-phone">Phone Number</label><input id="npe-phone" wire:model.live.debounce.400ms="phone" maxlength="30" placeholder="+60 12 345 6789">@error('phone')<small class="npe-error">{{ $message }}</small>@enderror</div><div class="npe-field"><label for="npe-website">Website</label><input id="npe-website" type="url" wire:model.live.debounce.400ms="website" placeholder="https://yourwebsite.com">@error('website')<small class="npe-error">{{ $message }}</small>@enderror</div><p class="npe-info">Email and Call buttons will appear on your public profile when these fields are filled. Use the full https:// URL for websites.</p></div>
                </div>
                <div x-show="tab === 'appearance'" x-cloak>
                    <div class="npe-section-header"><h2>Appearance</h2><p>Choose the look of your digital identity.</p></div>
                    <div class="npe-themes">
                        @foreach([['forest','Forest Green','#075548'],['coral','Warm Coral','#c65f4a'],['midnight','Midnight','#101e2d']] as [$key,$title,$color])
                        <label class="npe-theme {{ $theme===$key?'active':'' }}"><input type="radio" wire:model.live="theme" value="{{ $key }}"><span class="npe-theme-swatch" style="background:{{ $color }}"></span><span>{{ $title }}</span></label>
                        @endforeach
                    </div>
                    <p class="npe-info">Preview updates when you choose a theme. Save to apply it to your public profile.</p>
                </div>
                <div x-show="tab === 'advanced'" x-cloak>
                    <div class="npe-section-header"><h2>Advanced Settings</h2><p>Change your profile address carefully.</p></div>
                    <div class="npe-field"><label for="npe-slug">Public URL Slug</label><div class="npe-url-prefix">/cards/ <input id="npe-slug" wire:model.live.debounce.400ms="slug" maxlength="100"></div>@error('slug')<small class="npe-error">{{ $message }}</small>@enderror</div><p class="npe-info">Changing the slug will change the direct profile URL. The permanent physical NFC redirect link stays the same.</p>
                    <a href="{{ route('dashboard.nfc-cards') }}" class="npe-inline-link">Manage NFC activation ↗</a>
                </div>
            </form>

            <div x-show="tab === 'social'" x-cloak>
                <div class="npe-section-header"><h2>Social Media</h2><p>Connect your real social media accounts, not just their homepages.</p></div>
                <div class="npe-auto-save-note" role="note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg><span>Social links save as soon as you add, edit, hide or reorder them. Only active links appear on your public profile.</span></div>
                <div class="npe-link-list">
                    @forelse($profile->socialLinks as $link)
                                         <div class="npe-link-entry npe-link-entry-polished {{ $link->is_active ? '' : 'is-paused' }}" wire:key="social-{{ $link->id }}">
                         @php $linkPlatform = in_array($link->platform, ['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x'], true) ? $link->platform : 'other'; @endphp
                         <span class="npe-link-symbol npe-brand npe-brand-{{ $linkPlatform }}"><img src="{{ asset('images/social/'.$linkPlatform.'.svg') }}" alt="" loading="lazy"></span>
                         <div class="npe-link-meta"><div class="npe-link-title"><strong>{{ $link->label ?: ucfirst($link->platform) }}</strong><span class="npe-link-status {{ $link->is_active ? 'is-visible' : 'is-hidden' }}">{{ $link->is_active ? 'Visible' : 'Hidden' }}</span></div><small>{{ $link->url }}</small></div>
                         <div class="npe-link-actions" aria-label="Actions for {{ $link->label ?: ucfirst($link->platform) }}">
                             <button type="button" class="npe-icon-action" wire:click="moveLink('social',{{ $link->id }},'up')" aria-label="Move social link up" title="Move up" @if($loop->first) disabled @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg></button>
                             <button type="button" class="npe-icon-action" wire:click="moveLink('social',{{ $link->id }},'down')" aria-label="Move social link down" title="Move down" @if($loop->last) disabled @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
                             <button type="button" wire:click="editSocialLink({{ $link->id }})" class="npe-text-action" aria-label="Edit {{ $link->label ?: ucfirst($link->platform) }}">Edit</button>
                             <button type="button" wire:click="toggleSocialLink({{ $link->id }})" class="npe-text-action" aria-label="{{ $link->is_active ? 'Hide' : 'Show' }} {{ $link->label ?: ucfirst($link->platform) }}">{{ $link->is_active ? 'Hide' : 'Show' }}</button>
                             <button type="button" class="npe-icon-action npe-icon-danger" wire:click="removeSocialLink({{ $link->id }})" wire:confirm="Remove this social link?" aria-label="Remove social link" title="Remove link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 10v6M14 10v6"/></svg></button>
                         </div>
                     </div>
                    @empty <p class="npe-empty">No social media links yet. Add one below.</p> @endforelse
                </div>
                <form wire:submit="addSocialLink" class="npe-add-form"><h3>{{ $editingSocialId ? 'Edit social account' : 'Add social account' }}</h3><div class="npe-grid"><div class="npe-field"><label for="npe-social-platform">Platform</label><select id="npe-social-platform" wire:model="socialPlatform">@foreach(['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x','other'] as $platform)<option value="{{ $platform }}">{{ ucfirst($platform) }}</option>@endforeach</select></div><div class="npe-field"><label for="npe-social-label">Display Label</label><input id="npe-social-label" wire:model="socialLabel" maxlength="100" placeholder="e.g. My Instagram">@error('socialLabel')<small class="npe-error">{{ $message }}</small>@enderror</div><div class="npe-field npe-full"><label for="npe-social-url">Your Account URL *</label><input id="npe-social-url" wire:model="socialUrl" type="url" autocomplete="url" placeholder="https://www.instagram.com/yourusername/" required><small class="npe-field-hint">Use your actual profile link, including the username. Don't paste just instagram.com or linkedin.com.</small>@error('socialUrl')<small class="npe-error">{{ $message }}</small>@enderror</div></div><button type="submit" class="npe-button npe-dark" wire:loading.attr="disabled" wire:target="addSocialLink">{{ $editingSocialId ? 'Save Social Link' : '+ Add Social Link' }}</button>@if($editingSocialId)<button type="button" class="npe-button npe-light" wire:click="cancelSocialEdit">Cancel Edit</button>@endif</form>
            </div>
            <div x-show="tab === 'links'" x-cloak>
                <div class="npe-section-header"><h2>Custom Links</h2><p>Share your portfolio, booking page, shop or any website.</p></div>
                <div class="npe-auto-save-note" role="note"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg><span>Custom links save instantly. You can reorder them or hide them from your public profile.</span></div>
                <div class="npe-link-list">
                    @forelse($profile->customLinks as $link)
                                         <div class="npe-link-entry npe-link-entry-polished {{ $link->is_active ? '' : 'is-paused' }}" wire:key="custom-{{ $link->id }}">
                         <span class="npe-link-symbol npe-custom-symbol"><img src="{{ asset('images/social/other.svg') }}" alt="" loading="lazy"></span>
                         <div class="npe-link-meta"><div class="npe-link-title"><strong>{{ $link->title }}</strong><span class="npe-link-status {{ $link->is_active ? 'is-visible' : 'is-hidden' }}">{{ $link->is_active ? 'Visible' : 'Hidden' }}</span></div><small>{{ $link->url }}</small></div>
                         <div class="npe-link-actions" aria-label="Actions for {{ $link->title }}">
                             <button type="button" class="npe-icon-action" wire:click="moveLink('custom',{{ $link->id }},'up')" aria-label="Move custom link up" title="Move up" @if($loop->first) disabled @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg></button>
                             <button type="button" class="npe-icon-action" wire:click="moveLink('custom',{{ $link->id }},'down')" aria-label="Move custom link down" title="Move down" @if($loop->last) disabled @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button>
                             <button type="button" wire:click="editCustomLink({{ $link->id }})" class="npe-text-action" aria-label="Edit {{ $link->title }}">Edit</button>
                             <button type="button" wire:click="toggleCustomLink({{ $link->id }})" class="npe-text-action" aria-label="{{ $link->is_active ? 'Hide' : 'Show' }} {{ $link->title }}">{{ $link->is_active ? 'Hide' : 'Show' }}</button>
                             <button type="button" class="npe-icon-action npe-icon-danger" wire:click="removeCustomLink({{ $link->id }})" wire:confirm="Remove this custom link?" aria-label="Remove custom link" title="Remove link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 10v6M14 10v6"/></svg></button>
                         </div>
                     </div>
                    @empty <p class="npe-empty">No custom links yet. Add your first link below.</p> @endforelse
                </div>
                <form wire:submit="addCustomLink" class="npe-add-form"><h3>{{ $editingCustomId ? 'Edit custom link' : 'Add custom link' }}</h3><div class="npe-stack"><div class="npe-field"><label for="npe-custom-title">Link Title *</label><input id="npe-custom-title" wire:model="customTitle" placeholder="e.g. My Portfolio" maxlength="150" required>@error('customTitle')<small class="npe-error">{{ $message }}</small>@enderror</div><div class="npe-field"><label for="npe-custom-description">Description</label><input id="npe-custom-description" wire:model="customDescription" maxlength="255">@error('customDescription')<small class="npe-error">{{ $message }}</small>@enderror</div><div class="npe-field"><label for="npe-custom-url">Website URL *</label><input id="npe-custom-url" wire:model="customUrl" type="url" autocomplete="url" placeholder="https://yourportfolio.com" required>@error('customUrl')<small class="npe-error">{{ $message }}</small>@enderror</div></div><button type="submit" class="npe-button npe-dark" wire:loading.attr="disabled" wire:target="addCustomLink">{{ $editingCustomId ? 'Save Custom Link' : '+ Add Custom Link' }}</button>@if($editingCustomId)<button type="button" class="npe-button npe-light" wire:click="cancelCustomEdit">Cancel Edit</button>@endif</form>
            </div>
        </section>

        <aside class="npe-preview-area" aria-label="Digital profile preview">
            <div class="npe-preview-label">● DIGITAL PROFILE PREVIEW <span>Draft view</span></div>
            <div class="npe-phone-wrap">
                <div class="npe-phone" style="--phone-deep:{{ $colors[0] }};--phone-light:{{ $colors[1] }}">
                    @include('pages.profile-editor.preview-card-content')
                </div>
            </div>
            <p class="npe-preview-note">Preview only: profile details are drafts until you press Save Changes. Social and custom links save immediately.
A physical NFC card is optional. An enabled, publicly accessible profile can be shared through a QR code or direct link.
</p>
        </aside>
    </div>

    {{-- Teleport ensures the overlay covers the ENTIRE dashboard, even when its shell is transformed. --}}
    <template x-teleport="body">
    <div class="npe npe-desktop-backdrop" x-show="desktopPreviewOpen" x-cloak
         x-transition.opacity.duration.180ms
         x-on:click.self="desktopPreviewOpen=false; device='mobile'; $nextTick(() => $refs.desktopToggle?.focus())"
         role="presentation">
        <section class="npe-desktop-dialog" role="dialog" aria-modal="true"
                 aria-label="Desktop digital profile preview" aria-describedby="npe-desktop-preview-description"
                 x-on:click.stop>
            <header class="npe-desktop-dialog-heading">
                <div class="npe-desktop-heading-copy">
                    <span class="npe-desktop-mark" aria-hidden="true">N</span>
                    <div><strong>Desktop preview</strong><small id="npe-desktop-preview-description">How your digital profile looks on a larger screen</small></div>
                </div>
                <button type="button" class="npe-desktop-close" x-ref="closeDesktopPreview"
                        x-on:click="desktopPreviewOpen=false; device='mobile'; $nextTick(() => $refs.desktopToggle?.focus())"
                        aria-label="Close desktop preview">✕</button>
            </header>
            <div class="npe-desktop-browser">
                <div class="npe-desktop-browser-bar" aria-hidden="true">
                    <div class="npe-desktop-dots"><i></i><i></i><i></i></div>
                    <div class="npe-desktop-address">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
                        <span>{{ url('/cards/'.$slug) }}</span>
                    </div>
                    <span class="npe-desktop-browser-menu" aria-hidden="true">⋮</span>
                </div>
                <div class="npe-desktop-canvas">
                    <div class="npe-desktop-page-card">
                        <div class="npe-phone" style="--phone-deep:{{ $colors[0] }};--phone-light:{{ $colors[1] }}">
                            @include('pages.profile-editor.preview-card-content')
                        </div>
                    </div>
                </div>
            </div>
            <footer class="npe-desktop-dialog-footer">
                <span><strong>Preview only</strong> · Profile fields are drafts until Save Changes. Links update immediately after each action.</span>
                <button type="button" class="npe-button npe-dark" x-on:click="desktopPreviewOpen=false; device='mobile'; $nextTick(() => $refs.desktopToggle?.focus())">Back to editor</button>
            </footer>
        </section>
    </div>
    </template>

<div class="npe-mobile-save">
    <button
        type="button"
        class="npe-button npe-light npe-mobile-discard"
        wire:click="discardChanges"
    >
        Discard
    </button>

    <button
        type="submit"
        form="npe-main-form"
        class="npe-button npe-dark npe-mobile-submit"
        wire:loading.attr="disabled"
        wire:target="saveProfile,photo"
    >
        <span wire:loading.remove wire:target="saveProfile">
            Save Changes
        </span>
        <span wire:loading wire:target="saveProfile">
            Saving...
        </span>
    </button>
</div>

</div>
