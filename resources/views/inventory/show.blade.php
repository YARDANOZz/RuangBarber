@extends('layouts.app')

@section('title', 'Detail Stok')
@section('breadcrumb', 'Manajemen Stok / ' . $product->product_name)

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Detail Stok</h1>
            <p>Riwayat masuk dan keluar untuk {{ $product->product_name }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('inventory.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('inventory.movements', ['search' => $product->product_name]) }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left-right"></i> Semua Mutasi
            </a>
        </div>
    </div>

    <div class="rb-dash-grid">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Informasi Produk</h2>
                    <p>Data master dan status stok saat ini.</p>
                </div>
                <x-badge :tone="$product->stock_status_tone">{{ $product->stock_status_label }}</x-badge>
            </div>
            <div class="rb-card-body">
                <div class="d-flex gap-3 align-items-start mb-3">
                    @if ($product->photo)
                        <img src="{{ $product->photo_url }}" alt="{{ $product->product_name }}" class="rb-thumb" style="width: 84px; height: 84px;">
                    @else
                        <span class="rb-thumb rb-thumb-empty" style="width: 84px; height: 84px; font-size: 1.6rem;">
                            <i class="bi {{ $product->is_grooming ? 'bi-droplet-half' : 'bi-box' }}"></i>
                        </span>
                    @endif
                    <div>
                        <h3 class="font-head" style="font-size: 1.1rem; font-weight: 800; margin-bottom: 4px;">{{ $product->product_name }}</h3>
                        <div class="d-flex flex-wrap gap-1">
                            <x-badge tone="primary">{{ $product->type_label }}</x-badge>
                            @if ($product->category)
                                <x-badge tone="neutral">{{ $product->category }}</x-badge>
                            @endif
                            <x-badge :tone="$product->status === 'active' ? 'success' : 'neutral'">{{ $product->status_label }}</x-badge>
                        </div>
                    </div>
                </div>

                @if ($product->description)
                    <p class="text-muted" style="font-size: 0.86rem;">{{ $product->description }}</p>
                @endif

                <dl class="rb-kv mb-0">
                    <dt>Kode Produk</dt>
                    <dd><span class="rb-code">{{ $product->code }}</span></dd>
                    <dt>Satuan</dt>
                    <dd>{{ $product->unit }}</dd>
                    <dt>Harga Beli</dt>
                    <dd>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</dd>
                    @if ($product->is_grooming)
                        <dt>Harga Jual</dt>
                        <dd>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</dd>
                    @endif
                    <dt>Stok Saat Ini</dt>
                    <dd>{{ $product->current_stock }} {{ $product->unit }}</dd>
                    <dt>Stok Minimum</dt>
                    <dd>{{ $product->minimum_stock }} {{ $product->unit }}</dd>
                </dl>
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Ringkasan Mutasi</h2>
                    <p>Akumulasi seluruh mutasi yang tercatat.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <div class="rb-att-grid">
                    <div class="rb-att-tile">
                        <span>Masuk</span>
                        <strong class="text-success">+{{ $summary['in'] }}</strong>
                    </div>
                    <div class="rb-att-tile">
                        <span>Keluar</span>
                        <strong class="text-warning">-{{ $summary['out'] }}</strong>
                    </div>
                    <div class="rb-att-tile">
                        <span>Penjualan</span>
                        <strong class="text-primary">-{{ $summary['sales'] }}</strong>
                    </div>
                </div>
                <div class="rb-summary-box">
                    <div class="rb-summary-row total" style="border-top: none; margin-top: 0; padding-top: 0;">
                        <span>Stok Saat Ini</span>
                        <strong>{{ $product->current_stock }} {{ $product->unit }}</strong>
                    </div>
                </div>
                <p class="text-muted mt-3 mb-0" style="font-size: 0.8rem;">
                    Stok awal tercatat sebagai mutasi masuk dengan referensi "Stok awal". Setiap perubahan stok tercatat pada riwayat mutasi.
                </p>
            </div>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        <div class="rb-card-head" style="padding: 20px 20px 0;">
            <div>
                <h2>Riwayat Mutasi Stok</h2>
                <p>Urutan terbaru di atas.</p>
            </div>
        </div>
        @if ($movements->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-arrow-left-right" title="Belum ada mutasi" text="Mutasi stok akan muncul setelah pengadaan, pemakaian, atau penjualan." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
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
                                <td><x-badge :tone="$movement->type_tone">{{ $movement->type_label }}</x-badge></td>
                                <td>{{ $movement->reference_label }}</td>
                                <td>{{ $movement->notes ?: '-' }}</td>
                                <td>{{ $movement->user?->full_name ?? 'Sistem' }}</td>
                                <td class="text-end">
                                    <strong class="{{ $movement->is_incoming ? 'text-success' : 'text-danger' }}">
                                        {{ $movement->is_incoming ? '+' : '-' }}{{ $movement->quantity }} {{ $product->unit }}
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
