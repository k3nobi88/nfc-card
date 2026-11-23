<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">

    <title>Claim NFC Card | NFC Connect</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f4f7fc;
            font-family: Arial, sans-serif;
            color: #172033;
        }

        .card {
            width: 100%;
            max-width: 460px;
            padding: 36px;
            background: white;
            border: 1px solid #e5eaf2;
            border-radius: 20px;
            box-shadow: 0 12px 40px #1720330d;
        }

        .brand {
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        h1 { margin: 24px 0 12px; font-size: 26px; }

        p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .detail {
            background: #f8fafc;
            border-radius: 12px;
            padding: 18px;
            margin: 22px 0;
        }

        .detail strong {
            display: block;
            margin-top: 6px;
            font-size: 15px;
        }

        .button {
            display: block;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 16px;
            background: #fff1f2;
            color: #b91c1c;
            font-size: 13px;
        }

/* =========================================
   NFC CONNECT — OBSIDIAN LIME
   NFC CLAIM PAGE
   ========================================= */

body {
    min-height: 100dvh;
    background:
        radial-gradient(
            circle at 10% 10%,
            #344C88,
            transparent 45%
        ),
        linear-gradient(145deg, #252D3B, #171B25);
    color: #171B25;
    font-family: Inter, 'Instrument Sans',
        ui-sans-serif, system-ui, sans-serif;
}

/* Main claim card */
.card {
    max-width: 480px;
    padding: 36px;
    background: #FFFFFF;
    border: 1px solid #E2E7EF;
    border-radius: 24px;
    box-shadow: 0 24px 70px rgba(0,0,0,.16);
}

/* NFC Connect branding */
.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #171B25;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: -.3px;
}

.brand::before {
    content: "N";
    display: grid;
    place-items: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    background: #D8FA53;
    color: #171B25;
    border-radius: 13px;
    font-size: 22px;
    font-weight: 900;
}

/* Typography */
.card h1 {
    margin: 30px 0 12px;
    color: #171B25;
    font-size: clamp(25px, 5vw, 31px);
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -1px;
}

.card p {
    color: #647084;
    font-size: 14px;
    line-height: 1.75;
}

.card p strong {
    color: #171B25;
}

/* Card information */
.detail {
    background: #F4F6FA;
    border: 1px solid #E2E7EF;
    border-radius: 16px;
    padding: 20px;
    margin: 24px 0;
}

.detail small {
    display: block;
    color: #2957D4;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.detail strong {
    margin-top: 9px;
    color: #171B25;
    font-size: 16px;
    overflow-wrap: anywhere;
}

/* Primary action */
.button {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 52px;
    background: #D8FA53;
    color: #171B25;
    border: none;
    border-radius: 12px;
    font-family: inherit;
    font-size: 14px;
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

/* Error feedback */
.error {
    padding: 14px 16px;
    background: #FFF0F2;
    border: 1px solid #F5CAD1;
    color: #B4233D;
    border-radius: 12px;
    font-size: 13px;
    line-height: 1.6;
}

/* Mobile */
@media (max-width: 480px) {
    body {
        padding: 16px;
    }

    .card {
        padding: 28px 22px;
        border-radius: 20px;
    }

    .card h1 {
        margin-top: 26px;
    }

    .detail {
        padding: 16px;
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
    <main class="card">
        <div class="brand">NFC CONNECT</div>

        <h1>Claim Your NFC Card</h1>

        <p>
            Your NFC card is ready to be claimed.
            Please confirm the details below.
        </p>

        <div class="detail">
            <small>NFC Card</small>
            <strong>{{ $card->label ?: 'NFC Card #'.$card->id }}</strong>
        </div>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        @if ($activeAccount)
            <p>
                Claiming under workspace:
                <strong>{{ $activeAccount->name }}</strong>
            </p>

            <form
                method="POST"
                action="{{ route('nfc.invitation.claim', ['token' => $token]) }}"
            >
                @csrf

                <button type="submit" class="button">
                    Confirm & Claim NFC Card
                </button>
            </form>
        @else
            <p>
                Please select an active workspace
                before claiming your card.
            </p>

            <a
                href="{{ route('dashboard.select-workspace') }}"
                class="button"
            >
                Select Workspace
            </a>
        @endif

        <p style="text-align:center; margin-top:20px;">
            Once claimed, you can link your digital
            profile and activate the card.
        </p>
    </main>
</body>
</html>
