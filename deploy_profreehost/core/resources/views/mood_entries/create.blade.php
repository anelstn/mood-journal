<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.new_mood_entry') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    @include('partials.language-switcher')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3>{{ __('lang.new_mood_entry') }}</h3>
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
                            <label class="form-label">{{ __('lang.entry_date') }}</label>
                            <input type="date" name="entry_date" 
                                   class="form-control" 
                                   value="{{ old('entry_date', now()->format('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.mood_type') }}</label>
                            <select name="mood_type" class="form-select" required>
                                <option value="">{{ __('lang.select_mood') }}</option>
                                <option value="happy">{{ __('lang.moods.happy') }}</option>
                                <option value="sad">{{ __('lang.moods.sad') }}</option>
                                <option value="angry">{{ __('lang.moods.angry') }}</option>
                                <option value="relaxed">{{ __('lang.moods.relaxed') }}</option>
                                <option value="anxious">{{ __('lang.moods.anxious') }}</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.mood_level') }}</label>
                            <input type="number" name="mood_level" min="1" max="5" 
                                   class="form-control" 
                                   value="{{ old('mood_level', 3) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.note') }}</label>
                            <textarea name="note" rows="4" class="form-control">{{ old('note') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.attachment') }} ({{ __('lang.optional') }})</label>
                            <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('lang.privacy') }}</label>
                            <select name="visibility" class="form-select" required>
                                <option value="private" @selected(old('visibility', 'private') === 'private')>{{ __('lang.privacy_private') }}</option>
                                <option value="psychologist" @selected(old('visibility') === 'psychologist')>{{ __('lang.privacy_psychologist') }}</option>
                                <option value="public" @selected(old('visibility') === 'public')>{{ __('lang.privacy_public') }}</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">{{ __('lang.save_entry') }}</button>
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