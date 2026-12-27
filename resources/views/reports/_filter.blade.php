@php
    $pdfRoute = $pdfRoute ?? null;
@endphp
<div class="rb-card">
    <div class="rb-card-body">
        <form method="GET" action="{{ $action }}" class="rb-filter-bar">
            <div class="filter-field">
                <label class="form-label" for="month">Bulan</label>
                <select id="month" name="month" class="form-select">
                    @foreach ($months as $value => $label)
                        <option value="{{ $value }}" @selected((int) $month === (int) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-field">
                <label class="form-label" for="year">Tahun</label>
                <select id="year" name="year" class="form-select">
                    @foreach ($years as $optionYear)
                        <option value="{{ $optionYear }}" @selected((int) $year === (int) $optionYear)>{{ $optionYear }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn-rb btn-rb-primary"><i class="bi bi-eye"></i> Tampilkan</button>
                @if ($pdfRoute)
                    <a href="{{ route($pdfRoute, ['month' => $month, 'year' => $year]) }}" class="btn-rb btn-rb-outline">
                        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
