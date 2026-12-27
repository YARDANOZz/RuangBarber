@extends('layouts.app')

@section('title', 'Laporan Stok')
@section('breadcrumb', 'Laporan / Stok')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Laporan Stok — {{ $period_label }}</h1>
            <p>Stok awal, mutasi masuk/keluar, dan stok akhir setiap barang pada periode {{ $period_label }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('reports.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Semua Laporan
            </a>
            <a href="{{ route('reports.stock.pdf', ['month' => $month, 'year' => $year]) }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
        </div>
    </div>

    @include('reports._filter', ['action' => route('reports.stock'), 'pdfRoute' => 'reports.stock.pdf'])

    <div class="rb-report-summary" style="margin-top: 18px;">
        <div class="rb-report-stat">
            <span>Stok Awal</span>
            <strong>{{ number_format($totals['opening'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Total Masuk</span>
            <strong class="text-success">+{{ number_format($totals['in'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Total Keluar</span>
            <strong class="text-danger">-{{ number_format($totals['out'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Stok Akhir</span>
            <strong>{{ number_format($totals['closing'], 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="rb-table-card">
        <div class="rb-card-head" style="padding: 20px 20px 0;">
            <div>
                <h2>Rekapitulasi Stok per Barang</h2>
                <p>Keluar = pemakaian operasional + penjualan. Stok akhir dihitung pada akhir periode.</p>
            </div>
        </div>
        @if (empty($rows))
            <div class="p-4">
                <x-empty-state icon="bi-boxes" title="Belum ada data produk" text="Tambahkan barang atau produk terlebih dahulu." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Tipe</th>
                            <th>Satuan</th>
                            <th class="text-end">Stok Awal</th>
                            <th class="text-end">Masuk</th>
                            <th class="text-end">Keluar (Ops)</th>
                            <th class="text-end">Keluar (Jual)</th>
                            <th class="text-end">Total Keluar</th>
                            <th class="text-end">Stok Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td><span class="rb-code">{{ $row['product']->code }}</span></td>
                                <td>
                                    <strong>{{ $row['product']->product_name }}</strong>
                                    @if ($row['product']->trashed())
                                        <span class="rb-badge rb-badge-neutral ms-1">Dihapus</span>
                                    @endif
                                </td>
                                <td>{{ $row['product']->type_label }}</td>
                                <td>{{ $row['product']->unit }}</td>
                                <td class="text-end">{{ number_format($row['opening'], 0, ',', '.') }}</td>
                                <td class="text-end text-success">+{{ number_format($row['in'], 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($row['out_operational'], 0, ',', '.') }}</td>
                                <td class="text-end">{{ number_format($row['out_sales'], 0, ',', '.') }}</td>
                                <td class="text-end text-danger">-{{ number_format($row['out'], 0, ',', '.') }}</td>
                                <td class="text-end"><strong>{{ number_format($row['closing'], 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4"><strong>Total</strong></td>
                            <td class="text-end"><strong>{{ number_format($totals['opening'], 0, ',', '.') }}</strong></td>
                            <td class="text-end"><strong>{{ number_format($totals['in'], 0, ',', '.') }}</strong></td>
                            <td class="text-end"><strong>{{ number_format($totals['out_operational'], 0, ',', '.') }}</strong></td>
                            <td class="text-end"><strong>{{ number_format($totals['out_sales'], 0, ',', '.') }}</strong></td>
                            <td class="text-end"><strong>{{ number_format($totals['out'], 0, ',', '.') }}</strong></td>
                            <td class="text-end"><strong>{{ number_format($totals['closing'], 0, ',', '.') }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        <div class="rb-card-head" style="padding: 20px 20px 0;">
            <div>
                <h2>Daftar Mutasi Stok Periode {{ $period_label }}</h2>
                <p>{{ $movements->count() }} mutasi tercatat pada periode ini.</p>
            </div>
        </div>
        @if ($movements->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-arrow-left-right" title="Tidak ada mutasi" text="Tidak ada mutasi stok pada periode ini." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Barang</th>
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
                                    <strong>{{ $movement->product?->product_name ?? 'Produk dihapus' }}</strong>
                                    @if ($movement->product)
                                        <div class="cell-sub">{{ $movement->product->code }}</div>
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
        @endif
    </div>
@endsection
