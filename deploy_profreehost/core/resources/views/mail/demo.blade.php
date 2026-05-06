<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.email_demo') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 760px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ __('lang.send_email') }} (SMTP Demo)</h4>
        </div>
        <div class="card-body">
            @include('partials.language-switcher')
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-warning">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('mail.demo.send') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">{{ __('lang.recipient_email') }}</label>
                    <input
                        type="email"
                        name="receiver_email"
                        class="form-control"
                        placeholder="example@gmail.com"
                        value="{{ old('receiver_email') }}"
                        required
                    >
                    <div class="form-text">
                        {{ __('lang.recipient_help', ['email' => 'anel.sultanbek@narxoz.kz']) }}
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('lang.subject') }}</label>
                    <input type="text" name="subject" class="form-control" required value="{{ old('subject') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('lang.message') }}</label>
                    <textarea name="message" rows="6" class="form-control" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-success" type="submit">{{ __('lang.send_email') }}</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">{{ __('lang.back') }}</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
