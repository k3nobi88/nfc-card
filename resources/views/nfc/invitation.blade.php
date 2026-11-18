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
