@extends('layouts.app')

@section('title', 'Detail Pengadaan')
@section('breadcrumb', 'Pengadaan Barang / ' . $procurement->code)

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Detail Pengadaan <span class="rb-code">{{ $procurement->code }}</span></h1>
            <p>Ringkasan pesanan, status penerimaan, dan riwayat mutasi stok dari pengadaan ini.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('procurements.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            @unless ($procurement->isFullyReceived())
                <a href="{{ route('procurements.receive.form', $procurement) }}" class="btn-rb btn-rb-primary">
                    <i class="bi bi-box-arrow-in-down"></i> Terima Barang
                </a>
            @endunless
        </div>
    </div>

    <div class="rb-dash-grid">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Item Pengadaan</h2>
                    <p>{{ $procurement->details->count() }} item dipesan dari {{ $procurement->supplier?->supplier_name ?? '-' }}.</p>
                </div>
                <x-badge :tone="$procurement->status_tone">{{ $procurement->status_label }}</x-badge>
            </div>
            <div class="rb-card-body p-0">
                <div class="rb-table-wrap">
                    <table class="rb-table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th class="text-end">Dipesan</th>
                                <th class="text-end">Diterima</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($procurement->details as $detail)
                                <tr>
                                    <td>
                                        <strong>{{ $detail->product?->product_name ?? 'Barang dihapus' }}</strong>
                                        <div class="cell-sub">
                                            Satuan {{ $detail->product?->unit ?? '-' }}
                                            @if ($detail->remaining_quantity > 0)
                                                · Sisa {{ $detail->remaining_quantity }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end">{{ $detail->ordered_quantity }}</td>
                                    <td class="text-end">
                                        <strong>{{ $detail->received_quantity }}</strong>
                                    </td>
                                    <td class="text-end">Rp {{ number_format($detail->purchase_price, 0, ',', '.') }}</td>
                                    <td class="text-end"><strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    <div class="rb-summary-box">
                        <div class="rb-summary-row">
                            <span>Total Dipesan</span>
                            <strong>Rp {{ number_format($procurement->total, 0, ',', '.') }}</strong>
                        </div>
                        <div class="rb-summary-row">
                            <span>Nilai Sudah Diterima</span>
                            <strong>Rp {{ number_format($procurement->total_received, 0, ',', '.') }}</strong>
                        </div>
                        <div class="rb-summary-row total">
                            <span>Sisa Belum Diterima</span>
                            <strong>Rp {{ number_format(max(0, $procurement->total - $procurement->total_received), 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Informasi</h2>
                    <p>Metadata transaksi pengadaan.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <dl class="rb-kv mb-0">
                    <dt>Kode Pengadaan</dt>
                    <dd><span class="rb-code">{{ $procurement->code }}</span></dd>
                    <dt>Pemasok</dt>
                    <dd>{{ $procurement->supplier?->supplier_name ?? '-' }}</dd>
                    <dt>Telepon Pemasok</dt>
                    <dd>{{ $procurement->supplier?->phone ?? '-' }}</dd>
                    <dt>Tanggal Pengadaan</dt>
                    <dd>{{ $procurement->procurement_date?->format('d/m/Y') }}</dd>
                    <dt>Status</dt>
                    <dd><x-badge :tone="$procurement->status_tone">{{ $procurement->status_label }}</x-badge></dd>
                    <dt>Dibuat Oleh</dt>
                    <dd>{{ $procurement->user?->full_name ?? '-' }}</dd>
                    <dt>Dibuat Pada</dt>
                    <dd>{{ $procurement->created_at?->format('d/m/Y H:i') ?? '-' }}</dd>
                    <dt>Penerimaan Terakhir</dt>
                    <dd>{{ $procurement->received_at?->format('d/m/Y H:i') ?? 'Belum ada penerimaan' }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="rb-card" style="margin-top: 18px;">
        <div class="rb-card-head">
            <div>
                <h2>Riwayat Penerimaan Barang</h2>
                <p>Mutasi stok masuk yang dihasilkan dari pengadaan ini.</p>
            </div>
        </div>
        <div class="rb-card-body">
            @if ($movements->isEmpty())
                <x-empty-state icon="bi-box-arrow-in-down" title="Belum ada penerimaan" text="Barang belum diterima. Stok akan bertambah setelah penerimaan dicatat." />
            @else
                <div class="rb-mini-list">
                    @foreach ($movements as $movement)
                        <div class="rb-mini-item">
                            <span class="rb-mini-icon tone-success"><i class="bi bi-arrow-down-left"></i></span>
                            <div class="rb-mini-body">
                                <strong>{{ $movement->notes ?: 'Penerimaan pengadaan' }}</strong>
                                <small>{{ $movement->created_at?->format('d/m/Y H:i') }} · oleh {{ $movement->user?->full_name ?? 'Sistem' }}</small>
                            </div>
                            <div class="rb-mini-meta">
                                <strong>+{{ $movement->quantity }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
