<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Mood Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3>New Mood Entry</h3>
                </div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('mood_entries.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Entry Date</label>
                            <input type="date" name="entry_date" 
                                   class="form-control" 
                                   value="{{ old('entry_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mood Type</label>
                            <select name="mood_type" class="form-select" required>
                                <option value="">Select mood...</option>
                                <option value="happy">Happy</option>
                                <option value="sad">Sad</option>
                                <option value="angry">Angry</option>
                                <option value="relaxed">Relaxed</option>
                                <option value="anxious">Anxious</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mood Level (1-5)</label>
                            <input type="number" name="mood_level" min="1" max="5" 
                                   class="form-control" 
                                   value="{{ old('mood_level', 3) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Note</label>
                            <textarea name="note" rows="4" class="form-control">{{ old('note') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Attachment (optional)</label>
                            <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Privacy</label>
                            <select name="visibility" class="form-select" required>
                                <option value="private" @selected(old('visibility', 'private') === 'private')>Private (only me)</option>
                                <option value="psychologist" @selected(old('visibility') === 'psychologist')>Show psychologist (me + moderator)</option>
                                <option value="public" @selected(old('visibility') === 'public')>Public (visible to all users)</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">Save Entry</button>
                            <a href="{{ route('mood_entries.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>