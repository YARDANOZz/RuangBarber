@extends('layouts.app')

@section('title', $mode === 'create' ? 'Tambah Pemasok' : 'Edit Pemasok')
@section('breadcrumb', 'Master Data / Pemasok / ' . ($mode === 'create' ? 'Tambah' : 'Edit'))

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>{{ $mode === 'create' ? 'Tambah Pemasok' : 'Edit Pemasok' }}</h1>
            <p>{{ $mode === 'create' ? 'Lengkapi data pemasok baru.' : 'Perbarui informasi ' . $supplier->supplier_name . '.' }}</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('suppliers.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="rb-card" style="max-width: 760px;">
        <div class="rb-card-head">
            <div>
                <h2>Informasi Pemasok</h2>
                <p>Data kontak pemasok untuk kebutuhan pengadaan.</p>
            </div>
        </div>
        <div class="rb-card-body">
            <form method="POST"
                  action="{{ $mode === 'create' ? route('suppliers.store') : route('suppliers.update', $supplier) }}"
                  novalidate>
                @csrf
                @if ($mode === 'edit')
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="supplier_name" class="form-label">Nama Pemasok <span class="req">*</span></label>
                        <input type="text" id="supplier_name" name="supplier_name"
                               value="{{ old('supplier_name', $supplier->supplier_name) }}"
                               class="form-control @error('supplier_name') is-invalid @enderror"
                               placeholder="Contoh: Urban Grooming Supply" required>
                        @error('supplier_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-5">
                        <label for="phone" class="form-label">Telepon <span class="req">*</span></label>
                        <input type="text" id="phone" name="phone"
                               value="{{ old('phone', $supplier->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="0812-xxxx-xxxx" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $supplier->email) }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="pemasok@contoh.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label for="address" class="form-label">Alamat</label>
                        <textarea id="address" name="address" rows="3"
                                  class="form-control @error('address') is-invalid @enderror"
                                  placeholder="Alamat lengkap pemasok (opsional)">{{ old('address', $supplier->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                    <a href="{{ route('suppliers.index') }}" class="btn-rb btn-rb-outline">Batal</a>
                    <button type="submit" class="btn-rb btn-rb-primary">
                        <i class="bi bi-check2"></i> {{ $mode === 'create' ? 'Simpan Pemasok' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
