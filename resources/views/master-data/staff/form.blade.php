@extends('layouts.app')

@section('title', $mode === 'create' ? 'Tambah Staf' : 'Edit Staf')
@section('breadcrumb', 'Master Data / Staf / ' . ($mode === 'create' ? 'Tambah' : 'Edit'))

@php
    $existingUser = $staff->user ?? null;
@endphp

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>{{ $mode === 'create' ? 'Tambah Staf' : 'Edit Staf' }}</h1>
            <p>{{ $mode === 'create' ? 'Lengkapi data staf baru dan akun kapster bila diperlukan.' : 'Perbarui data ' . $staff->staff_name . ' dan akun login terkait.' }}</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('staff.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form method="POST"
          action="{{ $mode === 'create' ? route('staff.store') : route('staff.update', $staff) }}"
          novalidate>
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Data Staf</h2>
                    <p>Informasi dasar staf barbershop.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="staff_name" class="form-label">Nama Staf <span class="req">*</span></label>
                        <input type="text" id="staff_name" name="staff_name"
                               value="{{ old('staff_name', $staff->staff_name) }}"
                               class="form-control @error('staff_name') is-invalid @enderror"
                               placeholder="Nama lengkap staf" required>
                        @error('staff_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="position" class="form-label">Jabatan <span class="req">*</span></label>
                        <input type="text" id="position" name="position"
                               value="{{ old('position', $staff->position) }}"
                               class="form-control @error('position') is-invalid @enderror"
                               placeholder="Kapster" required>
                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status <span class="req">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" @selected(old('status', $staff->status) === 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status', $staff->status) === 'inactive')>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="phone" class="form-label">Telepon</label>
                        <input type="text" id="phone" name="phone"
                               value="{{ old('phone', $staff->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="0812-xxxx-xxxx">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-8">
                        <label for="address" class="form-label">Alamat</label>
                        <input type="text" id="address" name="address"
                               value="{{ old('address', $staff->address) }}"
                               class="form-control @error('address') is-invalid @enderror"
                               placeholder="Alamat domisili staf (opsional)">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="rb-card" style="margin-top: 18px;">
            <div class="rb-card-head">
                <div>
                    <h2>Akun Login Kapster</h2>
                    <p>Kapster memerlukan akun untuk mencatat kehadiran dan pemakaian barang operasional.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" id="create_account" name="create_account" value="1"
                           @checked(old('create_account', $existingUser ? '1' : ''))>
                    <label class="form-check-label" for="create_account" style="font-size: 0.9rem; font-weight: 600;">
                        {{ $existingUser ? 'Akun login aktif untuk staf ini' : 'Buatkan akun login kapster' }}
                    </label>
                </div>

                <div id="accountFields" class="row g-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label">Username <span class="req">*</span></label>
                        <div class="input-icon">
                            <i class="bi bi-person"></i>
                            <input type="text" id="username" name="username"
                                   value="{{ old('username', $existingUser->username ?? '') }}"
                                   class="form-control @error('username') is-invalid @enderror"
                                   placeholder="Contoh: fajar.nugroho" autocomplete="off">
                        </div>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">
                            Password
                            @if (! $existingUser)<span class="req">*</span>@endif
                        </label>
                        <div class="input-icon position-relative">
                            <i class="bi bi-lock"></i>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ $existingUser ? 'Kosongkan bila tidak diganti' : 'Minimal 6 karakter' }}"
                                   autocomplete="new-password" style="padding-right: 44px;">
                            <button type="button" class="auth-password-toggle" data-password-toggle="#password" aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($existingUser)
                            <div class="form-text">Isi hanya jika ingin mengganti password akun.</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                    <a href="{{ route('staff.index') }}" class="btn-rb btn-rb-outline">Batal</a>
                    <button type="submit" class="btn-rb btn-rb-primary">
                        <i class="bi bi-check2"></i> {{ $mode === 'create' ? 'Simpan Staf' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
(function () {
    var toggle = document.getElementById('create_account');
    var fields = document.getElementById('accountFields');
    var username = document.getElementById('username');
    var password = document.getElementById('password');
    if (!toggle || !fields) return;

    function sync() {
        fields.classList.toggle('d-none', !toggle.checked);
        username.required = toggle.checked;
        password.required = toggle.checked && {{ $existingUser ? 'false' : 'true' }};
    }

    toggle.addEventListener('change', sync);
    sync();
})();
</script>
@endpush
