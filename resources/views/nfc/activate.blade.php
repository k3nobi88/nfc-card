<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">

    <title>Activate NFC Card | NFC Connect</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f4f7fc;
            color: #172033;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .activation-card {
            width: 100%;
            max-width: 440px;
            padding: 38px 30px;
            background: white;
            border: 1px solid #e6eaf0;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .04);
            text-align: center;
        }

        .brand {
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }

        .card-icon {
            font-size: 48px;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 25px;
            letter-spacing: -.6px;
            margin: 0 0 12px;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 26px;
        }

        .steps {
            padding: 20px;
            border-radius: 12px;
            background: #f8fafc;
            text-align: left;
            margin-bottom: 24px;
        }

        .steps p {
            font-size: 13px;
            color: #475569;
            margin: 10px 0;
        }

        .button {
            display: block;
            padding: 14px;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .footnote {
            margin-top: 18px;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.6;
        }

/* NFC Connect — Obsidian Lime Activation */

body {
    min-height: 100dvh;
    background:
        radial-gradient(circle at 10% 10%, #344C88, transparent 45%),
        linear-gradient(145deg, #252D3B, #171B25);
    color: #171B25;
    font-family: Inter, 'Instrument Sans',
        ui-sans-serif, system-ui, sans-serif;
}

.activation-card {
    max-width: 460px;
    padding: 36px 30px;
    background: #FFFFFF;
    border: 1px solid #E2E7EF;
    border-radius: 24px;
    box-shadow: 0 24px 70px rgba(0,0,0,.16);
}

.brand {
    color: #2957D4;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.card-icon {
    display: grid;
    place-items: center;
    width: 76px;
    height: 76px;
    margin: 0 auto 22px;
    background: #F0F6DB;
    border-radius: 22px;
    font-size: 36px;
}

.activation-card h1 {
    color: #171B25;
    font-size: clamp(24px, 5vw, 30px);
    font-weight: 800;
    letter-spacing: -1px;
}

.description {
    color: #647084;
}

.steps {
    background: #F4F6FA;
    border: 1px solid #E2E7EF;
    border-radius: 16px;
}

.steps p {
    color: #536074;
    line-height: 1.7;
}

.button {
    background: #D8FA53;
    color: #171B25;
    border-radius: 12px;
    font-weight: 800;
    transition: background .2s ease;
}

.button:hover {
    background: #C6ED35;
}

.button:focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 4px;
}

.footnote {
    color: #647084;
}

@media (max-width: 480px) {
    body {
        padding: 16px;
    }

    .activation-card {
        padding: 32px 22px;
        border-radius: 20px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .button {
        transition: none;
    }
}

    </style>
</head>
<body>
    <main class="activation-card">
        <div class="brand">NFC CONNECT</div>

        <div class="card-icon">📱</div>

        <h1>Activate Your NFC Card</h1>

        <p class="description">
            Your NFC Connect card is ready to be set up.
            Follow these steps to get started.
        </p>

        <div class="steps">
            <p>1. Sign in to your NFC Connect account.</p>
            <p>2. Enter your card activation code.</p>
            <p>3. Link your digital profile and activate.</p>
        </div>


@auth
    <a
        href="{{ session('active_account_id')
            ? route('dashboard.nfc-cards')
            : route('dashboard.select-workspace') }}"
        class="button"
    >
        Claim & Activate My Card
    </a>
@else
    <a href="{{ route('login') }}" class="button">
        Sign in to Continue
    </a>
@endauth


        <p class="footnote">
            Keep the activation code included with
            your card. You'll need it to claim ownership.
        </p>
    </main>
</body>
</html>
