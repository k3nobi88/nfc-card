<div class="npe-ed">

    <div class="npe-phone-status">
        <span>9:41</span>
        <span>●●●</span>
    </div>

    <header class="npe-ed-masthead">
        <span>NFC CONNECT / PROFILE</span>
        <span>01 — EDITORIAL</span>
    </header>

    <section class="npe-ed-hero">

        <div class="npe-ed-heading">
            <span class="npe-ed-eyebrow">
                THE PERSONAL EDITION
            </span>

            <h2>{{ $displayName ?: 'Your Name' }}</h2>

            <div class="npe-ed-titleline">
                <span>{{ $jobTitle ?: 'Your job title' }}</span>
                @if($company)
                    <span>at {{ $company }}</span>
                @endif
            </div>
        </div>

        <figure class="npe-ed-portrait">
            @if($avatar)
                <img src="{{ $avatar }}" alt="Profile portrait">
            @else
                <div class="npe-ed-placeholder">
                    {{ mb_strtoupper(mb_substr(trim($displayName ?: 'N'), 0, 1)) }}
                </div>
            @endif
            <figcaption>FIG. 01 / INTRODUCTION</figcaption>
        </figure>

        <div class="npe-ed-intro">
            <span class="npe-ed-index">01 / ABOUT</span>

            <p>
                {{ $bio ?: 'A little about who I am, what I do, and what inspires me.' }}
            </p>

            @if($location)
                <span class="npe-ed-location">
                    BASED IN {{ mb_strtoupper($location) }}
                </span>
            @endif
        </div>

    </section>

    <section class="npe-ed-connect">
        <div class="npe-ed-section-heading">
            <span>02 / CONNECT</span>
            <span>LET'S GET IN TOUCH</span>
        </div>

        <div class="npe-ed-actions">
            <span class="npe-ed-primary-action">
                Save Contact <span>↗</span>
            </span>

            @if($contactEmail)
                <span class="npe-ed-outline-action">Email</span>
            @endif

            @if($phone)
                <span class="npe-ed-outline-action">Call</span>
            @endif

            @if($website)
                <span class="npe-ed-outline-action">Website</span>
            @endif
        </div>

        <div class="npe-ed-socials">
            @foreach($profile->socialLinks->where('is_active', true)->take(6) as $link)
                @php
                    $brand = in_array(
                        $link->platform,
                        ['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x'],
                        true
                    ) ? $link->platform : 'other';
                @endphp

                <span class="npe-ed-social">
                    <img
                        src="{{ asset('images/social/'.$brand.'.svg') }}"
                        alt=""
                    >
                    {{ $link->label ?: ucfirst($link->platform) }}
                </span>
            @endforeach
        </div>
    </section>

    <section class="npe-ed-links">
        <div class="npe-ed-section-heading">
            <span>03 / EXPLORE</span>
            <span>SELECTED LINKS</span>
        </div>

        @forelse($profile->customLinks->where('is_active', true)->take(4) as $link)
            <div class="npe-ed-link">
                <div>
                    <strong>{{ $link->title }}</strong>
                    @if($link->description)
                        <small>{{ $link->description }}</small>
                    @endif
                </div>
                <span>↗</span>
            </div>
        @empty
            <p class="npe-ed-empty">
                Your links will appear here.
            </p>
        @endforelse
    </section>

    <footer class="npe-ed-footer">
        <span>MADE TO CONNECT.</span>
        <strong>NFC CONNECT.</strong>
    </footer>

</div>
