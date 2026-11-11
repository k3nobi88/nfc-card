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
