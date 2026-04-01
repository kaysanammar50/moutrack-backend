<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mountrack - Adventure Admin</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;700&display=swap" rel="stylesheet">
    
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
        body, .adventure-sidebar, .adventure-body, .glass-card, .adventure-link {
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

        @media (max-width: 991.98) {
            #wrapper.toggled .adventure-sidebar {
                height: 100vh;
                overflow-y: auto;
            }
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
                <i class="fas fa-mountain-sun text-emerald fs-3 me-3"></i>
                <span class="fs-4 fw-extrabold text-white tracking-widest" style="font-family: 'Outfit', sans-serif;">MOUNTRACK</span>
            </div>
            
            <div class="mb-4">
                <small class="text-white-50 text-uppercase fw-bold opacity-50 px-3" style="font-size: 0.65rem; letter-spacing: 2px;">Main Console</small>
            </div>
            
            <ul class="nav nav-pills flex-column mb-auto gap-2">
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link adventure-link {{ Request::is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-radar me-2"></i>
                        {{ __('dashboard.nav.dashboard') }}
                    </a>
                </li>
                
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'sar')
                <li class="nav-item mt-3 mb-1">
                    <span class="text-uppercase text-white-50 ms-3" style="font-size: 0.65rem; font-weight: 800; letter-spacing: 1px;">{{ __('dashboard.nav.intelligence') }}</span>
                </li>

                <li>
                    <a href="{{ route('dashboard.analytics') }}" class="nav-link adventure-link {{ Request::routeIs('dashboard.analytics') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2 text-info"></i>
                        {{ __('dashboard.nav.safety_analytics') }}
                    </a>
                </li>
                <li class="nav-item mt-3 mb-1">
                    <span class="text-uppercase text-white-50 ms-3" style="font-size: 0.65rem; font-weight: 800; letter-spacing: 1px;">{{ __('dashboard.nav.management') }}</span>
                </li>
                @endif
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                <li>
                    <a href="{{ url('/gunung') }}" class="nav-link adventure-link {{ Request::is('gunung*') ? 'active' : '' }}">
                        <i class="fas fa-mountain me-2"></i>
                        {{ __('dashboard.nav.mountain_data') }}
                    </a>
                </li>
                <li>
                    <a href="{{ url('/jalur') }}" class="nav-link adventure-link {{ Request::is('jalur*') ? 'active' : '' }}">
                        <i class="fas fa-route me-2"></i>
                        {{ __('dashboard.nav.trails') }}
                    </a>
                </li>
                @endif
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                <li>
                    <a href="{{ url('/guide') }}" class="nav-link adventure-link {{ Request::is('guide*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i>
                        Guide Center
                    </a>
                </li>
                <li>
                    <a href="{{ url('/edukasi') }}" class="nav-link adventure-link {{ Request::is('edukasi*') ? 'active' : '' }}">
                        <i class="fas fa-book-open me-2"></i>
                        {{ __('dashboard.nav.education') }}
                    </a>
                </li>
                @endif
                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                <li>
                    <a href="{{ url('/aturan') }}" class="nav-link adventure-link {{ Request::is('aturan*') ? 'active' : '' }}">
                        <i class="fas fa-gavel me-2"></i>
                        {{ __('dashboard.nav.rules_fees') }}
                    </a>
                </li>
                <li>
                    <a href="{{ url('/kondisi') }}" class="nav-link adventure-link {{ Request::is('kondisi*') ? 'active' : '' }}">
                        <i class="fas fa-wind me-2"></i>
                        {{ __('dashboard.nav.current_conditions') }}
                    </a>
                </li>
                <li>
                    <a href="{{ url('/photos') }}" class="nav-link adventure-link {{ Request::is('photos*') ? 'active' : '' }}">
                        <i class="fas fa-images me-2"></i>
                        {{ __('dashboard.nav.gallery') }}
                    </a>
                </li>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer')
                <li>
                    <a href="{{ url('/gear') }}" class="nav-link adventure-link {{ Request::is('gear*') ? 'active' : '' }}">
                        <i class="fas fa-boxes-stacked me-2"></i>
                        Inventory Hub
                    </a>
                </li>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer' || Auth::user()->role == 'sar')
                <li>
                    <a href="{{ route('validation.index') }}" class="nav-link adventure-link {{ Request::is('validation-hub*') ? 'active' : '' }}" style="border-left: 3px solid #10b981; background: rgba(16, 185, 129, 0.05);">
                        <i class="fas fa-brain me-2 text-success"></i>
                        <span class="text-success fw-bold">{{ __('dashboard.nav.intelligence_hub') }}</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'sar')
                <li>
                    <a href="{{ url('/monitoring/signal') }}" class="nav-link adventure-link {{ Request::is('monitoring/signal') ? 'active' : '' }}">
                        <i class="fas fa-satellite-dish me-2"></i>
                        {{ __('dashboard.nav.signal_monitoring') }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('manifest.index') }}" class="nav-link adventure-link {{ Request::is('manifest*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-check me-2"></i>
                        {{ __('dashboard.nav.hiker_manifest') }}
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('sos.index') }}" class="nav-link adventure-link" style="background-color: rgba(220, 53, 69, 0.1);">
                        <i class="fas fa-heart-pulse text-danger animate-pulse"></i>
                        <span class="text-danger fw-bold">{{ __('dashboard.nav.sos_center') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/kontak') }}" class="nav-link adventure-link {{ Request::is('kontak*') ? 'active' : '' }}">
                        <i class="fas fa-phone-volume me-2"></i>
                        {{ __('dashboard.nav.emergency_contacts') }}
                    </a>
                </li>
                {{-- Emergency Toolkit now merged into Guide Center --}}
                @endif

                @if(Auth::user()->role == 'admin' || Auth::user()->role == 'officer' || Auth::user()->role == 'sar')
                <li>
                    <a href="{{ url('/broadcast') }}" class="nav-link adventure-link {{ Request::is('broadcast*') ? 'active' : '' }}">
                        <i class="fas fa-bullhorn me-2"></i>
                        {{ __('dashboard.nav.broadcast') }}
                    </a>
                </li>
                @endif

                @if(Auth::user()->role == 'admin')
                <li>
                    <a href="{{ url('/users') }}" class="nav-link adventure-link {{ Request::is('users*') ? 'active' : '' }}">
                        <i class="fas fa-users-cog me-2"></i>
                        {{ __('dashboard.nav.users') }}
                    </a>
                </li>
                @endif
            </ul>
            
            <!-- Logout at bottom of sidebar -->
            <div class="mt-auto pt-4 border-top border-secondary border-opacity-10">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-2" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bg-emerald rounded-circle d-flex align-items-center justify-content-center me-3 text-dark fw-bold shadow-lg" style="width: 38px; height: 38px; border: 2px solid rgba(255,255,255,0.1);">
                            {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="d-flex flex-column">
                            <strong class="text-white" style="font-size: 0.9rem;">{{ Auth::user()->name ?? 'Admin' }}</strong>
                            <small class="text-white-50" style="font-size: 0.7rem; text-transform: uppercase;">{{ Auth::user()->role }}</small>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow-2xl glass-card border-secondary border-opacity-25" aria-labelledby="dropdownUser1">
                        <li><a class="dropdown-item py-2" href="{{ url('/logout') }}"><i class="fas fa-sign-out-alt me-2 text-danger"></i> Sign out</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div id="page-content-wrapper" class="flex-grow-1">
            <!-- HEADER / TOP NAV -->
            <header class="navbar navbar-expand-lg navbar-dark py-3 px-4 px-lg-5" style="background: linear-gradient(135deg, rgba(5, 11, 20, 0.85) 0%, rgba(16, 185, 129, 0.1) 100%); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-bottom: 1px solid rgba(16, 185, 129, 0.25); box-shadow: 0 4px 24px rgba(16, 185, 129, 0.08);">
                <div class="container-fluid p-0">
                    <button class="btn text-white d-lg-none me-3" id="sidebarToggleMobile" style="background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3);">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="d-none d-lg-block">
                        <small class="text-uppercase tracking-wider" style="font-size: 0.65rem; letter-spacing: 1.5px; color: rgba(16, 185, 129, 0.7);">Mountrack Console &bull; {{ date('l, d F Y') }}</small>
                        <h4 class="fw-bold mb-0 text-white">Welcome back, {{ Auth::user()->name }} 👋</h4>
                    </div>

                    <div class="ms-auto d-flex align-items-center gap-3">
                        <!-- Desktop Switchers -->
                        <div class="d-none d-md-flex glass-card border-secondary border-opacity-25 p-1 rounded-pill">
                            <a href="{{ route('lang.switch', 'id') }}" class="btn btn-xs rounded-pill px-3 {{ app()->getLocale() == 'id' ? 'btn-emerald' : 'text-white-50 border-0' }}" style="font-size: 0.7rem;">ID</a>
                            <a href="{{ route('lang.switch', 'en') }}" class="btn btn-xs rounded-pill px-3 {{ app()->getLocale() == 'en' ? 'btn-emerald' : 'text-white-50 border-0' }}" style="font-size: 0.7rem;">EN</a>
                        </div>
                        
                        <button class="btn glass-card border-secondary border-opacity-25 text-white rounded-circle p-0 d-flex align-items-center justify-content-center" id="themeToggleGlobal" style="width: 40px; height: 40px;">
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
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        // Sidebar Toggles (Desktop & Mobile)
        const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');
        const wrapper = document.getElementById('wrapper');
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        
        // Add overlay logic if not exists
        if(sidebarToggleMobile) {
            document.body.appendChild(overlay);
            
            sidebarToggleMobile.addEventListener('click', function(e) {
                e.preventDefault();
                wrapper.classList.toggle('toggled');
                overlay.classList.toggle('show');
            });
            
            overlay.addEventListener('click', function() {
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
    
    <script>
        // Theme Toggle Functionality (Global)
        const themeToggleGlobal = document.getElementById('themeToggleGlobal');
        const themeIconGlobal = document.getElementById('themeIconGlobal');
        const body = document.body;
        
        // Check saved theme preference or default to dark
        const currentTheme = localStorage.getItem('theme') || 'dark';
        
        // Apply saved theme on page load
        if (currentTheme === 'light') {
            body.classList.add('light-mode');
            updateThemeUI(true);
        }
        
        // Toggle theme function
        function toggleTheme() {
            body.classList.toggle('light-mode');
            const isLight = body.classList.contains('light-mode');
            
            // Save preference
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            
            // Update UI
            updateThemeUI(isLight);
        }
        
        // Update theme UI elements
        function updateThemeUI(isLight) {
            if (isLight) {
                themeIconGlobal.className = 'fas fa-moon';
            } else {
                themeIconGlobal.className = 'fas fa-sun';
            }
        }
        
        // Add event listeners
        if (themeToggleGlobal) {
            themeToggleGlobal.addEventListener('click', toggleTheme);
        }
    </script>
    @yield('scripts')
</body>
</html>
