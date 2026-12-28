@extends('layouts.app')

@section('title', $mode === 'create' ? 'Tambah Produk Grooming' : 'Edit Produk Grooming')
@section('breadcrumb', 'Master Data / Produk Grooming / ' . ($mode === 'create' ? 'Tambah' : 'Edit'))

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>{{ $mode === 'create' ? 'Tambah Produk Grooming' : 'Edit Produk Grooming' }}</h1>
            <p>{{ $mode === 'create' ? 'Lengkapi data produk grooming baru.' : 'Perbarui informasi ' . $product->product_name . '.' }}</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('grooming-products.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <form method="POST"
          action="{{ $mode === 'create' ? route('grooming-products.store') : route('grooming-products.update', $product) }}"
          enctype="multipart/form-data" novalidate>
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        <div class="rb-form-grid">
            <div>
                <div class="rb-card">
                    <div class="rb-card-head">
                        <div>
                            <h2>Informasi Produk</h2>
                            <p>Nama, kategori, satuan, dan deskripsi produk grooming.</p>
                        </div>
                    </div>
                    <div class="rb-card-body">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="product_name" class="form-label">Nama Produk <span class="req">*</span></label>
                                <input type="text" id="product_name" name="product_name"
                                       value="{{ old('product_name', $product->product_name) }}"
                                       class="form-control @error('product_name') is-invalid @enderror"
                                       placeholder="Contoh: Matte Clay Pomade" required>
                                @error('product_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="category" class="form-label">Kategori</label>
                                <input type="text" id="category" name="category" list="categoryOptions"
                                       value="{{ old('category', $product->category) }}"
                                       class="form-control @error('category') is-invalid @enderror"
                                       placeholder="Contoh: Hair Styling">
                                <datalist id="categoryOptions">
                                    <option value="Hair Styling">
                                    <option value="Hair Care">
                                    <option value="Beard Care">
                                </datalist>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="unit" class="form-label">Satuan <span class="req">*</span></label>
                                <input type="text" id="unit" name="unit"
                                       value="{{ old('unit', $product->unit) }}"
                                       class="form-control @error('unit') is-invalid @enderror"
                                       placeholder="Jar / Botol / Tube" required>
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
                                           class="form-control @error('purchase_price') is-invalid @enderror" required>
                                </div>
                                @error('purchase_price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="selling_price" class="form-label">Harga Jual <span class="req">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" id="selling_price" name="selling_price" min="0" step="1"
                                           value="{{ old('selling_price', $product->selling_price) }}"
                                           class="form-control @error('selling_price') is-invalid @enderror" required>
                                </div>
                                @error('selling_price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea id="description" name="description" rows="4"
                                          class="form-control @error('description') is-invalid @enderror"
                                          placeholder="Deskripsi produk yang juga tampil di halaman utama (opsional)">{{ old('description', $product->description) }}</textarea>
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
                            <p>{{ $mode === 'create' ? 'Stok awal akan tercatat sebagai mutasi masuk (stok awal).' : 'Perubahan stok dilakukan melalui pengadaan dan penjualan POS.' }}</p>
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
                    </div>
                </div>
            </div>

            <div>
                <div class="rb-card">
                    <div class="rb-card-head">
                        <div>
                            <h2>Simpan Produk</h2>
                            <p>Periksa kembali data sebelum menyimpan.</p>
                        </div>
                    </div>
                    <div class="rb-card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn-rb btn-rb-primary">
                                <i class="bi bi-check2"></i> {{ $mode === 'create' ? 'Simpan Produk' : 'Simpan Perubahan' }}
                            </button>
                            <a href="{{ route('grooming-products.index') }}" class="btn-rb btn-rb-outline">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
