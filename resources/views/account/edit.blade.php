@extends('layouts.app')

@section('title', 'Pengaturan Akun')
@section('breadcrumb', 'Pengaturan Akun')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Pengaturan Akun</h1>
            <p>Kelola nama tampilan, username, dan password akun {{ $user->username }}.</p>
        </div>
    </div>

    <div class="rb-dash-grid">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Profil Akun</h2>
                    <p>Nama lengkap ditampilkan pada topbar dan riwayat transaksi.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <form method="POST" action="{{ route('account.profile.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" id="full_name" name="full_name"
                               value="{{ old('full_name', $user->full_name) }}"
                               class="form-control @error('full_name') is-invalid @enderror"
                               maxlength="150" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Username <span class="req">*</span></label>
                        <input type="text" id="username" name="username"
                               value="{{ old('username', $user->username) }}"
                               class="form-control @error('username') is-invalid @enderror"
                               maxlength="50" autocomplete="username" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Gunakan huruf, angka, tanda hubung, atau garis bawah.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Peran</label>
                        <div>
                            <x-badge tone="primary">{{ $user->role_label }}</x-badge>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-rb btn-rb-primary">
                            <i class="bi bi-check2"></i> Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Ganti Password</h2>
                    <p>Masukkan password saat ini untuk verifikasi, lalu password baru minimal 6 karakter.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <form method="POST" action="{{ route('account.password.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Password Saat Ini <span class="req">*</span></label>
                        <div class="position-relative">
                            <input type="password" id="current_password" name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror"
                                   autocomplete="current-password" required style="padding-right: 44px;">
                            <button type="button" class="auth-password-toggle" data-password-toggle="#current_password" aria-label="Tampilkan password saat ini">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru <span class="req">*</span></label>
                        <div class="position-relative">
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   autocomplete="new-password" minlength="6" required style="padding-right: 44px;">
                            <button type="button" class="auth-password-toggle" data-password-toggle="#password" aria-label="Tampilkan password baru">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="req">*</span></label>
                        <div class="position-relative">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password" minlength="6" required style="padding-right: 44px;">
                            <button type="button" class="auth-password-toggle" data-password-toggle="#password_confirmation" aria-label="Tampilkan konfirmasi password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn-rb btn-rb-primary">
                            <i class="bi bi-shield-lock"></i> Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
