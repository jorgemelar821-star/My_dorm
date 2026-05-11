<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; background: #f4f6fb; margin: 0; padding: 0; }
  .wrap { max-width: 520px; margin: 40px auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
  .header { background: linear-gradient(135deg, #003580, #006ce4); padding: 32px; text-align: center; }
  .header h1 { color: white; margin: 0; font-size: 24px; }
  .body { padding: 36px 40px; }
  .greeting { font-size: 16px; color: #374151; margin-bottom: 12px; }
  .msg { font-size: 14px; color: #6b7280; margin-bottom: 28px; line-height: 1.6; }
  .otp-box { background: #f0f6ff; border: 2px dashed #006ce4; border-radius: 12px; padding: 24px; text-align: center; margin-bottom: 28px; }
  .otp-label { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
  .otp-code { font-size: 42px; font-weight: 700; color: #003580; letter-spacing: 10px; }
  .expiry { font-size: 13px; color: #9ca3af; text-align: center; margin-bottom: 24px; }
  .warning { background: #fff7ed; border-left: 4px solid #f59e0b; padding: 12px 16px; border-radius: 6px; font-size: 13px; color: #92400e; }
  .footer { background: #f9fafb; padding: 20px 40px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>🏠 DormFinder.com</h1>
  </div>
  <div class="body">
    <p class="greeting">Hi {{ $name }},</p>
    <p class="msg">You requested a password reset for your DormFinder account. Use the code below to verify your identity. Do not share this code with anyone.</p>
    <div class="otp-box">
      <div class="otp-label">Your verification code</div>
      <div class="otp-code">{{ $otp }}</div>
    </div>
    <p class="expiry">⏱ This code expires in <strong>15 minutes</strong></p>
    <div class="warning">If you didn't request this, you can safely ignore this email. Your password won't change.</div>
  </div>
  <div class="footer">© {{ date('Y') }} DormFinder.com · All rights reserved</div>
</div>
</body>
</html>
