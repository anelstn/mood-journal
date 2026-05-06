<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.edit') }} {{ __('lang.new_mood_entry') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    @include('partials.language-switcher')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning">
                    <h3>{{ __('lang.edit') }} {{ __('lang.new_mood_entry') }}</h3>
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

                    <form action="{{ route('mood_entries.update', $moodEntry) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.entry_date') }}</label>
                            <input type="date" name="entry_date" 
                                   class="form-control" 
                                   value="{{ old('entry_date', $moodEntry->entry_date->format('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.mood_type') }}</label>
                            <select name="mood_type" class="form-select" required>
                                <option value="happy" {{ old('mood_type', $moodEntry->mood_type) == 'happy' ? 'selected' : '' }}>{{ __('lang.moods.happy') }}</option>
                                <option value="sad" {{ old('mood_type', $moodEntry->mood_type) == 'sad' ? 'selected' : '' }}>{{ __('lang.moods.sad') }}</option>
                                <option value="angry" {{ old('mood_type', $moodEntry->mood_type) == 'angry' ? 'selected' : '' }}>{{ __('lang.moods.angry') }}</option>
                                <option value="relaxed" {{ old('mood_type', $moodEntry->mood_type) == 'relaxed' ? 'selected' : '' }}>{{ __('lang.moods.relaxed') }}</option>
                                <option value="anxious" {{ old('mood_type', $moodEntry->mood_type) == 'anxious' ? 'selected' : '' }}>{{ __('lang.moods.anxious') }}</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.mood_level') }}</label>
                            <input type="number" name="mood_level" min="1" max="5" 
                                   class="form-control" 
                                   value="{{ old('mood_level', $moodEntry->mood_level) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.note') }}</label>
                            <textarea name="note" rows="4" class="form-control">{{ old('note', $moodEntry->note) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.attachment') }} ({{ __('lang.optional') }})</label>
                            <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            @if($moodEntry->attachment_path)
                                <small class="text-muted d-block mt-1">{{ __('lang.current_file') }}: {{ basename($moodEntry->attachment_path) }}</small>
                            @endif
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.privacy') }}</label>
                            <select name="visibility" class="form-select" required>
                                <option value="private" @selected(old('visibility', $moodEntry->visibility) === 'private')>{{ __('lang.privacy_private') }}</option>
                                <option value="psychologist" @selected(old('visibility', $moodEntry->visibility) === 'psychologist')>{{ __('lang.privacy_psychologist') }}</option>
                                <option value="public" @selected(old('visibility', $moodEntry->visibility) === 'public')>{{ __('lang.privacy_public') }}</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">{{ __('lang.edit') }}</button>
                            <a href="{{ route('mood_entries.index') }}" class="btn btn-secondary">{{ __('lang.cancel') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>