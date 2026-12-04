<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SmartGate Security Verification Code</title>
</head>
<body style="font-family: 'Segoe UI', Arial, sans-serif; background-color: #f8fafc; padding: 40px 20px; color: #1e293b; margin: 0;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        <div style="background-color: #0f172a; padding: 24px; text-align: center; color: #ffffff;">
            <h1 style="margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.5px;">🛡️ SmartGate Security</h1>
            <p style="margin: 4px 0 0; font-size: 13px; color: #94a3b8;">Vehicle Access Control System</p>
        </div>
        <div style="padding: 32px 28px;">
            <h2 style="font-size: 18px; margin-top: 0; color: #0f172a;">Password Recovery Code</h2>
            <p style="font-size: 14px; line-height: 1.6; color: #475569;">
                A request was received to reset your SmartGate administrative password. Use the 6-digit verification code below to authorize the password change:
            </p>
            <div style="background-color: #f1f5f9; border: 2px dashed #cbd5e1; border-radius: 8px; text-align: center; padding: 18px; margin: 24px 0;">
                <span style="font-size: 32px; font-weight: 800; letter-spacing: 8px; color: #2563eb; font-family: monospace;">{{ $code }}</span>
            </div>
            <p style="font-size: 13px; color: #64748b; line-height: 1.5;">
                ⏱️ This verification code is valid for <strong>15 minutes</strong>. If you did not request a password reset, please ignore this email or notify your system administrator immediately.
            </p>
        </div>
        <div style="background-color: #f8fafc; border-top: 1px solid #f1f5f9; padding: 16px; text-align: center; font-size: 12px; color: #94a3b8;">
            SmartGate AI Vehicle Access Control System • Automated Security Dispatch
        </div>
    </div>
</body>
</html>
