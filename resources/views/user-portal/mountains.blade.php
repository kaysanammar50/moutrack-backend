@extends('layouts.user-portal')

@section('title', 'Jelajahi Gunung - Mountrack')

@section('content')
<!-- Page Header -->
<section class="page-header py-5 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50 z-1"></div>
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80') center/cover; filter: blur(3px);"></div>
    
    <div class="container position-relative z-2">
        <div class="row align-items-center min-vh-25">
            <div class="col-md-8 text-white">
                <span class="badge bg-warning text-dark fw-bold mb-3 px-3 py-2 rounded-pill text-uppercase letter-spacing-1">
                    <i class="fas fa-compass me-1"></i> Eksplorasi
                </span>
                <h1 class="display-3 fw-bold font-heading mb-3">Jelajahi Gunung</h1>
                <p class="lead text-white-50 fw-light">
                    Temukan petualangan Anda berikutnya dari {{ $mountains->total() }} puncak eksotis di seluruh Indonesia.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter -->
<section class="py-4 border-bottom sticky-top" style="background-color: rgba(15, 23, 42, 0.95); top: 70px; z-index: 990; border-color: rgba(255,255,255,0.05) !important;">
    <div class="container">
        <form action="{{ route('user-portal.mountains') }}" method="GET">
            <div class="input-group input-group-lg rounded-pill overflow-hidden">
                <span class="input-group-text ps-4">
                    <i class="fas fa-search text-secondary"></i>
                </span>
                <input type="text" name="search" class="form-control border-0" 
                       placeholder="Cari nama gunung atau lokasi..." 
                       value="{{ $search ?? '' }}">
                <button class="btn btn-primary px-5 fw-bold" style="background: var(--accent-emerald); color: #064e3b; border:none;" type="submit">CARI</button>
            </div>
        </form>
    </div>
</section>

<!-- Mountains Grid -->
<section class="py-5" style="background-color: var(--bg-midnight);">
    <div class="container">
        @if($mountains->count() > 0)
        <div class="row g-4">
            @foreach($mountains as $mountain)
            <div class="col-md-6 col-lg-4">
                <div class="mountain-card h-100 d-flex flex-column position-relative group-hover-effect">
                    
                    <!-- Image Area -->
                    <div class="position-relative overflow-hidden">
                        @php
                            // Use model accessors for proper URL handling
                            // PRIORITIZE Official Photo (Admin) over Community Photos
                            $photoUrl = $mountain->foto_url ?? ($mountain->photos->first() ? $mountain->photos->first()->photo_url : null);
                        @endphp

                        @if($photoUrl)
                        <img src="{{ $photoUrl }}" 
                             alt="{{ $mountain->nama_gunung }}" 
                             class="mountain-img transition-transform duration-500"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80';">
                        @else
                        <div class="mountain-img-placeholder">
                            <i class="fas fa-mountain fa-2x"></i>
                        </div>
                        @endif
                        
                        <!-- Badges Overlay -->
                        <div class="position-absolute top-0 start-0 w-100 p-3 d-flex justify-content-between">
                            <span class="badge {{ $mountain->status == 'buka' ? 'bg-success' : 'bg-danger' }} backdrop-blur shadow-sm">
                                {{ $mountain->status == 'buka' ? 'OPEN' : 'CLOSED' }}
                            </span>
                            <span class="badge bg-white text-dark shadow-sm">
                                <i class="fas fa-star text-warning me-1"></i> {{ number_format($mountain->rating_avg ?? 0, 1) }}
                            </span>
                        </div>
                    </div>

                    <!-- Content Area -->
                    <div class="p-4 flex-grow-1 d-flex flex-column mountain-info">
                        <div class="mb-auto">
                            <div class="d-flex align-items-center mb-2 text-muted small">
                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                {{ Str::limit($mountain->lokasi, 30) }}
                            </div>
                            <h3 class="fw-bold mb-2 font-heading h4">{{ $mountain->nama_gunung }}</h3>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <span class="badge bg-dark border border-secondary text-primary rounded-pill px-3">
                                    {{ number_format($mountain->tinggi_mdpl ?? 0) }} mdpl
                                </span>
                                <span class="text-muted small">
                                    <i class="fas fa-images me-1"></i> {{ $mountain->photos_count }} photos
                                </span>
                            </div>
                        </div>
                        
                        <!-- Action -->
                        <a href="{{ route('user-portal.mountain-detail', $mountain->id) }}" 
                           class="btn btn-outline-primary rounded-pill w-100 fw-bold mt-3 stretched-link hover-fill">
                            VIEW DETAILS
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-5 d-flex justify-content-center">
            {{ $mountains->withQueryString()->links() }}
        </div>

        @else
        <div class="text-center py-5">
            <div class="mb-4 text-muted opacity-25">
                <i class="fas fa-mountain fa-6x"></i>
            </div>
            <h3 class="fw-bold text-muted">Gunung tidak ditemukan</h3>
            <p class="text-muted">Coba sesuaikan kata kunci pencarian Anda</p>
            <a href="{{ route('user-portal.mountains') }}" class="btn btn-primary rounded-pill px-4">
                Lihat Semua Gunung
            </a>
        </div>
        @endif
    </div>
