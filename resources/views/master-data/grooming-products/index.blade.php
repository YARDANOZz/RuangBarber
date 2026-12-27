@extends('layouts.app')

@section('title', 'Produk Grooming')
@section('breadcrumb', 'Master Data / Produk Grooming')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Produk Grooming</h1>
            <p>Kelola produk perawatan yang dijual di POS dan tampil di halaman utama.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('master-data.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Master Data
            </a>
            <a href="{{ route('grooming-products.create') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a>
        </div>
    </div>

    <div class="rb-card">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('grooming-products.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama, kategori, atau kode PRD-...">
                    </div>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="category">Kategori</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="active" @selected(request('status') === 'active')>Aktif</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="stock">Stok</label>
                    <select id="stock" name="stock" class="form-select">
                        <option value="">Semua Stok</option>
                        <option value="normal" @selected(request('stock') === 'normal')>Normal</option>
                        <option value="low" @selected(request('stock') === 'low')>Menipis</option>
                        <option value="out" @selected(request('stock') === 'out')>Habis</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('grooming-products.index') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($products->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-droplet-half" title="Belum ada produk grooming" text="Tambahkan produk grooming agar dapat dijual di POS dan tampil di halaman utama.">
                    <a href="{{ route('grooming-products.create') }}" class="btn-rb btn-rb-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
                </x-empty-state>
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-end">Stok</th>
                            <th>Status Stok</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="rb-product-cell">
                                        @if ($product->photo)
                                            <img src="{{ $product->photo_url }}" alt="{{ $product->product_name }}" class="rb-thumb">
                                        @else
                                            <span class="rb-thumb rb-thumb-empty"><i class="bi bi-droplet-half"></i></span>
                                        @endif
                                        <div>
                                            <strong>{{ $product->product_name }}</strong>
                                            <small><span class="rb-code">{{ $product->code }}</span> · per {{ $product->unit }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $product->category ?: '-' }}</td>
                                <td class="text-end">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                                <td class="text-end"><strong>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</strong></td>
                                <td class="text-end"><strong>{{ $product->current_stock }}</strong> {{ $product->unit }}</td>
                                <td><x-badge :tone="$product->stock_status_tone">{{ $product->stock_status_label }}</x-badge></td>
                                <td>
                                    <x-badge :tone="$product->status === 'active' ? 'success' : 'neutral'">{{ $product->status_label }}</x-badge>
                                </td>
                                <td class="text-end">
                                    <div class="cell-actions">
                                        <a href="{{ route('inventory.show', $product) }}" class="btn-rb btn-rb-icon" title="Detail stok" aria-label="Detail stok {{ $product->product_name }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('grooming-products.edit', $product) }}" class="btn-rb btn-rb-icon" title="Edit" aria-label="Edit {{ $product->product_name }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('grooming-products.destroy', $product) }}"
                                              data-confirm="Produk {{ $product->product_name }} akan dihapus dari master data. Riwayat penjualan dan stok tetap tersimpan."
                                              data-confirm-title="Hapus produk grooming?" data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-rb btn-rb-icon tone-danger" title="Hapus" aria-label="Hapus {{ $product->product_name }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $products->firstItem() }}–{{ $products->lastItem() }} dari {{ $products->total() }} produk</span>
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
