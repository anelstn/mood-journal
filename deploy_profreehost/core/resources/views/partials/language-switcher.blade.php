@php
    $currentLocale = app()->getLocale();
    $languages = [
        'en' => ['name' => 'English', 'flag' => '🇺🇸'],
        'ru' => ['name' => 'Русский', 'flag' => '🇷🇺'],
        'kz' => ['name' => 'Қазақша', 'flag' => '🇰🇿'],
    ];
@endphp
<div class="d-flex justify-content-end mb-3">
    <details class="position-relative">
        <summary class="btn btn-outline-primary">
            <span class="me-1">{{ $languages[$currentLocale]['flag'] }}</span>
            {{ $languages[$currentLocale]['name'] }}
        </summary>
        <div class="position-absolute end-0 mt-1 bg-white border rounded shadow-sm" style="min-width: 170px; z-index: 1050;">
            @foreach($languages as $code => $language)
                <a class="d-block px-3 py-2 text-decoration-none {{ $code === $currentLocale ? 'fw-bold text-primary' : 'text-dark' }}" href="{{ route('locale.switch', $code) }}">
                    <span class="me-2">{{ $language['flag'] }}</span>{{ $language['name'] }}
                </a>
            @endforeach
        </div>
    </details>
</div>
