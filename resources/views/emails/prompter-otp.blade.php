<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your OTP for Password Reset</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f7f7f7; padding:20px;">
    <table width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:8px; overflow:hidden;">
        <tr>
            <td style="background:#0d6efd; color:#ffffff; padding:16px 24px;">
                <h2 style="margin:0;">PromptMaster</h2>
            </td>
        </tr>
        <tr>
            <td style="padding:24px; color:#333333;">
                <p style="margin-top:0;">Hello,</p>
                <p>Your One-Time Password (OTP) for resetting your password is:</p>
                <p style="font-size:28px; font-weight:bold; letter-spacing:2px; margin:16px 0;">{{ $otp }}</p>
                <p>This OTP will expire in 10 minutes. If you did not request this, you can safely ignore this email.</p>
                <p style="margin-bottom:0;">Thanks,<br/>The PromptMaster Team</p>
            </td>
        </tr>
        <tr>
            <td style="padding:16px 24px; color:#999999; font-size:12px; text-align:center;">
                <p style="margin:0;">This is an automated message, please do not reply.</p>
            </td>
        </tr>
    </table>
</body>
</html>
