@extends('layouts.app')

@section('title', 'Pengadaan Barang')
@section('breadcrumb', 'Pengadaan Barang')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Pengadaan Barang</h1>
            <p>Catat pembelian barang operasional dan penerimaan barang dari pemasok.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('procurements.create') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-plus-lg"></i> Buat Pengadaan
            </a>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Total Pengadaan" :value="$counts['all']" hint="Seluruh transaksi pengadaan" icon="bi-box-seam" tone="primary" />
        <x-stat-card label="Menunggu Penerimaan" :value="$counts['pending']" hint="Belum ada barang diterima" icon="bi-hourglass-split" tone="amber" />
        <x-stat-card label="Diterima Sebagian" :value="$counts['partial']" hint="Masih ada sisa barang belum datang" icon="bi-truck" tone="blue" />
        <x-stat-card label="Diterima Lengkap" :value="$counts['received']" hint="Seluruh barang sudah masuk stok" icon="bi-check2-circle" tone="green" />
    </div>

    <div class="rb-card" style="margin-top: 18px;">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('procurements.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Kode PO atau nama pemasok">
                    </div>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu_penerimaan" @selected(request('status') === 'menunggu_penerimaan')>Menunggu Penerimaan</option>
                        <option value="diterima_sebagian" @selected(request('status') === 'diterima_sebagian')>Diterima Sebagian</option>
                        <option value="diterima" @selected(request('status') === 'diterima')>Diterima</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('procurements.index') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($procurements->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-box-seam" title="Belum ada pengadaan" text="Buat pengadaan baru untuk mencatat pembelian barang dari pemasok.">
                    <a href="{{ route('procurements.create') }}" class="btn-rb btn-rb-primary"><i class="bi bi-plus-lg"></i> Buat Pengadaan</a>
                </x-empty-state>
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pemasok</th>
                            <th>Tanggal</th>
                            <th class="text-center">Item</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($procurements as $procurement)
                            <tr>
                                <td><span class="rb-code">{{ $procurement->code }}</span></td>
                                <td><strong>{{ $procurement->supplier?->supplier_name ?? '-' }}</strong></td>
                                <td>
                                    {{ $procurement->procurement_date?->format('d/m/Y') }}
                                    @if ($procurement->received_at)
                                        <div class="cell-sub">Diterima {{ $procurement->received_at->format('d/m/Y H:i') }}</div>
                                    @endif
                                </td>
                                <td class="text-center">{{ $procurement->details_count }}</td>
                                <td><x-badge :tone="$procurement->status_tone">{{ $procurement->status_label }}</x-badge></td>
                                <td>{{ $procurement->user?->full_name ?? '-' }}</td>
                                <td class="text-end">
                                    <div class="cell-actions">
                                        <a href="{{ route('procurements.show', $procurement) }}" class="btn-rb btn-rb-soft btn-rb-sm">
                                            Detail
                                        </a>
                                        @unless ($procurement->isFullyReceived())
                                            <a href="{{ route('procurements.receive.form', $procurement) }}" class="btn-rb btn-rb-primary btn-rb-sm">
                                                Terima
                                            </a>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $procurements->firstItem() }}–{{ $procurements->lastItem() }} dari {{ $procurements->total() }} pengadaan</span>
                {{ $procurements->links() }}
            </div>
        @endif
    </div>
@endsection
