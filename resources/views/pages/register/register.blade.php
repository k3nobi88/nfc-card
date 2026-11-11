<div class="nfc-auth">
    @include('components.auth-styles')

    <aside class="nfc-auth__brand" aria-label="NFC Connect">
        <a class="nfc-auth__wordmark" href="{{ url('/') }}">
            <span class="nfc-auth__mark" aria-hidden="true">N</span>
            <span class="nfc-auth__wordmark-text">NFC Connect<span>.</span></span>
        </a>

        <div class="nfc-auth__brand-content">
            <span class="nfc-auth__eyebrow">Get started with NFC Connect</span>
            <h2 class="nfc-auth__hero">Your next<br><em>connection starts here.</em></h2>
            <p class="nfc-auth__pitch">Create a personal workspace for your digital business card and NFC connections.</p>
            <div class="nfc-auth__mini-card" aria-hidden="true">
                <div class="nfc-auth__mini-top">
                    <span>NFC Connect.</span>
                    <span class="nfc-auth__mini-symbol">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <path d="M8 16a5 5 0 0 1 0-8M11 18.5a8.5 8.5 0 0 1 0-13M14 21a12 12 0 0 1 0-18" />
                        </svg>
                    </span>
                </div>
                <div class="nfc-auth__mini-bottom"><strong>Make every hello count.</strong><small>Start with your own workspace</small></div>
            </div>
        </div>
        <div class="nfc-auth__brand-foot"><span>One account</span><span>Your own workspace</span><span>Digital business cards</span></div>
    </aside>

    <main class="nfc-auth__form-side">
        <section class="nfc-auth__panel" aria-labelledby="register-title">
            <div class="nfc-auth__form-eyebrow">Let's get started</div>
            <h1 id="register-title" class="nfc-auth__title">Create your account</h1>
            <p class="nfc-auth__subtitle">Your personal workspace will be created automatically.</p>

            <form class="nfc-auth__form" wire:submit="register" novalidate>
                <div class="nfc-auth__field">
                    <label for="register-name" class="nfc-auth__label">Full name</label>
                    <input id="register-name" name="name" type="text" class="nfc-auth__input"
                           placeholder="Your full name" wire:model="name" autocomplete="name" required maxlength="120"
                           aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                           @if($errors->has('name')) aria-describedby="register-name-error" @endif>
                    @error('name') <p id="register-name-error" class="nfc-auth__error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="nfc-auth__field">
                    <label for="register-email" class="nfc-auth__label">Email address</label>
                    <input id="register-email" name="email" type="email" class="nfc-auth__input"
                           placeholder="you@example.com" wire:model="email" autocomplete="email" inputmode="email" required
                           aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                           @if($errors->has('email')) aria-describedby="register-email-error" @endif>
                    @error('email') <p id="register-email-error" class="nfc-auth__error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="nfc-auth__field" x-data="{ visible: false }">
                    <label for="register-password" class="nfc-auth__label">Password</label>
                    <div class="nfc-auth__input-wrap">
                        <input id="register-password" name="password" x-bind:type="visible ? 'text' : 'password'"
                               class="nfc-auth__input nfc-auth__password-input" placeholder="Create a password"
                               wire:model="password" autocomplete="new-password" required minlength="8"
                               aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                               aria-describedby="register-password-hint @if($errors->has('password')) register-password-error @endif">
                        <button type="button" class="nfc-auth__show" x-on:click="visible = !visible"
                                x-bind:aria-label="visible ? 'Hide password' : 'Show password'"
                                x-bind:aria-pressed="visible.toString()" x-text="visible ? 'Hide' : 'Show'">Show</button>
                    </div>
                    <p id="register-password-hint" class="nfc-auth__hint">At least 8 characters, with upper- and lowercase letters and a number.</p>
                    @error('password') <p id="register-password-error" class="nfc-auth__error" role="alert">{{ $message }}</p> @enderror
                </div>

                <div class="nfc-auth__field" x-data="{ visible: false }">
                    <label for="register-password-confirmation" class="nfc-auth__label">Confirm password</label>
                    <div class="nfc-auth__input-wrap">
                        <input id="register-password-confirmation" name="password_confirmation" x-bind:type="visible ? 'text' : 'password'"
                               class="nfc-auth__input nfc-auth__password-input" placeholder="Re-enter your password"
                               wire:model="password_confirmation" autocomplete="new-password" required
                               aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                               @if($errors->has('password_confirmation')) aria-describedby="register-confirm-error" @endif>
                        <button type="button" class="nfc-auth__show" x-on:click="visible = !visible"
                                x-bind:aria-label="visible ? 'Hide confirmation password' : 'Show confirmation password'"
                                x-bind:aria-pressed="visible.toString()" x-text="visible ? 'Hide' : 'Show'">Show</button>
                    </div>
                    @error('password_confirmation') <p id="register-confirm-error" class="nfc-auth__error" role="alert">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="nfc-auth__button" wire:loading.attr="disabled" wire:target="register">
                    <span wire:loading.remove wire:target="register">Create account</span>
                    <span wire:loading wire:target="register">Creating your workspace…</span>
                </button>
            </form>

            <p class="nfc-auth__switch">Already have an account? <a class="nfc-auth__link" href="{{ route('login') }}">Sign in</a></p>
            <p class="nfc-auth__legal">Create a personal workspace to manage your own digital identity.</p>
        </section>
    </main>
</div>
