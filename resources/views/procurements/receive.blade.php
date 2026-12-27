@extends('layouts.app')

@section('title', 'Terima Barang Pengadaan')
@section('breadcrumb', 'Pengadaan Barang / ' . $procurement->code . ' / Terima')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Terima Barang <span class="rb-code">{{ $procurement->code }}</span></h1>
            <p>Masukkan jumlah barang yang diterima. Penerimaan sebagian diperbolehkan; sisa barang dapat diterima kemudian.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('procurements.show', $procurement) }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="rb-card" style="margin-bottom: 18px;">
        <div class="rb-card-body">
            <div class="row g-3" style="font-size: 0.86rem;">
                <div class="col-md-4">
                    <div class="text-muted">Pemasok</div>
                    <strong>{{ $procurement->supplier?->supplier_name ?? '-' }}</strong>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Tanggal Pengadaan</div>
                    <strong>{{ $procurement->procurement_date?->format('d/m/Y') }}</strong>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Status Saat Ini</div>
                    <x-badge :tone="$procurement->status_tone">{{ $procurement->status_label }}</x-badge>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" style="font-size: 0.85rem;">
            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('procurements.receive', $procurement) }}" novalidate>
        @csrf

        <div class="rb-table-card">
            @if ($procurement->details->isEmpty())
                <div class="p-4">
                    <x-empty-state icon="bi-box" title="Tidak ada item" text="Pengadaan ini tidak memiliki detail barang." />
                </div>
            @else
                <div class="rb-table-wrap">
                    <table class="rb-table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th class="text-end">Dipesan</th>
                                <th class="text-end">Sudah Diterima</th>
                                <th class="text-end">Sisa</th>
                                <th style="width: 170px;">Jumlah Diterima Sekarang</th>
                                <th class="text-end">Harga Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($procurement->details as $detail)
                                <tr>
                                    <td>
                                        <strong>{{ $detail->product?->product_name ?? 'Barang dihapus' }}</strong>
                                        <div class="cell-sub">Satuan {{ $detail->product?->unit ?? '-' }}</div>
                                    </td>
                                    <td class="text-end">{{ $detail->ordered_quantity }}</td>
                                    <td class="text-end">{{ $detail->received_quantity }}</td>
                                    <td class="text-end">
                                        <strong>{{ $detail->remaining_quantity }}</strong>
                                    </td>
                                    <td>
                                        @if ($detail->remaining_quantity > 0)
                                            <input type="number"
                                                   name="received[{{ $detail->id_procurement_detail }}]"
                                                   value="{{ old('received.' . $detail->id_procurement_detail, 0) }}"
                                                   min="0" max="{{ $detail->remaining_quantity }}" step="1"
                                                   class="form-control @error('received.' . $detail->id_procurement_detail) is-invalid @enderror"
                                                   aria-label="Jumlah diterima {{ $detail->product?->product_name ?? 'barang' }}">
                                            @error('received.' . $detail->id_procurement_detail)
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Maks. {{ $detail->remaining_quantity }}</div>
                                        @else
                                            <span class="rb-badge rb-badge-success">Lengkap</span>
                                        @endif
                                    </td>
                                    <td class="text-end">Rp {{ number_format($detail->purchase_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span class="text-muted" style="font-size: 0.82rem;">
                        <i class="bi bi-info-circle me-1"></i> Isi 0 untuk barang yang belum diterima. Minimal satu barang harus diterima.
                    </span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('procurements.show', $procurement) }}" class="btn-rb btn-rb-outline">Batal</a>
                        <button type="submit" class="btn-rb btn-rb-primary">
                            <i class="bi bi-check2"></i> Simpan Penerimaan
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </form>
@endsection
