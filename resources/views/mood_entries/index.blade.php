<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.mood_entries_title') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    @include('partials.language-switcher')

    <h1 class="mb-4">{{ __('lang.mood_entries_title') }}</h1>
    @if($premiumStats)
        <div class="alert alert-primary">
            <strong>
                {{ __('lang.premium_block', ['entries' => $premiumStats['entries_count'], 'avg' => $premiumStats['avg_level'], 'good' => $premiumStats['best_mood_days']]) }}
            </strong>
        </div>
    @endif

    @can('create_mood_entries')
        <a href="{{ route('mood_entries.create') }}" class="btn btn-primary mb-3">{{ __('lang.add_new_entry') }}</a>
    @endcan
    <a href="{{ route('home') }}" class="btn btn-secondary mb-3">{{ __('lang.back_to_home') }}</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($entries->isEmpty())
        <div class="alert alert-info">{{ __('lang.no_entries') }}</div>
    @else
        <div class="table-wrap">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>{{ __('lang.date') }}</th>
                    @can('view_psychologist_mood_entries')
                        <th>{{ __('lang.owner') }}</th>
                    @endcan
                    <th>{{ __('lang.mood_type') }}</th>
                    <th>{{ __('lang.mood_level') }}</th>
                    <th>{{ __('lang.visibility') }}</th>
                    <th>{{ __('lang.note') }}</th>
                    <th>{{ __('lang.attachment') }}</th>
                    <th>{{ __('lang.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry->entry_date->format('Y-m-d') }}</td>
                    @can('view_psychologist_mood_entries')
                        <td>{{ $entry->user?->name ?? __('lang.unknown_user') }}</td>
                    @endcan
                    <td><span class="badge bg-primary">{{ __('lang.moods.' . $entry->mood_type) }}</span></td>
                    <td><strong>{{ $entry->mood_level }}</strong></td>
                    <td>
                        @if($entry->visibility === 'private')
                            <span class="badge bg-secondary">{{ __('lang.private') }}</span>
                        @elseif($entry->visibility === 'psychologist')
                            <span class="badge bg-warning text-dark">{{ __('lang.psychologist') }}</span>
                        @else
                            <span class="badge bg-success">{{ __('lang.public') }}</span>
                        @endif
                    </td>
                    <td>{{ Str::limit($entry->note, 60) }}</td>
                    <td>
                        @if($entry->attachment_path)
                            <a href="{{ asset('storage/'.$entry->attachment_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">{{ __('lang.open') }}</a>
                        @else
                            <span class="text-muted">{{ __('lang.none') }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('mood_entries.show', $entry) }}" class="btn btn-sm btn-info">{{ __('lang.view') }}</a>
                        @if(auth()->user()->can('comment_on_mood_entries') && $entry->visibility === 'psychologist')
                            <a href="{{ route('mood_entries.show', $entry) }}" class="btn btn-sm btn-success">{{ __('lang.reply') }}</a>
                        @endif
                        @can('update', $entry)
                            <a href="{{ route('mood_entries.edit', $entry) }}" class="btn btn-sm btn-warning">{{ __('lang.edit') }}</a>
                        @endcan
                        @can('delete', $entry)
                            <form action="{{ route('mood_entries.destroy', $entry) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('{{ __('lang.confirm_delete_entry') }}')">
                                    {{ __('lang.delete') }}
                                </button>
                            </form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @endif

</div>
</body>
</html>