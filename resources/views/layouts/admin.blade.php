<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — ABDUL JAYA Service</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/admin.css') }}">
    @stack('styles')
</head>

<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-wrapper">
        <aside class="admin-sidebar" aria-label="Menu Admin">
            <div class="brand-area">
                <a href="{{ route('admin.dashboard') }}" class="brand-title">
                    <span class="brand-title-mark">AJ</span>
                    <span>
                        ABDUL JAYA
                        <span class="d-block brand-role-tag">Panel Admin</span>
                    </span>
                </a>
                <button type="button" class="btn btn-sm btn-admin-outline d-lg-none" id="sidebarCloseBtn" aria-label="Tutup menu">
                    &times;
                </button>
            </div>

            <nav class="admin-nav">
                <div class="nav-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span>Dashboard</span>
                </a>

                <div class="nav-label mt-3">Manajemen Konten</div>
                <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <span>Layanan</span>
                </a>
                <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <span>Portofolio Proyek</span>
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                    <span>Moderasi Ulasan</span>
                    @if (($pendingReviewsCount ?? 0) > 0)
                        <span class="badge rounded-pill bg-warning text-dark">{{ $pendingReviewsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.faqs.index') }}" class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">
                    <span>FAQ</span>
                </a>

                <div class="nav-label mt-3">Konfigurasi</div>
                <a href="{{ route('admin.settings.edit') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <span>Pengaturan Situs</span>
                </a>
            </nav>

            <div class="admin-sidebar-footer">
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-admin-outline btn-sm d-lg-none" id="sidebarToggleBtn" aria-label="Buka menu">
                        &#9776; Menu
                    </button>
                    <h2 class="topbar-title">@yield('page_title', 'Dashboard')</h2>
                </div>

                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <span class="topbar-user-pill d-none d-sm-inline-flex">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-admin-outline">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success small">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger small">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>&copy; {{ date('Y') }} ABDUL JAYA Service Kelapa Gading</span>
                <span>Panel Administrasi Internal</span>
            </footer>
        </div>
    </div>

    <script>
        (function () {
            var toggleBtn = document.getElementById('sidebarToggleBtn');
            var closeBtn = document.getElementById('sidebarCloseBtn');
            var backdrop = document.getElementById('sidebarBackdrop');

            function closeSidebar() {
                document.body.classList.remove('sidebar-open');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-open');
                });
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', closeSidebar);
            }
            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }
        })();
    </script>
    @stack('scripts')
</body>

</html>
