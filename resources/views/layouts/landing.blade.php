<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta_title', 'R&B Barbershop — Modern Urban Grooming')</title>
    <meta name="description" content="@yield('meta_description', config('ruangbarber.description'))">
    <meta name="theme-color" content="#004C45">
    <link rel="icon" href="{{ asset('images/logo-rb.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="lp-body">
    @yield('content')
</body>
</html>
