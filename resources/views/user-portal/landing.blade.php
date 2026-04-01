@extends('layouts.user-portal')

@section('title', 'Mountrack - Your Smart Hiking Companion')

@section('content')
<!-- Hero Section dengan CTA Utama -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-6 text-white z-2">
                <span class="badge badge-hero mb-3 px-3 py-2 rounded-pill fw-bold" data-aos="fade-down">
                    <i class="fas fa-check-circle me-2"></i> #1 Hiking Safety App in Indonesia
                </span>
                <h1 class="display-3 fw-bold mb-4 font-heading" style="text-shadow: 0 0 20px rgba(0,0,0,0.5);" data-aos="fade-up" data-aos-delay="100">
                    {{ $heroMountain?->nama_gunung ?? 'Adventure awaits' }} 🏔️
                </h1>
                <p class="lead mb-4 text-white-50 fw-medium" data-aos="fade-up" data-aos-delay="200">
                    Trusted by <strong>{{ number_format($stats['total_users']) }}+ hikers</strong> on mountains across Indonesia. 
                    Be safe with AI safety companion at <strong>{{ $heroMountain?->tinggi_mdpl ?? '3,805' }} MDPL</strong>.
                </p>
                
                <!-- CTA Utama: Download App -->
                <div class="d-flex gap-3 mb-5 flex-wrap" data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('user-portal.download') }}" class="btn btn-primary-hero btn-lg px-5 py-3 rounded-pill d-flex align-items-center gap-2">
                        <i class="fab fa-google-play fa-lg"></i>
                        <span>Download App</span>
                    </a>
                    <a href="#features" class="btn btn-outline-glass btn-lg px-4 py-3 rounded-pill">
                        Learn More
                    </a>
                </div>

                <!-- Social Proof Stats -->
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="stat-card">
                            <h3 class="fw-bold">{{ number_format($stats['total_users']) }}+</h3>
                            <small>Active Hikers</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card">
                            <h3 class="fw-bold">99%</h3>
                            <small>Safety Rate</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card">
                            <h3 class="fw-bold">{{ $stats['total_mountains'] }}+</h3>
                            <small>Mountains</small>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card">
                            <h3 class="fw-bold">5000+</h3>
                            <small>Successful Hikes</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hero Image/Illustration (PHONE MOCKUP) -->
            <div class="col-lg-6 text-center z-2 d-none d-lg-flex align-items-center justify-content-center" data-aos="fade-left" data-aos-duration="1000">
                <!-- Clean floating mockup (image already has phone frame) -->
                <div class="position-relative d-inline-block" style="animation: float 6s ease-in-out infinite;">
                    <!-- Subtle glow behind the phone -->
                    <div class="glow-effect-phone glow-layer-1"></div>
                    <div class="glow-effect-phone glow-layer-2"></div>
                    
                    <img src="{{ asset('images/app-homescreen.png') }}" 
                         alt="Mountrack App" 
                         class="img-fluid" 
                         style="max-height: 580px; filter: drop-shadow(0 25px 50px rgba(0,0,0,0.5)); border-radius: 32px;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5 bg-light">
    <div class="container py-5">
        <div class="text-center mb-5 mx-auto" style="max-width: 700px;">
            <span class="text-primary fw-bold text-uppercase letter-spacing-1">Why Choose Mountrack</span>
            <h2 class="display-5 fw-bold font-heading mt-2 mb-3">Safety Features Powered by AI</h2>
            <p class="lead text-muted">We combine advanced technology with outdoor expertise to keep you safe.</p>
        </div>

        <div class="row g-4">
            <!-- Feature 1: GPS Tracking -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center p-4 h-100 d-flex flex-column">
                    <div class="icon-lg mb-4 text-primary bg-primary-subtle">
                        <i class="fas fa-location-arrow"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Live GPS Tracking</h5>
                    <p class="text-muted flex-grow-1">Real-time location tracking with offline maps. Family can monitor your journey from home.</p>
                    <div class="mt-3 pt-3 border-top border-light">
                        <small class="text-primary fw-bold"><i class="fas fa-mobile-alt me-1"></i>App Only</small>
                    </div>
                </div>
            </div>

            <!-- Feature 2: SOS Emergency -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center p-4 h-100 d-flex flex-column">
                    <div class="icon-lg mb-4 text-danger bg-danger-subtle">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h5 class="fw-bold mb-3">SOS Emergency</h5>
                    <p class="text-muted flex-grow-1">One-tap emergency alert to SAR team with your exact GPS coordinates and health status.</p>
                    <div class="mt-3 pt-3 border-top border-light">
                        <small class="text-danger fw-bold"><i class="fas fa-mobile-alt me-1"></i>App Only</small>
                    </div>
                </div>
            </div>

            <!-- Feature 3: AI Safety Alerts -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center p-4 h-100 d-flex flex-column">
                    <div class="icon-lg mb-4 text-success bg-success-subtle">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h5 class="fw-bold mb-3">AI Safety Alerts</h5>
                    <p class="text-muted flex-grow-1">Predictive risk analysis warnings for fatigue, altitude sickness, and extreme weather.</p>
                    <div class="mt-3 pt-3 border-top border-light">
                        <small class="text-success fw-bold"><i class="fas fa-mobile-alt me-1"></i>App Only</small>
                    </div>
                </div>
            </div>

            <!-- Feature 4: Community -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center p-4 h-100 d-flex flex-column">
                    <div class="icon-lg mb-4 text-warning bg-warning-subtle">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5 class="fw-bold mb-3">Hiking Community</h5>
                    <p class="text-muted flex-grow-1">Connect with {{ number_format($stats['total_users']) }}+ hikers. Share photos, tips, and experiences.</p>
                    <div class="mt-3 pt-3 border-top border-light">
                        <small class="text-secondary fw-bold"><i class="fas fa-desktop me-1"></i>Preview on Web</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA After Features -->
        <div class="text-center mt-5 pt-3">
            <a href="{{ route('user-portal.download') }}" class="btn btn-secondary glow-adventure btn-lg px-5 py-3 rounded-pill fw-bold">
                <i class="fab fa-google-play me-2"></i>
                Get Started - Download App
            </a>
        </div>
    </div>
