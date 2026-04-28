<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 760px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Send E-mail (SMTP Demo)</h4>
        </div>
        <div class="card-body">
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
                    <label class="form-label">Recipient Email</label>
                    <input
                        type="email"
                        name="receiver_email"
                        class="form-control"
                        placeholder="example@gmail.com"
                        value="{{ old('receiver_email') }}"
                        required
                    >
                    <div class="form-text">
                        Enter any valid email address. Example: anel.sultanbek@narxoz.kz
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" required value="{{ old('subject') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" rows="6" class="form-control" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-success" type="submit">Send Email</button>
                <a href="{{ route('home') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
