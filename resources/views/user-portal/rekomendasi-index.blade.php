@extends('layouts.user-portal')

@section('title', 'Rekomendasi Alat Gunung & Gear Outdoor Terbaik 2026 - Mountrack')

@section('styles')
<style>
    .rekomendasi-hero {
        position: relative;
        background: var(--bg-midnight);
        min-height: 45vh;
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .rekomendasi-hero-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at top right, rgba(239, 68, 68, 0.15), transparent 50%),
                    radial-gradient(circle at bottom left, rgba(245, 158, 11, 0.1), transparent 50%);
        z-index: 1;
    }
    .gear-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        transition: transform 0.3s ease, border-color 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .gear-card:hover {
        transform: translateY(-5px);
        border-color: rgba(16, 185, 129, 0.4);
    }
    .btn-tiktok {
        background: #000000;
        color: #ffffff;
        border: 1px solid #ff0050;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .btn-tiktok:hover {
        background: #ff0050;
        color: #ffffff;
        box-shadow: 0 0 15px rgba(255, 0, 80, 0.4);
    }
    .btn-shopee {
        background: #EE4D2D;
        color: #ffffff;
        font-weight: 600;
    }
    .btn-shopee:hover { background: #d73719; color: #fff; }
    .btn-tokopedia {
        background: #03AC0E;
        color: #ffffff;
        font-weight: 600;
    }
    .btn-tokopedia:hover { background: #028a0b; color: #fff; }
    .badge-viral {
        background: linear-gradient(135deg, #00f2fe 0%, #4facfe 100%);
        color: #000;
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="rekomendasi-hero text-center text-white py-5">
    <div class="rekomendasi-hero-bg"></div>
    <div class="container position-relative z-2">
        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
            <i class="fab fa-tiktok me-1"></i> TikTok Affiliate & Tested Gear
        </span>
        <h1 class="display-4 fw-bold font-heading mb-3">
            Rekomendasi <span class="text-gradient-emerald">Alat Gunung</span> Terbaik
        </h1>
        <p class="lead text-gray-300 mx-auto" style="max-width: 750px;">
            Panduan terlengkap memilih perlengkapan pendakian aman, tahan cuaca ekstrem, dan sesuai budget. Cek review jujur dan promo di TikTok Shop / Marketplace!
        </p>
    </div>
</section>

<!-- Kategori Filter -->
<section class="py-4 bg-midnight border-bottom border-light border-opacity-10">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 justify-content-center">
            <a href="{{ route('rekomendasi.index') }}" class="btn btn-outline-success rounded-pill px-4 py-2 active">
                🔥 Semua Rekomendasi
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('rekomendasi.category', $cat->slug) }}" class="btn btn-outline-light rounded-pill px-4 py-2">
                    <i class="fas {{ $cat->icon ?? 'fa-mountain' }} me-1"></i> {{ $cat->nama_kategori }}
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Top Featured Gear -->
<section class="py-5" style="background: var(--bg-midnight);">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="text-white fw-bold mb-1">⭐ Gear Pilihan Pendaki</h2>
                <p class="text-gray-400 small mb-0">Rekomendasi perlengkapan teruji lapangan dengan ulasan terbaik</p>
            </div>
        </div>

        <div class="row g-4">
            @foreach($featuredGears as $gear)
            <div class="col-md-4">
                <div class="gear-card p-4">
                    <!-- Carousel Swipeable Multi-Foto Galeri -->
                    @if(!empty($gear->foto_galeri) && count($gear->foto_galeri) > 0)
                        <div id="carousel-index-{{ $gear->id }}" class="carousel slide mb-3 rounded-3 overflow-hidden shadow-sm" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                @foreach($gear->foto_galeri as $index => $img)
                                    <button type="button" data-bs-target="#carousel-index-{{ $gear->id }}" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></button>
                                @endforeach
                            </div>
                            <div class="carousel-inner">
                                @foreach($gear->foto_galeri as $index => $img)
                                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/' . $img) }}" class="d-block w-100 object-fit-cover" style="height: 200px;" alt="{{ $gear->nama_produk }}">
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carousel-index-{{ $gear->id }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carousel-index-{{ $gear->id }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        </div>
                    @elseif($gear->foto_produk)
                        <img src="{{ asset('storage/' . $gear->foto_produk) }}" class="img-fluid rounded-3 mb-3 w-100 object-fit-cover" style="max-height: 200px;" alt="{{ $gear->nama_produk }}">
                    @endif

                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-30 rounded-pill px-3 py-1">
                            {{ $gear->category->nama_kategori ?? 'Outdoor' }}
                        </span>
                        @if($gear->badge)
                            <span class="badge badge-viral rounded-pill px-3 py-1">
                                <i class="fab fa-tiktok me-1"></i> {{ $gear->badge }}
                            </span>
                        @endif
                    </div>

                    <h4 class="text-white fw-bold mb-1">{{ $gear->nama_produk }}</h4>
                    <p class="text-warning small mb-3">
                        <i class="fas fa-star"></i> {{ number_format($gear->rating, 1) }} / 5.0
                    </p>

                    <p class="text-gray-300 small flex-grow-1 mb-4">
                        {{ $gear->review_singkat }}
                    </p>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top border-light border-opacity-10 mb-3">
                        <span class="text-gray-400 small">Estimasi Harga</span>
                        <span class="text-emerald fw-bold fs-5">Rp {{ number_format($gear->harga_estimasi, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-grid gap-2">
                        @if($gear->link_tiktok)
                            <a href="{{ $gear->link_tiktok }}" target="_blank" class="btn btn-tiktok rounded-pill py-2">
                                <i class="fab fa-tiktok me-2"></i> Beli di TikTok Shop
                            </a>
                        @endif
                        <div class="d-flex gap-2">
                            @if($gear->link_shopee)
                                <a href="{{ $gear->link_shopee }}" target="_blank" class="btn btn-shopee flex-grow-1 rounded-pill py-2 small">
                                    <i class="fas fa-shopping-bag me-1"></i> Shopee
                                </a>
                            @endif
                            @if($gear->link_tokopedia)
                                <a href="{{ $gear->link_tokopedia }}" target="_blank" class="btn btn-tokopedia flex-grow-1 rounded-pill py-2 small">
                                    <i class="fas fa-store me-1"></i> Tokopedia
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Artikel Rekomendasi SEO List -->
<section class="py-5 bg-dark">
    <div class="container">
        <h2 class="text-white fw-bold mb-4">📚 Artikel Panduan & Rekomendasi Gear</h2>
        <div class="row g-4">
            @foreach($articles as $art)
            <div class="col-md-6">
                <div class="card bg-midnight text-white border border-secondary border-opacity-25 rounded-4 overflow-hidden h-100 p-4">
                    <h3 class="h4 fw-bold text-emerald mb-2">
                        <a href="{{ route('rekomendasi.article', $art->slug) }}" class="text-white text-decoration-none hover-emerald">
                            {{ $art->judul }}
                        </a>
                    </h3>
                    <p class="text-gray-400 small mb-3">
                        {{ Str::limit($art->ringkasan, 140) }}
                    </p>
                    <div class="d-flex align-items-center justify-content-between mt-auto pt-3 border-top border-secondary border-opacity-25">
                        <span class="text-gray-500 small"><i class="far fa-eye me-1"></i> {{ $art->views_count }} views</span>
                        <a href="{{ route('rekomendasi.article', $art->slug) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                            Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Banner Promosi Mountrack App -->
<section class="py-5 text-center position-relative overflow-hidden" style="background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);">
    <div class="container py-4">
        <h2 class="display-5 fw-bold text-white mb-3">Mendaki Lebih Aman Bersama Mountrack</h2>
        <p class="lead text-gray-200 mb-4 mx-auto" style="max-width: 650px;">
            Dapatkan akses Peta 3D Offline, Peringatan Badai Real-Time, dan Fitur Peluit/Senter Darurat SOS di genggaman Anda.
        </p>
        <a href="{{ route('user-portal.download') }}" class="btn btn-warning btn-lg px-5 py-3 rounded-pill fw-bold text-dark shadow-lg">
            <i class="fab fa-google-play me-2"></i> Download Gratis Mountrack App
        </a>
    </div>
</section>
@endsection
