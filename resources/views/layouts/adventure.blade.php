<html lang="en" id="main-html-root">

<head>
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            const root = document.documentElement;
            if (savedTheme === 'light') {
                root.classList.add('light-mode');
                window.addEventListener('DOMContentLoaded', () => {
                    document.body.classList.add('light-mode');
                });
            }
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mountrack - Adventure Admin</title>

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;700&display=swap"
        rel="stylesheet">

    <!-- MapLibre GL JS for Monitoring Signal -->
    <script src="https://unpkg.com/maplibre-gl@4.1.3/dist/maplibre-gl.js"></script>
    <link href="https://unpkg.com/maplibre-gl@4.1.3/dist/maplibre-gl.css" rel="stylesheet" />

    <!-- CSS -->
    <!-- CRITICAL: Load design system FIRST untuk CSS variables -->
    <link href="{{ asset('css/design-system.css') }}" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/mountrack-theme.css') }}">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* SweetAlert Glass Theme */
        div:where(.swal2-container) div:where(.swal2-popup) {
            background: rgba(15, 23, 42, 0.9) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }

        div:where(.swal2-container) h2:where(.swal2-title),
        div:where(.swal2-container) div:where(.swal2-html-container) {
            color: #fff !important;
        }

        /* Theme Transition */
        body,
        .adventure-sidebar,
        .adventure-body,
        .glass-card,
        .adventure-link {
            transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important;
        }

        /* Light Mode Styles */
        body.light-mode {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
        }

        body.light-mode .adventure-sidebar {
            background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%) !important;
            border-right: 1px solid #dee2e6 !important;
        }

        body.light-mode .adventure-sidebar .text-white,
        body.light-mode .adventure-sidebar strong,
        body.light-mode .adventure-sidebar span {
            color: #1a1a1a !important;
        }

        body.light-mode .adventure-link {
            color: #4a5568 !important;
        }

        body.light-mode .adventure-link:hover {
            background: rgba(16, 185, 129, 0.1) !important;
            color: #10b981 !important;
        }

        body.light-mode .adventure-link.active {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            color: white !important;
        }

        body.light-mode .glass-card {
            background: rgba(255, 255, 255, 0.9) !important;
            border: 1px solid rgba(0, 0, 0, 0.1) !important;
            color: #1a1a1a !important;
        }

        body.light-mode .text-white {
            color: #1a1a1a !important;
        }

        body.light-mode .text-white-50 {
            color: #6b7280 !important;
        }

        body.light-mode .border-secondary {
            border-color: #dee2e6 !important;
        }

        body.light-mode .btn-outline-secondary {
            border-color: #dee2e6 !important;
            color: #4a5568 !important;
        }

        body.light-mode .btn-outline-secondary:hover {
            background: #10b981 !important;
            border-color: #10b981 !important;
            color: white !important;
        }

        /* Sidebar Fix: Make it scrollable */
        .adventure-sidebar {
            height: 100vh;
            overflow-y: auto;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .adventure-sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .adventure-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        @media (max-width: 991.98px) {
            .adventure-sidebar {
                position: fixed !important;
                top: 0;
                left: 0;
                height: 100vh;
                margin: 0 !important;
                transform: translateX(-100%);
                z-index: 1050;
            }

            #wrapper.toggled .adventure-sidebar {
                transform: translateX(0) !important;
                margin-left: 0 !important;
                height: 100vh;
                overflow-y: auto;
            }

            #page-content-wrapper {
                min-width: 0;
                width: 100%;
                overflow-x: hidden;
            }
        }

        /* Better Contrast Fix - Critical for Visibility */
        .adventure-link i {
            min-width: 20px;
            font-size: 1.1rem;
            transition: transform 0.2s;
        }

        .adventure-link:hover i {
            transform: scale(1.2);
        }

        .text-white-50 {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        body.light-mode .text-white-50 {
            color: rgba(0, 0, 0, 0.7) !important;
        }

        body.light-mode .text-muted {
            color: rgba(0, 0, 0, 0.6) !important;
        }

        /* Icon Contrast for Sidebar */
        .adventure-link i.text-info {
            color: #00d2ff !important;
        }

        .adventure-link i.text-warning {
            color: #ffcc00 !important;
        }

        .adventure-link i.text-success {
            color: #00ff88 !important;
        }

        .adventure-link i.text-danger {
            color: #ff4d4d !important;
        }

        body.light-mode .adventure-link i.text-info {
            color: #007bff !important;
        }

        body.light-mode .adventure-link i.text-warning {
            color: #856404 !important;
        }

        body.light-mode .adventure-link i.text-success {
            color: #155724 !important;
        }

        body.light-mode .adventure-link i.text-danger {
            color: #721c24 !important;
        }

        /* Mobile Sidebar Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 999;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }

        /* Dynamic Theme Utilities */
        :root {
            --panel-bg: rgba(15, 23, 42, 0.9);
            --card-bg-dynamic: rgba(15, 23, 42, 0.5);
            --text-main: #F1F5F9;
            --text-muted-dynamic: rgba(241, 245, 249, 0.7);
            --border-dynamic: rgba(255, 255, 255, 0.1);
        }

        :root.light-mode {
            --panel-bg: rgba(255, 255, 255, 0.95);
            --card-bg-dynamic: rgba(255, 255, 255, 0.9);
            --text-main: #1A202C;
            --text-muted-dynamic: rgba(26, 32, 44, 0.7);
            --border-dynamic: rgba(0, 0, 0, 0.1);
        }

        .dynamic-panel {
            background: var(--panel-bg) !important;
            color: var(--text-main) !important;
            border-color: var(--border-dynamic) !important;
        }

        .dynamic-text {
            color: var(--text-main) !important;
        }

        .dynamic-text-muted {
            color: var(--text-muted-dynamic) !important;
        }

        /* Universal Nav-Link Visibility Fix */
        .nav-tabs {
            border-bottom: 1px solid var(--border-dynamic) !important;
        }

        .nav-tabs .nav-link {
            color: rgba(255, 255, 255, 0.6) !important;
            border: none !important;
            font-weight: 600 !important;
            padding: 10px 20px !important;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #10b981 !important;
            background: rgba(16, 185, 129, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: #10b981 !important;
            background: transparent !important;
            border-bottom: 3px solid #10b981 !important;
        }

        body.light-mode .nav-tabs .nav-link {
            color: #4a5568 !important;
        }

        body.light-mode .nav-tabs .nav-link:hover {
            background: rgba(0, 0, 0, 0.02);
        }

        body.light-mode .nav-tabs .nav-link.active {
            color: #059669 !important;
            border-bottom-color: #059669 !important;
        }

        /* Content Area Background Fix (Prevent White Flash/Screen in Dark Mode) */
        .content-area {
            min-height: calc(100vh - 80px);
            background: transparent;
        }

        #page-content-wrapper {
            background: #0f172a;
            /* Slate 900 - Base for Dark Mode */
        }

        body.light-mode #page-content-wrapper {
            background: #f8fafc;
            /* Slate 50 - Base for Light Mode */
        }
    </style>
    @yield('styles')
