@extends('layouts.user-portal')

@section('title', $gunung->nama_gunung . ' - Mountrack')

@section('content')
@section('styles')
<style>
    /* Immersive Hero */
    .hero-immersive {
        height: 60vh;
        min-height: 500px;
        position: relative;
        background-color: var(--bg-midnight);
        display: flex;
        align-items: flex-end;
        padding-bottom: 4rem;
    }
    
    .hero-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        object-fit: cover;
        z-index: 0;
        filter: brightness(0.7);
    }
    
    .hero-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(to top, var(--bg-midnight) 10%, transparent 80%);
        z-index: 1;
    }
    
    .glass-panel {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: var(--radius-lg);
    }

    /* Content Sections (Dark) */
    .bg-midnight-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: var(--radius-lg);
    }
    
    .photo-card {
        border-radius: var(--radius-md);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
        transition: transform 0.3s ease;
        aspect-ratio: 4/3;
    }
    .photo-card:hover { transform: scale(1.02); border-color: var(--accent-emerald); }
    
    .review-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        color: var(--gray-300);
        margin-bottom: 1rem;
        border-radius: var(--radius-md);
        padding: 1.5rem;
    }
    
    .text-emerald { color: var(--accent-emerald) !important; }
    .btn-emerald { 
        background: var(--accent-emerald); 
        color: #064e3b; 
        font-weight: bold;
        border: none;
    }
    .btn-emerald:hover { background: #34d399; color: #022c22; }

    /* List Items */
    .list-group-item-dark {
        background: transparent;
        border-color: rgba(255,255,255,0.1);
        color: var(--gray-300);
    }

    /* Override breadcrumb */
    .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.5); }
    
    .text-white-50 { color: rgba(255,255,255,0.6) !important; }
</style>
@endsection

