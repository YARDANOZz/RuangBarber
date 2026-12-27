@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('breadcrumb', 'Laporan / Penjualan')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Laporan Penjualan — {{ $period_label }}</h1>
            <p>Rekap transaksi POS produk grooming pada periode {{ $period_label }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('reports.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Semua Laporan
            </a>
            <a href="{{ route('reports.sales.pdf', ['month' => $month, 'year' => $year]) }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
        </div>
    </div>

    @include('reports._filter', ['action' => route('reports.sales'), 'pdfRoute' => 'reports.sales.pdf'])

    <div class="rb-report-summary" style="margin-top: 18px;">
        <div class="rb-report-stat">
            <span>Jumlah Transaksi</span>
            <strong>{{ number_format($summary['transactions'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Total Item Terjual</span>
            <strong>{{ number_format($summary['items'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Total Omzet</span>
            <strong>Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Rata-rata / Transaksi</span>
            <strong>Rp {{ number_format($summary['transactions'] > 0 ? $summary['revenue'] / $summary['transactions'] : 0, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="rb-table-card">
        <div class="rb-card-head" style="padding: 20px 20px 0;">
            <div>
                <h2>Rincian Penjualan</h2>
                <p>Setiap baris mewakili satu produk dalam satu transaksi.</p>
            </div>
        </div>
        @if (empty($rows))
            <div class="p-4">
                <x-empty-state icon="bi-receipt" title="Tidak ada penjualan" text="Belum ada transaksi penjualan pada periode {{ $period_label }}." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td><span class="rb-code">{{ $row['code'] }}</span></td>
                                <td>{{ $row['sale_date']?->format('d/m/Y H:i') }}</td>
                                <td><strong>{{ $row['product_name'] }}</strong></td>
                                <td class="text-end">{{ $row['quantity'] }}</td>
                                <td class="text-end">Rp {{ number_format($row['selling_price'], 0, ',', '.') }}</td>
                                <td class="text-end"><strong>Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3"><strong>Total</strong></td>
                            <td class="text-end"><strong>{{ number_format($summary['items'], 0, ',', '.') }}</strong></td>
                            <td></td>
                            <td class="text-end"><strong>Rp {{ number_format($summary['revenue'], 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

    @if ($best_sellers->isNotEmpty())
        <div class="rb-card" style="margin-top: 18px;">
            <div class="rb-card-head">
                <div>
                    <h2>Produk Terlaris</h2>
                    <p>Lima produk dengan kuantitas terjual tertinggi pada periode ini.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <div class="rb-table-wrap">
                    <table class="rb-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Produk</th>
                                <th class="text-end">Qty Terjual</th>
                                <th class="text-end">Total Penjualan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($best_sellers as $index => $best)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $best['product_name'] }}</strong></td>
                                    <td class="text-end">{{ $best['quantity'] }}</td>
                                    <td class="text-end"><strong>Rp {{ number_format($best['subtotal'], 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection
