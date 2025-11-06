<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $data['subject'] ?? 'Admin Notification' }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height:1.6;">
    <h3>Admin Notification</h3>
    <p>{!! nl2br(e($data['body'])) !!}</p>
    <hr>
    <p style="font-size:12px; color:#888;">This email was sent from your Admin Panel.</p>
    
</body>
</html>

