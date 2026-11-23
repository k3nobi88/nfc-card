<!doctype html>
<html lang="en">
<head>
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

</style>
</head>
<body>
@php
    $initial = mb_strtoupper(mb_substr(trim($card->display_name),0,1));
    $photoUrl = $card->profile_photo ? \Illuminate\Support\Facades\Storage::disk('public')->url($card->profile_photo) : null;
    $theme = in_array($card->theme,['coral','midnight'],true) ? $card->theme : 'forest';
    $safeWebsite = filled($card->website) && filter_var($card->website,FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($card->website,PHP_URL_SCHEME) ?? ''),['http','https'],true);
@endphp
<main class="page">
    <header class="hero {{ $theme }}">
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
</body>
</html>