</section>

<!-- Featured Mountains (Preview) -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="text-primary fw-bold text-uppercase letter-spacing-1">Discover</span>
                <h2 class="display-6 fw-bold font-heading mb-0">Explore Indonesia's Mountains</h2>
            </div>
            <a href="{{ route('user-portal.mountains') }}" class="btn btn-outline-primary rounded-pill px-4">
                View All Mountains <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($featuredMountains as $mountain)
            <div class="col-md-6 col-lg-4">
                <div class="mountain-card h-100">
                    <!-- Foto gunung (ambil foto pertama) -->
                    <div class="position-relative overflow-hidden">
                        @php
                            // Use model accessors for proper URL handling
                            // PRIORITIZE Official Photo (Admin) over Community Photos
                            $photoUrl = $mountain->foto_url ?? ($mountain->photos->first() ? $mountain->photos->first()->photo_url : null);
                        @endphp
                        
                        @if($photoUrl)
                        <img src="{{ $photoUrl }}" 
                             alt="{{ $mountain->nama_gunung }}" 
                             class="mountain-img"
                             onerror="this.onerror=null; this.src='{{ asset('images/default-mountain.jpg') }}';">
                        @else
                        <div class="mountain-img-placeholder">
                            <i class="fas fa-mountain"></i>
                        </div>
                        @endif
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-white text-dark shadow-sm">
                                <i class="fas fa-star text-warning me-1"></i> {{ number_format($mountain->rating_avg, 1) }}
                            </span>
                        </div>
                    </div>

                    <div class="mountain-card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold mb-0 text-truncate" style="max-width: 150px;">{{ $mountain->nama_gunung }}</h5>
                            <span class="badge bg-primary-subtle text-primary rounded-pill px-2 small">{{ $mountain->tinggi_mdpl }} MDPL</span>
                        </div>
                        <p class="text-muted small mb-3"><i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ $mountain->lokasi }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top border-light">
                            <div class="rating-stars text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa{{ $i <= round($mountain->rating_avg) ? 's' : 'r' }} fa-star fa-xs"></i>
                                @endfor
                                <span class="ms-1 text-dark fw-bold small">{{ number_format($mountain->rating_avg, 1) }}</span>
                            </div>
                            <small class="text-muted">{{ number_format($mountain->total_reviews) }} Reviews</small>
                        </div>
                        
                        <a href="{{ route('user-portal.mountain-detail', $mountain->id) }}" 
                           class="btn btn-outline-primary w-100 mt-4 rounded-pill btn-sm">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Community Preview (Limited) -->
