<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activate Your NFC Card</title>
</head>

<body style="margin:0;padding:32px 16px;background:#f4f7fc;font-family:Arial,sans-serif;color:#172033;">

    <div style="max-width:520px;margin:auto;background:#ffffff;border-radius:16px;padding:36px;">

        <p style="color:#2563eb;font-size:14px;font-weight:bold;letter-spacing:1px;">
            NFC CONNECT
        </p>

        <h1 style="font-size:25px;margin-top:28px;">
            Your NFC Card Is Ready!
        </h1>

        <p style="font-size:14px;line-height:1.8;color:#64748b;">
            Your NFC Connect card has been prepared and is ready
            to be linked to your digital profile.
        </p>

        <p style="font-size:14px;">
            <strong>Card:</strong> {{ $cardLabel }}
        </p>

        <p style="font-size:14px;line-height:1.8;color:#64748b;">
            Click the button below to sign in, claim your card
            and complete the activation process.
        </p>

        <div style="margin:32px 0;">
            <a href="{{ $activationUrl }}"
               style="display:inline-block;background:#2563eb;color:white;padding:15px 28px;border-radius:10px;text-decoration:none;font-size:14px;font-weight:bold;">
                Claim My NFC Card
            </a>
        </div>

        <p style="font-size:13px;color:#64748b;">
            This activation link expires in 14 days.
            It can only be used by the intended email account.
        </p>

        <p style="font-size:13px;color:#64748b;">
            If you did not request this card, you can ignore this email.
        </p>

        <hr style="border:0;border-top:1px solid #e5eaf2;margin:28px 0;">

        <p style="font-size:12px;color:#94a3b8;">
            NFC Connect — Digital Business Card Platform
        </p>

    </div>

</body>
</html>