@section('content')
<!-- IMMERSIVE HERO SECTION -->
<section class="hero-immersive">
    <!-- Background Image Logic -->
    @php
        // Use model accessors for proper URL handling
        // PRIORITIZE Official Photo (Admin) over Community Photos
        $photoUrl = $gunung->foto_url ?? ($gunung->photos->first() ? $gunung->photos->first()->photo_url : null);
    @endphp

    @if($photoUrl)
        <img src="{{ $photoUrl }}" class="hero-bg" alt="{{ $gunung->nama_gunung }}" onerror="this.onerror=null; this.src='{{ asset('images/default-mountain.jpg') }}';">
    @else
        <div class="hero-bg bg-secondary d-flex align-items-center justify-content-center">
            <i class="fas fa-mountain fa-4x opacity-25"></i>
        </div>
    @endif
    
    <div class="hero-overlay"></div>

    @if($weatherData && ($weatherData['is_warning'] ?? false))
    <div class="position-absolute top-0 start-0 w-100 p-3 z-3">
        <div class="alert alert-danger border-0 shadow-lg d-flex align-items-center gap-3 py-3 px-4 rounded-4" style="background: rgba(220, 38, 38, 0.9); backdrop-filter: blur(10px);">
            <div class="bg-white bg-opacity-20 rounded-circle p-2">
                <i class="fas fa-exclamation-triangle text-white fa-lg"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-white text-uppercase letter-spacing-1">BMKG EARLY WARNING</h6>
                <p class="mb-0 text-white opacity-90 small">{{ $weatherData['warning_msg'] }}</p>
            </div>
        </div>
    </div>
    @endif

    <div class="container position-relative z-2">
        <div class="row align-items-end">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('user-portal.index') }}" class="text-white text-decoration-none opacity-75">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user-portal.mountains') }}" class="text-white text-decoration-none opacity-75">Mountains</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $gunung->nama_gunung }}</li>
                    </ol>
                </nav>
                
                <h1 class="display-3 fw-bold text-white mb-2" style="text-shadow: 0 4px 10px rgba(0,0,0,0.5);">
                    {{ $gunung->nama_gunung }}
                </h1>
                
                <div class="d-flex align-items-center gap-3 text-white mb-4">
                    <span class="d-flex align-items-center gap-1">
                        <i class="fas fa-map-marker-alt text-danger"></i> {{ $gunung->lokasi }}
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <i class="fas fa-mountain text-emerald"></i> {{ number_format($gunung->tinggi_mdpl ?? 0) }} mdpl
                    </span>
                </div>

                <!-- Glass Action Bar -->
                <div class="glass-panel p-3 d-inline-flex gap-3 align-items-center">
                    <div class="d-flex align-items-center gap-2 px-3 border-end border-light border-opacity-25">
                        <h4 class="mb-0 text-white fw-bold">{{ $gunung->rating ?? 4.5 }}</h4>
                        <div class="text-white-50 small text-uppercase">
                             <div class="d-block lh-1">Avg</div>
                             <div class="d-block lh-1">Rating</div>
                        </div>
                    </div>
                    <div class="px-2">
                        <span class="badge {{ $gunung->status == 'buka' ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill">
                            {{ $gunung->status == 'buka' ? 'OPEN FOR HIKING' : 'CLOSED TEMPORARILY' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MAIN CONTENT GRID -->
<section class="py-5" style="background-color: var(--bg-midnight);">
    <div class="container">
        <div class="row g-5">
            <!-- Left Column: Content -->
            <div class="col-lg-8">
                
                <!-- Description -->
                <div class="mb-5">
                    <h4 class="text-white fw-bold mb-3 border-start border-4 border-success ps-3">About The Mountain</h4>
                    <p class="text-gray-300 lead" style="color: #cbd5e1; line-height: 1.8;">
                        {{ $gunung->deskripsi ?? "Explore the majestic beauty of " . $gunung->nama_gunung . ". A perfect destination for adventurers seeking challenge and serenity." }}
                    </p>
                </div>

                <!-- Photos Gallery -->
                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="text-white fw-bold mb-0 border-start border-4 border-warning ps-3">Photo Gallery</h4>
                        <span class="badge bg-dark border border-secondary">{{ $totalPhotos }} Photos</span>
                    </div>

                    @if($photos->count() > 0)
                    <div class="row g-3">
                        @foreach($photos as $photo)
                        <div class="col-md-4 col-6">
                            <div class="photo-card h-100">
                                <img src="{{ $photo->photo_url }}" class="w-100 h-100 object-fit-cover" alt="Photo" onerror="this.onerror=null; this.src='{{ asset('images/default-mountain.jpg') }}'">
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    @if($hasMorePhotos)
                    <div class="mt-3 p-3 rounded bg-midnight-card border border-primary border-opacity-25 d-flex align-items-center justify-content-between">
                        <div class="text-white">
                            <i class="fas fa-images text-primary me-2"></i>
                            <strong>+{{ $totalPhotos - 3 }} more photos</strong> available in App
                        </div>
                        <a href="{{ route('user-portal.download') }}" class="btn btn-sm btn-outline-primary rounded-pill">View All</a>
                    </div>
                    @endif

                    @else
                    <div class="p-4 bg-midnight-card text-center rounded text-white-50">
                        <i class="fas fa-camera fa-2x mb-2 opacity-50"></i>
                        <p>No photos yet. Be the first to upload via our App!</p>
                    </div>
                    @endif
                </div>

                <!-- Reviews -->
                <div>
                    <h4 class="text-white fw-bold mb-4 border-start border-4 border-info ps-3">Community Reviews</h4>
                    
                    @if($reviews->count() > 0)
                        @foreach($reviews as $review)
                        <div class="review-card">
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="text-white fw-bold mb-0">{{ $review->user->name ?? 'Hiker' }}</h6>
                                <span class="text-warning small">
                                    @for($i=0; $i < $review->rating; $i++) <i class="fas fa-star"></i> @endfor
                                </span>
                            </div>
                            <p class="mb-0 small text-gray-400">{{ $review->review }}</p>
                        </div>
                        @endforeach
                        
                        @if($hasMoreReviews)
                        <div class="text-center mt-4">
                            <a href="{{ route('user-portal.download') }}" class="btn btn-outline-glass px-4 rounded-pill">
                                Load More Reviews in App <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </div>
                        @endif
                    @else
                        <div class="p-4 bg-midnight-card text-center rounded text-white-50">
                            <p>No reviews yet.</p>
                        </div>
                    @endif
                </div>

            </div>

            <!-- Right Column: Sidebar Sticky -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 100px; z-index: 10;">
                    
                    <!-- Essential Info Card -->
                    <div class="bg-midnight-card p-4 mb-4">
                        <h5 class="text-white fw-bold mb-4">Mountain Facts</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item list-group-item-dark d-flex justify-content-between px-0">
                                <span><i class="fas fa-ruler-vertical text-emerald me-2"></i> Elevation</span>
                                <span class="fw-bold text-white">{{ $gunung->tinggi_mdpl }} mdpl</span>
                            </li>
                            <li class="list-group-item list-group-item-dark d-flex justify-content-between px-0">
                                <span><i class="fas fa-mountain text-emerald me-2"></i> Type</span>
                                <span class="fw-bold text-white">Volcano</span>
                            </li>
                            <li class="list-group-item list-group-item-dark d-flex justify-content-between px-0">
                                <span><i class="fas fa-thermometer-half text-emerald me-2"></i> Temp & Conditions</span>
                                <span class="fw-bold text-white text-end">
                                    @if($weatherData)
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <span>{{ $weatherData['temp'] }}°C</span>
                                            <span class="badge bg-secondary bg-opacity-25 fw-normal small">{{ $weatherData['status'] }}</span>
                                        </div>
                                    @else
                                        10°C - 25°C
                                    @endif
                                </span>
                            </li>
                            @if($weatherData)
                            <li class="list-group-item list-group-item-dark d-flex justify-content-between px-0">
                                <span><i class="fas fa-wind text-emerald me-2"></i> Wind Speed</span>
                                <span class="fw-bold text-white">{{ $weatherData['windspeed'] }} KPH</span>
                            </li>
                            @endif
                        </ul>
                    </div>

                    <!-- PREMIUM FEATURE LOCK -->
                    <div class="p-1 rounded-4 bg-gradient-adventure">
                        <div class="bg-midnight p-4 rounded-4 h-100">
                            <h5 class="text-white fw-bold mb-3"><i class="fas fa-crown text-warning me-2"></i> Unlock Features</h5>
                            
                            <div class="d-flex align-items-center gap-2 mb-2 text-white-50 small">
                                <i class="fas fa-check-circle text-success"></i> Offline GPS Maps
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-2 text-white-50 small">
                                <i class="fas fa-check-circle text-success"></i> Weather Forecast
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-4 text-white-50 small">
                                <i class="fas fa-check-circle text-success"></i> SOS Signal
                            </div>

                            <a href="{{ route('user-portal.download') }}" class="btn btn-emerald w-100 py-3 rounded-pill shadow-lg pulse-animation">
                                <i class="fab fa-google-play me-2"></i> Download App
                            </a>
                            <div class="text-center mt-2">
                                <small class="text-white-50" style="font-size: 0.7rem;">Free for Android</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Mountains (Bottom) -->
<section class="py-5 bg-midnight-light border-top border-white border-opacity-10">
    <div class="container text-center">
        <h3 class="text-white fw-bold mb-4">Ready to start your journey?</h3>
        <a href="{{ route('user-portal.mountains') }}" class="btn btn-outline-light rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Back to Explore
        </a>
    </div>
</section>