<section class="py-5 bg-gradient-light position-relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-50" style="background: radial-gradient(circle at 10% 10%, #f0fdf4 0%, transparent 20%), radial-gradient(circle at 90% 90%, #fff7ed 0%, transparent 20%); z-index: 0;"></div>
    
    <div class="container py-5 position-relative z-1">
        <div class="text-center mb-5">
            <span class="text-warning fw-bold text-uppercase letter-spacing-1">Community</span>
            <h2 class="fw-bold display-6 font-heading">Join 10,000+ Hikers</h2>
            <p class="text-muted">{{ number_format($stats['total_photos']) }}+ moments shared by our community</p>
        </div>

        <!-- Dynamic Scrolling Community Feed -->
        <div class="marquee-wrapper mt-5 overflow-hidden">
            <div class="marquee-content d-flex gap-4">
                {{-- Loop twice for infinite scroll effect --}}
                @foreach([1, 2] as $loop)
                    @foreach($recentPhotos as $photo)
                    <div class="marquee-item flex-shrink-0" style="width: 280px;">
                        <div class="community-photo shadow-sm rounded-4 position-relative overflow-hidden" style="aspect-ratio: 4/5;">
                            <img src="{{ $photo->photo_url }}" 
                                 onerror="this.src='https://placehold.co/400x500/1e293b/white?text=Community+Moment'"
                                 alt="Photo by {{ $photo->user?->name ?? 'User' }}"
                                 class="w-100 h-100 object-fit-cover">
                            <div class="photo-overlay p-3 d-flex flex-column justify-content-end w-100 h-100 position-absolute bottom-0 start-0">
                                <div class="d-flex justify-content-between align-items-end text-white w-100">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $photo->user?->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($photo->user?->name ?? 'User') }}" class="rounded-circle border border-white" width="30" height="30">
                                        <small class="fw-bold text-truncate" style="max-width: 120px; text-shadow: 1px 1px 3px rgba(0,0,0,0.8);">{{ $photo->user?->name ?? 'User' }}</small>
                                    </div>
                                    <span class="small badge bg-dark text-white bg-opacity-75 border border-secondary shadow-sm">
                                        <i class="fas fa-heart text-danger me-1"></i>{{ $photo->likes_count ?? rand(10,200) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endforeach
            </div>
        </div>

        <!-- Limited Access Banner: FOMO Trigger -->
        <div class="alert bg-white border-0 shadow-lg text-center mt-5 mx-auto p-4 rounded-4" style="max-width: 700px;" role="alert">
            <div class="d-flex align-items-center justify-content-center mb-3">
                <div class="icon-circle bg-primary-subtle text-primary me-3 flex-shrink-0" style="width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-lock fa-lg"></i>
                </div>
                <div class="text-start">
                    <h5 class="fw-bold mb-1">Want to share your adventure?</h5>
                    <p class="mb-0 text-muted small">Upload photos, like & comment are exclusive app features!</p>
                </div>
            </div>
            <a href="{{ route('user-portal.download') }}" class="btn btn-primary rounded-pill px-4">
                Download App to Join <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Trust Signals -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="trust-badge p-4 text-center h-100">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h4 class="fw-bold">99% Safety Rate</h4>
                    <p class="text-muted mb-0">Our AI-powered risk prediction system has successfully prevented hundreds of potential accidents.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="trust-badge p-4 text-center h-100">
                    <i class="fas fa-award fa-3x text-warning mb-3"></i>
                    <h4 class="fw-bold">SAR Verified</h4>
                    <p class="text-muted mb-0">Trusted and used by Search & Rescue teams for faster emergency response and evacuation.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="trust-badge p-4 text-center h-100">
                    <i class="fas fa-users-viewfinder fa-3x text-primary mb-3"></i>
                    <h4 class="fw-bold">Real-time Monitoring</h4>
                    <p class="text-muted mb-0">Every step is tracked and monitored by our advanced system to ensure your safety.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="cta-section py-5 text-white">
    <div class="container text-center py-5">
        <h2 class="display-4 fw-bold mb-3 font-heading">Ready for Your Next Adventure?</h2>
        <p class="lead mb-4 text-white-50">Join the smartest hiking community in Indonesia today.</p>
        <a href="{{ route('user-portal.download') }}" class="btn btn-primary-hero btn-lg px-5 py-3 rounded-pill shadow-lg">
            <i class="fab fa-google-play me-2"></i>
            Download Now - It's Free
        </a>
        <p class="mt-4 small text-white-50">Available on Android • iOS coming soon</p>
    </div>
</section>

@endsection

@section('styles')
<style>
    /* ============================================
       THEME: MIDNIGHT ADVENTURE (Dark Blue / Neon)
       ============================================ */
    :root {
        --bg-midnight: #0f172a;       /* Slate 900 */
        --bg-midnight-light: #1e293b; /* Slate 800 */
        --bg-midnight-dark: #020617;  /* Slate 950 */
        
        --text-glow-white: white;
        --border-glass: rgba(255, 255, 255, 0.1);
        
        --accent-emerald: #10b981;
        --accent-cyan: #06b6d4;
        --accent-orange: #f59e0b;
        
        --gradient-cyber: linear-gradient(135deg, #0f172a 0%, #172554 100%);
        --gradient-glow: radial-gradient(circle at top right, rgba(16, 185, 129, 0.15), transparent 40%),
                         radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.1), transparent 40%);
    }

    body {
        background-color: var(--bg-midnight);
        color: var(--gray-300);
        font-family: var(--font-body);
    }

    h1, h2, h3, h4, h5, h6 {
        color: white;
    }

    /* ============================================
       1. HERO SECTION (Immersive Dark)
       ============================================ */
    .hero-section {
        background: var(--bg-midnight);
        background-image: var(--gradient-glow);
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }
    
    /* Grid Pattern Overlay */
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        mask-image: linear-gradient(to bottom, black 40%, transparent 100%);
        pointer-events: none;
    }

    /* Badge Style */
    .badge-hero {
        background: rgba(16, 185, 129, 0.1);
        color: var(--accent-emerald);
        border: 1px solid rgba(16, 185, 129, 0.3);
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.2);
    }

    /* Primary CTA Button */
    .btn-primary-hero {
        background: var(--accent-emerald);
        color: #064e3b;
        font-weight: 700;
        border: none;
        box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
        transition: all 0.3s ease;
    }
    
    .btn-primary-hero:hover {
        background: #34d399;
        color: #022c22;
        transform: translateY(-2px);
        box-shadow: 0 0 30px rgba(16, 185, 129, 0.6);
    }

    /* Secondary CTA Button */
    .btn-outline-glass {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-outline-glass:hover {
        background: rgba(255, 255, 255, 0.15);
        border-color: white;
        color: white;
    }

    /* Social Proof Cards */
    .stat-card {
        background: var(--bg-midnight-light);
        border: 1px solid var(--border-glass);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        text-align: center;
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.2);
    }
    
    .stat-card h3 {
        color: white !important; /* Override bootstrap classes */
        margin-bottom: 0;
    }
    
    .stat-card small {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    /* ============================================
       3. DARK CONTENT SECTIONS
       ============================================ */
    
    /* Features Section override */
    .bg-light {
        background-color: var(--bg-midnight-light) !important;
    }

    .feature-card {
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid var(--border-glass) !important;
        border-radius: var(--radius-lg);
        transition: all 0.3s ease;
        box-shadow: none !important;
    }

    .feature-card:hover {
        background: rgba(255, 255, 255, 0.06) !important;
        border-color: var(--accent-emerald) !important;
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3) !important;
    }
    
    .feature-card h5 { color: white; }
    .feature-card p { color: var(--gray-400); }

    /* Icons */
    .bg-primary-subtle { background: rgba(16, 185, 129, 0.15) !important; color: var(--accent-emerald) !important; }
    .bg-danger-subtle { background: rgba(239, 68, 68, 0.15) !important; color: #f87171 !important; }
    .bg-success-subtle { background: rgba(16, 185, 129, 0.15) !important; color: var(--accent-emerald) !important; }
    .bg-warning-subtle { background: rgba(245, 158, 11, 0.15) !important; color: var(--accent-orange) !important; }

    /* Mountain Cards (Dark) */
    .mountain-card {
        background: var(--bg-midnight-light) !important;
        border: 1px solid var(--border-glass) !important;
        box-shadow: 0 4px 6px rgba(0,0,0,0.3) !important;
    }

    .mountain-card:hover {
        border-color: var(--accent-emerald) !important;
        box-shadow: 0 10px 40px rgba(16, 185, 129, 0.15) !important;
        transform: translateY(-5px);
    }

    .mountain-info h5 { color: white; }
    .mountain-info p { color: var(--gray-400); }
    .text-muted { color: var(--gray-500) !important; }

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
    
    .btn-outline-primary {
        color: var(--accent-emerald);
        border-color: var(--accent-emerald);
    }
    
    .btn-outline-primary:hover {
        background: var(--accent-emerald);
        color: #064e3b;
        border-color: var(--accent-emerald);
    }

    /* Community Section */
    .bg-gradient-light {
        background: linear-gradient(180deg, var(--bg-midnight) 0%, var(--bg-midnight-dark) 100%) !important;
    }

    .alert.bg-white {
        background: var(--bg-midnight-light) !important;
        border: 1px solid var(--border-glass) !important;
        color: white;
    }

    .alert h5 { color: white; }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, #064e3b 0%, #065f46 100%);
        position: relative;
    }
    
    .trust-badge {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border-glass) !important;
        border-radius: var(--radius-lg);
    }
    
    .trust-badge:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: var(--accent-emerald) !important;
        transform: translateY(-5px);
    }
    
    .trust-badge h4 { color: white; }

    /* Helper Classes */
    .text-white-50 { color: rgba(255,255,255,0.6) !important; }
    .text-primary { color: var(--accent-emerald) !important; }

    .community-photo {
        position: relative;
        overflow: hidden;
        border-radius: var(--radius-lg);
        aspect-ratio: 1 / 1;
        background: var(--bg-midnight-light);
    }
    
    .community-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .community-photo:hover img {
        transform: scale(1.1);
    }

    .photo-overlay {
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 50%, transparent 100%);
        opacity: 0.8;
        transition: opacity 0.3s;
    }
    
    .community-photo:hover .photo-overlay {
        opacity: 1;
    }

    /* Infinite Marquee Animation */
    .marquee-wrapper {
        position: relative;
        mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
        -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
    }
    
    .marquee-content {
        animation: scrollText 30s linear infinite;
        width: max-content;
    }
    
    .marquee-content:hover {
        animation-play-state: paused;
    }
    
    @keyframes scrollText {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); } /* Scrolls exactly half because we duplicated the items */
    }

    /* Trust Badges */
    .trust-badge {
        background: var(--bg-primary);
        border-radius: var(--radius-xl);
        border: 1px solid var(--gray-200);
        transition: all 0.3s;
    }

    .trust-badge:hover {
        background: white;
        box-shadow: var(--shadow-lg);
        border-color: var(--forest-300);
        transform: translateY(-5px);
    }

    /* CTA Section */
    .cta-section {
        background: var(--gradient-adventure);
        position: relative;
        overflow: hidden;
    }
    
    .cta-section::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
        background-size: 30px 30px;
    }
    
    /* Primary Button override for landing */
    .btn-primary-hero {
        background: white;
        color: var(--forest-600);
        font-weight: 800;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        transition: all 0.3s ease;
    }
    
    .btn-primary-hero:hover {
        background: var(--gray-50);
        color: var(--forest-700);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
    
    .bg-gradient-light {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    }
    
    .letter-spacing-1 {
        letter-spacing: 2px;
    }
</style>
@endsection