</section>

<!-- Bottom CTA -->
<section class="py-5 bg-gradient-adventure position-relative overflow-hidden">
    <div class="container text-center text-white position-relative z-2">
        <h2 class="display-5 fw-bold mb-3 font-heading">Tidak Menemukan Gunung Anda?</h2>
        <p class="lead mb-4 text-white-50">Unduh aplikasi untuk mengajukan lokasi baru dan berkontribusi pada peta komunitas.</p>
        <a href="{{ route('user-portal.download') }}" class="btn btn-white text-primary fw-bold btn-lg px-5 rounded-pill shadow-lg">
            <i class="fab fa-google-play me-2"></i> Unduh Aplikasi
        </a>
    </div>
</section>

@endsection

@section('styles')
<style>
    /* Dark Theme Overrides */
    .bg-light { background-color: var(--bg-midnight-light) !important; }
    .bg-white { background-color: var(--bg-midnight-light) !important; border-color: var(--border-glass) !important; }
    
    /* Search Bar */
    .input-group {
        border: 1px solid var(--border-glass);
        background: rgba(0,0,0,0.3);
    }
    .input-group-text {
        background: transparent !important;
        border: none;
    }
    input.form-control {
        background: transparent !important;
        color: white !important;
    }
    input.form-control::placeholder {
        color: var(--gray-500);
    }
    
    /* Mountain Cards (Dark Glass) */
    .mountain-card {
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid var(--border-glass) !important;
        border-radius: var(--radius-lg);
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.2);
    }

    .mountain-card:hover {
        border-color: var(--accent-emerald) !important;
        background: rgba(255, 255, 255, 0.06) !important;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.15);
    }

    .mountain-info h3 { color: white !important; }
    .mountain-info .text-muted { color: var(--gray-400) !important; }

    .mountain-img {
        width: 100%;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .mountain-card:hover .mountain-img {
        transform: scale(1.05);
    }

    .mountain-img-placeholder {
        width: 100%;
        aspect-ratio: 16 / 9;
        background: var(--bg-midnight-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--border-glass);
    }
    
    .badge {
        backdrop-filter: blur(4px);
    }
    
    /* Pagination Dark */
    .pagination .page-item .page-link {
        background-color: var(--bg-midnight-light);
        border-color: var(--border-glass);
        color: white;
    }
    .pagination .page-item.active .page-link {
        background-color: var(--accent-emerald);
        border-color: var(--accent-emerald);
        color: #064e3b;
    }
    
    /* Utilities */
    .object-fit-cover { object-fit: cover; }
    .bg-gradient-adventure { background: var(--gradient-adventure); }
    .text-white-50 { color: rgba(255,255,255,0.6) !important; }
</style>
@endsection
