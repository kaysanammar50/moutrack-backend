@extends('layouts.user-portal')

@section('title', 'Mountrack Portfolio Showcase')

@section('content')
<!-- Hero Section -->
<section class="min-vh-50 d-flex align-items-center position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white;">
    <!-- Animated background -->
    <div class="position-absolute w-100 h-100 top-0 start-0" style="background: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%2310b981\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E'); opacity: 0.1;"></div>
    
    <div class="container position-relative z-2 text-center">
        <span class="badge bg-success px-3 py-2 mb-3 rounded-pill fw-bold">
            <i class="fas fa-trophy me-2"></i> Graduation Exhibition 2026
        </span>
        <h1 class="display-2 fw-bold font-heading mb-3">Mountrack</h1>
        <p class="lead mb-4 text-white-50 mx-auto" style="max-width: 700px;">
            Indonesia's First AI-Powered Hiking Safety Ecosystem
        </p>
        <div class="d-flex gap-3 justify-content-center mb-4">
            <span class="badge bg-white text-dark px-3 py-2"><i class="fas fa-mobile-alt me-2"></i> Mobile App</span>
            <span class="badge bg-white text-dark px-3 py-2"><i class="fas fa-globe me-2"></i> Web Portal</span>
            <span class="badge bg-white text-dark px-3 py-2"><i class="fas fa-desktop me-2"></i> Admin Dashboard</span>
        </div>
    </div>
</section>

