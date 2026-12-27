@extends('layouts.app')

@section('title', 'Pemasok')
@section('breadcrumb', 'Master Data / Pemasok')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Pemasok</h1>
            <p>Kelola data pemasok barang operasional Ruang Barber.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('master-data.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Master Data
            </a>
            <a href="{{ route('suppliers.create') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-plus-lg"></i> Tambah Pemasok
            </a>
        </div>
    </div>

    <div class="rb-card">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('suppliers.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="search">Cari</label>
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama, telepon, email, atau alamat">
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-funnel"></i> Cari</button>
                    <a href="{{ route('suppliers.index') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($suppliers->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-truck" title="Belum ada pemasok" text="Tambahkan data pemasok untuk digunakan pada transaksi pengadaan barang.">
                    <a href="{{ route('suppliers.create') }}" class="btn-rb btn-rb-primary"><i class="bi bi-plus-lg"></i> Tambah Pemasok</a>
                </x-empty-state>
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Nama Pemasok</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th class="text-center">Pengadaan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suppliers as $supplier)
                            <tr>
                                <td><strong>{{ $supplier->supplier_name }}</strong></td>
                                <td>{{ $supplier->phone ?: '-' }}</td>
                                <td>{{ $supplier->email ?: '-' }}</td>
                                <td>{{ $supplier->address ?: '-' }}</td>
                                <td class="text-center"><x-badge tone="info">{{ $supplier->procurements_count }}</x-badge></td>
                                <td class="text-end">
                                    <div class="cell-actions">
                                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn-rb btn-rb-icon" title="Edit" aria-label="Edit {{ $supplier->supplier_name }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}"
                                              data-confirm="Pemasok {{ $supplier->supplier_name }} akan dihapus. Riwayat pengadaan tetap tersimpan."
                                              data-confirm-title="Hapus pemasok?" data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-rb btn-rb-icon tone-danger" title="Hapus" aria-label="Hapus {{ $supplier->supplier_name }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $suppliers->firstItem() }}–{{ $suppliers->lastItem() }} dari {{ $suppliers->total() }} pemasok</span>
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
@endsection
