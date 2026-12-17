<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    @include('layouts.head')
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg bg-body border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
            <span class="brand-mark"><i class="bi bi-bag-heart-fill"></i></span>Merch Kampus
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('pesan.*') ? 'active' : '' }}" href="{{ route('pesan.create') }}">Pesan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('styleguide') ? 'active' : '' }}" href="{{ route('styleguide') }}">Panduan Desain</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-3" data-theme-toggle aria-label="Ganti tema">
                    <i class="bi bi-moon-stars"></i>
                </button>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-brand"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-brand"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk Admin</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @yield('content')
</main>

<footer class="footer-site mt-5 py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="fw-bold text-white fs-5 mb-2"><i class="bi bi-bag-heart-fill me-2"></i>Merch Kampus</div>
                <p class="mb-0">Contoh proyek Laravel untuk praktikum Pemrograman Web. Semua produk dan data pada situs ini fiktif.</p>
            </div>
            <div class="col-6 col-md-3">
                <div class="fw-semibold text-white mb-2">Jelajahi</div>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('shop.index') }}">Semua produk</a></li>
                    <li><a href="{{ route('pesan.create') }}">Form pesanan</a></li>
                    <li><a href="{{ route('styleguide') }}">Panduan desain</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <div class="fw-semibold text-white mb-2">Dibangun dengan</div>
                <p class="mb-0">Laravel 13, MySQL, Bootstrap 5.3, Bootstrap Icons</p>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <small>&copy; {{ date('Y') }} Merch Kampus. Proyek belajar.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
