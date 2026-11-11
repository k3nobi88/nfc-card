<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot password · NFC Connect</title>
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
            <span class="nfc-auth__eyebrow">Account recovery</span>
            <h2 class="nfc-auth__hero">Your identity.<br><em>Still yours.</em></h2>
            <p class="nfc-auth__pitch">Get back to your digital profiles and NFC connections with a secure password reset link.</p>
            <div class="nfc-auth__mini-card" aria-hidden="true">
                <div class="nfc-auth__mini-top"><span>NFC Connect.</span><span>↗</span></div>
                <div class="nfc-auth__mini-bottom"><strong>Secure recovery.</strong><small>One account. Every connection.</small></div>
            </div>
        </div>
        <div class="nfc-auth__brand-foot"><span>Secure recovery</span><span>Digital business cards</span><span>NFC management</span></div>
    </aside>

    <main class="nfc-auth__form-side">
        <section class="nfc-auth__panel" aria-labelledby="recovery-title">
            <div class="nfc-auth__form-eyebrow">Forgot password</div>
            <h1 id="recovery-title" class="nfc-auth__title">Reset your password</h1>
            <p class="nfc-auth__subtitle">Enter your email address. If it belongs to an NFC Connect account, we'll send you a reset link.</p>

            @if (session('status'))
                <p role="status" style="padding:14px 16px;border-radius:12px;background:#e8f3ed;color:#075548;font-size:13px;line-height:1.6;margin:0 0 20px;">{{ session('status') }}</p>
            @endif

            <form class="nfc-auth__form" action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="nfc-auth__field">
                    <label for="recovery-email" class="nfc-auth__label">Email address</label>
                    <input class="nfc-auth__input" id="recovery-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" placeholder="you@example.com" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                    @error('email') <p role="alert" class="nfc-auth__error">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="nfc-auth__button">Send reset link</button>
            </form>
            <p class="nfc-auth__switch">Remember your password? <a class="nfc-auth__link" href="{{ route('login') }}">Back to sign in</a></p>
            <p class="nfc-auth__legal">NFC Connect · Secure account recovery</p>
        </section>
    </main>
</div>
</body>
</html>
