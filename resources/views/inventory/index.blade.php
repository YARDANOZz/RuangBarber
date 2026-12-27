@extends('layouts.app')

@section('title', 'Manajemen Stok')
@section('breadcrumb', 'Manajemen Stok')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Manajemen Stok</h1>
            <p>Pantau stok barang operasional dan produk grooming, lengkap dengan riwayat mutasinya.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('inventory.movements') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left-right"></i> Riwayat Mutasi
            </a>
            <a href="{{ route('procurements.create') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-plus-lg"></i> Pengadaan Barang
            </a>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Total Produk" :value="$stats['total_products']" :hint="$stats['total_operational'] . ' operasional · ' . $stats['total_grooming'] . ' grooming'" icon="bi-boxes" tone="primary" />
        <x-stat-card label="Total Unit Stok" :value="number_format($stats['total_stock'], 0, ',', '.')" hint="Akumulasi stok seluruh produk" icon="bi-stack" tone="green" />
        <x-stat-card label="Stok Menipis" :value="$stats['low_stock']" hint="Mencapai / di bawah stok minimum" icon="bi-exclamation-triangle" tone="amber" :href="route('inventory.index', ['stock' => 'low'])" />
        <x-stat-card label="Stok Habis" :value="$stats['out_of_stock']" hint="Stok nol / tidak tersedia" icon="bi-x-octagon" tone="rose" :href="route('inventory.index', ['stock' => 'out'])" />
    </div>

    <div class="rb-card" style="margin-top: 18px;">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('inventory.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama, kategori, atau kode barang">
                    </div>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="type">Tipe</label>
                    <select id="type" name="type" class="form-select">
                        <option value="">Semua Tipe</option>
                        <option value="operasional" @selected(request('type') === 'operasional')>Operasional</option>
                        <option value="grooming" @selected(request('type') === 'grooming')>Grooming</option>
                    </select>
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
                    <label class="form-label" for="stock">Status Stok</label>
                    <select id="stock" name="stock" class="form-select">
                        <option value="">Semua Stok</option>
                        <option value="normal" @selected(request('stock') === 'normal')>Normal</option>
                        <option value="low" @selected(request('stock') === 'low')>Menipis</option>
                        <option value="out" @selected(request('stock') === 'out')>Habis</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('inventory.index') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($products->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-boxes" title="Tidak ada produk" text="Belum ada produk yang sesuai dengan filter pencarian." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Tipe</th>
                            <th>Kategori</th>
                            <th class="text-end">Stok Saat Ini</th>
                            <th class="text-end">Stok Minimum</th>
                            <th>Status Stok</th>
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
                                            <span class="rb-thumb rb-thumb-empty"><i class="bi {{ $product->is_grooming ? 'bi-droplet-half' : 'bi-box' }}"></i></span>
                                        @endif
                                        <div>
                                            <strong>{{ $product->product_name }}</strong>
                                            <small><span class="rb-code">{{ $product->code }}</span> · per {{ $product->unit }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><x-badge :tone="$product->is_grooming ? 'primary' : 'info'">{{ $product->type_label }}</x-badge></td>
                                <td>{{ $product->category ?: '-' }}</td>
                                <td class="text-end"><strong>{{ $product->current_stock }}</strong> {{ $product->unit }}</td>
                                <td class="text-end">{{ $product->minimum_stock }} {{ $product->unit }}</td>
                                <td><x-badge :tone="$product->stock_status_tone">{{ $product->stock_status_label }}</x-badge></td>
                                <td class="text-end">
                                    <a href="{{ route('inventory.show', $product) }}" class="btn-rb btn-rb-soft btn-rb-sm">
                                        <i class="bi bi-clock-history"></i> Detail
                                    </a>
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
