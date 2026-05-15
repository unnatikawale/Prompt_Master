<!DOCTYPE html>
<html>
<head>
    <title>Password Reset OTP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .otp-box {
            background-color: #f4f4f4;
            padding: 10px 20px;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 3px;
            text-align: center;
            margin: 20px 0;
            border-radius: 5px;
            display: inline-block;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Password Reset Request</h2>
        <p>Hello,</p>
        <p>You have requested to reset your password. Please use the following OTP to proceed:</p>
        
        <div class="otp-box">
            {{ $otp }}
        </div>
        
        <p>This OTP is valid for 30 minutes. If you didn't request this, please ignore this email.</p>
        
        <p>Thank you,<br>
        {{ config('app.name') }}</p>
        
        <div class="footer">
            <p>This is an automated message, please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>
