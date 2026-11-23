<div class="nfc-auth">
    @include('components.auth-styles')

    <aside class="nfc-auth__brand" aria-label="NFC Connect">
        <a class="nfc-auth__wordmark" href="{{ url('/') }}">
            <span class="nfc-auth__mark" aria-hidden="true">N</span>
            <span class="nfc-auth__wordmark-text">NFC Connect<span>.</span></span>
        </a>

        <div class="nfc-auth__brand-content">
            <span class="nfc-auth__eyebrow">Your digital identity, simplified</span>
            <h2 class="nfc-auth__hero">One identity.<br><em>Every connection.</em></h2>
            <p class="nfc-auth__pitch">Manage your digital profile and NFC cards from one personal workspace.</p>

            <div class="nfc-auth__mini-card" aria-hidden="true">
                <div class="nfc-auth__mini-top">
                    <span>NFC Connect.</span>
                    <span class="nfc-auth__mini-symbol">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <path d="M8 16a5 5 0 0 1 0-8M11 18.5a8.5 8.5 0 0 1 0-13M14 21a12 12 0 0 1 0-18" />
                        </svg>
                    </span>
                </div>
                <div class="nfc-auth__mini-bottom"><strong>Your brand, everywhere.</strong><small>Digital business card • NFC ready</small></div>
            </div>
        </div>
        <div class="nfc-auth__brand-foot"><span>Digital business cards</span><span>NFC management</span><span>One workspace</span></div>
    </aside>

    <main class="nfc-auth__form-side">
        <section class="nfc-auth__panel" aria-labelledby="sign-in-title">
            <div class="nfc-auth__form-eyebrow">Welcome back</div>
            <h1 id="sign-in-title" class="nfc-auth__title">Sign in to your account</h1>
            <p class="nfc-auth__subtitle">Continue managing your digital business cards and NFC connections.</p>


<form class="nfc-auth__form" wire:submit="login" novalidate
    x-data="{
        remaining: 0,
        timer: null,
        startCooldown(seconds) {
            clearInterval(this.timer);

            const endsAt = Date.now() + seconds * 1000;
            this.remaining = seconds;

            this.timer = setInterval(() => {
                this.remaining = Math.max(
                    0,
                    Math.ceil((endsAt - Date.now()) / 1000)
                );

                if (this.remaining === 0) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            }, 250);
        }
    }"
>

                <div class="nfc-auth__field">
                    <label for="signin-email" class="nfc-auth__label">Email address</label>
                    <input id="signin-email" name="email" type="email" class="nfc-auth__input" placeholder="you@example.com"
                           wire:model="email" autocomplete="email" inputmode="email" required
                           aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                           @if($errors->has('email')) aria-describedby="signin-email-error" @endif>

@error('email')
    @php
        preg_match('/Try again in (\d+) seconds/', $message, $retryMatch);
        $retrySeconds = isset($retryMatch[1]) ? (int) $retryMatch[1] : 0;
    @endphp

    @if ($retrySeconds > 0)
        <p id="signin-email-error"
           class="nfc-auth__error"
           role="alert"
           x-init="startCooldown({{ $retrySeconds }})"
           x-text="remaining > 0
               ? 'Too many login attempts. Try again in ' + remaining + ' seconds.'
               : 'You can try signing in again.'"
        >{{ $message }}</p>
    @else
        <p id="signin-email-error"
           class="nfc-auth__error"
           role="alert">{{ $message }}</p>
    @endif
@enderror

                </div>

                <div class="nfc-auth__field" x-data="{ visible: false }">
                    <label for="signin-password" class="nfc-auth__label">Password</label>
                    <div class="nfc-auth__input-wrap">
                        <input id="signin-password" name="password" x-bind:type="visible ? 'text' : 'password'"
                               class="nfc-auth__input nfc-auth__password-input" placeholder="Enter your password"
                               wire:model="password" autocomplete="current-password" required
                               aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                               @if($errors->has('password')) aria-describedby="signin-password-error" @endif>
                        <button type="button" class="nfc-auth__show" x-on:click="visible = !visible"
                                x-bind:aria-label="visible ? 'Hide password' : 'Show password'"
                                x-bind:aria-pressed="visible.toString()" x-text="visible ? 'Hide' : 'Show'">Show</button>
                    </div>
                    @error('password') <p id="signin-password-error" class="nfc-auth__error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="nfc-auth__options">
                    <label class="nfc-auth__remember"><input type="checkbox" wire:model="remember">Remember me</label>
                    <a class="nfc-auth__link" href="{{ route('password.request') }}" style="font-size:12px">Forgot password?</a>
                </div>


<button type="submit"
    class="nfc-auth__button"
    x-bind:disabled="remaining > 0"
    wire:loading.attr="disabled"
    wire:target="login">

                    <span wire:loading.remove wire:target="login">Sign in</span>
                    <span wire:loading wire:target="login">Signing in…</span>
                </button>
            </form>

            <p class="nfc-auth__switch">New to NFC Connect? <a class="nfc-auth__link" href="{{ route('register') }}">Create an account</a></p>
            <p class="nfc-auth__legal">NFC Connect · Digital Business Card Platform</p>
        </section>
    </main>
</div>
