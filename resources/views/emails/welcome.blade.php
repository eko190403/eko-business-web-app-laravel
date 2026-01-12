<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%);
            color: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .welcome-box {
            background: white;
            padding: 25px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #3B82F6;
        }
        .feature-list {
            list-style: none;
            padding: 0;
        }
        .feature-list li {
            padding: 10px 0;
            padding-left: 30px;
            position: relative;
        }
        .feature-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #10b981;
            font-weight: bold;
            font-size: 18px;
        }
        .button {
            display: inline-block;
            padding: 15px 40px;
            background: #3B82F6;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Welcome to {{ config('app.name') }}!</h1>
        <p style="margin: 10px 0 0 0; font-size: 18px;">We're excited to have you onboard</p>
    </div>
    
    <div class="content">
        <p>Hello <strong>{{ $user->name }}</strong>,</p>
        
        <p>Thank you for registering with us! Your account has been successfully created.</p>
        
        <div class="welcome-box">
            <h3 style="margin-top: 0; color: #3B82F6;">What you can do now:</h3>
            
            <ul class="feature-list">
                <li><strong>Book Appointments</strong> - Schedule meetings with our staff easily</li>
                <li><strong>Live Chat</strong> - Get instant support through our chat system</li>
                <li><strong>Questionnaires</strong> - Fill surveys and provide valuable feedback</li>
                <li><strong>Track Progress</strong> - Monitor all your appointments in one place</li>
            </ul>
        </div>
        
        <p>Your account details:</p>
        <div style="background: white; padding: 15px; border-radius: 5px; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>Email:</strong> {{ $user->email }}</p>
            <p style="margin: 5px 0;"><strong>Role:</strong> <span style="display: inline-block; padding: 3px 10px; background: #3B82F6; color: white; border-radius: 12px; font-size: 12px;">{{ ucfirst($user->role) }}</span></p>
        </div>
        
        <div style="text-align: center;">
            <a href="{{ config('app.url') }}/dashboard" class="button">Go to Dashboard</a>
        </div>
        
        <p>If you have any questions or need assistance, feel free to reach out to our support team.</p>
        
        <p>Best regards,<br>
        <strong>{{ config('app.name') }} Team</strong></p>
    </div>
    
    <div class="footer">
        <p>This is an automated email. Please do not reply to this message.</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
