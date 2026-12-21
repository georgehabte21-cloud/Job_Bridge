
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your CareerBridge Password</title>
</head>

<body style="margin:0; padding:30px 15px; background:#F3F6FA; font-family:Arial,Helvetica,sans-serif;">

    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden;">

        <!-- Header -->
        <div style="background:#163B72; padding:30px 20px; text-align:center;">
            <h1 style="margin:0; color:#ffffff; font-size:28px;">
                CareerBridge
            </h1>

            <p style="color:#DCE8F8; margin:10px 0 0;">
                Connecting Talent with Opportunity
            </p>
        </div>

        <!-- Content -->
        <div style="padding:35px 30px; color:#333333;">

            <h2 style="color:#163B72; margin-top:0;">
                Reset Your Password
            </h2>

            <p>Hello {{ $user->name }},</p>

            <p>
                We received a request to reset the password
                for your CareerBridge account.
            </p>

            <p>
                Click the button below to create a new password.
            </p>

            <!-- Reset Button -->
            <div style="text-align:center; margin:35px 0;">
                <a href="{{ $resetUrl }}"
                   style="display:inline-block;
                          background:#0F9F8F;
                          color:#ffffff;
                          text-decoration:none;
                          padding:15px 30px;
                          border-radius:7px;
                          font-weight:bold;">
                    Reset My Password
                </a>
            </div>

            <p>
                This password reset link will expire in
                <strong>{{ $expireMinutes }} minutes</strong>.
            </p>

            <p>
                If you did not request a password reset,
                you can safely ignore this email.
                Your password will remain unchanged.
            </p>

            <hr style="border:none; border-top:1px solid #eeeeee; margin:30px 0;">

            <p style="font-size:13px; color:#777777;">
                If the button does not work, copy and paste this link
                into your browser:
            </p>

            <p style="font-size:12px; word-break:break-all;">
                <a href="{{ $resetUrl }}" style="color:#163B72;">
                    {{ $resetUrl }}
                </a>
            </p>

            <p style="margin-top:30px;">
                Best regards,<br>
                <strong>CareerBridge Team</strong>
            </p>

        </div>

        <!-- Footer -->
        <div style="background:#F3F6FA; padding:20px; text-align:center;">
            <p style="font-size:12px; color:#777777; margin:0;">
                This is an automatic email from CareerBridge.
            </p>

            <p style="font-size:12px; color:#999999;">
                © {{ date('Y') }} CareerBridge. All rights reserved.
            </p>
        </div>

    </div>

</body>
</html>
