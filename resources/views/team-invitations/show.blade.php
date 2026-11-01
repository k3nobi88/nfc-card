<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">

    <title>Team Invitation | NFC Connect</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f4f6fc;
            color: #172033;
            font-family: Arial, sans-serif;
        }

        .card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            padding: 36px;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.06);
        }

        .logo {
            text-align: center;
            font-size: 23px;
            font-weight: 800;
            color: #0056ff;
            margin-bottom: 28px;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 27px;
            text-align: center;
        }

        .description {
            text-align: center;
            color: #667085;
            line-height: 1.6;
            margin-bottom: 26px;
        }

        .details {
            padding: 20px;
            border-radius: 12px;
            background: #f4f6fc;
            margin-bottom: 24px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 10px 0;
            font-size: 14px;
        }

        .detail-row span {
            color: #667085;
        }

        .detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .button {
            display: block;
            width: 100%;
            padding: 15px;
            background: #0056ff;
            color: white;
            border: 0;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .button:hover {
            background: #0044cc;
        }

        .button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .notice {
            margin-bottom: 18px;
            padding: 12px;
            border-radius: 10px;
            background: #fff4e5;
            color: #92400e;
            font-size: 14px;
            line-height: 1.5;
        }

        .footer {
            text-align: center;
            margin-top: 22px;
            color: #98a2b3;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <main class="card">

        <div class="logo">
            NFC Connect
        </div>

        <h1>You're Invited!</h1>

        <p class="description">
            You've been invited to join
            <strong>{{ $invitation->account->name }}</strong>
            on NFC Connect.
        </p>

        <div class="details">
            <div class="detail-row">
                <span>Company</span>
                <strong>{{ $invitation->account->name }}</strong>
            </div>

            <div class="detail-row">
                <span>Your Role</span>
                <strong>{{ ucfirst($invitation->role) }}</strong>
            </div>

            <div class="detail-row">
                <span>Invited Email</span>
                <strong>{{ $invitation->email }}</strong>
            </div>

            <div class="detail-row">
                <span>Expires</span>
                <strong>
                    {{ $invitation->expires_at->format('d M Y, h:i A') }}
                </strong>
            </div>
        </div>

        @if (auth()->user()->email_verified_at === null)
            <div class="notice">
                Please verify your email address before
                accepting this invitation.
            </div>
        @endif

        @if ($errors->any())
            <div class="notice">
                {{ $errors->first() }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('team-invitations.accept', ['token' => $token]) }}"
        >
            @csrf

            <button
                type="submit"
                class="button"
                @disabled(auth()->user()->email_verified_at === null)
            >
                Accept Invitation
            </button>
        </form>

        <div class="footer">
            NFC Connect — Digital Business Card Platform
        </div>

    </main>
</body>
</html>
