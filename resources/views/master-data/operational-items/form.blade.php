@extends('layouts.app')

@section('title', $mode === 'create' ? 'Tambah Barang Operasional' : 'Edit Barang Operasional')
@section('breadcrumb', 'Master Data / Barang Operasional / ' . ($mode === 'create' ? 'Tambah' : 'Edit'))

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>{{ $mode === 'create' ? 'Tambah Barang Operasional' : 'Edit Barang Operasional' }}</h1>
            <p>{{ $mode === 'create' ? 'Lengkapi data barang operasional baru.' : 'Perbarui informasi ' . $product->product_name . '.' }}</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('operational-items.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form method="POST"
          action="{{ $mode === 'create' ? route('operational-items.store') : route('operational-items.update', $product) }}"
          novalidate>
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Informasi Barang</h2>
                    <p>Nama, kategori, satuan, dan deskripsi barang.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="product_name" class="form-label">Nama Barang <span class="req">*</span></label>
                        <input type="text" id="product_name" name="product_name"
                               value="{{ old('product_name', $product->product_name) }}"
                               class="form-control @error('product_name') is-invalid @enderror"
                               placeholder="Contoh: Disposable Neck Paper Rolls" required>
                        @error('product_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="category" class="form-label">Kategori</label>
                        <input type="text" id="category" name="category"
                               value="{{ old('category', $product->category) }}"
                               class="form-control @error('category') is-invalid @enderror"
                               placeholder="Contoh: Habis Pakai">
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="unit" class="form-label">Satuan <span class="req">*</span></label>
                        <input type="text" id="unit" name="unit"
                               value="{{ old('unit', $product->unit) }}"
                               class="form-control @error('unit') is-invalid @enderror"
                               placeholder="Pcs / Roll / Botol" required>
                        @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="purchase_price" class="form-label">Harga Beli <span class="req">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="purchase_price" name="purchase_price" min="0" step="1"
                                   value="{{ old('purchase_price', $product->purchase_price) }}"
                                   class="form-control @error('purchase_price') is-invalid @enderror"
                                   placeholder="0" required>
                        </div>
                        @error('purchase_price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-12">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Keterangan singkat barang (opsional)">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="rb-card" style="margin-top: 18px;">
            <div class="rb-card-head">
                <div>
                    <h2>Stok &amp; Status</h2>
                    <p>{{ $mode === 'create' ? 'Stok awal akan tercatat sebagai mutasi masuk (stok awal).' : 'Perubahan stok dilakukan melalui pengadaan, pemakaian, atau penjualan.' }}</p>
                </div>
            </div>
            <div class="rb-card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="minimum_stock" class="form-label">Stok Minimum <span class="req">*</span></label>
                        <input type="number" id="minimum_stock" name="minimum_stock" min="0" step="1"
                               value="{{ old('minimum_stock', $product->minimum_stock) }}"
                               class="form-control @error('minimum_stock') is-invalid @enderror" required>
                        @error('minimum_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="current_stock" class="form-label">Stok Awal @if ($mode === 'create')<span class="req">*</span>@endif</label>
                        @if ($mode === 'create')
                            <input type="number" id="current_stock" name="current_stock" min="0" step="1"
                                   value="{{ old('current_stock', $product->current_stock ?? 0) }}"
                                   class="form-control @error('current_stock') is-invalid @enderror" required>
                            @error('current_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @else
                            <input type="number" id="current_stock" value="{{ $product->current_stock }}" class="form-control" disabled>
                            <div class="form-text">Stok saat ini {{ $product->current_stock }} {{ $product->unit }}.</div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label">Status <span class="req">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" @selected(old('status', $product->status) === 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status', $product->status) === 'inactive')>Nonaktif</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                    <a href="{{ route('operational-items.index') }}" class="btn-rb btn-rb-outline">Batal</a>
                    <button type="submit" class="btn-rb btn-rb-primary">
                        <i class="bi bi-check2"></i> {{ $mode === 'create' ? 'Simpan Barang' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
