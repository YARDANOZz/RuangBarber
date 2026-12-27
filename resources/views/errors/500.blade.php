<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 — Kesalahan Server | Ruang Barber</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="rb-app">
    <div class="rb-error-page">
        <div class="rb-error-card">
            <div class="error-code">500</div>
            <h1>Terjadi Kesalahan Server</h1>
            <p>Sistem mengalami gangguan saat memproses permintaan Anda. Silakan coba beberapa saat lagi.</p>
            <a href="{{ auth()->check() ? route('dashboard') : route('landing') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-house-door"></i> {{ auth()->check() ? 'Kembali ke Dashboard' : 'Kembali ke Beranda' }}
            </a>
        </div>
    </div>
</body>
</html>
