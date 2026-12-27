@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Halo, {{ $staff?->staff_name ?? auth()->user()->full_name }} 👋</h1>
            <p>Catat kehadiran dan pemakaian barang operasional Anda hari ini, {{ now()->translatedFormat('l, d F Y') }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('my-attendance.index') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-calendar2-check"></i> Kehadiran Saya
            </a>
            <a href="{{ route('operational-usage.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-clipboard-minus"></i> Catat Pemakaian
            </a>
        </div>
    </div>

    <div class="rb-card" style="margin-bottom: 18px;">
        <div class="rb-card-body">
            <div class="rb-dash-grid-2" style="margin-top: 0; align-items: center;">
                <div>
                    <div class="rb-att-status mb-2">
                        @if (! $today)
                            <x-badge tone="neutral">Belum Check-in</x-badge>
                        @elseif ($today->status === \App\Models\Attendance::STATUS_WORKING)
                            <x-badge tone="warning">Sedang Bekerja</x-badge>
                        @else
                            <x-badge tone="success">Selesai Bekerja</x-badge>
                        @endif
                    </div>
                    <h2 class="font-head" style="font-size: 1.25rem; font-weight: 800; margin-bottom: 6px;">Kehadiran Hari Ini</h2>
                    @if (! $today)
                        <p class="text-muted mb-0" style="font-size: 0.88rem;">Anda belum melakukan check-in hari ini. Jangan lupa check-in sebelum mulai bekerja.</p>
                    @else
                        <p class="text-muted mb-0" style="font-size: 0.88rem;">
                            Check-in <strong>{{ $today->check_in_time }} WIB</strong>
                            @if ($today->check_out)
                                · Check-out <strong>{{ $today->check_out_time }} WIB</strong> · Durasi <strong>{{ $today->duration ?? '-' }}</strong>
                            @else
                                · Belum check-out
                            @endif
                        </p>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    @if (! $today)
                        <form method="POST" action="{{ route('my-attendance.check-in') }}">
                            @csrf
                            <button type="submit" class="btn-rb btn-rb-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Check-in Sekarang
                            </button>
                        </form>
                    @elseif (! $today->check_out)
                        <form method="POST" action="{{ route('my-attendance.check-out') }}" data-confirm="Pastikan pekerjaan Anda sudah selesai sebelum check-out." data-confirm-title="Check-out sekarang?" data-confirm-button="Ya, Check-out">
                            @csrf
                            <button type="submit" class="btn-rb btn-rb-danger">
                                <i class="bi bi-box-arrow-right"></i> Check-out
                            </button>
                        </form>
                    @else
                        <span class="btn-rb btn-rb-soft disabled"><i class="bi bi-check2-circle"></i> Absensi hari ini selesai</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Hari Hadir Bulan Ini" :value="$monthlySummary['days']" hint="Total absensi tercatat bulan ini" icon="bi-calendar2-check" tone="primary" :href="route('my-attendance.index')" />
        <x-stat-card label="Absensi Selesai" :value="$monthlySummary['completed']" hint="Check-in dan check-out lengkap" icon="bi-check2-circle" tone="green" :href="route('my-attendance.index')" />
        <x-stat-card label="Total Durasi Kerja" :value="$monthlySummary['duration_label']" hint="Akumulasi jam kerja bulan ini" icon="bi-hourglass-split" tone="amber" :href="route('my-attendance.index')" />
        <x-stat-card label="Barang Operasional" :value="$operationalItems->count()" hint="Jenis barang yang dapat dicatat pemakaiannya" icon="bi-boxes" tone="blue" :href="route('operational-items.browse')" />
    </div>

    <div class="rb-dash-grid-2">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Pemakaian Terakhir Saya</h2>
                    <p>Riwayat pemakaian barang operasional yang Anda catat.</p>
                </div>
                <a href="{{ route('operational-usage.index') }}" class="btn-rb btn-rb-soft btn-rb-sm">
                    Catat <i class="bi bi-plus-lg"></i>
                </a>
            </div>
            <div class="rb-card-body">
                @forelse ($recentUsage as $usage)
                    <div class="rb-mini-item">
                        <span class="rb-mini-icon tone-info"><i class="bi bi-clipboard-minus"></i></span>
                        <div class="rb-mini-body">
                            <strong>{{ $usage->product?->product_name ?? 'Barang dihapus' }}</strong>
                            <small>{{ $usage->notes ?: 'Pemakaian operasional' }} · {{ $usage->created_at?->format('d/m/Y H:i') }}</small>
                        </div>
                        <div class="rb-mini-meta">
                            <strong>-{{ $usage->quantity }} {{ $usage->product?->unit }}</strong>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bi-clipboard-minus" title="Belum ada pemakaian" text="Catat pemakaian barang operasional agar stok selalu terupdate.">
                        <a href="{{ route('operational-usage.index') }}" class="btn-rb btn-rb-primary">Catat Pemakaian</a>
                    </x-empty-state>
                @endforelse
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Stok Operasional Menipis</h2>
                    <p>Informasi barang operasional yang perlu segera dilaporkan ke admin.</p>
                </div>
                <a href="{{ route('operational-items.browse') }}" class="btn-rb btn-rb-soft btn-rb-sm">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="rb-card-body">
                @forelse ($lowStockItems as $item)
                    <div class="rb-mini-item">
                        <span class="rb-mini-icon tone-{{ $item->stock_status_tone }}">
                            <i class="bi bi-exclamation-triangle"></i>
                        </span>
                        <div class="rb-mini-body">
                            <strong>{{ $item->product_name }}</strong>
                            <small>Minimum {{ $item->minimum_stock }} {{ $item->unit }}</small>
                        </div>
                        <div class="rb-mini-meta">
                            <strong>{{ $item->current_stock }} {{ $item->unit }}</strong>
                            <x-badge :tone="$item->stock_status_tone">{{ $item->stock_status_label }}</x-badge>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bi-check2-circle" title="Stok operasional aman" text="Semua barang operasional berada di atas stok minimum." />
                @endforelse
            </div>
        </div>
    </div>
@endsection
