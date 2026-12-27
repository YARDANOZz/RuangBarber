@extends('layouts.app')

@section('title', 'Penjualan / POS')
@section('breadcrumb', 'Penjualan / POS')

@section('content')
    <div class="rb-page-head">
        <div>
            <h1>Penjualan / POS</h1>
            <p>Catat penjualan produk grooming. Stok berkurang otomatis dan tercatat sebagai mutasi penjualan.</p>
        </div>
        <div class="rb-page-actions">
            <a href="{{ route('sales.index') }}" class="btn-rb btn-rb-outline">
                <i class="bi bi-clock-history"></i> Riwayat Penjualan
            </a>
        </div>
    </div>

    <div class="rb-stat-grid">
        <x-stat-card label="Transaksi Hari Ini" :value="$todaySales->total_transactions ?? 0" hint="Jumlah transaksi POS hari ini" icon="bi-receipt" tone="primary" />
        <x-stat-card label="Omzet Hari Ini" value="Rp {{ number_format((float) ($todaySales->total_amount ?? 0), 0, ',', '.') }}" hint="Total penjualan hari ini" icon="bi-cash-stack" tone="green" />
        <x-stat-card label="Produk Tersedia" :value="$products->count()" hint="Produk grooming aktif dengan stok" icon="bi-droplet-half" tone="blue" />
    </div>

    <div class="pos-shell" id="posShell" data-checkout-url="{{ route('pos.checkout') }}" style="margin-top: 18px;">
        <div class="pos-catalog">
            <div class="pos-toolbar">
                <div class="input-icon">
                    <i class="bi bi-search"></i>
                    <input type="text" id="posSearch" class="form-control" placeholder="Cari produk grooming..." aria-label="Cari produk">
                </div>
                <div class="pos-cats" role="group" aria-label="Filter kategori">
                    <button type="button" class="pos-cat-btn active" data-pos-cat="all">Semua</button>
                    @foreach ($categories as $category)
                        <button type="button" class="pos-cat-btn" data-pos-cat="{{ $category }}">{{ $category }}</button>
                    @endforeach
                </div>
            </div>

            @if ($products->isEmpty())
                <div class="rb-card">
                    <div class="rb-card-body">
                        <x-empty-state icon="bi-cart-x" title="Tidak ada produk siap jual" text="Produk grooming aktif dengan stok tersedia akan tampil di sini. Tambahkan stok lewat pengadaan atau master produk.">
                            <a href="{{ route('grooming-products.index') }}" class="btn-rb btn-rb-primary">Kelola Produk Grooming</a>
                        </x-empty-state>
                    </div>
                </div>
            @else
                <div class="pos-grid" id="posGrid">
                    @foreach ($products as $product)
                        <div class="pos-product"
                             data-pos-product="{{ $product->id_product }}"
                             data-name="{{ $product->product_name }}"
                             data-price="{{ (float) $product->selling_price }}"
                             data-stock="{{ $product->current_stock }}"
                             data-category="{{ $product->category ?? '' }}">
                            @if ($product->photo)
                                <img src="{{ $product->photo_url }}" alt="{{ $product->product_name }}" class="pos-product-img" loading="lazy">
                            @else
                                <div class="pos-product-placeholder"><i class="bi bi-droplet-half"></i></div>
                            @endif
                            <div class="pos-product-body">
                                <span class="pos-product-cat">{{ $product->category ?: 'Grooming' }}</span>
                                <span class="pos-product-name">{{ $product->product_name }}</span>
                                <div class="pos-product-meta">
                                    <span class="pos-product-price">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                                    <span class="pos-product-stock">Stok {{ $product->current_stock }} {{ $product->unit }}</span>
                                </div>
                                <button type="button" class="btn-rb btn-rb-primary btn-rb-sm pos-add-btn" data-pos-add="{{ $product->id_product }}" data-stock="{{ $product->current_stock }}">
                                    <i class="bi bi-plus-lg"></i> Tambah
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="posEmpty" class="rb-empty d-none" style="margin-top: 14px;">
                    <div class="rb-empty-icon"><i class="bi bi-search"></i></div>
                    <strong>Produk tidak ditemukan</strong>
                    <p>Coba kata kunci lain atau pilih kategori berbeda.</p>
                </div>
            @endif
        </div>

        <aside class="pos-cart" aria-label="Keranjang belanja">
            <div class="pos-cart-head">
                <h2><i class="bi bi-cart3 me-1"></i> Keranjang</h2>
                <span class="rb-badge rb-badge-neutral" id="cartCount">0 item</span>
            </div>

            <div class="pos-cart-items" id="cartItems">
                <div class="pos-cart-empty" id="cartEmpty">
                    <i class="bi bi-basket"></i>
                    Keranjang masih kosong.<br>Pilih produk di sebelah kiri.
                </div>
            </div>

            <div class="pos-cart-foot">
                <div class="rb-summary-row total" style="border-top: none; margin-top: 0; padding-top: 0; margin-bottom: 14px;">
                    <span>Total Belanja</span>
                    <strong id="cartTotal">Rp 0</strong>
                </div>

                <label for="paymentAmount" class="form-label">Jumlah Pembayaran <span class="req">*</span></label>
                <div class="input-group mb-2">
                    <span class="input-group-text">Rp</span>
                    <input type="number" id="paymentAmount" class="form-control" min="0" step="1" placeholder="Masukkan nominal diterima">
                </div>

                <div class="pos-quick-cash">
                    <button type="button" data-quick-cash="exact">Uang Pas</button>
                    <button type="button" data-quick-cash="50000">50.000</button>
                    <button type="button" data-quick-cash="100000">100.000</button>
                    <button type="button" data-quick-cash="200000">200.000</button>
                </div>

                <div class="rb-summary-row" style="padding-bottom: 12px;">
                    <span>Kembalian</span>
                    <strong id="changeAmount">—</strong>
                </div>

                <div class="pos-feedback" id="posFeedback" role="alert"></div>

                <div class="d-grid gap-2">
                    <button type="button" class="btn-rb btn-rb-primary" id="checkoutBtn" disabled>
                        <i class="bi bi-check2-circle"></i> Simpan &amp; Cetak Struk
                    </button>
                    <button type="button" class="btn-rb btn-rb-outline btn-rb-sm" id="clearCartBtn" disabled>
                        Kosongkan Keranjang
                    </button>
                </div>
            </div>
        </aside>
    </div>

    @if ($recentSales->isNotEmpty())
        <div class="rb-card" style="margin-top: 18px;">
            <div class="rb-card-head">
                <div>
                    <h2>Transaksi Terbaru</h2>
                    <p>Lima transaksi POS terakhir.</p>
                </div>
                <a href="{{ route('sales.index') }}" class="btn-rb btn-rb-soft btn-rb-sm">Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="rb-card-body p-0">
                <div class="rb-table-wrap">
                    <table class="rb-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Waktu</th>
                                <th>Kasir</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentSales as $sale)
                                <tr>
                                    <td><span class="rb-code">{{ $sale->code }}</span></td>
                                    <td>{{ $sale->sale_date?->format('d/m/Y H:i') }}</td>
                                    <td>{{ $sale->user?->full_name ?? '-' }}</td>
                                    <td class="text-end"><strong>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</strong></td>
                                    <td class="text-end">
                                        <a href="{{ route('sales.receipt', $sale) }}" class="btn-rb btn-rb-soft btn-rb-sm">
                                            <i class="bi bi-printer"></i> Struk
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="{{ asset('js/pos.js') }}"></script>
@endpush
