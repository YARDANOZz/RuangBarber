@extends('layouts.app')

@section('title', 'Riwayat Penjualan')
@section('breadcrumb', 'Penjualan / POS / Riwayat')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Riwayat Penjualan</h1>
            <p>Daftar transaksi penjualan produk grooming dari POS.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('pos.index') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-cart3"></i> Buka POS
            </a>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Transaksi Hari Ini" :value="$today['transactions']" hint="Total transaksi POS hari ini" icon="bi-receipt" tone="primary" />
        <x-stat-card label="Omzet Hari Ini" value="Rp {{ number_format($today['revenue'], 0, ',', '.') }}" hint="Total penjualan hari ini" icon="bi-cash-stack" tone="green" />
        <x-stat-card label="Transaksi Bulan Ini" :value="$month['transactions']" hint="Total transaksi bulan berjalan" icon="bi-calendar2-week" tone="blue" />
        <x-stat-card label="Omzet Bulan Ini" value="Rp {{ number_format($month['revenue'], 0, ',', '.') }}" hint="Total penjualan bulan berjalan" icon="bi-graph-up-arrow" tone="violet" />
    </div>

    <div class="rb-card" style="margin-top: 18px;">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('sales.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Kode TRX atau nama kasir">
                    </div>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="date">Tanggal</label>
                    <input type="date" id="date" name="date" value="{{ request('date') }}" class="form-control">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('sales.index') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($sales->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-receipt" title="Belum ada transaksi" text="Transaksi penjualan yang dicatat melalui POS akan muncul di sini.">
                    <a href="{{ route('pos.index') }}" class="btn-rb btn-rb-primary"><i class="bi bi-cart3"></i> Buka POS</a>
                </x-empty-state>
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th class="text-center">Total Item</th>
                            <th class="text-end">Total Belanja</th>
                            <th class="text-end">Dibayar</th>
                            <th class="text-end">Kembalian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sales as $sale)
                            <tr>
                                <td><span class="rb-code">{{ $sale->code }}</span></td>
                                <td>{{ $sale->sale_date?->format('d/m/Y H:i') }}</td>
                                <td>{{ $sale->user?->full_name ?? '-' }}</td>
                                <td class="text-center">{{ (int) ($sale->details_sum_quantity ?? 0) }}</td>
                                <td class="text-end"><strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong></td>
                                <td class="text-end">Rp {{ number_format($sale->payment_amount, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <div class="cell-actions">
                                        <a href="{{ route('sales.show', $sale) }}" class="btn-rb btn-rb-icon" title="Detail" aria-label="Detail {{ $sale->code }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('sales.receipt', $sale) }}" class="btn-rb btn-rb-icon" title="Struk" aria-label="Struk {{ $sale->code }}">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $sales->firstItem() }}–{{ $sales->lastItem() }} dari {{ $sales->total() }} transaksi</span>
                {{ $sales->links() }}
            </div>
        @endif
    </div>
@endsection
