@php
    $waUrl = 'https://wa.me/' . $rb['whatsapp_number'] . '?text=' . urlencode($rb['whatsapp_message']);
    $mapEmbed = 'https://www.google.com/maps?q=' . urlencode($rb['maps_query']) . '&output=embed';
@endphp
<section class="section section-bg" id="contact">
    <div class="l-container">
        <div class="section-head reveal">
            <div>
                <div class="section-eyebrow">Contact &amp; Location</div>
                <h2 class="section-title">Kunjungi Ruang Barber di Lhokseumawe.</h2>
            </div>
            <p class="section-lead">
                Walk-in langsung ke outlet atau hubungi kami terlebih dahulu melalui WhatsApp untuk memastikan
                jadwal dan ketersediaan barber.
            </p>
        </div>

        <div class="contact-grid">
            <div class="contact-info reveal">
                <div class="contact-item">
                    <span class="contact-item-icon"><i class="bi bi-geo-alt"></i></span>
                    <div>
                        <strong>Alamat</strong>
                        <p>{{ $rb['address'] }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <span class="contact-item-icon"><i class="bi bi-whatsapp"></i></span>
                    <div>
                        <strong>WhatsApp / Telepon</strong>
                        <p>{{ $rb['whatsapp_display'] }}</p>
                        <span>Respon cepat pada jam operasional.</span>
                    </div>
                </div>

                <div class="contact-item">
                    <span class="contact-item-icon"><i class="bi bi-clock"></i></span>
                    <div style="flex: 1;">
                        <strong>Jam Operasional</strong>
                        <ul class="contact-hours list-unstyled mb-0 mt-2">
                            @foreach ($rb['opening_hours'] as $hour)
                                <li>{{ $hour['day'] }} <span>{{ $hour['hours'] }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="contact-actions">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-landing btn-landing-wa">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp
                    </a>
                    <a href="{{ $rb['maps_url'] }}" target="_blank" rel="noopener" class="btn-landing btn-landing-outline">
                        <i class="bi bi-geo-alt"></i> Buka di Maps
                    </a>
                </div>
            </div>

            <div class="contact-map reveal">
                <iframe src="{{ $mapEmbed }}" title="Lokasi Ruang Barber di Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>
