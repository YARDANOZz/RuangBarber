<section class="section gallery-section" id="gallery">
    <div class="l-container">
        <div class="section-head section-head-center reveal">
            <div class="section-eyebrow">Gallery</div>
            <h2 class="section-title">Suasana &amp; hasil potongan Ruang Barber.</h2>
            <p class="section-lead">Intip interior, momen, dan hasil karya barber kami. Klik foto untuk melihat lebih besar.</p>
        </div>

        <div class="gallery-grid reveal">
            @foreach ($rb['gallery'] as $index => $item)
                <button type="button"
                        class="gallery-item {{ $index === 0 ? 'span-2' : ($index === 3 || $index === 6 ? 'span-w' : '') }}"
                        data-lightbox="{{ asset($item['image']) }}"
                        data-lightbox-caption="{{ $item['caption'] }}"
                        aria-label="Lihat foto: {{ $item['caption'] }}">
                    <img src="{{ asset($item['image']) }}" alt="{{ $item['caption'] }}"
                         style="object-position: {{ $item['position'] ?? 'center' }};" loading="lazy">
                    <span class="gallery-caption">
                        <span>{{ $item['caption'] }}</span>
                        <i class="bi bi-arrows-fullscreen"></i>
                    </span>
                </button>
            @endforeach
        </div>
    </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau galeri">
    <button type="button" class="lightbox-btn lightbox-close" data-lightbox-close aria-label="Tutup galeri">
        <i class="bi bi-x-lg"></i>
    </button>
    <button type="button" class="lightbox-btn lightbox-prev" data-lightbox-prev aria-label="Foto sebelumnya">
        <i class="bi bi-chevron-left"></i>
    </button>
    <button type="button" class="lightbox-btn lightbox-next" data-lightbox-next aria-label="Foto berikutnya">
        <i class="bi bi-chevron-right"></i>
    </button>
    <figure class="lightbox-figure">
        <img src="" alt="Galeri Ruang Barber" data-lightbox-img>
        <figcaption class="lightbox-caption" data-lightbox-caption></figcaption>
    </figure>
</div>
