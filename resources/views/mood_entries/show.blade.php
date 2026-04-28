<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Mood Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div class="card shadow">
        <div class="card-header">
            <h3>Entry on {{ $moodEntry->entry_date->format('Y-m-d') }}</h3>
        </div>
        <div class="card-body">
            @can('view_psychologist_mood_entries')
                <p><strong>Entry owner:</strong> {{ $moodEntry->user?->name ?? 'Unknown user' }} ({{ $moodEntry->user?->email ?? '-' }})</p>
            @endcan
            <p><strong>Mood Type:</strong> <span class="badge bg-primary fs-5">{{ ucfirst($moodEntry->mood_type) }}</span></p>
            <p><strong>Mood Level:</strong> <strong class="fs-4">{{ $moodEntry->mood_level }} / 5</strong></p>
            <p>
                <strong>Visibility:</strong>
                @if($moodEntry->visibility === 'private')
                    Private
                @elseif($moodEntry->visibility === 'psychologist')
                    Show psychologist
                @else
                    Public
                @endif
            </p>
            
            <p><strong>Note:</strong></p>
            <div class="border p-3 bg-light">
                {{ $moodEntry->note ?? 'No note provided.' }}
            </div>
            <p class="mt-3"><strong>Attachment:</strong>
                @if($moodEntry->attachment_path)
                    <a href="{{ asset('storage/'.$moodEntry->attachment_path) }}" target="_blank">Open uploaded file</a>
                @else
                    No file uploaded.
                @endif
            </p>

            @if($moodEntry->visibility === 'psychologist' && ((int) $moodEntry->user_id === (int) auth()->id() || auth()->user()->can('comment_on_mood_entries')))
                <hr>
                <h5>Private Dialogue (User + Moderator)</h5>
                @forelse($moodEntry->messages as $message)
                    <div class="border rounded p-2 mb-2">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $message->user?->name ?? 'Unknown' }}</strong>
                            <small>{{ $message->created_at?->format('Y-m-d H:i') }}</small>
                        </div>
                        <div>{{ $message->message }}</div>
                        @if(auth()->user()->can('delete_own_moderator_replies') && (int) $message->user_id === (int) auth()->id())
                            <form action="{{ route('mood_entries.reply.delete', [$moodEntry, $message]) }}" method="POST" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete my message</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-muted">No messages yet.</p>
                @endforelse

                <form action="{{ route('mood_entries.reply', $moodEntry) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label"><strong>New message</strong></label>
                        <textarea name="message" rows="4" class="form-control" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Send</button>
                </form>
            @endif
        </div>
        <div class="card-footer">
            @can('update', $moodEntry)
                <a href="{{ route('mood_entries.edit', $moodEntry) }}" class="btn btn-warning">Edit</a>
            @endcan
            <a href="{{ route('mood_entries.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
</body>
</html>