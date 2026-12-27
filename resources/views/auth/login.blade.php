<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — {{ config('ruangbarber.name') }}</title>
    <meta name="description" content="Halaman login internal Ruang Barber.">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="rb-auth">
    <div class="auth-shell">
        <section class="auth-visual">
            <a href="{{ route('landing') }}" class="auth-brand">
                <span class="auth-brand-mark"><x-logo-mark width="26" height="26" /></span>
                <span class="auth-brand-text">
                    <strong>RUANG BARBER</strong>
                    <small>Urban Grooming</small>
                </span>
            </a>

            <div class="auth-quote">
                <span>Sistem Informasi Internal</span>
                <h2>Look Sharp.<br>Feel Confident.</h2>
                <p>Satu tempat untuk mengelola stok, pengadaan, penjualan, dan kehadiran tim Ruang Barber.</p>
            </div>

            <div style="position: relative; z-index: 1; font-size: 0.78rem; color: rgba(255,255,255,0.5);">
                &copy; {{ date('Y') }} Ruang Barber · Lhokseumawe, Aceh
            </div>
        </section>

        <section class="auth-panel">
            <div class="auth-card">
                <div class="auth-eyebrow">Portal Internal</div>
                <h1>Welcome Back!</h1>
                <p>Masuk menggunakan akun staf Anda untuk melanjutkan ke dashboard Ruang Barber.</p>

                @if ($errors->any())
                    <div class="auth-alert" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label">Username <span class="req">*</span></label>
                        <div class="input-icon">
                            <i class="bi bi-person"></i>
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                   class="form-control @error('username') is-invalid @enderror"
                                   placeholder="Masukkan username" autocomplete="username" autofocus required>
                        </div>
                        @error('username')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="req">*</span></label>
                        <div class="input-icon position-relative">
                            <i class="bi bi-lock"></i>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password" autocomplete="current-password" required
                                   style="padding-right: 44px;">
                            <button type="button" class="auth-password-toggle" data-password-toggle="#password" aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember" style="font-size: 0.83rem; color: var(--rb-muted);">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn-rb btn-rb-primary w-100" style="padding: 12px 18px;">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk ke Dashboard
                    </button>
                </form>

                <div class="auth-foot">
                    <a href="{{ route('landing') }}"><i class="bi bi-arrow-left me-1"></i>Kembali ke halaman utama</a>
                    <span>Belum memiliki akses? Hubungi Admin / Supervisor Ruang Barber.</span>
                </div>
            </div>
        </section>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
