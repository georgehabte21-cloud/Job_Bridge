
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body style="margin:0; padding:30px; background:#F3F6FA; font-family:Arial,sans-serif;">

    <div style="max-width:600px; margin:auto; background:white; border-radius:10px; overflow:hidden;">

        <div style="background:#163B72; padding:25px; text-align:center;">
            <h1 style="color:white; margin:0;">CareerBridge</h1>
            <p style="color:#dce8f8;">Connecting Talent with Opportunity</p>
        </div>

        <div style="padding:30px; color:#333;">
            <h2>{{ $title }}</h2>

            <p>Hello {{ $name }},</p>

            <p>{{ $message }}</p>

            @if(!empty($details))
                <p>{{ $details }}</p>
            @endif

            <p style="margin-top:30px;">
                Thank you,<br>
                <strong>CareerBridge Team</strong>
            </p>
        </div>

        <div style="background:#F3F6FA; padding:18px; text-align:center;">
            <small style="color:#777;">
                This is an automatic email from CareerBridge.
                Please do not reply directly to this email.
            </small>
        </div>

    </div>

</body>
</html>
