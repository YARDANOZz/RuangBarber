@extends('layouts.app')

@section('title', 'Laporan Kehadiran')
@section('breadcrumb', 'Laporan / Kehadiran')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Laporan Kehadiran — {{ $period_label }}</h1>
            <p>Rincian absensi dan rekap bulanan jam kerja staf pada periode {{ $period_label }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('reports.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Semua Laporan
            </a>
            <a href="{{ route('reports.attendance.pdf', ['month' => $month, 'year' => $year]) }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
            </a>
        </div>
    </div>

    @include('reports._filter', ['action' => route('reports.attendance'), 'pdfRoute' => 'reports.attendance.pdf'])

    <div class="rb-report-summary" style="margin-top: 18px;">
        <div class="rb-report-stat">
            <span>Total Catatan Absensi</span>
            <strong>{{ number_format($summary['records'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Staf Hadir</span>
            <strong>{{ number_format($summary['staff_present'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Absensi Selesai</span>
            <strong>{{ number_format($summary['completed'], 0, ',', '.') }}</strong>
        </div>
        <div class="rb-report-stat">
            <span>Periode</span>
            <strong style="font-size: 1rem;">{{ $period_label }}</strong>
        </div>
    </div>

    <div class="rb-table-card">
        <div class="rb-card-head" style="padding: 20px 20px 0;">
            <div>
                <h2>Rekap Bulanan per Staf</h2>
                <p>Jumlah hari hadir, absensi selesai, dan akumulasi durasi kerja.</p>
            </div>
        </div>
        @if ($recap->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-people" title="Belum ada data staf" text="Tambahkan staf untuk melihat rekap kehadiran." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Nama Staf</th>
                            <th>Jabatan</th>
                            <th class="text-center">Hari Hadir</th>
                            <th class="text-center">Absensi Selesai</th>
                            <th class="text-end">Total Durasi Kerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recap as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item['staff']->staff_name }}</strong>
                                    @if ($item['staff']->trashed())
                                        <span class="rb-badge rb-badge-neutral ms-1">Dihapus</span>
                                    @endif
                                </td>
                                <td>{{ $item['staff']->position }}</td>
                                <td class="text-center">{{ $item['days'] }}</td>
                                <td class="text-center">{{ $item['completed'] }}</td>
                                <td class="text-end"><strong>{{ $item['days'] > 0 ? $item['duration_label'] : '—' }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        <div class="rb-card-head" style="padding: 20px 20px 0;">
            <div>
                <h2>Rincian Kehadiran</h2>
                <p>{{ $rows->count() }} catatan absensi pada periode {{ $period_label }}.</p>
            </div>
        </div>
        @if ($rows->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-calendar2-x" title="Tidak ada absensi" text="Belum ada catatan kehadiran pada periode {{ $period_label }}." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Nama Staf</th>
                            <th>Tanggal</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Durasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $attendance)
                            <tr>
                                <td><strong>{{ $attendance->staff?->staff_name ?? 'Staf dihapus' }}</strong></td>
                                <td>{{ $attendance->attendance_date?->format('d/m/Y') }}</td>
                                <td>{{ $attendance->check_in_time ?? '—' }}</td>
                                <td>{{ $attendance->check_out_time ?? '—' }}</td>
                                <td>{{ $attendance->duration ?? '—' }}</td>
                                <td><x-badge :tone="$attendance->status_tone">{{ $attendance->status_label }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
