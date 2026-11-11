<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose a new password · NFC Connect</title>
</head>
<body style="margin:0">
<div class="nfc-auth">
    @include('components.auth-styles')

    <aside class="nfc-auth__brand" aria-label="NFC Connect">
        <a class="nfc-auth__wordmark" href="{{ url('/') }}">
            <span class="nfc-auth__mark" aria-hidden="true">N</span>
            <span class="nfc-auth__wordmark-text">NFC Connect<span>.</span></span>
        </a>
        <div class="nfc-auth__brand-content">
            <span class="nfc-auth__eyebrow">Secure your account</span>
            <h2 class="nfc-auth__hero">A fresh start.<br><em>Same connections.</em></h2>
            <p class="nfc-auth__pitch">Choose a strong password to protect your digital identity and your NFC Connect workspace.</p>
            <div class="nfc-auth__mini-card" aria-hidden="true">
                <div class="nfc-auth__mini-top"><span>NFC Connect.</span><span>✓</span></div>
                <div class="nfc-auth__mini-bottom"><strong>Protected by design.</strong><small>Secure digital identity.</small></div>
            </div>
        </div>
        <div class="nfc-auth__brand-foot"><span>Secure account</span><span>Digital identity</span><span>NFC ready</span></div>
    </aside>

    <main class="nfc-auth__form-side">
        <section class="nfc-auth__panel" aria-labelledby="reset-title">
            <div class="nfc-auth__form-eyebrow">Account recovery</div>
            <h1 id="reset-title" class="nfc-auth__title">Choose a new password</h1>
            <p class="nfc-auth__subtitle">Use at least 12 characters, including uppercase, lowercase, a number and a symbol.</p>

            <form class="nfc-auth__form" action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="nfc-auth__field">
                    <label class="nfc-auth__label" for="reset-email">Email address</label>
                    <input class="nfc-auth__input" id="reset-email" type="email" name="email" autocomplete="email" value="{{ old('email', $email) }}" required aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                    @error('email') <p role="alert" class="nfc-auth__error">{{ $message }}</p> @enderror
                </div>
                <div class="nfc-auth__field">
                    <label class="nfc-auth__label" for="reset-password">New password</label>
                    <input class="nfc-auth__input" id="reset-password" type="password" name="password" autocomplete="new-password" minlength="12" required aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                    @error('password') <p role="alert" class="nfc-auth__error">{{ $message }}</p> @enderror
                </div>
                <div class="nfc-auth__field">
                    <label class="nfc-auth__label" for="reset-confirm">Confirm new password</label>
                    <input class="nfc-auth__input" id="reset-confirm" type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required>
                </div>
                <button type="submit" class="nfc-auth__button">Update password</button>
            </form>
            <p class="nfc-auth__switch">Return to <a class="nfc-auth__link" href="{{ route('login') }}">Sign in</a></p>
            <p class="nfc-auth__legal">NFC Connect · Secure account recovery</p>
        </section>
    </main>
</div>
</body>
</html>
