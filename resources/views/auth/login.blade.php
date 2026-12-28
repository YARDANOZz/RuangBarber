<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — R&amp;B Barbershop</title>
    <meta name="description" content="Halaman login internal R&amp;B Barbershop Management System.">
    <link rel="icon" href="{{ asset('images/logo-rb.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="rb-auth">
    <div class="auth-shell">
        <section class="auth-visual">
            <a href="{{ route('landing') }}" class="auth-brand">
                <span class="auth-brand-mark"><x-logo-mark width="36" height="36" /></span>
                <span class="auth-brand-text">
                    <strong>R&amp;B BARBERSHOP</strong>
                    <small>MANAGEMENT SYSTEM</small>
                </span>
            </a>

            <div class="auth-quote">
                <span class="auth-portal-pill">INTERNAL PORTAL</span>
                <h2>Precision in<br>Every Detail.</h2>
                <p>Unified sign-in for R&amp;B Barbershop Admin, Supervisors, and Kapster staff.</p>
            </div>

            <div class="auth-visual-foot">
                <span>R&amp;B BARBERSHOP MANAGEMENT</span>
                <span>&copy; {{ date('Y') }}</span>
            </div>
        </section>

        <section class="auth-panel">
            <div class="auth-wrap">
                <a href="{{ route('landing') }}" class="auth-back">
                    <i class="bi bi-arrow-left"></i> Back Home
                </a>

                <div class="auth-card">
                    <h1>Welcome Back!</h1>
                    <p>Sign in to access your management system.</p>

                    @if ($errors->any())
                        <div class="auth-alert" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label auth-label">USERNAME</label>
                            <div class="input-icon">
                                <i class="bi bi-person"></i>
                                <input type="text" id="username" name="username" value="{{ old('username') }}"
                                       class="form-control @error('username') is-invalid @enderror"
                                       placeholder="Enter your username" autocomplete="username" autofocus required>
                            </div>
                            @error('username')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label auth-label">PASSWORD</label>
                            <div class="input-icon position-relative">
                                <i class="bi bi-lock"></i>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter your password" autocomplete="current-password" required
                                       style="padding-right: 44px;">
                                <button type="button" class="auth-password-toggle" data-password-toggle="#password" aria-label="Show password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember" style="font-size: 0.85rem; color: var(--rb-muted);">Remember me on this device</label>
                            </div>
                        </div>

                        <button type="submit" class="btn-rb btn-rb-primary w-100 auth-submit">
                            LOGIN <i class="bi bi-box-arrow-in-right ms-1"></i>
                        </button>
                    </form>

                    <div class="auth-role-note">
                        <i class="bi bi-shield-check"></i>
                        <span>Your role (Admin/Supervisor or Kapster) is detected automatically upon sign-in to route you to the right workspace.</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
