@extends('layouts.app')

@section('title', 'Barang Operasional')
@section('breadcrumb', 'Barang Operasional')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Barang Operasional</h1>
            <p>Daftar peralatan dan bahan operasional beserta stok tersedia saat ini.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('operational-usage.index') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-clipboard-minus"></i> Catat Pemakaian
            </a>
        </div>
    </div>

    <div class="rb-card">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('operational-items.browse') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama atau kategori barang">
                    </div>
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
                    <a href="{{ route('operational-items.browse') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($items->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-boxes" title="Tidak ada barang operasional" text="Belum ada barang operasional yang sesuai dengan filter pencarian." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th class="text-end">Stok Saat Ini</th>
                            <th class="text-end">Stok Minimum</th>
                            <th>Status Stok</th>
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
                                            <small><span class="rb-code">{{ $item->code }}</span> · per {{ $item->unit }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $item->category ?: '-' }}</td>
                                <td class="text-end"><strong>{{ $item->current_stock }}</strong> {{ $item->unit }}</td>
                                <td class="text-end">{{ $item->minimum_stock }} {{ $item->unit }}</td>
                                <td><x-badge :tone="$item->stock_status_tone">{{ $item->stock_status_label }}</x-badge></td>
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
