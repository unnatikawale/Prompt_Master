<!DOCTYPE html>
<html>
<head>
    <title>Application Approved</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .password-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
            font-family: monospace;
            font-size: 18px;
            font-weight: bold;
            color: #dc3545;
        }
        .note {
            font-size: 14px;
            color: #6c757d;
            margin-top: 5px;
        }
        .content {
            padding: 20px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Application Approved!</h1>
    </div>
    <div class="content">
        <p>Hello,</p>
        <p>We are pleased to inform you that your Prompter application has been approved. You can now log in to your account using the following credentials:</p>
        
        <div style="margin: 20px 0;">
            <p><strong>Email:</strong> {{ $email }}</p>
            <p><strong>Password:</strong></p>
            <div class="password-box">
                {{ $password }}
                <div class="note">Please change this password after your first login</div>
            </div>
        </div>

        <p>For security reasons, we recommend that you change your password immediately after logging in for the first time.</p>
        
        <div style="text-align: center;">
            <a href="{{ url('/login') }}" class="button">Log In to Your Account</a>
        </div>
        
        <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
        
        <p>Best regards,<br>The Prompter Team</p>
    </div>
    <div class="footer">
        <p>This is an automated message, please do not reply directly to this email.</p>
    </div>
</body>
</html>