</head>

<body class="adventure-body">

    <!-- MAIN WRAPPER -->
    <div class="d-flex" id="wrapper">

        <!-- SIDEBAR -->
        <div class="adventure-sidebar d-md-flex flex-column flex-shrink-0 p-4" id="sidebar-wrapper">
            <div class="d-flex align-items-center mb-4 px-2">
                <img src="{{ asset('assets/compiled/svg/logo.svg') }}" height="45" alt="Mountrack Logo" class="me-3">
                <span class="fs-4 fw-extrabold text-white tracking-widest"
                    style="font-family: 'Outfit', sans-serif;">MOUNTRACK</span>
            </div>

            <div class="mb-4">
                <small class="text-white-50 text-uppercase fw-bold opacity-50 px-3"
                    style="font-size: 0.65rem; letter-spacing: 2px;">Main Console</small>
            </div>

            <ul class="nav nav-pills flex-column mb-auto gap-2">
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}"
                        class="nav-link adventure-link {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-radar me-2"></i>
                        {{ __('dashboard.nav.dashboard') }}
                    </a>
                </li>

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li class="nav-item mt-4 mb-1">
                        <span class="text-uppercase text-white-50 ms-3"
                            style="font-size: 0.65rem; font-weight: 800; letter-spacing: 2px; opacity: 0.6;">{{ __('dashboard.nav.strategic_safety') }}</span>
                    </li>

                    <li>
                        <a href="{{ route('dashboard.analytics') }}"
                            class="nav-link adventure-link {{ Request::routeIs('dashboard.analytics') ? 'active' : '' }}">
                            <i class="fas fa-chart-line me-2 text-info"></i>
                            {{ __('dashboard.nav.safety_analytics') }}
                        </a>
                    </li>
                @endif

                <li class="nav-item mt-4 mb-1">
                    <span class="text-uppercase text-white-50 ms-3"
                        style="font-size: 0.65rem; font-weight: 800; letter-spacing: 2px; opacity: 0.6;">{{ __('dashboard.nav.operational_trail') }}</span>
                </li>

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li>
                        <a href="{{ url('/gunung') }}"
                            class="nav-link adventure-link {{ Request::is('gunung*', 'jalur*') ? 'active' : '' }}">
                            <i class="fas fa-mountain me-2"></i>
                            {{ __('dashboard.nav.mountain_trail_mgmt') }}
                        </a>
                    </li>
                @endif
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li>
                        <a href="{{ url('/edukasi') }}"
                            class="nav-link adventure-link {{ Request::is('edukasi*', 'guide*', 'aturan*', 'kondisi*') ? 'active' : '' }}">
                            <i class="fas fa-book-reader me-2"></i>
                            {{ __('dashboard.nav.info_rules_hub') }}
                        </a>
                    </li>
                @endif
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li>
                        <a href="{{ url('/photos') }}"
                            class="nav-link adventure-link {{ Request::is('photos*') ? 'active' : '' }}">
                            <i class="fas fa-images me-2 text-warning"></i>
                            {{ __('dashboard.nav.media_gallery_hub') }}
                        </a>
                    </li>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li>
                        <a href="{{ url('/gear') }}"
                            class="nav-link adventure-link {{ Request::is('gear*') ? 'active' : '' }}">
                            <i class="fas fa-boxes-stacked me-2"></i>
                            Inventory Hub
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin-gear.index') }}"
                            class="nav-link adventure-link {{ Request::is('admin/affiliate-gear*') ? 'active' : '' }}">
                            <i class="fab fa-tiktok me-2 text-danger"></i>
                            Affiliate Gear (TikTok)
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin-article.index') }}"
                            class="nav-link adventure-link {{ Request::is('admin/affiliate-article*') ? 'active' : '' }}">
                            <i class="fas fa-newspaper me-2 text-info"></i>
                            Artikel Rekomendasi SEO
                        </a>
                    </li>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li>
                        <a href="{{ route('validation.index') }}"
                            class="nav-link adventure-link {{ Request::is('validation-hub*') ? 'active' : '' }}"
                            style="border-left: 3px solid #10b981; background: rgba(16, 185, 129, 0.05);">
                            <i class="fas fa-brain me-2 text-success"></i>
                            <span class="text-success fw-bold">{{ __('dashboard.nav.intelligence_hub') }}</span>
                        </a>
                    </li>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li>
                        <a href="{{ url('/monitoring/signal') }}"
                            class="nav-link adventure-link {{ Request::is('monitoring/signal') ? 'active' : '' }}">
                            <i class="fas fa-satellite-dish me-2"></i>
                            {{ __('dashboard.nav.signal_monitoring') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('manifest.index') }}"
                            class="nav-link adventure-link {{ Request::is('manifest*') ? 'active' : '' }}">
                            <i class="fas fa-clipboard-check me-2"></i>
                            {{ __('dashboard.nav.hiker_manifest') }}
                        </a>
                    </li>

                    <li class="nav-item mt-4 mb-1">
                        <span class="text-uppercase text-white-50 ms-3"
                            style="font-size: 0.65rem; font-weight: 800; letter-spacing: 2px; opacity: 0.6;">{{ __('dashboard.nav.rescue_command_hub') }}</span>
                    </li>

                    <li class="sidebar-item">
                        <a href="{{ route('sos.index') }}"
                            class="nav-link adventure-link {{ Request::is('sos-center*', 'kontak*', 'emergency-toolkit*') ? 'active' : '' }}"
                            style="background-color: rgba(220, 53, 69, 0.1); border-left: 3px solid #dc3545;">
                            <i class="fas fa-tower-broadcast text-danger animate-pulse me-2"></i>
                            <span class="text-danger fw-bold">{{ __('dashboard.nav.sos_rescue_center') }}</span>
                        </a>
                    </li>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                    <li>
                        <a href="{{ url('/broadcast') }}"
                            class="nav-link adventure-link {{ Request::is('broadcast*') ? 'active' : '' }}">
                            <i class="fas fa-bullhorn me-2"></i>
                            {{ __('dashboard.nav.broadcast') }}
                        </a>
                    </li>
                @endif

                @if(Auth::user()->role == 'admin')
                    <li>
                        <a href="{{ url('/users') }}"
                            class="nav-link adventure-link {{ Request::is('users*') ? 'active' : '' }}">
                            <i class="fas fa-users-cog me-2"></i>
                            {{ __('dashboard.nav.users') }}
                        </a>
                    </li>
                @endif
            </ul>

            <!-- Logout at bottom of sidebar -->
            <div class="mt-auto pt-4 border-top border-secondary border-opacity-10">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-2"
                        id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bg-emerald rounded-circle d-flex align-items-center justify-content-center me-3 text-dark fw-bold shadow-lg"
                            style="width: 38px; height: 38px; border: 2px solid rgba(255,255,255,0.1);">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="d-flex flex-column">
                            <strong class="text-white"
                                style="font-size: 0.9rem;">{{ Auth::user()->name ?? 'Admin' }}</strong>
                            <small class="text-white-50"
                                style="font-size: 0.7rem; text-transform: uppercase;">{{ Auth::user()->role }}</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow-2xl glass-card border-secondary border-opacity-25"
                        aria-labelledby="dropdownUser1">
                        <li>
                            <form method="POST" action="{{ url('/logout') }}" id="logout-form" class="d-inline">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item py-2 text-danger border-0 bg-transparent w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-2"></i> Sign out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div id="page-content-wrapper" class="flex-grow-1">
            <!-- HEADER / TOP NAV -->
            <header class="navbar navbar-expand-lg navbar-dark py-3 px-4 px-lg-5"
                style="background: linear-gradient(135deg, rgba(5, 11, 20, 0.85) 0%, rgba(16, 185, 129, 0.1) 100%); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(16, 185, 129, 0.25); box-shadow: 0 4px 24px rgba(16, 185, 129, 0.08);">
                <div class="container-fluid p-0">
                    <button class="btn text-white d-lg-none me-3" id="sidebarToggleMobile"
                        style="background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3);">
                        <i class="fas fa-bars"></i>
                    </button>

                    <div class="d-none d-lg-block">
                        <small class="text-uppercase tracking-wider"
                            style="font-size: 0.65rem; letter-spacing: 1.5px; color: rgba(16, 185, 129, 0.7);">Mountrack
                            Console &bull; {{ date('l, d F Y') }}</small>
                        <h4 class="fw-bold mb-0 text-white">Welcome back, {{ Auth::user()->name }} 👋</h4>
                    </div>

                    <div class="ms-auto d-flex align-items-center gap-3">
                        <!-- Desktop Switchers -->
                        <div class="d-none d-md-flex glass-card border-secondary border-opacity-25 p-1 rounded-pill">
                            <a href="{{ route('lang.switch', 'id') }}"
                                class="btn btn-xs rounded-pill px-3 {{ app()->getLocale() == 'id' ? 'btn-emerald' : 'text-white-50 border-0' }}"
                                style="font-size: 0.7rem;">ID</a>
                            <a href="{{ route('lang.switch', 'en') }}"
                                class="btn btn-xs rounded-pill px-3 {{ app()->getLocale() == 'en' ? 'btn-emerald' : 'text-white-50 border-0' }}"
                                style="font-size: 0.7rem;">EN</a>
                        </div>

                        <!-- Safety Audio Activation (Critical for Alarms) -->
                        <button
                            class="btn glass-card border-secondary border-opacity-25 text-white rounded-circle p-0 d-flex align-items-center justify-content-center"
                            id="safetyAudioUnlock" style="width: 40px; height: 40px;" data-bs-toggle="tooltip"
                            title="Aktivasi Alarm Keamanan">
                            <i class="fas fa-shield-halved text-danger animate-pulse" id="safetyShieldIcon"></i>
                        </button>

                        <button
                            class="btn glass-card border-secondary border-opacity-25 text-white rounded-circle p-0 d-flex align-items-center justify-content-center"
                            id="themeToggleGlobal" style="width: 40px; height: 40px;">
                            <i class="fas fa-sun" id="themeIconGlobal"></i>
                        </button>
                    </div>
                </div>
            </header>

            <div class="container-fluid p-4 content-area">
                @yield('content')
            </div>
        </div>

    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Sidebar Toggles (Desktop & Mobile)
        const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');
        const wrapper = document.getElementById('wrapper');
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';

        // Add overlay logic if not exists
        if (sidebarToggleMobile) {
            document.body.appendChild(overlay);

            sidebarToggleMobile.addEventListener('click', function (e) {
                e.preventDefault();
                wrapper.classList.toggle('toggled');
                overlay.classList.toggle('show');
            });

            overlay.addEventListener('click', function () {
                wrapper.classList.remove('toggled');
                overlay.classList.remove('show');
            });
        }

        // SweetAlert2 Toast Configuration
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Global Session Alerts
        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Data Tidak Valid',
                html: '<ul class="text-start mb-0">@foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>',
                customClass: {
                    container: 'swal2-glass'
                }
            });
        @endif
    </script>

    <!-- GLOBAL SOS OVERSEER FOR PRESENTATION -->
    @if(Auth::user() && in_array(Auth::user()->role, ['admin', 'officer']))
        <script>
            (function () {
                const currentPath = window.location.pathname || '';
                const suppressGlobalSosPopup = currentPath.startsWith('/sos-center') || currentPath.startsWith('/monitoring/signal');
                if (suppressGlobalSosPopup) {
                    return;
                }

                let sosAlertActive = false;
                let lastSosId = null;
                let audioCtx = null;
                let sirenInterval = null;

                // AudioContext Siren Generator (Super Loud & Synthetic to not require files)
                function playSiren() {
                    if (!audioCtx) {
                        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    }
                    if (audioCtx.state === 'suspended') audioCtx.resume();

                    let isHigh = true;
                    sirenInterval = setInterval(() => {
                        const osc = audioCtx.createOscillator();
                        const gain = audioCtx.createGain();
                        osc.connect(gain);
                        gain.connect(audioCtx.destination);

                        osc.type = 'square';
                        osc.frequency.setValueAtTime(isHigh ? 900 : 700, audioCtx.currentTime);
                        gain.gain.setValueAtTime(0.3, audioCtx.currentTime); // Volume

                        osc.start();
                        gain.gain.exponentialRampToValueAtTime(0.00001, audioCtx.currentTime + 0.5);
                        osc.stop(audioCtx.currentTime + 0.5);

                        isHigh = !isHigh;
                    }, 500);
                }

                function stopSiren() {
                    if (sirenInterval) {
                        clearInterval(sirenInterval);
                        sirenInterval = null;
                    }
                }

                function pollSos() {
                    if (sosAlertActive) return; // Wait until current is dismissed

                    fetch("{{ route('api.analytics.global_sos') }}")
                        .then(res => res.json())
                        .then(data => {
                            if (data.has_sos && data.sos_id !== lastSosId) {
                                sosAlertActive = true;
                                lastSosId = data.sos_id;
                                playSiren();

                                Swal.fire({
                                    title: '<h1 style="font-size: 3rem; font-weight: 900; color: #ff3333; margin:0;" class="animate-pulse">DARURAT SOS!</h1>',
                                    html: `<div style="padding: 20px;">
                                          <i class="fas fa-satellite-dish fa-4x text-danger mb-3 animate-pulse"></i>
                                          <h3 class="text-white">Korban: <span class="text-warning">${data.user_name}</span></h3>
                                          <p class="text-white-50">Sinyal diterima: ${data.timestamp}</p>
                                       </div>`,
                                    background: 'rgba(20, 0, 0, 0.95)',
                                    backdrop: `rgba(255,0,0,0.4) left top no-repeat`,
                                    confirmButtonColor: '#d33',
                                    confirmButtonText: '<i class="fas fa-crosshairs me-2"></i>TANGANI SEKARANG',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    padding: '2em',
                                    color: '#fff',
                                    width: 600
                                }).then((result) => {
                                    stopSiren();
                                    if (result.isConfirmed) {
                                        window.location.href = "{{ route('sos.index') }}"; // Redirect to SOS center
                                    }
                                    // User acknowledged, but we don't clear the alert from backend here.
                                    // However we set sosAlertActive=false so UI hides. It won't popup again for the SAME id.
                                    sosAlertActive = false;
                                });
                            }
                        })
                        .catch(err => console.error("SOS Polling Error:", err));
                }

                // Check every 3 seconds for immediate local demo reaction
                // Intelligent polling: slow down if page is static, or suppress if on monitoring page
                const pollInterval = suppressGlobalSosPopup ? 0 : (document.hidden ? 15000 : 8000);
                if (pollInterval > 0) {
                    setInterval(pollSos, pollInterval);
                }

                // Safety Shield & Audio Unlock Logic
                const safetyBtn = document.getElementById('safetyAudioUnlock');
                const safetyIcon = document.getElementById('safetyShieldIcon');

                function updateSafetyUI() {
                    if (audioCtx && audioCtx.state === 'running') {
                        safetyIcon.classList.remove('text-danger', 'animate-pulse');
                        safetyIcon.classList.add('text-success');
                        safetyIcon.classList.replace('fa-shield-halved', 'fa-shield-check');
                        if (safetyBtn) safetyBtn.setAttribute('title', 'Alarms Active');
                    }
                }

                if (safetyBtn) {
                    safetyBtn.addEventListener('click', () => {
                        if (audioCtx && audioCtx.state === 'suspended') {
                            audioCtx.resume().then(updateSafetyUI);
                        } else if (!audioCtx) {
                            initAudio().then(updateSafetyUI);
                        } else {
                            updateSafetyUI();
                        }
                    });
                }

                // Also allow clicking anywhere to unlock (backward compatibility)
                document.body.addEventListener('click', () => {
                    if (audioCtx && audioCtx.state === 'suspended') {
                        audioCtx.resume().then(updateSafetyUI);
                    }
                }, { once: true });

                // Check state periodically
                setInterval(updateSafetyUI, 2000);
            })();
        </script>
    @endif

    <script>
        // Theme Toggle Functionality (Global)
        const themeToggleGlobal = document.getElementById('themeToggleGlobal');
        const themeIconGlobal = document.getElementById('themeIconGlobal');
        const rootHtml = document.getElementById('main-html-root');
        const body = document.body;

        function updateThemeUI(isLight) {
            if (isLight) {
                themeIconGlobal.className = 'fas fa-moon';
            } else {
                themeIconGlobal.className = 'fas fa-sun';
            }
        }

        // Apply initial UI state from HTML class (already set in head)
        updateThemeUI(rootHtml.classList.contains('light-mode'));

        function toggleTheme() {
            rootHtml.classList.toggle('light-mode');
            body.classList.toggle('light-mode'); // Keep body for legacy CSS
            const isLight = rootHtml.classList.contains('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            updateThemeUI(isLight);
        }

        if (themeToggleGlobal) {
            themeToggleGlobal.addEventListener('click', toggleTheme);
        }
    </script>
    @yield('scripts')
    @stack('modals')

    <!-- Universal Live Table Search (Ultra-Fast Client-Side Filtering) -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Target semua input pencarian yang ada di dalam form
            const searchInputs = document.querySelectorAll('input[name="search"]');

            searchInputs.forEach(input => {
                input.addEventListener('keyup', function (e) {
                    const term = e.target.value.toLowerCase();
                    // Cari tabel terdekat dalam container yang sama (atau tabel utama di halaman)
                    const table = document.querySelector('.table');

                    if (table) {
                        const rows = table.querySelectorAll('tbody tr');
                        rows.forEach(row => {
                            // Abaikan baris "Data kosong"
                            if (row.querySelector('td[colspan]')) return;

                            const text = row.textContent.toLowerCase();
                            // Efek transisi instan
                            if (text.includes(term)) {
                                row.style.display = '';
                                row.style.opacity = '1';
                            } else {
                                row.style.display = 'none';
                                row.style.opacity = '0';
                            }
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>