<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Role Message</title>
</head>
<body>
    <h2>New message from {{ $sender->name }}</h2>
    <p><strong>Sender role:</strong> {{ $sender->getRoleNames()->join(', ') }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $bodyText }}</p>
</body>
</html>
