<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $subjectText }}</title>
</head>
<body>
    <p>Hello, {{ $receiverEmail }}</p>

    <p>This is a demo email sent from the Laravel project.</p>

    <p><strong>Message:</strong></p>
    <p>{{ $bodyText }}</p>

    <p>Thank you,<br>{{ $senderName }}</p>
</body>
</html>
