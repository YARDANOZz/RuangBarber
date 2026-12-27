@extends('layouts.app')

@section('title', 'Pemakaian Operasional')
@section('breadcrumb', 'Pemakaian Operasional')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Pemakaian Operasional</h1>
            <p>Catat pemakaian barang operasional. Stok berkurang otomatis dan tercatat pada mutasi stok.</p>
        </div>
        @unless (auth()->user()->isAdmin())
            <div class="rb-page-actions">
                <a href="{{ route('operational-items.browse') }}" class="btn-rb btn-rb-outline">
                    <i class="bi bi-boxes"></i> Lihat Barang
                </a>
            </div>
        @endunless
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Pemakaian Hari Ini" :value="$todaySummary['records']" hint="Catatan pemakaian operasional hari ini" icon="bi-clipboard-minus" tone="primary" />
        <x-stat-card label="Total Unit Terpakai" :value="$todaySummary['quantity']" hint="Akumulasi unit yang dipakai hari ini" icon="bi-box-arrow-up" tone="amber" />
    </div>

    <div class="rb-dash-grid" style="align-items: start;">
        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Catat Pemakaian Baru</h2>
                    <p>Pilih barang operasional, jumlah, dan keterangan pemakaian.</p>
                </div>
            </div>
            <div class="rb-card-body">
                @if ($items->isEmpty())
                    <x-empty-state icon="bi-boxes" title="Belum ada barang operasional aktif" text="Minta admin menambahkan barang operasional terlebih dahulu." />
                @else
                    <form method="POST" action="{{ route('operational-usage.store') }}" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="product_id" class="form-label">Barang Operasional <span class="req">*</span></label>
                                <select id="product_id" name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                                    <option value="">Pilih barang</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id_product }}"
                                                data-stock="{{ $item->current_stock }}"
                                                data-unit="{{ $item->unit }}"
                                                @selected((string) old('product_id') === (string) $item->id_product)
                                                @disabled($item->current_stock <= 0)>
                                            {{ $item->product_name }} — stok {{ $item->current_stock }} {{ $item->unit }}{{ $item->current_stock <= 0 ? ' (habis)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text" id="usageStockHint">Pilih barang untuk melihat stok tersedia.</div>
                            </div>
                            <div class="col-md-4">
                                <label for="quantity" class="form-label">Jumlah <span class="req">*</span></label>
                                <input type="number" id="quantity" name="quantity" min="1" step="1"
                                       value="{{ old('quantity', 1) }}"
                                       class="form-control @error('quantity') is-invalid @enderror" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-8">
                                <label for="notes" class="form-label">Keterangan</label>
                                <input type="text" id="notes" name="notes" maxlength="255"
                                       value="{{ old('notes') }}"
                                       class="form-control @error('notes') is-invalid @enderror"
                                       placeholder="Contoh: Pemakaian untuk 5 pelanggan hari ini">
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn-rb btn-rb-primary">
                                <i class="bi bi-check2"></i> Simpan Pemakaian
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="rb-card">
            <div class="rb-card-head">
                <div>
                    <h2>Riwayat Pemakaian</h2>
                    <p>{{ auth()->user()->isAdmin() ? 'Seluruh pemakaian barang operasional.' : 'Pemakaian yang Anda catat.' }}</p>
                </div>
            </div>
            <div class="rb-card-body">
                @forelse ($history as $usage)
                    <div class="rb-mini-item">
                        <span class="rb-mini-icon tone-info"><i class="bi bi-clipboard-minus"></i></span>
                        <div class="rb-mini-body">
                            <strong>{{ $usage->product?->product_name ?? 'Barang dihapus' }}</strong>
                            <small>
                                {{ $usage->notes ?: 'Pemakaian operasional' }}
                                @if (auth()->user()->isAdmin())
                                    · {{ $usage->user?->full_name ?? 'Sistem' }}
                                @endif
                                · {{ $usage->created_at?->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        <div class="rb-mini-meta">
                            <strong>-{{ $usage->quantity }} {{ $usage->product?->unit }}</strong>
                        </div>
                    </div>
                @empty
                    <x-empty-state icon="bi-clipboard-minus" title="Belum ada pemakaian" text="Pemakaian barang operasional yang dicatat akan muncul di sini." />
                @endforelse

                @if ($history->hasPages())
                    <div class="mt-3">
                        {{ $history->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    var select = document.getElementById('product_id');
    var hint = document.getElementById('usageStockHint');
    var qty = document.getElementById('quantity');
    if (!select || !hint) return;

    function sync() {
        var option = select.selectedOptions[0];
        if (!option || !option.value) {
            hint.textContent = 'Pilih barang untuk melihat stok tersedia.';
            if (qty) qty.removeAttribute('max');
            return;
        }
        var stock = Number(option.dataset.stock || 0);
        var unit = option.dataset.unit || '';
        hint.textContent = 'Stok tersedia: ' + stock + ' ' + unit + '. Jumlah pemakaian tidak boleh melebihi stok.';
        if (qty) {
            qty.max = String(stock);
            if (Number(qty.value) > stock) qty.value = String(Math.max(1, stock));
        }
    }

    select.addEventListener('change', sync);
    sync();
})();
</script>
@endpush
