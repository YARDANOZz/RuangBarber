<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 — Halaman Tidak Ditemukan | Ruang Barber</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="rb-app">
    <div class="rb-error-page">
        <div class="rb-error-card">
            <div class="error-code">404</div>
            <h1>Halaman Tidak Ditemukan</h1>
            <p>Halaman atau data yang Anda cari tidak tersedia, sudah dipindahkan, atau alamatnya salah ketik.</p>
            <a href="{{ auth()->check() ? route('dashboard') : route('landing') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-house-door"></i> {{ auth()->check() ? 'Kembali ke Dashboard' : 'Kembali ke Beranda' }}
            </a>
        </div>
    </div>
</body>
</html>
