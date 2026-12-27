@extends('layouts.app')

@section('title', 'Riwayat Kehadiran')
@section('breadcrumb', 'Kehadiran / Riwayat')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Riwayat Kehadiran</h1>
            <p>Arsip seluruh catatan absensi staf dengan filter staf, status, dan rentang tanggal.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('attendance.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kehadiran Hari Ini
            </a>
        </div>
    </div>

    <div class="rb-card">
        <div class="rb-card-body">
            <form method="GET" action="{{ route('attendance.history') }}" class="rb-filter-bar">
                <div class="filter-field">
                    <label class="form-label" for="staff_id">Staf</label>
                    <select id="staff_id" name="staff_id" class="form-select">
                        <option value="">Semua Staf</option>
                        @foreach ($staffList as $member)
                            <option value="{{ $member->id_staff }}" @selected((string) request('staff_id') === (string) $member->id_staff)>
                                {{ $member->staff_name }}{{ $member->trashed() ? ' (dihapus)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="hadir" @selected(request('status') === 'hadir')>Sedang Bekerja</option>
                        <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label class="form-label" for="date_from">Dari Tanggal</label>
                    <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" class="form-control">
                </div>
                <div class="filter-field">
                    <label class="form-label" for="date_to">Sampai Tanggal</label>
                    <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}" class="form-control">
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-funnel"></i> Filter</button>
                    <a href="{{ route('attendance.history') }}" class="btn-rb btn-rb-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-table-card" style="margin-top: 18px;">
        @if ($attendances->isEmpty())
            <div class="p-4">
                <x-empty-state icon="bi-calendar2-x" title="Belum ada riwayat" text="Belum ada catatan kehadiran yang sesuai dengan filter." />
            </div>
        @else
            <div class="rb-table-wrap">
                <table class="rb-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Staf</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Durasi</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->attendance_date?->format('d/m/Y') }}</td>
                                <td>
                                    <strong>{{ $attendance->staff?->staff_name ?? 'Staf dihapus' }}</strong>
                                    <div class="cell-sub">{{ $attendance->staff?->position ?? '-' }}</div>
                                </td>
                                <td>{{ $attendance->check_in_time ?? '—' }}</td>
                                <td>{{ $attendance->check_out_time ?? '—' }}</td>
                                <td>{{ $attendance->duration ?? '—' }}</td>
                                <td><x-badge :tone="$attendance->status_tone">{{ $attendance->status_label }}</x-badge></td>
                                <td class="text-end">
                                    <a href="{{ route('attendance.show', $attendance) }}" class="btn-rb btn-rb-soft btn-rb-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="rb-table-foot">
                <span>Menampilkan {{ $attendances->firstItem() }}–{{ $attendances->lastItem() }} dari {{ $attendances->total() }} catatan</span>
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
@endsection
