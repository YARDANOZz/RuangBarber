<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('ruangbarber.name') }}</title>
    <link rel="icon" href="{{ asset('images/logo-rb.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="rb-app">
    @php $authUser = auth()->user(); @endphp

    <div class="rb-sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="rb-sidebar" id="rbSidebar">
        <a href="{{ route('dashboard') }}" class="rb-brand text-decoration-none">
            <span class="rb-brand-mark"><x-logo-mark width="32" height="32" /></span>
            <span class="rb-brand-text">
                <strong>R&amp;B BARBERSHOP</strong>
                <small>MANAGEMENT</small>
            </span>
        </a>

        <nav class="rb-nav" aria-label="Menu utama">
            <div class="rb-nav-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="rb-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
            </a>

            @if ($authUser->isAdmin())
                <div class="rb-nav-label">Manajemen</div>
                <a href="{{ route('master-data.index') }}" class="rb-nav-link {{ request()->routeIs('master-data.*', 'operational-items.*', 'grooming-products.*', 'suppliers.*', 'staff.*') && ! request()->routeIs('operational-items.browse') ? 'active' : '' }}">
                    <i class="bi bi-database"></i><span>Master Data</span>
                </a>
                <a href="{{ route('procurements.index') }}" class="rb-nav-link {{ request()->routeIs('procurements.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i><span>Pengadaan Barang</span>
                </a>
                <a href="{{ route('inventory.index') }}" class="rb-nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <i class="bi bi-boxes"></i><span>Manajemen Stok</span>
                </a>
                <a href="{{ route('operational-usage.index') }}" class="rb-nav-link {{ request()->routeIs('operational-usage.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-minus"></i><span>Pemakaian Operasional</span>
                </a>
                <a href="{{ route('pos.index') }}" class="rb-nav-link {{ request()->routeIs('pos.*', 'sales.*') ? 'active' : '' }}">
                    <i class="bi bi-cart3"></i><span>Penjualan / POS</span>
                </a>
                <a href="{{ route('attendance.index') }}" class="rb-nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check"></i><span>Kehadiran</span>
                </a>
                <a href="{{ route('reports.index') }}" class="rb-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span>
                </a>
            @else
                <div class="rb-nav-label">Aktivitas Saya</div>
                <a href="{{ route('my-attendance.index') }}" class="rb-nav-link {{ request()->routeIs('my-attendance.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check"></i><span>Kehadiran Saya</span>
                </a>
                <a href="{{ route('operational-items.browse') }}" class="rb-nav-link {{ request()->routeIs('operational-items.browse') ? 'active' : '' }}">
                    <i class="bi bi-boxes"></i><span>Barang Operasional</span>
                </a>
                <a href="{{ route('operational-usage.index') }}" class="rb-nav-link {{ request()->routeIs('operational-usage.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard-minus"></i><span>Pemakaian Operasional</span>
                </a>
            @endif

            <div class="rb-nav-label">Akun</div>
            <a href="{{ route('account.edit') }}" class="rb-nav-link {{ request()->routeIs('account.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i><span>Pengaturan Akun</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rb-nav-link rb-nav-logout">
                    <i class="bi bi-box-arrow-right"></i><span>Logout</span>
                </button>
            </form>
        </nav>

        <div class="rb-sidebar-foot">
            @if ($authUser->isAdmin())
                <strong>Akses Admin / Supervisor</strong>
                Kelola master data, pengadaan, stok, POS, kehadiran, dan laporan operasional.
            @else
                <strong>Akses Kapster</strong>
                Catat kehadiran dan pemakaian barang operasional. Hubungi admin untuk akses lainnya.
            @endif
        </div>
    </aside>

    <div class="rb-main">
        <header class="rb-topbar">
            <div class="d-flex align-items-center gap-3" style="min-width: 0;">
                <button type="button" class="rb-icon-btn d-lg-none" id="sidebarToggle" aria-label="Buka menu navigasi">
                    <i class="bi bi-list"></i>
                </button>
                <div style="min-width: 0;">
                    <div class="rb-topbar-title text-truncate">@yield('title', 'Dashboard')</div>
                    <nav class="rb-breadcrumb" aria-label="Breadcrumb">
                        <a href="{{ route('dashboard') }}">Ruang Barber</a>
                        <i class="bi bi-chevron-right"></i>
                        <span>@yield('breadcrumb', 'Dashboard')</span>
                    </nav>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <div class="dropdown">
                    <button type="button" class="rb-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifikasi stok menipis">
                        <i class="bi bi-bell"></i>
                        @if (($topbarLowStockCount ?? 0) > 0)
                            <span class="rb-notif-dot">{{ $topbarLowStockCount > 9 ? '9+' : $topbarLowStockCount }}</span>
                        @endif
                    </button>
                    <div class="dropdown-menu dropdown-menu-end rb-dropdown rb-notif-menu">
                        <div class="rb-dropdown-head">
                            <strong>Notifikasi Stok</strong>
                            <span>
                                @if (($topbarLowStockCount ?? 0) > 0)
                                    {{ $topbarLowStockCount }} barang mencapai atau di bawah stok minimum
                                @else
                                    Semua stok dalam kondisi aman
                                @endif
                            </span>
                        </div>
                        @forelse (($topbarLowStockItems ?? collect()) as $lowStockProduct)
                            <a class="rb-notif-item" href="{{ $authUser->isAdmin() ? route('inventory.show', $lowStockProduct) : route('operational-items.browse') }}">
                                <span class="rb-notif-icon tone-{{ $lowStockProduct->stock_status_tone }}">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </span>
                                <span>
                                    <strong>{{ $lowStockProduct->product_name }}</strong>
                                    <small>Sisa {{ $lowStockProduct->current_stock }} {{ $lowStockProduct->unit }} · minimum {{ $lowStockProduct->minimum_stock }} {{ $lowStockProduct->unit }}</small>
                                </span>
                            </a>
                        @empty
                            <div class="rb-dropdown-empty">Tidak ada barang yang perlu direstok saat ini.</div>
                        @endforelse
                        @if ($authUser->isAdmin())
                            <a class="rb-dropdown-foot" href="{{ route('inventory.index', ['stock' => 'low']) }}">Lihat semua stok menipis</a>
                        @endif
                    </div>
                </div>

                <div class="dropdown">
                    <button type="button" class="rb-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="rb-avatar">{{ $authUser->initials }}</span>
                        <span class="d-none d-md-flex flex-column">
                            <strong>{{ $authUser->full_name }}</strong>
                            <small>{{ $authUser->role_label }}</small>
                        </span>
                        <i class="bi bi-chevron-down small text-muted d-none d-md-inline"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end rb-dropdown">
                        <a class="dropdown-item" href="{{ route('account.edit') }}">
                            <i class="bi bi-person-gear me-2"></i>Pengaturan Akun
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="rb-content">
            @yield('content')
        </main>

        <footer class="rb-footer d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Ruang Barber — Sistem Informasi Internal</span>
            <span>Outlet Lhokseumawe, Aceh</span>
        </footer>
    </div>

    @include('components.toast')
    @include('components.confirm-modal')

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
