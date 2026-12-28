@extends('layouts.landing')

@section('content')
    <div class="lp-shell">
        <header class="lp-header">
            <a href="{{ route('landing') }}" class="lp-brand">
                <span class="lp-brand-logo">
                    <x-logo-mark width="34" height="34" />
                </span>
                <span class="lp-brand-text">
                    <strong>R&amp;B BARBERSHOP</strong>
                    <small>{{ strtoupper($rb['tagline'] ?? 'Urban Grooming') }}</small>
                </span>
            </a>
        </header>

        <main class="lp-main">
            <div class="lp-content">
                <div class="lp-eyebrow">R&amp;B BARBERSHOP &mdash; MODERN URBAN GROOMING</div>
                <h1 class="lp-title">
                    <span>{{ $rb['headline'][0] ?? 'LOOK SHARP.' }}</span>
                    <span>{{ $rb['headline'][1] ?? 'FEEL CONFIDENT.' }}</span>
                </h1>
                <p class="lp-desc">{{ $rb['description'] }}</p>

                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="lp-btn" id="lpLoginBtn">
                    {{ auth()->check() ? 'GO TO DASHBOARD' : 'PRESS HERE TO LOGIN' }}
                </a>
            </div>
        </main>

        <footer class="lp-footer">
            <span>R&amp;B BARBERSHOP MANAGEMENT</span>
            <span>&copy; {{ date('Y') }}</span>
        </footer>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('lpLoginBtn');
            var shell = document.querySelector('.lp-shell');
            if (!btn || !shell) return;
            btn.addEventListener('click', function (e) {
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
                e.preventDefault();
                var href = btn.getAttribute('href');
                shell.classList.add('lp-leaving');
                setTimeout(function () {
                    window.location.href = href;
                }, 380);
            });
        })();
    </script>
@endsection
