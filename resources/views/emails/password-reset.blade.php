<!DOCTYPE html>
<html>
<head>
    <title>Reset Your Password</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
        <h2>Password Reset Request</h2>
        
        <p>Hello,</p>
        
        <p>You requested to reset your password. Click the button below to set a new password:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $resetLink }}" 
               style="background-color: #4CAF50; color: white; padding: 12px 24px; 
                      text-decoration: none; border-radius: 5px; display: inline-block;">
               Reset Password
            </a>
        </div>
        
        <p>Or copy this link:</p>
        <p>{{ $resetLink }}</p>
        
        <p>This link will expire in 1 hour.</p>
        
        <p>If you didn't request this, please ignore this email.</p>
        
        <hr>
        <p style="color: #666; font-size: 12px;">
            This is an automated message from {{ config('app.name') }}
        </p>
    </div>
</body>
</html>