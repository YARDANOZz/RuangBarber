@php
    $waUrl = 'https://wa.me/' . $rb['whatsapp_number'] . '?text=' . urlencode($rb['whatsapp_message']);
@endphp
<section class="section section-bg" id="services">
    <div class="l-container">
        <div class="section-head reveal">
            <div>
                <div class="section-eyebrow">Our Services</div>
                <h2 class="section-title">Layanan barber yang dirancang untuk setiap gaya.</h2>
            </div>
            <p class="section-lead">
                Semua layanan dilakukan oleh kapster berpengalaman. Untuk jadwal dan ketersediaan, hubungi kami
                melalui WhatsApp atau datang langsung.
            </p>
        </div>

        <div class="services-grid">
            @foreach ($rb['services'] as $index => $service)
                <article class="service-card reveal">
                    <div class="service-media">
                        <img src="{{ asset($service['image']) }}" alt="{{ $service['name'] }}"
                             style="object-position: {{ $service['position'] ?? 'center' }};" loading="lazy">
                        <span class="service-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="service-body">
                        <span class="service-tag"><i class="bi bi-scissors"></i> {{ $service['category'] }}</span>
                        <h3>{{ $service['name'] }}</h3>
                        <p>{{ $service['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="services-note reveal">
            <p>
                <strong>Daftar layanan bersifat informasi.</strong> Harga dan estimasi waktu dapat berbeda
                tergantung kerumitan gaya — silakan konfirmasi ke barber kami sebelum memulai.
            </p>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-landing btn-landing-primary">
                <i class="bi bi-whatsapp"></i> Tanya Layanan
            </a>
        </div>
    </div>
</section>
