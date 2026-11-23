<div class="nfc-auth">
    @include('components.auth-styles')

<style>
/* NFC Connect — Obsidian Lime Email Verification */

/* Email information box */
.nfc-auth .nfc-verify-email {
    background: #E8EEFF;
    border: 1px solid #D9E3FF;
    padding: 18px;
    border-radius: 14px;
    margin-bottom: 24px;
    overflow-wrap: anywhere;
}

.nfc-auth .nfc-verify-email-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #2957D4;
    margin-bottom: 7px;
}

.nfc-auth .nfc-verify-email-address {
    display: block;
    color: #171B25;
    font-size: 14px;
    font-weight: 650;
}

/* Email successfully sent */
.nfc-auth .nfc-verify-success {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    background: #E3F8E9;
    border: 1px solid #BDE8CD;
    color: #166C4E;
    padding: 14px 16px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 13px;
    line-height: 1.6;
}

/* Sign out action */
.nfc-auth .nfc-verify-logout {
    margin-top: 20px;
    text-align: center;
}

.nfc-auth .nfc-verify-logout button {
    border: 0;
    background: transparent;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    color: #2957D4;
}

.nfc-auth .nfc-verify-logout button:hover {
    text-decoration: underline;
}

.nfc-auth .nfc-verify-logout button:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 4px;
    border-radius: 4px;
}
</style>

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


<div class="nfc-verify-email">
    <span class="nfc-verify-email-label">
        Verification email sent to
    </span>

    <strong class="nfc-verify-email-address">
        {{ auth()->user()->email }}
    </strong>
</div>



@if (session('status') === 'verification-link-sent')
    <div role="status" class="nfc-verify-success">
        <span aria-hidden="true">✓</span>
        <span>
            Verification link sent successfully!
            Please check your email.
        </span>
    </div>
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
    class="nfc-verify-logout"
>
    @csrf

    <button type="submit">
        Sign out / Use another account
    </button>
</form>


            <p class="nfc-auth__legal">
                NFC Connect · Secure Digital Identity
            </p>

        </section>
    </main>
</div>
