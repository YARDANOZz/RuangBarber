@extends('layouts.app')

@section('title', 'Buat Pengadaan')
@section('breadcrumb', 'Pengadaan Barang / Buat')

@php
    $oldItems = old('items');
    if (! is_array($oldItems) || count($oldItems) === 0) {
        $oldItems = [['product_id' => '', 'ordered_quantity' => 1, 'purchase_price' => '']];
    }
    $oldItems = array_values($oldItems);
@endphp

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Buat Pengadaan</h1>
            <p>Pilih pemasok dan barang operasional yang akan dipesan. Stok bertambah setelah barang diterima.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('procurements.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    @if ($suppliers->isEmpty() || $products->isEmpty())
        <div class="rb-card">
            <div class="rb-card-body">
                <x-empty-state icon="bi-exclamation-circle" title="Data belum lengkap" text="Pengadaan membutuhkan minimal satu pemasok dan satu barang operasional aktif.">
                    @if ($suppliers->isEmpty())
                        <a href="{{ route('suppliers.create') }}" class="btn-rb btn-rb-primary">Tambah Pemasok</a>
                    @endif
                    @if ($products->isEmpty())
                        <a href="{{ route('operational-items.create') }}" class="btn-rb btn-rb-outline">Tambah Barang Operasional</a>
                    @endif
                </x-empty-state>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('procurements.store') }}" id="procurementForm" novalidate>
            @csrf

            <div class="rb-card">
                <div class="rb-card-head">
                    <div>
                        <h2>Informasi Pengadaan</h2>
                        <p>Pemasok dan tanggal transaksi pengadaan.</p>
                    </div>
                </div>
                <div class="rb-card-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="id_supplier" class="form-label">Pemasok <span class="req">*</span></label>
                            <select id="id_supplier" name="id_supplier" class="form-select @error('id_supplier') is-invalid @enderror" required>
                                <option value="">Pilih pemasok</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id_supplier }}" @selected((string) old('id_supplier') === (string) $supplier->id_supplier)>
                                        {{ $supplier->supplier_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_supplier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-5">
                            <label for="procurement_date" class="form-label">Tanggal Pengadaan <span class="req">*</span></label>
                            <input type="date" id="procurement_date" name="procurement_date"
                                   value="{{ old('procurement_date', now()->toDateString()) }}"
                                   class="form-control @error('procurement_date') is-invalid @enderror" required>
                            @error('procurement_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="rb-card" style="margin-top: 18px;">
                <div class="rb-card-head">
                    <div>
                        <h2>Item Pengadaan</h2>
                        <p>Harga beli diisi otomatis dari harga master, bisa disesuaikan dengan harga aktual pemasok.</p>
                    </div>
                    <button type="button" class="btn-rb btn-rb-outline btn-rb-sm" id="addProcRow">
                        <i class="bi bi-plus-lg"></i> Tambah Baris
                    </button>
                </div>
                <div class="rb-card-body">
                    @if ($errors->has('items'))
                        <div class="alert alert-danger" style="font-size: 0.85rem;">{{ $errors->first('items') }}</div>
                    @endif

                    <div class="proc-item-head">
                        <div>Barang Operasional</div>
                        <div>Jumlah</div>
                        <div>Harga Beli (Rp)</div>
                        <div class="text-end">Subtotal</div>
                        <div></div>
                    </div>

                    <div id="procItems" data-next-index="{{ count($oldItems) }}">
                        @foreach ($oldItems as $index => $item)
                            @php
                                $selectedProduct = $products->firstWhere('id_product', (int) ($item['product_id'] ?? 0));
                                $rowPrice = $item['purchase_price'] !== '' && $item['purchase_price'] !== null
                                    ? $item['purchase_price']
                                    : ($selectedProduct?->purchase_price ?? '');
                                $rowQty = $item['ordered_quantity'] ?? 1;
                            @endphp
                            <div class="proc-item-row">
                                <select name="items[{{ $index }}][product_id]" class="form-select proc-product @error('items.' . $index . '.product_id') is-invalid @enderror" required>
                                    <option value="" data-price="">Pilih barang</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id_product }}" data-price="{{ $product->purchase_price }}"
                                                @selected((string) ($item['product_id'] ?? '') === (string) $product->id_product)>
                                            {{ $product->product_name }} ({{ $product->unit }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="number" name="items[{{ $index }}][ordered_quantity]" value="{{ $rowQty }}" min="1" step="1"
                                       class="form-control proc-qty @error('items.' . $index . '.ordered_quantity') is-invalid @enderror" required>
                                <input type="number" name="items[{{ $index }}][purchase_price]" value="{{ $rowPrice }}" min="0" step="1"
                                       class="form-control proc-price @error('items.' . $index . '.purchase_price') is-invalid @enderror" placeholder="0" required>
                                <div class="proc-subtotal">Rp 0</div>
                                <button type="button" class="btn-rb btn-rb-icon tone-danger proc-remove" title="Hapus baris" aria-label="Hapus baris">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            @if ($errors->has('items.' . $index . '.product_id') || $errors->has('items.' . $index . '.ordered_quantity') || $errors->has('items.' . $index . '.purchase_price'))
                                <div class="text-danger mb-2" style="font-size: 0.8rem;">
                                    {{ $errors->first('items.' . $index . '.product_id') ?: ($errors->first('items.' . $index . '.ordered_quantity') ?: $errors->first('items.' . $index . '.purchase_price')) }}
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="rb-summary-box" style="margin-top: 16px;">
                        <div class="rb-summary-row total" style="border-top: none; margin-top: 0; padding-top: 0;">
                            <span>Grand Total</span>
                            <strong id="procGrandTotal">Rp 0</strong>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-end mt-4">
                        <a href="{{ route('procurements.index') }}" class="btn-rb btn-rb-outline">Batal</a>
                        <button type="submit" class="btn-rb btn-rb-primary">
                            <i class="bi bi-check2"></i> Simpan Pengadaan
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <template id="procRowTemplate">
            <div class="proc-item-row">
                <select name="items[__INDEX__][product_id]" class="form-select proc-product" required>
                    <option value="" data-price="">Pilih barang</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id_product }}" data-price="{{ $product->purchase_price }}">
                            {{ $product->product_name }} ({{ $product->unit }})
                        </option>
                    @endforeach
                </select>
                <input type="number" name="items[__INDEX__][ordered_quantity]" value="1" min="1" step="1" class="form-control proc-qty" required>
                <input type="number" name="items[__INDEX__][purchase_price]" value="" min="0" step="1" class="form-control proc-price" placeholder="0" required>
                <div class="proc-subtotal">Rp 0</div>
                <button type="button" class="btn-rb btn-rb-icon tone-danger proc-remove" title="Hapus baris" aria-label="Hapus baris">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </template>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/procurement.js') }}"></script>
@endpush
