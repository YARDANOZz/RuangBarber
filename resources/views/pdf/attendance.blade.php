<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kehadiran — {{ $period_label }}</title>
    <style>
        @page { margin: 26px 28px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 9px; color: #1f2a27; }
        .header { border-bottom: 2px solid #004c45; padding-bottom: 8px; margin-bottom: 12px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { border: none; padding: 0; vertical-align: top; }
        .brand { font-size: 16px; font-weight: bold; color: #004c45; letter-spacing: 1px; }
        .brand-sub { font-size: 8px; color: #6b7570; }
        .title { font-size: 13px; font-weight: bold; color: #172522; text-align: right; }
        .meta { font-size: 8px; color: #6b7570; text-align: right; }
        .section-title { font-size: 10px; font-weight: bold; color: #004c45; margin: 14px 0 6px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.data th { background: #004c45; color: #ffffff; font-size: 8px; font-weight: bold; padding: 5px 5px; text-align: left; border: 1px solid #004c45; }
        table.data td { padding: 4px 5px; border: 1px solid #cfd8d3; font-size: 8px; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f5f8f6; }
        table.data tfoot td { background: #e4efec; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .summary-table td { width: 25%; border: 1px solid #cfd8d3; padding: 7px 9px; background: #f5f8f6; }
        .summary-label { font-size: 7px; text-transform: uppercase; color: #6b7570; letter-spacing: 0.5px; }
        .summary-value { font-size: 12px; font-weight: bold; color: #172522; }
        .footer { margin-top: 10px; font-size: 7px; color: #8a948f; text-align: right; }
        .empty { padding: 10px; border: 1px solid #cfd8d3; color: #6b7570; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 55%;">
                    <div class="brand">RUANG BARBER</div>
                    <div class="brand-sub">Urban Grooming — Jl. Merdeka No. 88, Lhokseumawe, Aceh 24351</div>
                    <div class="brand-sub">Sistem Informasi Internal</div>
                </td>
                <td style="width: 45%;">
                    <div class="title">LAPORAN KEHADIRAN</div>
                    <div class="meta">Periode: {{ $period_label }}</div>
                    <div class="meta">Dicetak: {{ $generated_at->format('d/m/Y H:i') }} WIB</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="summary-table">
        <tr>
            <td>
                <div class="summary-label">Total Catatan Absensi</div>
                <div class="summary-value">{{ number_format($summary['records'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Staf Hadir</div>
                <div class="summary-value">{{ number_format($summary['staff_present'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Absensi Selesai</div>
                <div class="summary-value">{{ number_format($summary['completed'], 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="summary-label">Periode</div>
                <div class="summary-value" style="font-size: 10px;">{{ $period_label }}</div>
            </td>
        </tr>
    </table>

    <div class="section-title">Rekap Bulanan per Staf</div>
    @if ($recap->isEmpty())
        <div class="empty">Belum ada data staf.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 30%;">Nama Staf</th>
                    <th style="width: 22%;">Jabatan</th>
                    <th style="width: 13%;" class="text-center">Hari Hadir</th>
                    <th style="width: 15%;" class="text-center">Absensi Selesai</th>
                    <th style="width: 20%;" class="text-right">Total Durasi Kerja</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recap as $item)
                    <tr>
                        <td>{{ $item['staff']->staff_name }}{{ $item['staff']->trashed() ? ' (dihapus)' : '' }}</td>
                        <td>{{ $item['staff']->position }}</td>
                        <td class="text-center">{{ $item['days'] }}</td>
                        <td class="text-center">{{ $item['completed'] }}</td>
                        <td class="text-right">{{ $item['days'] > 0 ? $item['duration_label'] : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="section-title">Rincian Kehadiran</div>
    @if ($rows->isEmpty())
        <div class="empty">Belum ada catatan kehadiran pada periode ini.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th style="width: 24%;">Nama Staf</th>
                    <th style="width: 14%;">Tanggal</th>
                    <th style="width: 13%;">Check-in</th>
                    <th style="width: 13%;">Check-out</th>
                    <th style="width: 18%;">Durasi</th>
                    <th style="width: 18%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $attendance)
                    <tr>
                        <td>{{ $attendance->staff?->staff_name ?? 'Staf dihapus' }}</td>
                        <td>{{ $attendance->attendance_date?->format('d/m/Y') }}</td>
                        <td>{{ $attendance->check_in_time ?? '-' }}</td>
                        <td>{{ $attendance->check_out_time ?? '-' }}</td>
                        <td>{{ $attendance->duration ?? '-' }}</td>
                        <td>{{ $attendance->status_label }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">Dokumen dibuat otomatis oleh Sistem Informasi Internal Ruang Barber.</div>
</body>
</html>
