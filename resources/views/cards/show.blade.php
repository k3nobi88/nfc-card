<!doctype html>
<html lang="en">
<head>
    @vite('resources/js/app.js')
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $card->display_name }} | NFC Connect</title>
<meta name="description" content="Connect with {{ $card->display_name }} through NFC Connect.">
<style>
*{box-sizing:border-box}body{margin:0;padding:28px 12px 52px;background:#ecf3ee;font-family:Inter,ui-sans-serif,system-ui,Arial,sans-serif;color:#173a2d}.page{width:min(100%,430px);margin:0 auto;background:#fff;border-radius:30px;overflow:hidden;box-shadow:0 25px 70px #0b48341b}.hero{--base:#063f36;--light:#087965;background:radial-gradient(circle at -15% 75%,#ffffff0d 0,#ffffff0d 28%,transparent 28%),linear-gradient(150deg,var(--base),var(--light));color:white;padding:23px 23px 32px;text-align:center}.hero.coral{--base:#69362f;--light:#c65f4a}.hero.midnight{--base:#101e2d;--light:#2d405b}.brand{font-size:12px;font-weight:900;text-align:left;letter-spacing:-.2px}.brand em{font-style:normal;color:#ff795d}.avatar{width:108px;height:108px;border-radius:50%;border:3px solid #fff;background:#d7e6de;margin:19px auto 14px;overflow:hidden;display:grid;place-items:center;color:#075548;font-size:45px;font-weight:900;box-shadow:0 10px 25px #0003}.avatar img{width:100%;height:100%;object-fit:cover}.hero h1{font-size:28px;letter-spacing:-1.2px;line-height:1.1;margin:0 0 9px;overflow-wrap:anywhere}.hero .role{font-size:13px;font-weight:700;margin:0 0 4px}.hero .company,.hero .location{font-size:12px;color:#e0ede7;margin:6px 0}.bio{white-space:pre-wrap;overflow-wrap:anywhere;line-height:1.6;font-size:12px;color:#f0f6f2;max-width:330px;margin:20px auto 0}.social-icons{display:flex;gap:9px;flex-wrap:wrap;justify-content:center;margin:21px 0 17px}.social-icons a{width:43px;height:43px;display:grid;place-items:center;border:1px solid #ffffff50;border-radius:11px;color:#fff;text-decoration:none;font-size:12px;font-weight:850;background:#ffffff29}.social-icons a:hover{background:#ffffff46}.save-contact{display:block;margin:15px auto 0;background:#fff;color:#075548;text-align:center;padding:14px 16px;border-radius:11px;font-size:13px;font-weight:800;text-decoration:none}.save-contact:hover{background:#eaf5ed}.secondary-action{display:block;margin:9px auto 0;border:1px solid #ffffff75;color:white;text-align:center;padding:13px;border-radius:11px;font-size:12px;font-weight:750;text-decoration:none}.body{padding:23px 22px 29px}.body h2{font-size:16px;margin:0 0 13px;letter-spacing:-.3px}.link{display:flex;gap:12px;align-items:center;text-decoration:none;background:#f9fbf9;border:1px solid #e6eee7;color:#173a2d;padding:14px;border-radius:13px;margin-bottom:9px;overflow-wrap:anywhere}.link:hover{background:#eef7f0;border-color:#cae3d2}.link-icon{display:grid;place-items:center;flex:0 0 39px;height:39px;background:#e7f2e9;color:#075548;border-radius:11px;font-weight:850}.link-content{flex:1;min-width:0}.link-content strong{font-size:12px;display:block}.link-content small{color:#819287;font-size:11px;display:block;margin-top:4px;overflow-wrap:anywhere}.arrow{color:#547667}.group{margin-bottom:27px}.contact{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}.contact a{display:flex;flex-direction:column;align-items:center;gap:7px;text-decoration:none;padding:12px 5px;background:#edf5ef;border-radius:10px;font-size:11px;color:#075548;font-weight:800}.contact a:hover{background:#deeee3}.qr{margin:26px auto;text-align:center}.qr img{max-width:150px;width:100%;height:auto}.qr p{font-size:11px;color:#93a097}.footer{text-align:center;color:#8ca094;font-size:11px;padding-bottom:24px}.footer strong{color:#075548}@media(max-width:470px){body{padding:0;background:#fff}.page{border-radius:0;box-shadow:none;min-height:100vh}}

/* Premium local brand marks (no CDN runtime dependency) */
.npe-brand{display:inline-grid;place-items:center;background:var(--brand-bg,#477464)!important;overflow:hidden;border:1px solid rgba(255,255,255,.15);box-shadow:0 5px 16px rgba(7,25,16,.12)}
.npe-brand img{width:55%;height:55%;object-fit:contain;filter:brightness(0) invert(1)}
.npe-brand-instagram{--brand-bg:#c13584;background:linear-gradient(135deg,#faaf45,#f43f76 46%,#8739df)!important}
.npe-brand-linkedin{--brand-bg:#0a66c2}
.npe-brand-facebook{--brand-bg:#1877f2}
.npe-brand-tiktok{--brand-bg:#101010}
.npe-brand-github{--brand-bg:#24292f}
.npe-brand-whatsapp{--brand-bg:#19b45f}
.npe-brand-youtube{--brand-bg:#ff0033}
.npe-brand-x{--brand-bg:#111827}
.npe-brand-other{--brand-bg:#557a6b}
.npe-brand-email{--brand-bg:#4d6960}
.social-icons a.npe-brand:hover{filter:brightness(1.12);transform:translateY(-2px)}
.link-icon.npe-brand{background:var(--brand-bg,#557a6b);border-radius:11px;flex:0 0 39px;width:39px;height:39px}
.link-icon.npe-brand-instagram{background:linear-gradient(135deg,#faaf45,#f43f76 46%,#8739df)}
.link-icon.npe-brand img{width:21px;height:21px}
.link-icon.custom{background:#e7f2e9}.link-icon.custom img{width:20px;height:20px}
.contact-icon{width:19px;height:19px;object-fit:contain}
.cta-icon{width:16px;height:16px;vertical-align:middle;margin-right:6px}

/* V2.3: actual desktop public profile matches desktop editor preview. */
@media(min-width:980px){
  body{padding:48px 24px 65px;background:radial-gradient(circle at 50% -12%,#f4faf6,#e4f0e8 75%)}
  .page{width:min(1120px,100%);display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);align-items:stretch;border-radius:26px;box-shadow:0 30px 90px #0a422b25;min-height:600px}
  .hero{grid-column:1;grid-row:1;min-height:590px;padding:39px 39px 50px;display:flex;flex-direction:column;align-items:stretch;justify-content:center}
  .hero .brand{position:relative;margin-bottom:auto}
  .hero .avatar{width:120px;height:120px;flex:none;margin:22px auto 20px}
  .hero h1{font-size:34px}
  .hero .role{font-size:15px}
  .hero .company,.hero .location{font-size:13px}
  .hero .bio{font-size:13px;max-width:410px;margin:25px auto 3px}
  .social-icons{margin:23px 0 13px}
  .save-contact,.secondary-action{width:100%;max-width:410px}
  .body{grid-column:2;grid-row:1;padding:41px 35px 26px;min-height:590px;min-width:0}
  .body h2{font-size:18px}
  .contact a{padding:17px 7px;font-size:12px}
  .link{padding:16px}
  .footer{grid-column:1/-1;grid-row:2;background:#fff;margin:0;padding:16px;border-top:1px solid #edf2ee}
}

/* Desktop profile — top aligned identity */
@media (min-width: 980px) {
    .hero {
        justify-content: flex-start;
    }

    .hero .brand {
        margin-bottom: 24px;
    }

    .hero .avatar {
        margin: 0 auto 20px;
    }
}

/* NFC Connect — Classic Public Profile */

.hero.nfc-layout-classic {
    position: relative;
    background: #ffffff;
    color: #19232d;
    padding: 0 22px 26px;
    text-align: center;
}

/* Cover banner */
.hero.nfc-layout-classic::before {
    content: "";
    display: block;
    flex: none;
    width: auto;
    height: 140px;
    margin: 0 -22px;
    background:
        radial-gradient(
            circle at 80% 20%,
            rgba(255,255,255,.22),
            transparent 45%
        ),
        linear-gradient(
            135deg,
            var(--base),
            var(--light)
        );
    border-radius: 0 0 20px 20px;
}

/* Brand inside cover */
.hero.nfc-layout-classic .brand {
    position: absolute;
    top: 22px;
    left: 22px;
    color: #ffffff;
    margin: 0;
}

/* Floating avatar */
.hero.nfc-layout-classic .avatar {
    position: relative;
    z-index: 1;
    width: 108px;
    height: 108px;
    flex: none;
    margin: -51px auto 17px;
    border: 5px solid #ffffff;
    box-shadow: 0 8px 24px rgba(0,0,0,.12);
}

/* Profile information */
.hero.nfc-layout-classic h1 {
    color: #19232d;
}

.hero.nfc-layout-classic .role {
    color: #344054;
}

.hero.nfc-layout-classic .company,
.hero.nfc-layout-classic .location,
.hero.nfc-layout-classic .bio {
    color: #667085;
}

/* Buttons */
.hero.nfc-layout-classic .save-contact {
    background: #19232d;
    color: #ffffff;
}

.hero.nfc-layout-classic .save-contact .cta-icon {
    filter: brightness(0) invert(1);
}

.hero.nfc-layout-classic .secondary-action {
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    color: #19232d;
}

/* Desktop */
@media (min-width: 980px) {
    .hero.nfc-layout-classic {
        padding: 0 39px 45px;
        justify-content: flex-start;
    }

    .hero.nfc-layout-classic::before {
        height: 190px;
        margin: 0 -39px;
    }

    .hero.nfc-layout-classic .brand {
        top: 30px;
        left: 39px;
    }
}

/* ==========================================
   NFC CONNECT - BUSINESS CARD PUBLIC LAYOUT
   Compact Identity + Contact CTA
   ========================================== */

.hero.nfc-layout-business_card {
    display: grid;
    grid-template-columns: 84px minmax(0, 1fr);
    gap: 6px 15px;
    align-content: start;
    align-items: start;
    text-align: left;
    background: #ffffff;
    color: #202a35;
    padding: 23px 20px 28px;
    border-top: 8px solid var(--base);
}

/* Branding */
.hero.nfc-layout-business_card .brand {
    grid-column: 1 / -1;
    color: #202a35;
    margin: 0 0 18px;
}

/* Profile photo */
.hero.nfc-layout-business_card .avatar {
    grid-column: 1;
    grid-row: 2 / span 3;
    width: 84px;
    height: 84px;
    margin: 0;
    border-radius: 17px;
    border: 3px solid #ffffff;
    outline: 1px solid #dfe5eb;
    box-shadow: 0 5px 15px rgba(0,0,0,.08);
}

/* Name and professional information */
.hero.nfc-layout-business_card h1 {
    grid-column: 2;
    grid-row: 2;
    font-size: 23px;
    line-height: 1.2;
    color: #202a35;
    margin: 0;
}

.hero.nfc-layout-business_card .role {
    grid-column: 2;
    grid-row: 3;
    color: #475467;
    margin: 2px 0 0;
}

.hero.nfc-layout-business_card .company {
    grid-column: 2;
    grid-row: 4;
    color: #667085;
    margin: 0;
}

/* Full-width content */
.hero.nfc-layout-business_card .location,
.hero.nfc-layout-business_card .bio,
.hero.nfc-layout-business_card .social-icons,
.hero.nfc-layout-business_card .save-contact,
.hero.nfc-layout-business_card .secondary-action {
    grid-column: 1 / -1;
}

.hero.nfc-layout-business_card .location,
.hero.nfc-layout-business_card .bio {
    color: #667085;
    text-align: left;
}

.hero.nfc-layout-business_card .bio {
    max-width: none;
    margin: 14px 0 6px;
    line-height: 1.7;
}

.hero.nfc-layout-business_card .social-icons {
    justify-content: flex-start;
    margin: 15px 0 10px;
}

/* CTA buttons */
.hero.nfc-layout-business_card .save-contact {
    width: 100%;
    max-width: none;
    margin: 8px 0 0;
    background: #202a35;
    color: #ffffff;
    border-bottom: 4px solid var(--base);
}

.hero.nfc-layout-business_card .save-contact .cta-icon {
    filter: brightness(0) invert(1);
}

.hero.nfc-layout-business_card .secondary-action {
    width: 100%;
    max-width: none;
    margin: 4px 0 0;
    background: #f8fafc;
    color: #202a35;
    border: 1px solid #e4e9ef;
}

/* Desktop */
@media (min-width: 980px) {
    .hero.nfc-layout-business_card {
        grid-template-columns: 105px minmax(0, 1fr);
        padding: 38px 35px;
        gap: 8px 18px;
    }

    .hero.nfc-layout-business_card .avatar {
        width: 105px;
        height: 105px;
    }

    .hero.nfc-layout-business_card h1 {
        font-size: 28px;
    }
}

/* Business Card - Public Color Style */

.hero.nfc-layout-business_card {
    border-top: 0;
    background:
        linear-gradient(
            135deg,
            var(--base),
            var(--light)
        ) top / 100% 11px no-repeat,
        #ffffff;
    padding-top: 30px;
}

.hero.nfc-layout-business_card .save-contact {
    background: linear-gradient(
        135deg,
        var(--base),
        var(--light)
    );
    color: #ffffff;
}

</style>
@if(in_array($card->profile_layout, ['immersive_hero', 'bento'], true))
    <link rel="stylesheet" href="{{ asset('css/digital-profile.css') }}">
@endif
</head>
<body @class(['dp-public' => in_array($card->profile_layout, ['immersive_hero', 'bento'], true)])>
@php
    $initial = mb_strtoupper(mb_substr(trim($card->display_name),0,1));
    $photoUrl = $card->profile_photo
    ? asset('storage/' . ltrim($card->profile_photo, '/'))
    : null;
    $theme = in_array($card->theme,['coral','midnight'],true) ? $card->theme : 'forest';

$profileLayout = in_array(
    $card->profile_layout,
    ['classic', 'editorial', 'immersive_hero', 'bento'],
    true
) ? $card->profile_layout : 'classic';

$profileStyle = in_array(
    $card->profile_style,
    ['plain', 'gradient'],
    true
) ? $card->profile_style : 'gradient';

$defaultColors = match ($theme) {
    'coral' => ['#69362F', '#C65F4A'],
    'midnight' => ['#101E2D', '#2D405B'],
    default => ['#043C34', '#08725F'],
};

$validHex = fn ($color) =>
    is_string($color) &&
    preg_match('/^#[0-9A-Fa-f]{6}$/', $color);

$primary = $validHex($card->custom_primary_color)
    ? $card->custom_primary_color
    : $defaultColors[0];

$secondary = $validHex($card->custom_secondary_color)
    ? $card->custom_secondary_color
    : $defaultColors[1];

$displaySecondary = $profileStyle === 'plain'
    ? $primary
    : $secondary;

    $safeWebsite = filled($card->website) && filter_var($card->website,FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($card->website,PHP_URL_SCHEME) ?? ''),['http','https'],true);
@endphp
@if($profileLayout === 'editorial')

    @include('cards.partials.editorial')
@elseif(in_array($profileLayout, ['immersive_hero', 'bento'], true))
    <main>
        @include('cards.partials.digital-profile', [
            'profile' => $card, 'displayName' => $card->display_name, 'avatar' => $photoUrl,
            'jobTitle' => $card->job_title, 'company' => $card->company, 'location' => $card->location,
            'bio' => $card->bio, 'contactEmail' => $card->contact_email, 'phone' => $card->phone,
            'website' => $card->website,
            'coverUrl' => $card->hero_cover ? asset('storage/'.ltrim($card->hero_cover, '/')) : null,
            'heroCoverMobileX' => $card->hero_cover_mobile_x ?? 50,
            'heroCoverMobileY' => $card->hero_cover_mobile_y ?? 50,
            'heroCoverMobileZoom' => $card->hero_cover_mobile_zoom ?? 1,
            'heroCoverDesktopX' => $card->hero_cover_desktop_x ?? 50,
            'heroCoverDesktopY' => $card->hero_cover_desktop_y ?? 50,
            'heroCoverDesktopZoom' => $card->hero_cover_desktop_zoom ?? 1,
        ])
    </main>

@else
<main class="page nfc-page-{{ $profileLayout }}"
      style="--nfc-primary:{{ $primary }};--nfc-secondary:{{ $displaySecondary }}">
    <header
    class="hero {{ $theme }} nfc-layout-{{ $profileLayout }}"
    style="--base:{{ $primary }};--light:{{ $displaySecondary }}"
>
        <div class="brand">NFC Connect<em>.</em></div>
        <div class="avatar">@if($photoUrl)<img src="{{ $photoUrl }}" alt="Portrait of {{ $card->display_name }}">@else {{ $initial }} @endif</div>
        <h1>{{ $card->display_name }}</h1>
        @if($card->job_title)<p class="role">{{ $card->job_title }}</p>@endif
        @if($card->company)<p class="company">{{ $card->company }}</p>@endif
        @if($card->location)<p class="location">⌖ {{ $card->location }}</p>@endif
        @if($card->bio)<p class="bio">{{ $card->bio }}</p>@endif
        @if($card->socialLinks->isNotEmpty() || $card->contact_email)
        <div class="social-icons" aria-label="Social links">
            @foreach($card->socialLinks as $link)
                @php $validUrl = filter_var($link->url,FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($link->url,PHP_URL_SCHEME) ?? ''),['http','https'],true); @endphp
                @if($validUrl)
                @php $brand = in_array($link->platform, ['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x'], true) ? $link->platform : 'other'; @endphp
                <a class="npe-brand npe-brand-{{ $brand }}" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer" title="{{ $link->label ?: ucfirst($link->platform) }}" aria-label="{{ $link->label ?: ucfirst($link->platform) }}"><img src="{{ asset('images/social/'.$brand.'.svg') }}" alt="" loading="lazy"></a>
                @endif
            @endforeach
            @if($card->contact_email)<a class="npe-brand npe-brand-email" href="mailto:{{ $card->contact_email }}" aria-label="Email"><img src="{{ asset('images/social/email.svg') }}" alt="" loading="lazy"></a>@endif
        </div>
        @endif
        <a class="save-contact" href="{{ route('cards.vcard',['slug'=>$card->slug]) }}"><img class="cta-icon" src="{{ asset('images/social/contact.svg') }}" alt=""> Save Contact (vCard)</a>
        @if($card->customLinks->isNotEmpty())<a class="secondary-action" href="#my-links">↗ View My Links</a>@endif
    </header>
    <div class="body">
        @if($card->contact_email || $card->phone || $safeWebsite)
        <section class="group" aria-label="Contact details"><h2>Get In Touch</h2><div class="contact">
            @if($card->contact_email)<a href="mailto:{{ $card->contact_email }}"><img class="contact-icon" src="{{ asset('images/social/email.svg') }}" alt="">Email</a>@endif
            @if($card->phone)<a href="tel:{{ preg_replace('/[^0-9+]/','',$card->phone) }}"><img class="contact-icon" src="{{ asset('images/social/phone.svg') }}" alt="">Call</a>@endif
            @if($safeWebsite)<a href="{{ $card->website }}" target="_blank" rel="noopener noreferrer"><img class="contact-icon" src="{{ asset('images/social/other.svg') }}" alt="">Website</a>@endif
        </div></section>
        @endif
        @if($card->socialLinks->isNotEmpty())
        <section class="group"><h2>Connect With Me</h2>
            @foreach($card->socialLinks as $link)
                @php $validUrl = filter_var($link->url,FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($link->url,PHP_URL_SCHEME) ?? ''),['http','https'],true); @endphp
                @if($validUrl)<a class="link" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">@php $brand = in_array($link->platform, ['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x'], true) ? $link->platform : 'other'; @endphp<span class="link-icon npe-brand npe-brand-{{ $brand }}"><img src="{{ asset('images/social/'.$brand.'.svg') }}" alt="" loading="lazy"></span><span class="link-content"><strong>{{ $link->label ?: ucfirst($link->platform) }}</strong><small>{{ ucfirst($link->platform) }}</small></span><span class="arrow">↗</span></a>@endif
            @endforeach
        </section>
        @endif
        @if($card->customLinks->isNotEmpty())
        <section class="group" id="my-links"><h2>My Links</h2>
            @foreach($card->customLinks as $link)
                @php $validUrl = filter_var($link->url,FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($link->url,PHP_URL_SCHEME) ?? ''),['http','https'],true); @endphp
                @if($validUrl)<a class="link" href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"><span class="link-icon custom"><img src="{{ asset('images/social/other.svg') }}" alt=""></span><span class="link-content"><strong>{{ $link->title }}</strong>@if($link->description)<small>{{ $link->description }}</small>@endif</span><span class="arrow">↗</span></a>@endif
            @endforeach
        </section>
        @endif
        <section class="qr"><img src="{{ route('cards.qrcode',['slug'=>$card->slug]) }}" alt="QR Code for {{ $card->display_name }}"><p>Scan to share this profile</p></section>
    </div>
    <footer class="footer">Powered by <strong>NFC Connect.</strong></footer>
</main>
@endif
</body>
</html>
