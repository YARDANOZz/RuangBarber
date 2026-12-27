@extends('layouts.app')

@section('title', 'Kehadiran Saya')
@section('breadcrumb', 'Kehadiran Saya')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Kehadiran Saya</h1>
            <p>Catat check-in dan check-out Anda. Waktu mengikuti jam server (WIB).</p>
        </div>
    </div>

    <div class="rb-att-hero">
        <div>
            <div class="rb-att-status mb-2">
                @if (! $today)
                    <x-badge tone="warning">Belum Check-in</x-badge>
                @elseif ($today->status === \App\Models\Attendance::STATUS_WORKING)
                    <x-badge tone="info">Sedang Bekerja</x-badge>
                @else
                    <x-badge tone="success">Selesai Bekerja</x-badge>
                @endif
                <span class="rb-att-time">{{ now()->format('H:i:s') }} WIB</span>
            </div>
            <h2>{{ $staff?->staff_name ?? auth()->user()->full_name }}</h2>
            <p>
                {{ now()->translatedFormat('l, d F Y') }}
                @if ($today)
                    · Check-in <strong class="text-white">{{ $today->check_in_time }}</strong>
                    @if ($today->check_out)
                        · Check-out <strong class="text-white">{{ $today->check_out_time }}</strong>
                    @endif
                @endif
            </p>
        </div>

        <div class="rb-att-status">
            @if (! $today)
                <form method="POST" action="{{ route('my-attendance.check-in') }}">
                    @csrf
                    <button type="submit" class="btn-rb btn-rb-primary" style="background: #ffffff; color: var(--rb-primary-dark);">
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
                <span class="rb-badge rb-badge-success">Absensi hari ini selesai</span>
            @endif
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Hari Hadir Bulan Ini" :value="$monthlySummary['days']" hint="Total absensi tercatat bulan ini" icon="bi-calendar2-check" tone="primary" />
        <x-stat-card label="Absensi Selesai" :value="$monthlySummary['completed']" hint="Check-in dan check-out lengkap" icon="bi-check2-circle" tone="green" />
        <x-stat-card label="Total Durasi Kerja" :value="$monthlySummary['duration_label']" hint="Akumulasi jam kerja bulan ini" icon="bi-hourglass-split" tone="amber" />
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        <div class="rb-card-head" style="padding: 20px 20px 0;">
            <div>
                <h2>Riwayat Kehadiran Saya</h2>
                <p>Hanya menampilkan catatan absensi milik Anda.</p>
            </div>
        </div>
        @if ($history->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-calendar2-x" title="Belum ada riwayat kehadiran" text="Lakukan check-in untuk mulai mencatat kehadiran Anda hari ini." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Durasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($history as $attendance)
                            <tr>
                                <td>{{ $attendance->attendance_date?->format('d/m/Y') }}</td>
                                <td><strong>{{ $attendance->check_in_time }}</strong></td>
                                <td>{{ $attendance->check_out_time ?? '—' }}</td>
                                <td>{{ $attendance->duration ?? '—' }}</td>
                                <td><x-badge :tone="$attendance->status_tone">{{ $attendance->status_label }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $history->firstItem() }}–{{ $history->lastItem() }} dari {{ $history->total() }} catatan</span>
                {{ $history->links() }}
            </div>
        @endif
    </div>
@endsection
