@extends('layouts.user-portal')

@section('title', $article->meta_title ?? $article->judul)

@section('styles')
<meta name="description" content="{{ $article->meta_description }}">
<meta name="keywords" content="{{ $article->meta_keywords }}">

<!-- OpenGraph Meta Tags for Social & Google -->
<meta property="og:title" content="{{ $article->meta_title }}">
<meta property="og:description" content="{{ $article->meta_description }}">
<meta property="og:type" content="article">
<meta property="og:url" content="{{ url()->current() }}">
<link rel="canonical" href="{{ url()->current() }}">

<!-- Schema.org JSON-LD Structured Data for Google Rich Snippet -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $article->judul }}",
  "description": "{{ $article->meta_description }}",
  "author": {
    "@type": "Organization",
    "name": "Mountrack Outdoor Gear Team"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Mountrack Indonesia",
    "url": "https://mountrack.com"
  },
  "datePublished": "{{ $article->created_at->toIso8601String() }}",
  "dateModified": "{{ $article->updated_at->toIso8601String() }}"
}
</script>

<style>
    .article-container {
        max-width: 850px;
        margin: 0 auto;
        color: #e2e8f0;
        font-size: 1.15rem;
        line-height: 1.9;
    }
    .article-container h2 {
        color: #10b981;
        font-weight: 700;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    .affiliate-box {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 16px;
        padding: 24px;
        margin: 30px 0;
    }
    .btn-tiktok-lg {
        background: #000000;
        color: #ffffff;
        border: 2px solid #ff0050;
        font-weight: 700;
        font-size: 1.1rem;
    }
    .btn-tiktok-lg:hover {
        background: #ff0050;
        color: #ffffff;
        box-shadow: 0 0 20px rgba(255, 0, 80, 0.5);
    }
</style>
@endsection

@section('content')
<section class="py-5 bg-midnight text-white" style="background: var(--bg-midnight);">
    <div class="container">
        <div class="article-container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user-portal.index') }}" class="text-emerald">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('rekomendasi.index') }}" class="text-emerald">Rekomendasi Gear</a></li>
                    <li class="breadcrumb-item active text-gray-400" aria-current="page">{{ Str::limit($article->judul, 30) }}</li>
                </ol>
            </nav>

            <h1 class="display-4 fw-bold mb-3">{{ $article->judul }}</h1>
            <p class="text-gray-400 small mb-4">
                <i class="far fa-calendar-alt me-1"></i> {{ $article->created_at->format('d M Y') }} &bull; 
                <i class="far fa-eye ms-2 me-1"></i> {{ $article->views_count }} views
            </p>

            @if($article->thumbnail)
                <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="{{ $article->judul }}" class="img-fluid rounded-4 mb-5 shadow">
            @endif

            <div class="article-content">
                {!! $article->konten_html !!}
            </div>

            <!-- Widget Rekomendasi Gear Pilihan di Artikel -->
            <div class="mt-5 pt-4 border-top border-secondary">
                <h3 class="text-emerald fw-bold mb-4">🛍️ Rekomendasi Produk Pilihan dalam Artikel Ini</h3>
                <div class="row g-4">
                    @foreach($relatedGears as $gear)
                    <div class="col-md-6">
                        <div class="affiliate-box">
                            <!-- Foto Produk Swipeable Slider Carousel -->
                            @if(!empty($gear->foto_galeri) && count($gear->foto_galeri) > 0)
                                <div id="carousel-gear-{{ $gear->id }}" class="carousel slide mb-3 rounded-3 overflow-hidden shadow-sm" data-bs-ride="carousel">
                                    <div class="carousel-indicators">
                                        @foreach($gear->foto_galeri as $index => $img)
                                            <button type="button" data-bs-target="#carousel-gear-{{ $gear->id }}" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}"></button>
                                        @endforeach
                                    </div>
                                    <div class="carousel-inner">
                                        @foreach($gear->foto_galeri as $index => $img)
                                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                <img src="{{ asset('storage/' . $img) }}" class="d-block w-100 object-fit-cover" style="height: 230px;" alt="{{ $gear->nama_produk }} Angle {{ $index + 1 }}">
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel-gear-{{ $gear->id }}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carousel-gear-{{ $gear->id }}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            @elseif($gear->foto_produk)
                                <img src="{{ asset('storage/' . $gear->foto_produk) }}" alt="{{ $gear->nama_produk }}" class="img-fluid rounded-3 mb-3 w-100 object-fit-cover" style="max-height: 230px;">
                            @endif

                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h4 class="text-white fw-bold h5 mb-1">{{ $gear->nama_produk }}</h4>
                                    <span class="badge bg-secondary text-gray-300">{{ $gear->brand ?? 'Outdoor' }}</span>
                                </div>
                                <span class="badge bg-warning text-dark font-mono fs-6"><i class="fas fa-star text-dark me-1"></i> {{ $gear->rating }}</span>
                            </div>

                            <p class="text-emerald fw-bold fs-5 mb-3">Rp {{ number_format($gear->harga_estimasi, 0, ',', '.') }}</p>
                            
                            <p class="text-gray-300 small mb-3">{{ $gear->review_singkat }}</p>

                            @if($gear->kelebihan)
                            <div class="mb-2">
                                <span class="text-success fw-bold small"><i class="fas fa-plus-circle me-1"></i> Kelebihan:</span>
                                <p class="text-gray-300 small mb-1 ps-3">{{ $gear->kelebihan }}</p>
                            </div>
                            @endif

                            @if($gear->kekurangan)
                            <div class="mb-3">
                                <span class="text-danger fw-bold small"><i class="fas fa-minus-circle me-1"></i> Kekurangan:</span>
                                <p class="text-gray-300 small mb-1 ps-3">{{ $gear->kekurangan }}</p>
                            </div>
                            @endif
                            
                            <div class="d-grid gap-2 pt-2">
                                @if($gear->link_tiktok)
                                    <a href="{{ $gear->link_tiktok }}" target="_blank" class="btn btn-tiktok-lg rounded-pill py-2 text-center">
                                        <i class="fab fa-tiktok me-2"></i> Cek Harga di TikTok Shop
                                    </a>
                                @endif

                                <div class="d-flex gap-2">
                                    @if($gear->link_shopee)
                                        <a href="{{ $gear->link_shopee }}" target="_blank" class="btn btn-danger flex-grow-1 rounded-pill py-2 small font-weight-bold">
                                            <i class="fas fa-shopping-bag me-1"></i> Shopee
                                        </a>
                                    @endif
                                    @if($gear->link_tokopedia)
                                        <a href="{{ $gear->link_tokopedia }}" target="_blank" class="btn btn-success flex-grow-1 rounded-pill py-2 small font-weight-bold">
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

            <!-- Banner Download App CTA -->
            <div class="mt-5 p-4 rounded-4 text-center" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2), rgba(6, 182, 212, 0.2)); border: 1px solid rgba(16, 185, 129, 0.4);">
                <h3 class="text-white fw-bold mb-2">Persiapkan Pendakian Anda Bersama Mountrack</h3>
                <p class="text-gray-300 small mb-4">Unduh Aplikasi Mountrack untuk navigasi peta offline 3D, sensor cuaca darurat, dan koordinat SAR.</p>
                <a href="{{ route('user-portal.download') }}" class="btn btn-emerald btn-lg rounded-pill px-4 fw-bold">
                    <i class="fab fa-google-play me-2"></i> Download Gratis
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
