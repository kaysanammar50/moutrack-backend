@extends('layouts.user-portal')

@section('title', 'Rekomendasi ' . $category->nama_kategori . ' Terbaik - Mountrack')

@section('content')
<section class="py-5 bg-midnight text-white" style="background: var(--bg-midnight); min-height: 80vh;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-20 text-success border border-success px-3 py-2 rounded-pill mb-3">
                Kategori Alat Gunung
            </span>
            <h1 class="display-4 fw-bold font-heading mb-3">
                Rekomendasi <span class="text-emerald">{{ $category->nama_kategori }}</span>
            </h1>
            <p class="lead text-gray-300 mx-auto" style="max-width: 700px;">
                {{ $category->deskripsi }}
            </p>
        </div>

        <div class="row g-4">
            @forelse($gears as $gear)
            <div class="col-md-4">
                <div class="card bg-midnight text-white border border-secondary border-opacity-25 rounded-4 p-4 h-100 d-flex flex-column">
                    <h3 class="h4 fw-bold mb-1">{{ $gear->nama_produk }}</h3>
                    <p class="text-warning small mb-3"><i class="fas fa-star"></i> {{ number_format($gear->rating, 1) }}</p>
                    <p class="text-gray-300 small flex-grow-1 mb-4">{{ $gear->review_singkat }}</p>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3 pt-3 border-top border-secondary">
                        <span class="text-gray-400 small">Harga</span>
                        <span class="text-emerald fw-bold">Rp {{ number_format($gear->harga_estimasi, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-grid gap-2">
                        @if($gear->link_tiktok)
                            <a href="{{ $gear->link_tiktok }}" target="_blank" class="btn btn-dark text-white border-danger rounded-pill py-2">
                                <i class="fab fa-tiktok me-2 text-danger"></i> TikTok Shop Affiliate
                            </a>
                        @endif
                        <div class="d-flex gap-2">
                            @if($gear->link_shopee)
                                <a href="{{ $gear->link_shopee }}" target="_blank" class="btn btn-danger flex-grow-1 rounded-pill py-2 small">
                                    Shopee
                                </a>
                            @endif
                            @if($gear->link_tokopedia)
                                <a href="{{ $gear->link_tokopedia }}" target="_blank" class="btn btn-success flex-grow-1 rounded-pill py-2 small">
                                    Tokopedia
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <p class="text-gray-400">Belum ada produk di kategori ini.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $gears->links() }}
        </div>
    </div>
</section>
@endsection
