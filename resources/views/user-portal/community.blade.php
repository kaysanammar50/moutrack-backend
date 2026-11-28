@extends('layouts.user-portal')

@section('title', 'Komunitas Pendaki - Mountrack')

@section('content')
<!-- Page Header -->
<section class="page-header py-5 bg-gradient">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 fw-bold text-white mb-3">
                    <i class="fas fa-users me-2"></i>
                    Komunitas Pendaki
                </h1>
                <p class="lead text-white-50">
                    {{ number_format($totalPhotos) }}+ foto dibagikan pendaki di seluruh Indonesia
                </p>
            </div>
            <div class="col-md-4 text-end" data-aos="fade-left">
                <!-- Upload Photo CTA (Locked) -->
                <button class="btn btn-outline-light btn-lg" disabled>
                    <i class="fas fa-lock me-2"></i>
                    Unggah Foto
                </button>
                <p class="small text-white-50 mt-2">
                    Hanya di aplikasi
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Limited Access Banner (FOMO Trigger) -->
<section class="py-3" style="background: rgba(234, 179, 8, 0.15); border-bottom: 1px solid rgba(234, 179, 8, 0.3);">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-info-circle me-2"></i>
                <strong>Mode Pratinjau:</strong> Hanya lihat. Unduh aplikasi untuk unggah, suka, dan komentar!
            </div>
            <a href="{{ route('user-portal.download') }}" class="btn btn-dark btn-sm">
                <i class="fab fa-google-play me-1"></i>
                Akses Penuh di App
            </a>
        </div>
    </div>
</section>

<!-- Photo Gallery (Read-Only) -->
<section class="py-5" style="background-color: var(--bg-midnight);">
    <div class="container">
        <form method="get" action="{{ route('user-portal.community') }}" class="row g-3 mb-4 align-items-end">
            <div class="col-md-8">
                <label class="form-label text-white-50 small">Filter menurut gunung</label>
                <select name="gunung_id" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    <option value="">Semua gunung</option>
                    @foreach($mountains as $m)
                    <option value="{{ $m->id }}" {{ (string)$gunungId === (string)$m->id ? 'selected' : '' }}>{{ $m->nama_gunung }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                @if($gunungId)
                <a href="{{ route('user-portal.community') }}" class="btn btn-outline-light w-100">Reset Filter</a>
                @endif
            </div>
        </form>

        @if($photos->count() > 0)
        <div class="row g-4">
            @foreach($photos as $photo)
            <div class="col-md-6 col-lg-4">
                <div class="community-card">
                    <!-- Photo Image -->
                    <div class="community-photo">
                        <img src="{{ $photo->photo_url }}" 
                             alt="Photo by {{ $photo->user?->name ?? 'User' }}">
                    </div>

                    <!-- Photo Info -->
                    <div class="community-info p-3">
                        <!-- User Info -->
                        <div class="d-flex align-items-center mb-2">
                            @if($photo->user?->avatar_url)
                            <img src="{{ $photo->user->avatar_url }}" 
                                 class="rounded-circle me-2" 
                                 width="32" height="32"
                                 alt="{{ $photo->user->name }}">
                            @else
                            <div class="avatar-mini me-2">
                                {{ strtoupper(substr($photo->user?->name ?? 'U', 0, 1)) }}
                            </div>
                            @endif
                            <div>
                                <h6 class="mb-0 small fw-bold">{{ $photo->user?->name ?? 'Anonymous Hiker' }}</h6>
                                <small class="text-muted">{{ $photo->created_at->diffForHumans() }}</small>
                            </div>
                        </div>

                        <!-- Caption -->
                        @if($photo->caption)
                        <p class="mb-2 small">{{ Str::limit($photo->caption, 100) }}</p>
                        @endif

                        <!-- Mountain Tag -->
                        @if($photo->gunung)
                        <span class="badge mb-2 backdrop-blur shadow-sm" style="background-color: rgba(16, 185, 129, 0.2); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.3);">
                            <i class="fas fa-mountain me-1"></i>
                            {{ $photo->gunung->nama_gunung }}
                        </span>
                        @endif

                        <!-- Stats (Disabled Actions) -->
                        <div class="d-flex gap-3 mt-2">
                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                <i class="fas fa-heart me-1"></i>
                                {{ $photo->likes_count ?? 0 }}
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" disabled>
                                <i class="fas fa-comment me-1"></i>
                                {{ $photo->comments_count ?? 0 }}
                            </button>
                        </div>

                        <!-- Locked Actions Message -->
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-lock me-1"></i>
                                Like & comment in app
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $photos->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-images fa-4x text-muted mb-3"></i>
            <h4>No photos yet</h4>
            <p class="text-muted">Be the first to share your adventure!</p>
            <a href="{{ route('user-portal.download') }}" class="btn btn-primary">
                <i class="fab fa-google-play me-1"></i>
                Download App
            </a>
        </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(0deg, rgba(16, 185, 129, 0.1) 0%, rgba(15, 23, 42, 0) 100%); z-index: 0;"></div>
    <div class="container position-relative z-1">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-2">Ingin Bergabung dengan Komunitas?</h3>
                <p class="text-muted mb-0">
                    Upload your hiking photos, connect with fellow hikers, and share your adventures!
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0" data-aos="zoom-in" data-aos-delay="200">
                <a href="{{ route('user-portal.download') }}" class="btn btn-lg fw-bold shadow-lg" style="background: var(--accent-emerald); border: none; color: white;">
                    <i class="fab fa-google-play me-2"></i>
                    Download App
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@section('styles')
<style>
    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid var(--border-glass);
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03' fill-rule='evenodd'%3E%3Ccircle cx='3' cy='3' r='3'/%3E%3Ccircle cx='13' cy='13' r='3'/%3E%3C/g%3E%3C/svg%3E");
        opacity: 0.3;
    }

    /* Community Card - Dark Glassmorphism */
    .community-card {
        background: rgba(30, 41, 59, 0.7); /* Darker glass */
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px); /* Safari support */
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
    }

    .community-card:hover {
        transform: translateY(-8px) scale(1.01);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.4), 0 10px 10px -5px rgba(0, 0, 0, 0.3);
        border-color: rgba(16, 185, 129, 0.3); /* Emerald glow on hover */
    }

    .community-photo {
        position: relative;
        overflow: hidden;
        aspect-ratio: 1 / 1;
        background: var(--bg-midnight-dark);
    }

    .community-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .community-card:hover .community-photo img {
        transform: scale(1.1);
    }

    .community-info {
        color: #e2e8f0; /* Light gray text */
    }

    /* Avatar */
    .avatar-mini {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%); /* Emerald Gradient */
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .text-muted {
        color: #94a3b8 !important; /* Adjusted for dark mode manually */
    }

    /* Buttons */
    .btn-outline-secondary {
        color: #cbd5e1;
        border-color: #475569;
    }
    
    .btn-outline-secondary:hover {
        background-color: #334155;
        color: white;
    }

    .btn-outline-secondary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        color: #64748b;
        border-color: #334155;
    }
</style>
@endsection
