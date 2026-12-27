<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 — Sesi Berakhir | Ruang Barber</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="rb-app">
    <div class="rb-error-page">
        <div class="rb-error-card">
            <div class="error-code">419</div>
            <h1>Sesi Berakhir</h1>
            <p>Sesi atau token keamanan formulir Anda sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.</p>
            <a href="{{ url()->previous() }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-arrow-clockwise"></i> Muat Ulang Halaman
            </a>
        </div>
    </div>
</body>
</html>
