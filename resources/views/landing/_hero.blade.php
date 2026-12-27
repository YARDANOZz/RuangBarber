@php
    $waUrl = 'https://wa.me/' . $rb['whatsapp_number'] . '?text=' . urlencode($rb['whatsapp_message']);
@endphp
<section class="hero" id="home">
    <div class="l-container">
        <div class="hero-grid">
            <div>
                <div class="hero-eyebrow">{{ $rb['tagline'] }} · Lhokseumawe</div>
                <h1>
                    <span class="line">{{ $rb['headline'][0] ?? 'LOOK SHARP.' }}</span>
                    <span class="line line-accent">{{ $rb['headline'][1] ?? 'FEEL CONFIDENT.' }}</span>
                </h1>
                <p class="hero-desc">{{ $rb['description'] }}</p>

                <div class="hero-cta">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-landing btn-landing-light">
                        <i class="bi bi-calendar2-check"></i> Book an Appointment
                    </a>
                    <a href="#services" class="btn-landing btn-landing-ghost">
                        Explore Services <i class="bi bi-arrow-down-right"></i>
                    </a>
                </div>

                <div class="hero-meta">
                    <div class="hero-meta-item">
                        <i class="bi bi-scissors"></i>
                        <div>
                            <strong>Precision Cuts &amp; Skin Fades</strong>
                            <span>Signature barber craft</span>
                        </div>
                    </div>
                    <div class="hero-meta-item">
                        <i class="bi bi-whatsapp"></i>
                        <div>
                            <strong>Walk-ins &amp; WhatsApp Booking</strong>
                            <span>Tanpa sistem booking online</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-card">
                <div class="hero-card-brand">
                    <span class="mark"><x-logo-mark width="22" height="22" /></span>
                    <div>
                        <strong>Ruang Barber</strong>
                        <small>Walk-ins &amp; Appointments</small>
                    </div>
                </div>

                <div class="hero-card-rows">
                    <div class="hero-card-row">
                        <i class="bi bi-clock"></i>
                        <div>
                            <strong>Opening Hours</strong>
                            <div class="hero-card-hours">
                                @foreach ($rb['opening_hours'] as $hour)
                                    <div><strong>{{ $hour['day'] }}</strong> · {{ $hour['hours'] }}</div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="hero-card-row">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <strong>Shop Address</strong>
                            <span>{{ $rb['address'] }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn-landing btn-landing-wa">
                    <i class="bi bi-whatsapp"></i> Chat via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
