@php
    $waUrl = 'https://wa.me/' . $rb['whatsapp_number'] . '?text=' . urlencode($rb['whatsapp_message']);
@endphp
<header class="site-nav" id="siteNav">
    <div class="l-container">
        <div class="nav-inner">
            <a href="#home" class="site-brand" aria-label="Ruang Barber — Beranda">
                <span class="site-brand-mark"><x-logo-mark width="26" height="26" /></span>
                <span class="site-brand-text">
                    <strong>RUANG BARBER</strong>
                    <small>{{ $rb['tagline'] }}</small>
                </span>
            </a>

            <nav aria-label="Navigasi utama">
                <ul class="site-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>

            <div class="nav-actions">
                <a href="{{ $rb['maps_url'] }}" target="_blank" rel="noopener" class="nav-btn nav-btn-location">
                    <i class="bi bi-geo-alt"></i> Location
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="nav-btn nav-btn-book">
                    <i class="bi bi-whatsapp"></i> Book Now
                </a>
                <button type="button" class="nav-burger" id="navBurger" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileMenu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>

        <div class="mobile-menu" id="mobileMenu">
            <a href="#home">Home <i class="bi bi-arrow-right"></i></a>
            <a href="#about">About <i class="bi bi-arrow-right"></i></a>
            <a href="#services">Services <i class="bi bi-arrow-right"></i></a>
            <a href="#products">Products <i class="bi bi-arrow-right"></i></a>
            <a href="#gallery">Gallery <i class="bi bi-arrow-right"></i></a>
            <a href="#contact">Contact <i class="bi bi-arrow-right"></i></a>
            <div class="mobile-actions">
                <a href="{{ $rb['maps_url'] }}" target="_blank" rel="noopener" class="nav-btn nav-btn-location">
                    <i class="bi bi-geo-alt"></i> Location
                </a>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="nav-btn nav-btn-book">
                    <i class="bi bi-whatsapp"></i> Book Now
                </a>
            </div>
        </div>
    </div>
</header>