<!-- Platform Showcase -->
<section class="py-5" style="background-color: var(--bg-midnight);">
    <div class="container py-5">
        
        <!-- Mobile App Showcase -->
        <div class="row align-items-center mb-5 pb-5">
            <div class="col-lg-6 order-lg-2">
                <!-- iPhone Mockup with Carousel -->
                <div class="phone-showcase position-relative mx-auto" style="max-width: 350px;">
                    <!-- Glow effect -->
                    <div class="position-absolute w-100 h-100" style="background: radial-gradient(closest-side, rgba(16, 185, 129, 0.3), transparent); filter: blur(40px); z-index: 0;"></div>
                    
                    <!-- iPhone Frame -->
                    <div class="iphone-frame bg-dark rounded-5 shadow-2xl border border-dark p-3 position-relative" style="border-width: 12px !important;">
                        <!-- Notch -->
                        <div class="position-absolute start-50 translate-middle-x bg-black rounded-bottom-3" style="width: 120px; height: 30px; top: 12px; z-index: 10;"></div>
                        
                        <!-- Screen with carousel -->
                        <div id="appScreenCarousel" class="carousel slide rounded-4 overflow-hidden" data-bs-ride="carousel" style="height: 650px;">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#appScreenCarousel" data-bs-slide-to="0" class="active"></button>
                                <button type="button" data-bs-target="#appScreenCarousel" data-bs-slide-to="1"></button>
                                <button type="button" data-bs-target="#appScreenCarousel" data-bs-slide-to="2"></button>
                            </div>
                            <div class="carousel-inner h-100">
                                <!-- Screen 1: Home -->
                                <div class="carousel-item active h-100">
                                    <div class="bg-success p-4 pt-5 text-white">
                                        <h6 class="mb-3 fw-bold">Mountrack App</h6>
                                        <h4 class="mb-0">Hello, Hiker! 👋</h4>
                                        <p class="small opacity-75">Ready for adventure?</p>
                                    </div>
                                    <div class="bg-white p-3">
                                        <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(135deg, #10b981, #f59e0b);">
                                            <div class="card-body text-white">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span><i class="fas fa-satellite-dish"></i> GPS Active</span>
                                                    <span><i class="fas fa-battery-full"></i> 98%</span>
                                                </div>
                                                <h5 class="fw-bold mb-0">Gunung Rinjani</h5>
                                                <small>Tracking started</small>
                                            </div>
                                        </div>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <div class="bg-light p-3 rounded text-center">
                                                    <i class="fas fa-map text-primary fa-2x mb-2"></i>
                                                    <div class="small fw-bold">Offline Maps</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="bg-light p-3 rounded text-center">
                                                    <i class="fas fa-cloud-sun text-warning fa-2x mb-2"></i>
                                                    <div class="small fw-bold">Weather</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-danger text-white p-3 rounded mt-3 text-center">
                                            <h6 class="mb-0 fw-bold"><i class="fas fa-exclamation-circle me-2"></i> SOS EMERGENCY</h6>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Screen 2: Map -->
                                <div class="carousel-item h-100">
                                    <div class="bg-white h-100 d-flex align-items-center justify-content-center">
                                        <div class="text-center p-4">
                                            <i class="fas fa-map-marked-alt fa-5x text-primary mb-3"></i>
                                            <h5 class="fw-bold">Live GPS Tracking</h5>
                                            <p class="text-muted">Real-time location with offline maps</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Screen 3: Community -->
                                <div class="carousel-item h-100">
                                    <div class="bg-light h-100 p-3">
                                        <h6 class="fw-bold mb-3">Community Photos</h6>
                                        <div class="row g-2">
                                            <div class="col-4"><div class="bg-success rounded" style="height: 100px;"></div></div>
                                            <div class="col-4"><div class="bg-warning rounded" style="height: 100px;"></div></div>
                                            <div class="col-4"><div class="bg-primary rounded" style="height: 100px;"></div></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 order-lg-1">
                <span class="text-success fw-bold text-uppercase mb-2 d-block">Mobile Application</span>
                <h2 class="display-5 fw-bold font-heading mb-4 text-white">Safety-First Mobile Experience</h2>
                <p class="lead mb-4" style="color: #94a3b8;">
                    Native Android app with offline-first architecture, real-time GPS tracking, and AI-powered risk prediction.
                </p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Offline Maps</strong> - Navigate without internet</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>SOS Emergency</strong> - One-tap SAR alert</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>AI Safety Alerts</strong> - Predictive risk analysis</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Community Hub</strong> - Share photos & connect</li>
                </ul>
                <a href="{{ route('user-portal.download') }}" class="btn btn-success btn-lg px-4 rounded-pill">
                    <i class="fab fa-google-play me-2"></i> Download App
                </a>
            </div>
        </div>

        <!-- Admin Dashboard Showcase -->
        <div class="row align-items-center mt-5 pt-5 border-top">
            <div class="col-lg-6">
                <!-- Laptop Mockup -->
                <div class="laptop-showcase position-relative">
                    <!-- Glow -->
                    <div class="position-absolute w-100 h-100" style="background: radial-gradient(closest-side, rgba(245, 158, 11, 0.2), transparent); filter: blur(40px); z-index: 0;"></div>
                    
                    <!-- Laptop Frame -->
                    <div class="laptop-frame bg-dark rounded-3 p-2 shadow-2xl position-relative">
                        <!-- Screen -->
                        <div class="laptop-screen bg-white rounded-2 overflow-hidden" style="aspect-ratio: 16/10;">
                            <img src="{{ asset('images/admin-dashboard-demo.png') }}" 
                                 alt="Admin Dashboard" 
                                 class="w-100 h-100 object-fit-cover"
                                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'bg-dark h-100 d-flex align-items-center justify-content-center text-white\'><div class=\'text-center\'><i class=\'fas fa-chart-line fa-5x mb-3 text-success\'></i><h5>Command Center Dashboard</h5><p class=\'text-muted\'>Real-time monitoring & analytics</p></div></div>';">
                        </div>
                        <!-- Keyboard base -->
                        <div class="bg-secondary rounded-bottom" style="height: 8px; margin-top: 4px;"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <span class="text-warning fw-bold text-uppercase mb-2 d-block">Admin Dashboard</span>
                <h2 class="display-5 fw-bold font-heading mb-4 text-white">Command Center Operations</h2>
                <p class="lead mb-4" style="color: #94a3b8;">
                    Powerful admin panel for SAR teams, officers, and administrators to monitor hikers in real-time.
                </p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i> <strong>Live Signal Monitoring</strong> - Track active hikers</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i> <strong>SOS Management</strong> - Emergency response hub</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i> <strong>AI Risk Analytics</strong> - Predictive warnings</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i> <strong>Data Management</strong> - Mountains, trails, guides</li>
                </ul>
                <a href="{{ url('/dashboard') }}" class="btn btn-warning btn-lg px-4 rounded-pill text-dark fw-bold">
                    <i class="fas fa-shield-alt me-2"></i> View Dashboard
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Technology Stack -->
<section class="py-5" style="background: linear-gradient(180deg, var(--bg-midnight) 0%, #0f172a 100%); border-top: 1px solid rgba(255,255,255,0.05);">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold font-heading mb-3 text-white">Built With Modern Technology</h2>
            <p class="lead" style="color: #94a3b8;">Full-stack development with industry-standard tools</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05);">
                    <i class="fab fa-android text-success fa-4x mb-3"></i>
                    <h5 class="fw-bold text-white">Mobile - Kotlin</h5>
                    <p class="small" style="color: #94a3b8;">Native Android with Jetpack Compose, Room Database, Retrofit</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05);">
                    <i class="fab fa-laravel text-danger fa-4x mb-3"></i>
                    <h5 class="fw-bold text-white">Backend - Laravel</h5>
                    <p class="small" style="color: #94a3b8;">RESTful API, Authentication, File Storage, Database Management</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm text-center p-4" style="background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05);">
                    <i class="fab fa-bootstrap text-primary fa-4x mb-3"></i>
                    <h5 class="fw-bold text-white">Frontend - Bootstrap 5</h5>
                    <p class="small" style="color: #94a3b8;">Responsive design, Glass morphism, Custom CSS animations</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-dark text-white text-center">
    <div class="container py-4">
        <h2 class="display-4 fw-bold mb-4">Experience the Future of Hiking Safety</h2>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('user-portal.index') }}" class="btn btn-outline-light btn-lg px-5 rounded-pill">
                <i class="fas fa-home me-2"></i> Explore Web Portal
            </a>
            <a href="{{ route('user-portal.download') }}" class="btn btn-success btn-lg px-5 rounded-pill">
                <i class="fab fa-google-play me-2"></i> Download App
            </a>
        </div>
    </div>
</section>

@endsection

@section('styles')
<style>
    .shadow-2xl {
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    }
    
    .phone-showcase, .laptop-showcase {
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .iphone-frame {
        transition: transform 0.3s;
    }
    
    .iphone-frame:hover {
        transform: scale(1.02);
    }
    
    .carousel-item {
        transition: transform 0.6s ease-in-out;
    }
</style>
@endsection
