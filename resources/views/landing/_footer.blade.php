@php
    $waUrl = 'https://wa.me/' . $rb['whatsapp_number'] . '?text=' . urlencode($rb['whatsapp_message']);
    $isLoggedIn = auth()->check();
@endphp
<footer class="site-footer">
    <div class="l-container">
        <div class="footer-grid">
            <div>
                <a href="#home" class="footer-brand">
                    <span class="footer-brand-mark"><x-logo-mark width="22" height="22" /></span>
                    <span>
                        <strong>RUANG BARBER</strong>
                        <small>{{ $rb['tagline'] }}</small>
                    </span>
                </a>
                <p>
                    Modern urban barbershop di Lhokseumawe. Clean fades, precision haircuts, dan pengalaman
                    grooming premium untuk percaya diri setiap hari.
                </p>
                <div class="footer-social">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp Ruang Barber"><i class="bi bi-whatsapp"></i></a>
                    <a href="https://instagram.com/{{ ltrim($rb['instagram'], '@') }}" target="_blank" rel="noopener" aria-label="Instagram Ruang Barber"><i class="bi bi-instagram"></i></a>
                    <a href="mailto:{{ $rb['email'] }}" aria-label="Email Ruang Barber"><i class="bi bi-envelope"></i></a>
                </div>
            </div>

            <div>
                <h4>Explore</h4>
                <ul class="footer-links list-unstyled">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4>Layanan</h4>
                <ul class="footer-links list-unstyled">
                    @foreach (array_slice($rb['services'], 0, 5) as $service)
                        <li><a href="#services">{{ $service['name'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4>Jam Operasional</h4>
                <ul class="footer-links footer-hours list-unstyled">
                    @foreach ($rb['opening_hours'] as $hour)
                        <li>{{ $hour['day'] }} <span>{{ $hour['hours'] }}</span></li>
                    @endforeach
                </ul>
                <ul class="footer-links list-unstyled" style="margin-top: 14px;">
                    <li>{{ $rb['address'] }}</li>
                    <li>{{ $rb['whatsapp_display'] }}</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Ruang Barber · Owner: {{ $rb['owner'] }} · Head Capster: {{ $rb['head_capster'] }} · Lhokseumawe, Aceh.</span>
            <span>
                <a href="{{ $isLoggedIn ? route('dashboard') : route('login') }}">
                    {{ $isLoggedIn ? 'Buka Dashboard' : 'Login Staf' }}
                </a>
            </span>
        </div>
    </div>
</footer>
