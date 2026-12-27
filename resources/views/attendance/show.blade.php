@extends('layouts.app')

@section('title', 'Detail Kehadiran')
@section('breadcrumb', 'Kehadiran / Detail')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Detail Kehadiran</h1>
            <p>Catatan absensi {{ $attendance->staff?->staff_name ?? 'staf' }} tanggal {{ $attendance->attendance_date?->format('d/m/Y') }}.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('attendance.history') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Riwayat
            </a>
            <a href="{{ route('attendance.index', ['date' => $attendance->attendance_date?->toDateString()]) }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-calendar2-check"></i> Kehadiran Hari Tersebut
            </a>
        </div>
    </div>

    <div class="rb-dash-grid">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Informasi Absensi</h2>
                    <p>Waktu check-in dan check-out tercatat oleh server.</p>
                </div>
                <x-badge :tone="$attendance->status_tone">{{ $attendance->status_label }}</x-badge>
            </div>
            <div class="rb-card-body">
                <dl class="rb-kv mb-0">
                    <dt>Nama Staf</dt>
                    <dd>{{ $attendance->staff?->staff_name ?? 'Staf dihapus' }}</dd>
                    <dt>Jabatan</dt>
                    <dd>{{ $attendance->staff?->position ?? '-' }}</dd>
                    <dt>Tanggal</dt>
                    <dd>{{ $attendance->attendance_date?->format('d/m/Y') }}</dd>
                    <dt>Check-in</dt>
                    <dd>{{ $attendance->check_in?->format('d/m/Y H:i:s') ?? '—' }} WIB</dd>
                    <dt>Check-out</dt>
                    <dd>{{ $attendance->check_out?->format('d/m/Y H:i:s') ?? 'Belum check-out' }}{{ $attendance->check_out ? ' WIB' : '' }}</dd>
                    <dt>Durasi Kerja</dt>
                    <dd>{{ $attendance->duration ?? '—' }}</dd>
                    <dt>Status</dt>
                    <dd><x-badge :tone="$attendance->status_tone">{{ $attendance->status_label }}</x-badge></dd>
                </dl>
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Aturan Absensi</h2>
                    <p>Ketentuan pencatatan kehadiran kapster.</p>
                </div>
            </div>
            <div class="rb-card-body">
                <ul class="mb-0" style="font-size: 0.86rem; padding-left: 18px; color: #4c5a55; line-height: 1.8;">
                    <li>Satu kapster hanya dapat memiliki satu catatan kehadiran per hari.</li>
                    <li>Check-in selalu dilakukan lebih dulu sebelum check-out.</li>
                    <li>Waktu check-in dan check-out menggunakan waktu server (WIB).</li>
                    <li>Setelah check-out, absensi hari tersebut berstatus selesai.</li>
                    <li>Kapster hanya dapat melihat riwayat kehadirannya sendiri.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
