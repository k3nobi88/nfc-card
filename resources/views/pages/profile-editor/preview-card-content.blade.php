@if($profileLayout === 'editorial')
    @include('pages.profile-editor.preview-editorial')

@elseif(in_array($profileLayout, ['immersive_hero', 'bento'], true))
    @include('cards.partials.digital-profile', ['coverUrl' => $coverUrl ?? null, 'preview' => true])

@else

<div class="npe-phone-status"><span>9:41</span><span class="npe-phone-signal" aria-hidden="true"><svg viewBox="0 0 32 12"><path d="M1 10h3V8H1zm5 0h3V6H6zm5 0h3V4h-3zm5 0h3V2h-3zM25 2h5v8h-9V2h4Z" fill="currentColor"/></svg></span></div>
                    <div class="npe-phone-header"><div class="npe-phone-avatar">@if($avatar)<img src="{{ $avatar }}" alt="">@else<span>{{ mb_strtoupper(mb_substr(trim($displayName ?: 'N'),0,1)) }}</span>@endif</div><h2>{{ $displayName ?: 'Your Name' }}</h2><strong>{{ $jobTitle ?: 'Your job title' }}</strong><p>{{ $company }}</p>@if($location)<p class="npe-loc">⌖ {{ $location }}</p>@endif<p class="npe-preview-bio">{{ $bio ?: 'Your bio will appear here. Introduce yourself and make a great first impression.' }}</p><div class="npe-social-icons">@foreach($profile->socialLinks->where('is_active',true)->take(6) as $link)@php $linkPlatform = in_array($link->platform, ['instagram','linkedin','facebook','tiktok','github','whatsapp','youtube','x'], true) ? $link->platform : 'other'; @endphp<span class="npe-brand npe-brand-{{ $linkPlatform }}" title="{{ $link->label ?: ucfirst($link->platform) }}"><img src="{{ asset('images/social/'.$linkPlatform.'.svg') }}" alt="{{ ucfirst($linkPlatform) }} logo" loading="lazy"></span>@endforeach @if($contactEmail)<span class="npe-brand npe-brand-email" title="Email"><img src="{{ asset('images/social/email.svg') }}" alt="Email" loading="lazy"></span>@endif</div><div class="npe-contact-btn"><img class="npe-inline-icon" src="{{ asset('images/social/contact.svg') }}" alt=""> Save Contact (vCard)</div><div class="npe-view-btn"><img class="npe-inline-icon npe-light-icon" src="{{ asset('images/social/other.svg') }}" alt=""> View My Links</div></div>
                    @if($contactEmail || $phone || $website)
                    <section class="npe-preview-contacts" aria-label="Contact details">
                        <h3>Get In Touch</h3>
                        <div class="npe-preview-contact-grid">
                            @if($contactEmail)<span><img src="{{ asset('images/social/email.svg') }}" alt="">Email</span>@endif
                            @if($phone)<span><img src="{{ asset('images/social/phone.svg') }}" alt="">Call</span>@endif
                            @if($website)<span><img src="{{ asset('images/social/other.svg') }}" alt="">Website</span>@endif
                        </div>
                    </section>
                    @endif
                    <div class="npe-phone-links"><h3>Links</h3>@forelse($profile->customLinks->where('is_active',true)->take(4) as $link)<div class="npe-preview-link"><span>↗</span><div><strong>{{ $link->title }}</strong><small>{{ $link->description ?: parse_url($link->url, PHP_URL_HOST) }}</small></div><span>↗</span></div>@empty<div class="npe-preview-placeholder">Your custom links will appear here.</div>@endforelse</div>
@endif