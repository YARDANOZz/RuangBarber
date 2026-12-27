@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('breadcrumb', 'Penjualan / POS / ' . $sale->code)

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Detail Penjualan <span class="rb-code">{{ $sale->code }}</span></h1>
            <p>Transaksi tercatat {{ $sale->sale_date?->format('d/m/Y H:i') }} oleh {{ $sale->user?->full_name ?? '-' }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('sales.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('sales.receipt', $sale) }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-printer"></i> Lihat Struk
            </a>
        </div>
    </div>

    <div class="rb-dash-grid">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Item Terjual</h2>
                    <p>{{ $sale->details->count() }} jenis produk pada transaksi ini.</p>
                </div>
            </div>
            <div class="rb-card-body p-0">
                <div class="rb-table-wrap">
                    <table class="rb-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sale->details as $detail)
                                <tr>
                                    <td>
                                        <strong>{{ $detail->product?->product_name ?? 'Produk dihapus' }}</strong>
                                        @if ($detail->product)
                                            <div class="cell-sub"><span class="rb-code">{{ $detail->product->code }}</span></div>
                                        @endif
                                    </td>
                                    <td class="text-end">Rp {{ number_format($detail->selling_price, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $detail->quantity }}</td>
                                    <td class="text-end"><strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    <div class="rb-summary-box">
                        <div class="rb-summary-row">
                            <span>Total Item</span>
                            <strong>{{ $sale->total_items }} item</strong>
                        </div>
                        <div class="rb-summary-row total">
                            <span>Total Belanja</span>
                            <strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="rb-summary-row">
                            <span>Dibayar</span>
                            <strong>Rp {{ number_format($sale->payment_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="rb-summary-row">
                            <span>Kembalian</span>
                            <strong>Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Informasi Transaksi</h2>
                    <p>Metadata transaksi penjualan.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <dl class="rb-kv mb-0">
                    <dt>Kode Transaksi</dt>
                    <dd><span class="rb-code">{{ $sale->code }}</span></dd>
                    <dt>Tanggal</dt>
                    <dd>{{ $sale->sale_date?->format('d/m/Y H:i') }}</dd>
                    <dt>Kasir</dt>
                    <dd>{{ $sale->user?->full_name ?? '-' }}</dd>
                    <dt>Total Item</dt>
                    <dd>{{ $sale->total_items }} item</dd>
                    <dt>Total Belanja</dt>
                    <dd>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</dd>
                    <dt>Dibayar</dt>
                    <dd>Rp {{ number_format($sale->payment_amount, 0, ',', '.') }}</dd>
                    <dt>Kembalian</dt>
                    <dd>Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</dd>
                </dl>
            </div>
        </div>
    </div>
@endsection
