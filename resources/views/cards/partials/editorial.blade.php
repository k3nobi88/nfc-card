@include('cards.partials.editorial-styles')
<main class="nfc-editorial">

    <header class="nfc-ed-masthead">
        <span>NFC CONNECT / PROFILE</span>
        <span>01 — EDITORIAL</span>
    </header>

    <section class="nfc-ed-hero">

        <div class="nfc-ed-heading">
            <span class="nfc-ed-eyebrow">
                THE PERSONAL EDITION
            </span>

            <h1>{{ $card->display_name }}</h1>

            <div class="nfc-ed-titleline">
                @if($card->job_title)
                    <span>{{ $card->job_title }}</span>
                @endif

                @if($card->company)
                    <span>at {{ $card->company }}</span>
                @endif
            </div>
        </div>

        <figure class="nfc-ed-portrait">
            @if($photoUrl)
                <img
                    src="{{ $photoUrl }}"
                    alt="Portrait of {{ $card->display_name }}"
                >
            @else
                <div class="nfc-ed-placeholder">
                    {{ $initial }}
                </div>
            @endif

            <figcaption>
                FIG. 01 / INTRODUCTION
            </figcaption>
        </figure>

        <div class="nfc-ed-intro">
            <span class="nfc-ed-index">01 / ABOUT</span>

            @if($card->bio)
                <p>{{ $card->bio }}</p>
            @endif

            @if($card->location)
                <span class="nfc-ed-location">
                    BASED IN {{ mb_strtoupper($card->location) }}
                </span>
            @endif
        </div>

    </section>

    <section class="nfc-ed-connect">

        <div class="nfc-ed-section-heading">
            <span>02 / CONNECT</span>
            <span>LET'S GET IN TOUCH</span>
        </div>

        <div class="nfc-ed-actions">

            <a
                class="nfc-ed-primary-action"
                href="{{ route('cards.vcard', ['slug' => $card->slug]) }}"
            >
                Save Contact
                <span>↗</span>
            </a>

            @if($card->contact_email)
                <a
                    class="nfc-ed-outline-action"
                    href="mailto:{{ $card->contact_email }}"
                >
                    Email
                </a>
            @endif

            @if($card->phone)
                <a
                    class="nfc-ed-outline-action"
                    href="tel:{{ preg_replace('/[^0-9+]/', '', $card->phone) }}"
                >
                    Call
                </a>
            @endif

            @if($safeWebsite)
                <a
                    class="nfc-ed-outline-action"
                    href="{{ $card->website }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Website
                </a>
            @endif

        </div>

        <div class="nfc-ed-socials">

            @foreach($card->socialLinks as $link)
                @php
                    $validUrl = filter_var($link->url, FILTER_VALIDATE_URL)
                        && in_array(
                            strtolower(parse_url($link->url, PHP_URL_SCHEME) ?? ''),
                            ['http', 'https'],
                            true
                        );

                    $brand = in_array(
                        $link->platform,
                        ['instagram','linkedin','facebook','tiktok',
                         'github','whatsapp','youtube','x'],
                        true
                    ) ? $link->platform : 'other';
                @endphp

                @if($validUrl)
                    <a
                        class="nfc-ed-social"
                        href="{{ $link->url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <img
                            src="{{ asset('images/social/'.$brand.'.svg') }}"
                            alt=""
                            loading="lazy"
                        >

                        <span>
                            {{ $link->label ?: ucfirst($link->platform) }}
                        </span>
                    </a>
                @endif

            @endforeach

        </div>

    </section>

    @if($card->customLinks->isNotEmpty())
        <section class="nfc-ed-links">

            <div class="nfc-ed-section-heading">
                <span>03 / EXPLORE</span>
                <span>SELECTED LINKS</span>
            </div>

            @foreach($card->customLinks as $link)
                @php
                    $validUrl = filter_var($link->url, FILTER_VALIDATE_URL)
                        && in_array(
                            strtolower(parse_url($link->url, PHP_URL_SCHEME) ?? ''),
                            ['http', 'https'],
                            true
                        );
                @endphp

                @if($validUrl)
                    <a
                        class="nfc-ed-link"
                        href="{{ $link->url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span>
                            <strong>{{ $link->title }}</strong>

                            @if($link->description)
                                <small>{{ $link->description }}</small>
                            @endif
                        </span>

                        <span aria-hidden="true">↗</span>
                    </a>
                @endif
            @endforeach

        </section>
    @endif

    <section class="nfc-ed-qr">
        <img
            src="{{ route('cards.qrcode', ['slug' => $card->slug]) }}"
            alt="QR code for {{ $card->display_name }}"
            loading="lazy"
        >

        <p>SCAN TO CONNECT</p>
    </section>

    <footer class="nfc-ed-footer">
        <span>MADE TO CONNECT.</span>
        <strong>NFC CONNECT.</strong>
    </footer>

</main>
