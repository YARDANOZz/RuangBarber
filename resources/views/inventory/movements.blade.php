@extends('layouts.app')

@section('title', 'Riwayat Mutasi Stok')
@section('breadcrumb', 'Manajemen Stok / Riwayat Mutasi')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Riwayat Mutasi Stok</h1>
            <p>Seluruh perubahan stok dari pengadaan, pemakaian operasional, dan penjualan POS.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('inventory.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Manajemen Stok
            </a>
        </div>
    </div>

    <div class="rb-tabs">
        <a href="{{ route('inventory.movements', array_filter(['search' => request('search')])) }}" class="rb-tab {{ ! request('type') ? 'active' : '' }}">
            Semua <span class="ms-1">({{ array_sum($typeCounts) }})</span>
        </a>
        <a href="{{ route('inventory.movements', array_filter(['type' => 'masuk', 'search' => request('search')])) }}" class="rb-tab {{ request('type') === 'masuk' ? 'active' : '' }}">
            Stok Masuk ({{ $typeCounts['masuk'] }})
        </a>
        <a href="{{ route('inventory.movements', array_filter(['type' => 'keluar', 'search' => request('search')])) }}" class="rb-tab {{ request('type') === 'keluar' ? 'active' : '' }}">
            Penggunaan Operasional ({{ $typeCounts['keluar'] }})
        </a>
        <a href="{{ route('inventory.movements', array_filter(['type' => 'penjualan', 'search' => request('search')])) }}" class="rb-tab {{ request('type') === 'penjualan' ? 'active' : '' }}">
            Penjualan ({{ $typeCounts['penjualan'] }})
        </a>
    </div>

    <div class="rb-card">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('inventory.movements') }}" class="rb-filter-bar">
                @if (request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Produk, pengguna, atau keterangan">
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-search"></i> Cari</button>
                    <a href="{{ route('inventory.movements', array_filter(['type' => request('type')])) }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($movements->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-arrow-left-right" title="Belum ada mutasi" text="Mutasi stok akan muncul setelah ada pengadaan, pemakaian, atau penjualan." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Produk</th>
                            <th>Tipe</th>
                            <th>Referensi</th>
                            <th>Keterangan</th>
                            <th>Pengguna</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movements as $movement)
                            <tr>
                                <td>{{ $movement->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($movement->product)
                                        <a href="{{ route('inventory.show', $movement->product) }}" class="fw-semibold">{{ $movement->product->product_name }}</a>
                                        <div class="cell-sub"><span class="rb-code">{{ $movement->product->code }}</span></div>
                                    @else
                                        <span class="text-muted">Produk dihapus</span>
                                    @endif
                                </td>
                                <td><x-badge :tone="$movement->type_tone">{{ $movement->type_label }}</x-badge></td>
                                <td>{{ $movement->reference_label }}</td>
                                <td>{{ $movement->notes ?: '-' }}</td>
                                <td>{{ $movement->user?->full_name ?? 'Sistem' }}</td>
                                <td class="text-end">
                                    <strong class="{{ $movement->is_incoming ? 'text-success' : 'text-danger' }}">
                                        {{ $movement->is_incoming ? '+' : '-' }}{{ $movement->quantity }}
                                    </strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $movements->firstItem() }}–{{ $movements->lastItem() }} dari {{ $movements->total() }} mutasi</span>
                {{ $movements->links() }}
            </div>
        @endif
    </div>
@endsection
