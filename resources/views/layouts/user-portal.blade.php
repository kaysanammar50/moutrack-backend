<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Mountrack - Teman keselamatan pendakian cerdas berbasis AI. Lacak petualangan Anda, dapatkan peringatan keselamatan real-time, dan bergabung dengan lebih dari 10.000 pendaki di seluruh Indonesia.">
    <meta name="keywords" content="pendakian, gunung, hiking, Indonesia, keselamatan, pelacakan GPS, SOS, komunitas">
    
    <!-- Open Graph for Social Sharing -->
    <meta property="og:title" content="Mountrack - Teman Cerdas Pendakianmu">
    <meta property="og:description" content="Teman keselamatan pintar bertenaga AI yang dipercaya oleh lebih dari 10.000 pendaki. Tidak perlu takut mendaki sendiri.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    
    <title>@yield('title', 'Mountrack - Teman Cerdas Pendakianmu')</title>

    <!-- Unified Design System - CRITICAL: Load first -->
    <link href="{{ asset('css/design-system.css') }}" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Leaflet JS for Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    @yield('styles')
    
    <style>
        :root {
            /* Fallback variables if design-system not loaded */
            --bg-midnight: #030712;
            --bg-midnight-light: #07111F;
            --text-glow: white;
            --accent-emerald: #10b981;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #cbd5e1; /* Gray-300 */
            background-color: var(--bg-midnight);
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            color: white;
        }
        
        /* DARK NAVBAR STYLES */
        .navbar {
            background: rgba(3, 7, 18, 0.8) !important; /* Dark Glass */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar-brand {
            color: white !important;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.7) !important;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--accent-emerald) !important;
        }

        .btn-download-header {
            background: var(--accent-emerald);
            color: #064e3b;
            border: none;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            box-shadow: 0 0 15px rgba(16, 185, 129, 0.3);
            transition: all 0.3s;
        }
        
        .btn-download-header:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.5);
            color: #022c22;
        }

        .btn-emerald {
            background: var(--accent-emerald);
            color: #064e3b;
            font-weight: 700;
            border: none;
            transition: all 0.3s;
        }
        .btn-emerald:hover {
            background: #34d399;
            color: #022c22;
            transform: translateY(-2px);
        }
        .hover-emerald:hover { color: var(--accent-emerald) !important; }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navbar Dark Glass -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('user-portal.index') }}">
                <img src="{{ asset('assets/compiled/svg/logo.svg') }}" height="28" alt="Mountrack Logo">
                Mountrack
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user-portal.index') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user-portal.mountains') }}">Gunung</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user-portal.community') }}">Komunitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user-portal.leaderboard') }}">Peringkat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('rekomendasi.index') }}"><i class="fab fa-tiktok text-danger me-1"></i> Rekomendasi Gear</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user-portal.planner') }}">Rencana Trip</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user-portal.about') }}">Tentang</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('user-portal.download') }}" 
                           class="btn btn-download-header pulse">
                            <i class="fab fa-google-play me-1"></i>
                            Unduh Aplikasi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('info'))
        <div class="container pt-3">
            <div class="alert alert-info border-0 mb-0" style="background: rgba(16,185,129,0.15); color: #a7f3d0;">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
            </div>
        </div>
        @endif
        @if(session('success'))
        <div class="container pt-3">
            <div class="alert alert-success border-0 mb-0">{{ session('success') }}</div>
        </div>
        @endif
        @yield('content')
    </main>

    <!-- Footer Dark -->
    <footer class="text-white py-5" style="background-color: #1e293b; border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="container">
            <div class="row gy-4">
                <!-- Brand Info -->
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <img src="{{ asset('assets/compiled/svg/logo.svg') }}" height="24" alt="Mountrack Logo">
                        Mountrack
                    </h5>
                    <p class="text-white-50">
                        Teman pendakian pintar berbasis AI. Tetap aman, lacak petualangan, dan terhubung dengan komunitas.
                    </p>
                    
                    <!-- QR Code untuk Download (Future) -->
                    <div class="mt-3">
                        <p class="small text-white-50 mb-2">Scan to Download:</p>
                        <!-- QR Code image bisa ditambahkan nanti -->
                        <div class="bg-white p-2 d-inline-block rounded" style="width: 100px; height: 100px;">
                            <div class="d-flex align-items-center justify-content-center h-100">
                                <i class="fas fa-qrcode fa-3x text-dark"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3 text-white">Tautan Cepat</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('user-portal.mountains') }}" class="text-white-50 text-decoration-none hover-emerald">
                                <i class="fas fa-chevron-right me-1"></i> Jelajahi Gunung
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('user-portal.community') }}" class="text-white-50 text-decoration-none hover-emerald">
                                <i class="fas fa-chevron-right me-1"></i> Komunitas
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('user-portal.planner') }}" class="text-white-50 text-decoration-none hover-emerald">
                                <i class="fas fa-chevron-right me-1"></i> Rencana Trip
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('user-portal.download') }}" class="text-white-50 text-decoration-none hover-emerald">
                                <i class="fas fa-chevron-right me-1"></i> Unduh Aplikasi
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('user-portal.about') }}" class="text-white-50 text-decoration-none hover-emerald">
                                <i class="fas fa-chevron-right me-1"></i> Tentang Kami
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Download App (Footer CTA) -->
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Unduh Aplikasi</h6>
                    <p class="text-white-50 small">
                        Pengalaman lengkap: GPS, SOS, manifest, dan peta jalur ada di aplikasi Android.
                    </p>
                    <a href="{{ config('app.play_store_url', route('user-portal.download')) }}" 
                       class="btn btn-primary btn-lg w-100 mb-2 fw-bold" style="background: var(--accent-emerald); border:none; color: #064e3b;" target="_blank" rel="noopener">
                        <i class="fab fa-google-play me-2"></i>
                        Play Store
                    </a>
                    <small class="text-white-50">Versi iOS segera hadir</small>
                </div>
            </div>

            <hr class="my-4 border-secondary opacity-25">

            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-white-50 small">
                        © {{ date('Y') }} Mountrack. Hak cipta dilindungi.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small class="text-white-50">
                        Dibuat dengan ❤️ untuk pendaki Indonesia
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Init -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'ease-out-cubic'
        });
    </script>
    
    <!-- Simple Analytics untuk track konversi (Optional) -->
    <script>
        // Track CTA clicks (bisa integrate dengan Google Analytics nanti)
        document.querySelectorAll('.btn-download-header, .btn-primary').forEach(btn => {
            btn.addEventListener('click', function(e) {
                // Log download click
                console.log('Download CTA clicked:', this.innerText);
                // Bisa kirim ke analytics: gtag('event', 'download_click', {...});
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>
