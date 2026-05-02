<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.view') }} {{ __('lang.new_mood_entry') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    @include('partials.language-switcher')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div class="card shadow">
        <div class="card-header">
            <h3>{{ __('lang.entry_on', ['date' => $moodEntry->entry_date->format('Y-m-d')]) }}</h3>
        </div>
        <div class="card-body">
            @can('view_psychologist_mood_entries')
                <p><strong>{{ __('lang.entry_owner') }}:</strong> {{ $moodEntry->user?->name ?? __('lang.unknown_user') }} ({{ $moodEntry->user?->email ?? '-' }})</p>
            @endcan
            <p><strong>{{ __('lang.mood_type') }}:</strong> <span class="badge bg-primary fs-5">{{ __('lang.moods.' . $moodEntry->mood_type) }}</span></p>
            <p><strong>{{ __('lang.mood_level') }}:</strong> <strong class="fs-4">{{ $moodEntry->mood_level }} / 5</strong></p>
            <p>
                <strong>{{ __('lang.visibility') }}:</strong>
                @if($moodEntry->visibility === 'private')
                    {{ __('lang.private') }}
                @elseif($moodEntry->visibility === 'psychologist')
                    {{ __('lang.psychologist') }}
                @else
                    {{ __('lang.public') }}
                @endif
            </p>
            
            <p><strong>{{ __('lang.note') }}:</strong></p>
            <div class="border p-3 bg-light">
                {{ $moodEntry->note ?? __('lang.no_note') }}
            </div>
            <p class="mt-3"><strong>{{ __('lang.attachment') }}:</strong>
                @if($moodEntry->attachment_path)
                    <a href="{{ asset('storage/'.$moodEntry->attachment_path) }}" target="_blank">{{ __('lang.open_uploaded_file') }}</a>
                @else
                    {{ __('lang.no_file_uploaded') }}
                @endif
            </p>

            @if($moodEntry->visibility === 'psychologist' && ((int) $moodEntry->user_id === (int) auth()->id() || auth()->user()->can('comment_on_mood_entries')))
                <hr>
                <h5>{{ __('lang.private_dialogue') }}</h5>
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
                                <button class="btn btn-sm btn-outline-danger">{{ __('lang.delete_my_message') }}</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-muted">{{ __('lang.no_messages_yet') }}</p>
                @endforelse

                <form action="{{ route('mood_entries.reply', $moodEntry) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label"><strong>{{ __('lang.new_message') }}</strong></label>
                        <textarea name="message" rows="4" class="form-control" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success">{{ __('lang.send') }}</button>
                </form>
            @endif
        </div>
        <div class="card-footer">
            @can('update', $moodEntry)
                <a href="{{ route('mood_entries.edit', $moodEntry) }}" class="btn btn-warning">{{ __('lang.edit') }}</a>
            @endcan
            <a href="{{ route('mood_entries.index') }}" class="btn btn-secondary">{{ __('lang.back') }}</a>
        </div>
    </div>
</div>
</body>
</html>