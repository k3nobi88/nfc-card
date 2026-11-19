<div class="nfc-auth">
    @include('components.auth-styles')

    <aside class="nfc-auth__brand">
        <a class="nfc-auth__wordmark" href="{{ url('/') }}">
            <span class="nfc-auth__mark">N</span>
            <span class="nfc-auth__wordmark-text">
                NFC Connect<span>.</span>
            </span>
        </a>

        <div class="nfc-auth__brand-content">
            <span class="nfc-auth__eyebrow">
                One final step
            </span>

            <h2 class="nfc-auth__hero">
                Your identity.<br>
                <em>Verified.</em>
            </h2>

            <p class="nfc-auth__pitch">
                Secure your digital identity and get ready
                to make every connection count.
            </p>

            <div class="nfc-auth__mini-card">
                <div class="nfc-auth__mini-top">
                    <span>NFC Connect.</span>
                    <span>✓</span>
                </div>

                <div class="nfc-auth__mini-bottom">
                    <strong>Connect with confidence.</strong>
                    <small>Verify your email to get started.</small>
                </div>
            </div>
        </div>

        <div class="nfc-auth__brand-foot">
            <span>Secure account</span>
            <span>Verified identity</span>
            <span>Seamless connections</span>
        </div>
    </aside>

    <main class="nfc-auth__form-side">
        <section class="nfc-auth__panel">

            <div class="nfc-auth__form-eyebrow">
                Account verification
            </div>

            <h1 class="nfc-auth__title">
                Verify your email
            </h1>

            <p class="nfc-auth__subtitle">
                We've sent a verification link to your email
                address. Open the link to confirm your account.
            </p>

            <div style="
                background:#e8f3ed;
                border:1px solid #cfe4d6;
                padding:16px;
                border-radius:12px;
                margin-bottom:24px;
                overflow-wrap:anywhere;
                color:#075548;
                font-weight:650;
            ">
                {{ auth()->user()->email }}
            </div>

            @if (session('status') === 'verification-link-sent')
                <p role="status" style="
                    color:#075548;
                    background:#e8f3ed;
                    padding:13px;
                    border-radius:10px;
                    margin-bottom:20px;
                ">
                    Verification link sent successfully!
                    Please check your email.
                </p>
            @endif

            <form method="POST"
                  action="{{ route('verification.send') }}">
                @csrf

                <button type="submit"
                        class="nfc-auth__button">
                    Resend verification email
                </button>
            </form>

            <p class="nfc-auth__switch">
                Already verified?
                <a href="{{ route('dashboard') }}"
                   class="nfc-auth__link">
                    Go to dashboard
                </a>
            </p>

<form
    method="POST"
    action="{{ route('logout') }}"
    style="margin-top:20px;text-align:center;"
>
    @csrf

    <button
        type="submit"
        class="nfc-auth__link"
        style="border:0;background:none;cursor:pointer;font:inherit;"
    >
        Sign out / Use another account
    </button>
</form>

            <p class="nfc-auth__legal">
                NFC Connect · Secure Digital Identity
            </p>

        </section>
    </main>
</div>
