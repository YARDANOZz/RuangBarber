@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Halo, {{ auth()->user()->full_name }} 👋</h1>
            <p>Ringkasan operasional Ruang Barber hari ini, {{ now()->translatedFormat('l, d F Y') }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('pos.index') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-cart3"></i> Buka POS
            </a>
            <a href="{{ route('procurements.create') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-plus-lg"></i> Pengadaan Baru
            </a>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Barang Operasional" :value="$stats['operational_items']" hint="Total item operasional aktif" icon="bi-boxes" tone="primary" :href="route('operational-items.index')" />
        <x-stat-card label="Produk Grooming" :value="$stats['grooming_products']" hint="Produk siap dijual di POS" icon="bi-droplet-half" tone="green" :href="route('grooming-products.index')" />
        <x-stat-card label="Stok Menipis" :value="$stats['low_stock']" hint="Mencapai / di bawah stok minimum" icon="bi-exclamation-triangle" tone="amber" :href="route('inventory.index', ['stock' => 'low'])" />
        <x-stat-card label="Pengadaan Pending" :value="$stats['pending_procurements']" hint="Total {{ $stats['procurements'] }} pengadaan tercatat" icon="bi-box-seam" tone="blue" :href="route('procurements.index')" />
        <x-stat-card label="Total Penjualan" value="Rp {{ number_format($stats['sales_revenue'], 0, ',', '.') }}" hint="{{ $stats['sales'] }} transaksi tercatat" icon="bi-receipt" tone="violet" :href="route('sales.index')" />
        <x-stat-card label="Staf Aktif" :value="$stats['active_staff']" hint="Dari {{ $stats['staff'] }} total staf terdaftar" icon="bi-people" tone="primary" :href="route('staff.index')" />
    </div>

    <div class="rb-dash-grid">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Penjualan 7 Hari Terakhir</h2>
                    <p>Total nilai transaksi POS per hari.</p>
                </div>
                <a href="{{ route('reports.sales') }}" class="btn-rb btn-rb-soft btn-rb-sm">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
            </div>
            <div class="rb-card-body">
                @if ($chartMax > 0)
                    <div class="rb-chart">
                        @foreach ($chart as $point)
                            <div class="rb-chart-col {{ $point['date']->isToday() ? 'is-today' : '' }}" title="{{ $point['label'] }}: Rp {{ number_format($point['total'], 0, ',', '.') }} ({{ $point['transactions'] }} transaksi)">
                                <div class="rb-chart-bar-wrap">
                                    <span class="rb-chart-value">{{ $point['total'] > 0 ? 'Rp ' . number_format($point['total'] / 1000, 0, ',', '.') . 'rb' : '-' }}</span>
                                    <div class="rb-chart-bar" style="height: {{ $point['height'] }}%;"></div>
                                </div>
                                <span class="rb-chart-label">{{ $point['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rb-chart-empty">Belum ada penjualan dalam 7 hari terakhir.</div>
                @endif
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Kehadiran Hari Ini</h2>
                    <p>{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <a href="{{ route('attendance.index') }}" class="btn-rb btn-rb-soft btn-rb-sm">
                    Detail <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="rb-card-body">
                <div class="rb-att-grid">
                    <div class="rb-att-tile">
                        <span>Hadir</span>
                        <strong>{{ $attendanceSummary['present'] }}/{{ $attendanceSummary['total_staff'] }}</strong>
                    </div>
                    <div class="rb-att-tile">
                        <span>Bekerja</span>
                        <strong>{{ $attendanceSummary['working'] }}</strong>
                    </div>
                    <div class="rb-att-tile">
                        <span>Tidak Hadir</span>
                        <strong>{{ $attendanceSummary['absent'] }}</strong>
                    </div>
                </div>

                @if ($todayAttendances->isNotEmpty())
                    <div class="rb-mini-list">
                        @foreach ($todayAttendances as $attendance)
                            <div class="rb-mini-item">
                                <span class="rb-mini-icon tone-success"><i class="bi bi-person-check"></i></span>
                                <div class="rb-mini-body">
                                    <strong>{{ $attendance->staff?->staff_name ?? 'Staf' }}</strong>
                                    <small>Check-in {{ $attendance->check_in_time }}{{ $attendance->check_out ? ' · Check-out ' . $attendance->check_out_time : '' }}</small>
                                </div>
                                <div class="rb-mini-meta">
                                    <x-badge :tone="$attendance->status_tone">{{ $attendance->status_label }}</x-badge>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($absentStaff->isNotEmpty())
                    <div class="rb-mini-list" style="margin-top: 12px;">
                        @foreach ($absentStaff->take(4) as $staff)
                            <div class="rb-mini-item">
                                <span class="rb-mini-icon tone-warning"><i class="bi bi-person-dash"></i></span>
                                <div class="rb-mini-body">
                                    <strong>{{ $staff->staff_name }}</strong>
                                    <small>Belum check-in hari ini</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="rb-dash-grid-2">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Stok Menipis</h2>
                    <p>Barang yang mencapai atau di bawah stok minimum.</p>
                </div>
                <a href="{{ route('inventory.index', ['stock' => 'low']) }}" class="btn-rb btn-rb-soft btn-rb-sm">
                    Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="rb-card-body">
                @forelse ($lowStockProducts as $product)
                    <div class="rb-mini-item">
                        <span class="rb-mini-icon tone-{{ $product->stock_status_tone }}">
                            <i class="bi bi-exclamation-triangle"></i>
                        </span>
                        <div class="rb-mini-body">
                            <strong>{{ $product->product_name }}</strong>
                            <small>{{ $product->type_label }} · min. {{ $product->minimum_stock }} {{ $product->unit }}</small>
                        </div>
                        <div class="rb-mini-meta">
                            <strong>{{ $product->current_stock }} {{ $product->unit }}</strong>
                            <x-badge :tone="$product->stock_status_tone">{{ $product->stock_status_label }}</x-badge>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bi-check2-circle" title="Stok aman" text="Tidak ada barang yang perlu direstok saat ini." />
                @endforelse
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Aktivitas Stok Terbaru</h2>
                    <p>Mutasi stok terakhir dari pengadaan, pemakaian, dan penjualan.</p>
                </div>
                <a href="{{ route('inventory.movements') }}" class="btn-rb btn-rb-soft btn-rb-sm">
                    Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="rb-card-body">
                @forelse ($recentMovements as $movement)
                    <div class="rb-mini-item">
                        <span class="rb-mini-icon tone-{{ $movement->type_tone }}">
                            <i class="bi {{ $movement->is_incoming ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }}"></i>
                        </span>
                        <div class="rb-mini-body">
                            <strong>{{ $movement->product?->product_name ?? 'Produk dihapus' }}</strong>
                            <small>{{ $movement->type_label }} · {{ $movement->reference_label }} · {{ $movement->user?->full_name ?? 'Sistem' }}</small>
                        </div>
                        <div class="rb-mini-meta">
                            <strong>{{ $movement->is_incoming ? '+' : '-' }}{{ $movement->quantity }}</strong>
                            {{ $movement->created_at?->format('d/m H:i') }}
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bi-arrow-left-right" title="Belum ada mutasi" text="Mutasi stok akan muncul setelah ada pengadaan, pemakaian, atau penjualan." />
                @endforelse
            </div>
        </div>
    </div>

    <div class="rb-card" style="margin-top: 18px;">
        <div class="rb-card-head">
            <div>
                <h2>Pengadaan Terbaru</h2>
                <p>Status penerimaan barang dari pemasok.</p>
            </div>
            <a href="{{ route('procurements.index') }}" class="btn-rb btn-rb-soft btn-rb-sm">
                Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="rb-card-body p-0">
            @if ($recentProcurements->isEmpty())
                <div class="p-3">
                    <x-empty-state icon="bi-box-seam" title="Belum ada pengadaan" text="Buat pengadaan baru untuk mulai mencatat pembelian barang.">
                        <a href="{{ route('procurements.create') }}" class="btn-rb btn-rb-primary">Buat Pengadaan</a>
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
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentProcurements as $procurement)
                                <tr>
                                    <td><span class="rb-code">{{ $procurement->code }}</span></td>
                                    <td>{{ $procurement->supplier?->supplier_name ?? '-' }}</td>
                                    <td>{{ $procurement->procurement_date?->format('d/m/Y') }}</td>
                                    <td><x-badge :tone="$procurement->status_tone">{{ $procurement->status_label }}</x-badge></td>
                                    <td class="text-end">
                                        <a href="{{ route('procurements.show', $procurement) }}" class="btn-rb btn-rb-soft btn-rb-sm">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
