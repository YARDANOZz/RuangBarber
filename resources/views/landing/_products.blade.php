@php
    $waUrl = 'https://wa.me/' . $rb['whatsapp_number'] . '?text=' . urlencode($rb['whatsapp_message']);
    $isLoggedIn = auth()->check();
@endphp
<section class="section" id="products">
    <div class="l-container">
        <div class="section-head reveal">
            <div>
                <div class="section-eyebrow">Grooming Products</div>
                <h2 class="section-title">Produk perawatan pilihan Ruang Barber.</h2>
            </div>
            <p class="section-lead">
                Produk grooming yang kami gunakan dan rekomendasikan. Pembelian tersedia langsung di outlet —
                pembelian tidak dilakukan melalui website.
            </p>
        </div>

        @if ($products->isEmpty())
            <div class="services-note reveal">
                <p><strong>Belum ada produk yang ditampilkan.</strong> Silakan hubungi kami untuk informasi produk grooming yang tersedia.</p>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-landing btn-landing-outline">
                    <i class="bi bi-whatsapp"></i> Hubungi Kami
                </a>
            </div>
        @else
            <div class="products-grid">
                @foreach ($products as $product)
                    @php
                        $inStock = $product->current_stock > 0;
                        $lowStock = $inStock && $product->current_stock <= $product->minimum_stock;
                    @endphp
                    <article class="product-card reveal">
                        <div class="product-media">
                            @if ($product->photo)
                                <img src="{{ $product->photo_url }}" alt="{{ $product->product_name }}" loading="lazy">
                            @else
                                <div class="product-media-empty"><i class="bi bi-droplet-half"></i></div>
                            @endif
                            @if ($product->category)
                                <span class="product-cat">{{ $product->category }}</span>
                            @endif
                        </div>
                        <div class="product-body">
                            <h3>{{ $product->product_name }}</h3>
                            <p>{{ $product->description ?: 'Produk grooming pilihan untuk perawatan harian pria modern.' }}</p>
                            <div class="product-foot">
                                <span class="product-price">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</span>
                                @if (! $inStock)
                                    <span class="product-stock is-out"><i class="bi bi-x-circle"></i> Habis</span>
                                @elseif ($lowStock)
                                    <span class="product-stock is-low"><i class="bi bi-exclamation-circle"></i> Stok terbatas</span>
                                @else
                                    <span class="product-stock is-available"><i class="bi bi-check-circle"></i> Tersedia</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="services-note reveal">
                <p>
                    <strong>Pembelian hanya di outlet.</strong> Stok dan harga di atas mengikuti data katalog
                    Ruang Barber. Hubungi kami untuk ketersediaan terbaru.
                </p>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-landing btn-landing-wa">
                    <i class="bi bi-whatsapp"></i> Tanyakan Produk
                </a>
            </div>
        @endif
    </div>
</section>
