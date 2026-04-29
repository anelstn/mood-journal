<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <title>{{ __('lang.login') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card p-4 shadow mx-auto" style="max-width:400px;">
        @include('partials.language-switcher')
        <h3 class="text-center mb-3">{{ __('lang.login') }}</h3>
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('message'))
            <div class="alert alert-info">{{ session('message') }}</div>
        @endif
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label>{{ __('lang.email') }}</label>
                <input type="email" name="email" class="form-control" required autofocus value="{{ old('email') }}">
            </div>
            <div class="mb-3">
                <label>{{ __('lang.password') }}</label>
                <input type="password" name="password" class="form-control" required minlength="5">
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                <label class="form-check-label" for="remember">
                    {{ __('lang.remember_me') }}
                </label>
            </div>
            <button type="submit" class="btn btn-success w-100">{{ __('lang.login') }}</button>
        </form>
        <div class="text-center mt-3">
            <a href="{{ route('register') }}">{{ __('lang.create_account') }}</a>
        </div>
    </div>
</div>
</body>
</html>