@extends('layouts.app')

@section('title', 'Laporan')
@section('breadcrumb', 'Laporan')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Laporan</h1>
            <p>Pilih jenis laporan, periode bulan dan tahun, lalu pratinjau atau unduh dalam format PDF.</p>
        </div>
    </div>

    <div class="rb-report-grid">
        <div class="rb-report-card">
            <span class="rb-report-icon"><i class="bi bi-boxes"></i></span>
            <h3>Laporan Stok</h3>
            <p>Stok awal, masuk, keluar (operasional &amp; penjualan), dan stok akhir per barang beserta daftar mutasinya.</p>
            <form method="GET" action="{{ route('reports.stock') }}" class="d-grid gap-2">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label" for="stock_month">Bulan</label>
                        <select id="stock_month" name="month" class="form-select form-select-sm">
                            @foreach ($months as $value => $label)
                                <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="stock_year">Tahun</label>
                        <select id="stock_year" name="year" class="form-select form-select-sm">
                            @foreach ($years as $optionYear)
                                <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-rb btn-rb-primary btn-rb-sm flex-fill">
                        <i class="bi bi-eye"></i> Pratinjau
                    </button>
                    <button type="submit" class="btn-rb btn-rb-outline btn-rb-sm flex-fill" formaction="{{ route('reports.stock.pdf') }}">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </button>
                </div>
            </form>
        </div>

        <div class="rb-report-card">
            <span class="rb-report-icon"><i class="bi bi-receipt"></i></span>
            <h3>Laporan Penjualan</h3>
            <p>Jumlah transaksi, rincian tanggal, produk, kuantitas, harga jual, total, serta produk terlaris.</p>
            <form method="GET" action="{{ route('reports.sales') }}" class="d-grid gap-2">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label" for="sales_month">Bulan</label>
                        <select id="sales_month" name="month" class="form-select form-select-sm">
                            @foreach ($months as $value => $label)
                                <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="sales_year">Tahun</label>
                        <select id="sales_year" name="year" class="form-select form-select-sm">
                            @foreach ($years as $optionYear)
                                <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-rb btn-rb-primary btn-rb-sm flex-fill">
                        <i class="bi bi-eye"></i> Pratinjau
                    </button>
                    <button type="submit" class="btn-rb btn-rb-outline btn-rb-sm flex-fill" formaction="{{ route('reports.sales.pdf') }}">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </button>
                </div>
            </form>
        </div>

        <div class="rb-report-card">
            <span class="rb-report-icon"><i class="bi bi-calendar2-check"></i></span>
            <h3>Laporan Kehadiran</h3>
            <p>Nama staf, tanggal, jam check-in, check-out, status, dan rekap bulanan jam kerja.</p>
            <form method="GET" action="{{ route('reports.attendance') }}" class="d-grid gap-2">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label" for="attendance_month">Bulan</label>
                        <select id="attendance_month" name="month" class="form-select form-select-sm">
                            @foreach ($months as $value => $label)
                                <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="attendance_year">Tahun</label>
                        <select id="attendance_year" name="year" class="form-select form-select-sm">
                            @foreach ($years as $optionYear)
                                <option value="{{ $optionYear }}" @selected($year === $optionYear)>{{ $optionYear }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn-rb btn-rb-primary btn-rb-sm flex-fill">
                        <i class="bi bi-eye"></i> Pratinjau
                    </button>
                    <button type="submit" class="btn-rb btn-rb-outline btn-rb-sm flex-fill" formaction="{{ route('reports.attendance.pdf') }}">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="rb-card">
        <div class="rb-card-body">
            <div class="d-flex flex-wrap align-items-center gap-2" style="font-size: 0.85rem; color: var(--rb-muted);">
                <i class="bi bi-info-circle"></i>
                Periode default mengikuti bulan berjalan ({{ $periodLabel }}). Semua laporan hanya dapat diakses Admin / Supervisor.
            </div>
        </div>
    </div>
@endsection
