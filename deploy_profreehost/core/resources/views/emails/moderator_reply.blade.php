<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moderator Reply</title>
</head>
<body>
    <h2>You have a new reply from moderator</h2>
    <p><strong>Mood entry date:</strong> {{ $moodEntry->entry_date->format('Y-m-d') }}</p>
    <p><strong>Mood type:</strong> {{ ucfirst($moodEntry->mood_type) }}</p>
    <p><strong>Reply text:</strong></p>
    <p>{{ $replyMessage->message }}</p>
    <p>Please log in to continue the private dialogue.</p>
</body>
</html>
