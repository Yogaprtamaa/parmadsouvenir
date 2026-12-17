@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- Banner cuaca Jakarta (Open-Meteo API) --}}
@if ($suhu !== null)
    <div class="alert alert-info mb-0 rounded-0 border-0 border-bottom">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <i class="bi bi-cloud-sun-fill me-2"></i>
                Cuaca Jakarta saat ini: <strong>{{ $suhu }} °C</strong>
                @if ($angin !== null)
                    <span class="ms-2 text-body-secondary">&bull; Angin {{ $angin }} km/jam</span>
                @endif
            </div>
            <small class="text-body-secondary">Sumber: Open-Meteo API</small>
        </div>
    </div>
@endif

{{-- Hero --}}
<section class="hero py-5">
    <div class="container py-4 py-lg-5 position-relative" style="z-index:1">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge badge-soft mb-3"><i class="bi bi-stars me-1"></i>Koleksi terbaru semester ini</span>
                <h1 class="display-4 fw-bold mb-3">Bawa semangat kampus ke mana saja.</h1>
                <p class="lead mb-4">Jaket, tumbler, tote bag, dan perlengkapan belajar. Dirancang sederhana, nyaman dipakai, dan siap menemani harimu.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('shop.index') }}" class="btn btn-light btn-lg rounded-3 fw-semibold">Lihat produk <i class="bi bi-arrow-right ms-1"></i></a>
                    <a href="{{ route('pesan.create') }}" class="btn btn-outline-light btn-lg rounded-3 fw-semibold"><i class="bi bi-bag-plus me-1"></i>Pesan souvenir</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-4">
                    <div class="col-6"><div class="hero-stat"><strong>{{ $totalProducts }}</strong>produk tersedia</div></div>
                    <div class="col-6"><div class="hero-stat"><strong>{{ count(\App\Models\Product::CATEGORIES) }}</strong>kategori</div></div>
                    <div class="col-6"><div class="hero-stat"><strong>{{ $featured->count() }}</strong>produk unggulan</div></div>
                    <div class="col-6"><div class="hero-stat"><strong>100%</strong>data fiktif</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Kategori --}}
<section class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="text-brand fw-semibold mb-1">Jelajahi</p>
            <h2 class="section-title mb-0">Belanja per kategori</h2>
        </div>
    </div>
    <div class="row g-3">
        @foreach (\App\Models\Product::CATEGORIES as $name => $icon)
            <div class="col-6 col-lg-3">
                <a href="{{ route('shop.index', ['category' => $name]) }}" class="card card-soft category-tile h-100 text-decoration-none text-reset">
                    <div class="card-body p-4">
                        <div class="icon mb-3"><i class="bi {{ $icon }}"></i></div>
                        <h3 class="h6 mb-1">{{ $name }}</h3>
                        <small class="text-body-secondary">{{ $counts[$name] ?? 0 }} produk</small>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- Produk unggulan --}}
<section class="container py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <p class="text-brand fw-semibold mb-1">Pilihan kami</p>
            <h2 class="section-title mb-0">Produk unggulan</h2>
        </div>
        <a href="{{ route('shop.index') }}" class="btn btn-outline-brand d-none d-sm-inline-block">Semua produk</a>
    </div>
    <div class="row g-4">
        @forelse ($featured as $product)
            <div class="col-6 col-lg-3"><x-product-card :product="$product" /></div>
        @empty
            <div class="col-12"><div class="alert alert-info mb-0">Belum ada produk unggulan. Jalankan <code>php artisan migrate --seed</code>.</div></div>
        @endforelse
    </div>
</section>

{{-- Keunggulan --}}
<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="d-flex gap-3">
                <div class="category-tile"><div class="icon"><i class="bi bi-truck"></i></div></div>
                <div><h3 class="h6">Ambil di kampus</h3><p class="text-body-secondary mb-0">Pesan dari mana saja, ambil di sekretariat tanpa ongkos kirim.</p></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex gap-3">
                <div class="category-tile"><div class="icon"><i class="bi bi-patch-check"></i></div></div>
                <div><h3 class="h6">Bahan berkualitas</h3><p class="text-body-secondary mb-0">Dipilih agar awet dipakai berkuliah dan mudah dirawat.</p></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex gap-3">
                <div class="category-tile"><div class="icon"><i class="bi bi-people"></i></div></div>
                <div><h3 class="h6">Untuk komunitas</h3><p class="text-body-secondary mb-0">Pemesanan jumlah banyak untuk himpunan dan acara kampus.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- Ajakan --}}
<section class="container pb-4">
    <div class="rounded-4 p-5 text-white text-center" style="background:linear-gradient(135deg,#0f2447,#1f4e9c)">
        <h2 class="fw-bold mb-2">Kelola katalog sendiri</h2>
        <p class="mb-4 text-white-50">Masuk ke panel admin untuk melihat dan mengelola produk.</p>
        <a href="{{ route('login') }}" class="btn btn-light btn-lg rounded-3 fw-semibold">Masuk admin</a>
    </div>
</section>
@endsection
