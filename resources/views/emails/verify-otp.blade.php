<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Email Verification</title>
    <style>
        body { font-family: sans-serif; background: #0f1115; color: #f1f5f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #1a1d24; padding: 30px; border-radius: 8px; }
        h1 { color: #3b82f6; }
        .otp-box { background: #000; padding: 15px; font-size: 24px; font-weight: bold; letter-spacing: 5px; text-align: center; border-radius: 5px; margin: 20px 0; color: #fff; }
        .footer { font-size: 12px; color: #64748b; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Verify Your Email Address</h1>
        <p>Thank you for signing up for the Knowledge Platform! Please use the following One-Time Password (OTP) to complete your registration:</p>
        
        <div class="otp-box">
            {{ $otp }}
        </div>
        
        <p>This code will expire in 5 minutes.</p>
        <p>If you did not request this code, please ignore this email.</p>
        
        <div class="footer">
            &copy; {{ date('Y') }} Knowledge Platform. All rights reserved.
        </div>
    </div>
</body>
</html>
