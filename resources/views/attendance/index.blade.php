@extends('layouts.app')

@section('title', 'Kehadiran')
@section('breadcrumb', 'Kehadiran')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Kehadiran Staf</h1>
            <p>Pantau absensi harian seluruh staf: check-in dan check-out tercatat otomatis oleh sistem.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('attendance.history') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-clock-history"></i> Riwayat Kehadiran
            </a>
            <a href="{{ route('reports.attendance') }}" class="btn-rb btn-rb-primary">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan Kehadiran
            </a>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Staf Aktif" :value="$summary['total_staff']" hint="Staf yang dijadwalkan hadir" icon="bi-people" tone="primary" />
        <x-stat-card label="Hadir" :value="$summary['present']" hint="Staf dengan catatan absensi" icon="bi-person-check" tone="green" />
        <x-stat-card label="Sedang Bekerja" :value="$summary['working']" hint="Sudah check-in, belum check-out" icon="bi-hourglass-split" tone="amber" />
        <x-stat-card label="Tidak Hadir" :value="$summary['absent']" hint="Belum ada catatan absensi" icon="bi-person-dash" tone="rose" />
    </div>

    <div class="rb-card" style="margin-top: 18px;">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('attendance.index') }}" class="rb-filter-bar">
                <div class="filter-field search-field">
                    <label class="form-label" for="date">Tanggal Kehadiran</label>
                    <input type="date" id="date" name="date" value="{{ $date->toDateString() }}" class="form-control">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-calendar2-check"></i> Tampilkan</button>
                    <a href="{{ route('attendance.index') }}" class="btn-rb btn-rb-outline">Hari Ini</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($rows->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-calendar2-x" title="Tidak ada data staf" text="Belum ada staf aktif maupun catatan absensi pada tanggal ini." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Nama Staf</th>
                            <th>Jabatan</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php
                                $member = $row['staff'];
                                $attendance = $row['attendance'];
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $member?->staff_name ?? 'Staf dihapus' }}</strong>
                                    <div class="cell-sub">{{ $member?->phone ?: '-' }}</div>
                                </td>
                                <td>{{ $member?->position ?? '-' }}</td>
                                <td>
                                    @if ($attendance)
                                        <strong>{{ $attendance->check_in_time }}</strong>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($attendance?->check_out)
                                        <strong>{{ $attendance->check_out_time }}</strong>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $attendance?->duration ?? '—' }}</td>
                                <td>
                                    @if ($attendance)
                                        <x-badge :tone="$attendance->status_tone">{{ $attendance->status_label }}</x-badge>
                                    @else
                                        <x-badge tone="warning">{{ $member && $member->status === 'active' ? 'Belum Hadir' : 'Nonaktif' }}</x-badge>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if ($attendance)
                                        <a href="{{ route('attendance.show', $attendance) }}" class="btn-rb btn-rb-soft btn-rb-sm">Detail</a>
                                    @else
                                        <span class="text-muted" style="font-size: 0.78rem;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
