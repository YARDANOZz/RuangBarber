@php
    $waUrl = 'https://wa.me/' . $rb['whatsapp_number'] . '?text=' . urlencode($rb['whatsapp_message']);
@endphp
<section class="section" id="about">
    <div class="l-container">
        <div class="about-grid">
            <div class="about-visual reveal">
                <img src="{{ asset('images/about-interior.jpg') }}" alt="Interior Ruang Barber" loading="lazy">
                <div class="about-badge">
                    <i class="bi bi-award"></i>
                    <div>
                        <strong>Urban Grooming</strong>
                        <small>Lhokseumawe, Aceh</small>
                    </div>
                </div>
            </div>

            <div class="about-text reveal">
                <div class="section-eyebrow">About Us</div>
                <h2 class="section-title">Lebih dari sekadar potong rambut — ruang untuk tampil percaya diri.</h2>
                <p>
                    Ruang Barber lahir dari keyakinan bahwa perawatan pria seharusnya terasa personal, rapi, dan
                    menyenangkan. Kami menggabungkan teknik barber klasik dengan sentuhan urban modern untuk
                    menghasilkan potongan yang presisi dan tahan lama.
                </p>
                <p>
                    Setiap kursi dirancang untuk memberikan pengalaman grooming yang santai: konsultasi gaya,
                    eksekusi detail, hingga perawatan setelahnya dengan produk pilihan.
                </p>

                <div class="about-team">
                    <span><i class="bi bi-person-badge"></i> Owner: <strong>{{ $rb['owner'] }}</strong></span>
                    <span><i class="bi bi-scissors"></i> Head Capster: <strong>{{ $rb['head_capster'] }}</strong></span>
                </div>

                <div class="about-values">
                    @foreach ($rb['values'] as $value)
                        <div class="about-value">
                            <span class="about-value-icon"><i class="bi {{ $value['icon'] }}"></i></span>
                            <div>
                                <strong>{{ $value['title'] }}</strong>
                                <span>{{ $value['text'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-landing btn-landing-primary">
                    <i class="bi bi-whatsapp"></i> Booking via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
