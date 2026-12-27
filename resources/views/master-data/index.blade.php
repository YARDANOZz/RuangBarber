@extends('layouts.app')

@section('title', 'Master Data')
@section('breadcrumb', 'Master Data')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Master Data</h1>
            <p>Kelola data induk barang operasional, produk grooming, pemasok, dan staf Ruang Barber.</p>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Barang Operasional" :value="$summary['operational_items']" :hint="$summary['operational_low'] . ' stok menipis'" icon="bi-boxes" tone="primary" :href="route('operational-items.index')" />
        <x-stat-card label="Produk Grooming" :value="$summary['grooming_products']" :hint="$summary['grooming_low'] . ' stok menipis'" icon="bi-droplet-half" tone="green" :href="route('grooming-products.index')" />
        <x-stat-card label="Pemasok" :value="$summary['suppliers']" hint="Pemasok terdaftar" icon="bi-truck" tone="blue" :href="route('suppliers.index')" />
        <x-stat-card label="Staf" :value="$summary['staff']" :hint="$summary['staff_active'] . ' aktif · ' . $summary['kapster_accounts'] . ' akun kapster'" icon="bi-people" tone="violet" :href="route('staff.index')" />
    </div>

    <div class="rb-hub-grid" style="margin-top: 18px;">
        <a href="{{ route('operational-items.index') }}" class="rb-hub-card">
            <span class="rb-hub-icon"><i class="bi bi-boxes"></i></span>
            <div style="flex: 1;">
                <h3>Barang Operasional</h3>
                <p>Peralatan dan bahan habis pakai untuk kebutuhan operasional barbershop.</p>
                <div class="rb-hub-meta">
                    <x-badge tone="primary">{{ $summary['operational_items'] }} item</x-badge>
                    @if ($summary['operational_low'] > 0)
                        <x-badge tone="warning">{{ $summary['operational_low'] }} menipis</x-badge>
                    @endif
                </div>
            </div>
            <i class="bi bi-arrow-right rb-hub-arrow"></i>
        </a>

        <a href="{{ route('grooming-products.index') }}" class="rb-hub-card">
            <span class="rb-hub-icon"><i class="bi bi-droplet-half"></i></span>
            <div style="flex: 1;">
                <h3>Produk Grooming</h3>
                <p>Produk perawatan yang dijual di POS dan ditampilkan di halaman utama.</p>
                <div class="rb-hub-meta">
                    <x-badge tone="success">{{ $summary['grooming_products'] }} produk</x-badge>
                    @if ($summary['grooming_low'] > 0)
                        <x-badge tone="warning">{{ $summary['grooming_low'] }} menipis</x-badge>
                    @endif
                </div>
            </div>
            <i class="bi bi-arrow-right rb-hub-arrow"></i>
        </a>

        <a href="{{ route('suppliers.index') }}" class="rb-hub-card">
            <span class="rb-hub-icon"><i class="bi bi-truck"></i></span>
            <div style="flex: 1;">
                <h3>Pemasok</h3>
                <p>Data pemasok barang operasional yang digunakan pada transaksi pengadaan.</p>
                <div class="rb-hub-meta">
                    <x-badge tone="info">{{ $summary['suppliers'] }} pemasok</x-badge>
                </div>
            </div>
            <i class="bi bi-arrow-right rb-hub-arrow"></i>
        </a>

        <a href="{{ route('staff.index') }}" class="rb-hub-card">
            <span class="rb-hub-icon"><i class="bi bi-people"></i></span>
            <div style="flex: 1;">
                <h3>Staf &amp; Akun Kapster</h3>
                <p>Data staf barbershop beserta akun login kapster untuk absensi dan pemakaian barang.</p>
                <div class="rb-hub-meta">
                    <x-badge tone="primary">{{ $summary['staff_active'] }} aktif</x-badge>
                    <x-badge tone="neutral">{{ $summary['kapster_accounts'] }} akun kapster</x-badge>
                </div>
            </div>
            <i class="bi bi-arrow-right rb-hub-arrow"></i>
        </a>
    </div>
@endsection
