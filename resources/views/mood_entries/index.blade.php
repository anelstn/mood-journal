<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Mood Entries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

    <h1 class="mb-4">My Mood Entries</h1>
    @if($premiumStats)
        <div class="alert alert-primary">
            <strong>Premium Analytics:</strong>
            Entries: {{ $premiumStats['entries_count'] }},
            Average mood: {{ $premiumStats['avg_level'] }},
            Good mood days (4-5): {{ $premiumStats['best_mood_days'] }}
        </div>
    @endif

    @can('create_mood_entries')
        <a href="{{ route('mood_entries.create') }}" class="btn btn-primary mb-3">Add New Entry</a>
    @endcan
    <a href="{{ route('home') }}" class="btn btn-secondary mb-3">Back to Home</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($entries->isEmpty())
        <div class="alert alert-info">No entries yet. Create your first one!</div>
    @else
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    @can('view_psychologist_mood_entries')
                        <th>Owner</th>
                    @endcan
                    <th>Mood Type</th>
                    <th>Level (1-5)</th>
                    <th>Visibility</th>
                    <th>Note</th>
                    <th>Attachment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry->entry_date->format('Y-m-d') }}</td>
                    @can('view_psychologist_mood_entries')
                        <td>{{ $entry->user?->name ?? 'Unknown user' }}</td>
                    @endcan
                    <td><span class="badge bg-primary">{{ ucfirst($entry->mood_type) }}</span></td>
                    <td><strong>{{ $entry->mood_level }}</strong></td>
                    <td>
                        @if($entry->visibility === 'private')
                            <span class="badge bg-secondary">Private</span>
                        @elseif($entry->visibility === 'psychologist')
                            <span class="badge bg-warning text-dark">Psychologist</span>
                        @else
                            <span class="badge bg-success">Public</span>
                        @endif
                    </td>
                    <td>{{ Str::limit($entry->note, 60) }}</td>
                    <td>
                        @if($entry->attachment_path)
                            <a href="{{ asset('storage/'.$entry->attachment_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                        @else
                            <span class="text-muted">None</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('mood_entries.show', $entry) }}" class="btn btn-sm btn-info">View</a>
                        @if(auth()->user()->can('comment_on_mood_entries') && $entry->visibility === 'psychologist')
                            <a href="{{ route('mood_entries.show', $entry) }}" class="btn btn-sm btn-success">Reply</a>
                        @endif
                        @can('update', $entry)
                            <a href="{{ route('mood_entries.edit', $entry) }}" class="btn btn-sm btn-warning">Edit</a>
                        @endcan
                        @can('delete', $entry)
                            <form action="{{ route('mood_entries.destroy', $entry) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this entry?')">
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</div>
</body>
</html>