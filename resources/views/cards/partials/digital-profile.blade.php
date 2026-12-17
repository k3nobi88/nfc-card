@php
    $isHero = $profileLayout === 'immersive_hero';
    $name = $displayName ?: 'Your Name';
    $validUrl = static fn ($url) => filter_var($url, FILTER_VALIDATE_URL)
        && in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true);
    $intro = \Illuminate\Support\Str::limit($bio ?? '', $isHero ? 180 : 320, '…', preserveWords: true);
    $actions = [];
    if ($contactEmail) {
        $actions[] = ['Email', 'mailto:'.$contactEmail, 'email', null, false];
    }
    if ($phone) {
        $actions[] = ['Call', 'tel:'.preg_replace('/[^0-9+]/', '', $phone), 'phone', null, false];
    }
    if ($validUrl($website)) {
        $actions[] = ['Website', $website, 'other', parse_url($website, PHP_URL_HOST), true];
    }
    foreach ($profile->socialLinks->where('is_active', true) as $link) {
        if ($validUrl($link->url)) {
            $icon = in_array($link->platform, ['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x'], true)
                ? $link->platform : 'other';
            $actions[] = [$link->label ?: ucfirst($link->platform), $link->url, $icon, null, true];
        }
    }
    $links = $profile->customLinks->where('is_active', true)->filter(fn ($link) => $validUrl($link->url));
@endphp
<article class="dp-profile {{ $isHero ? 'dp-cinema' : 'dp-bento' }}">
    <div class="dp-composition">
        <header class="dp-identity"
            @if($isHero)
                style="--mx:{{ (int) $heroCoverMobileX }}%;--my:{{ (int) $heroCoverMobileY }}%;--mz:{{ (float) $heroCoverMobileZoom }};
                       --dx:{{ (int) $heroCoverDesktopX }}%;--dy:{{ (int) $heroCoverDesktopY }}%;--dz:{{ (float) $heroCoverDesktopZoom }}"
            @endif>
            @if($isHero && $coverUrl)
                <img class="dp-cover" src="{{ $coverUrl }}" alt="">
            @else
                <div class="dp-avatar">
                    @if($avatar)<img src="{{ $avatar }}" alt="">
                    @else {{ mb_strtoupper(mb_substr(trim($name), 0, 1)) }} @endif
                </div>
            @endif
            <div class="dp-byline">
                @if($jobTitle)<span class="dp-role">{{ $jobTitle }}</span>@endif
                <h1>{{ $name }}</h1>
                @if($company || $location)
                    <p class="dp-meta">{{ implode(' · ', array_filter([$company, $location], fn ($value) => filled($value))) }}</p>
                @endif
                @if($isHero && $bio)<p class="dp-bio">{{ $intro }}</p>@endif
            </div>
            @if($isHero)
                @include('cards.partials.save-contact')
            @endif
        </header>
        @unless($isHero)
            @include('cards.partials.save-contact')
            @if($bio)
                <section class="dp-about">
                    <h2>About</h2>
                    <p class="dp-bio">{{ $intro }}</p>
                    @if($intro !== $bio)
                        <details>
                            <summary>Full biography</summary>
                            <p class="dp-bio">{{ $bio }}</p>
                        </details>
                    @endif
                </section>
            @endif
        @endunless
        @if($isHero)
            <div class="dp-panel">
                @if($intro !== ($bio ?? ''))
                    <details class="dp-full-bio"><summary>Full biography</summary><p class="dp-bio">{{ $bio }}</p></details>
                @endif
        @endif
        @if($actions || $links->isNotEmpty())
            @if($isHero)<h2>Connect</h2>@endif
            <div class="dp-actions">
                @foreach($actions as [$label, $href, $icon, $detail, $external])
                    <a class="dp-action" href="{{ $href }}" @if($external) target="_blank" rel="noopener noreferrer" @endif>
                        <img src="{{ asset('images/social/'.$icon.'.svg') }}" alt="" width="23" height="23">
                        <span>{{ $label }}@if($detail)<small>{{ $detail }}</small>@endif</span>
                    </a>
                @endforeach
                @foreach($links as $link)
                    <a class="dp-action dp-custom" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">
                        <span>{{ $link->title }}<small>{{ $link->description ?: parse_url($link->url, PHP_URL_HOST) }}</small></span>
                        <span aria-hidden="true">↗</span>
                    </a>
                @endforeach
            </div>
        @endif
        @if(empty($preview) || $profile->is_active)
            <details class="dp-qr">
                <summary>Profile QR code</summary>
                <img width="160" height="160" loading="lazy" src="{{ route('cards.qrcode', $profile->slug) }}" alt="QR code for {{ $name }}">
            </details>
        @endif
        @if($isHero)
            </div>
        @endif
    </div>
</article>
