@extends('layouts.app')

@section('title', 'Barang Operasional')
@section('breadcrumb', 'Master Data / Barang Operasional')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Barang Operasional</h1>
            <p>Kelola peralatan dan bahan operasional barbershop.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('master-data.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Master Data
            </a>
            <a href="{{ route('operational-items.create') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-plus-lg"></i> Tambah Barang
            </a>
        </div>
    </div>

    <div class="rb-card">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('operational-items.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama, kategori, atau kode BRG-...">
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
                    <a href="{{ route('operational-items.index') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($items->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-boxes" title="Belum ada barang operasional" text="Tambahkan barang operasional pertama atau ubah filter pencarian.">
                    <a href="{{ route('operational-items.create') }}" class="btn-rb btn-rb-primary"><i class="bi bi-plus-lg"></i> Tambah Barang</a>
                </x-empty-state>
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Stok</th>
                            <th class="text-end">Min. Stok</th>
                            <th>Status Stok</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    <div class="rb-product-cell">
                                        <span class="rb-thumb rb-thumb-empty"><i class="bi bi-box"></i></span>
                                        <div>
                                            <strong>{{ $item->product_name }}</strong>
                                            <small><span class="rb-code">{{ $item->code }}</span></small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->category ?: '-' }}</td>
                                <td class="text-end">Rp {{ number_format($item->purchase_price, 0, ',', '.') }}</td>
                                <td class="text-end"><strong>{{ $item->current_stock }}</strong> {{ $item->unit }}</td>
                                <td class="text-end">{{ $item->minimum_stock }} {{ $item->unit }}</td>
                                <td><x-badge :tone="$item->stock_status_tone">{{ $item->stock_status_label }}</x-badge></td>
                                <td>
                                    <x-badge :tone="$item->status === 'active' ? 'success' : 'neutral'">{{ $item->status_label }}</x-badge>
                                </td>
                                <td class="text-end">
                                    <div class="cell-actions">
                                        <a href="{{ route('inventory.show', $item) }}" class="btn-rb btn-rb-icon" title="Detail stok" aria-label="Detail stok {{ $item->product_name }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('operational-items.edit', $item) }}" class="btn-rb btn-rb-icon" title="Edit" aria-label="Edit {{ $item->product_name }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('operational-items.destroy', $item) }}"
                                              data-confirm="Barang {{ $item->product_name }} akan dihapus dari master data. Riwayat stok dan pengadaan tetap tersimpan."
                                              data-confirm-title="Hapus barang operasional?" data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-rb btn-rb-icon tone-danger" title="Hapus" aria-label="Hapus {{ $item->product_name }}">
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
                <span>Menampilkan {{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }} barang</span>
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
