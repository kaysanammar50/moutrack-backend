@extends('layouts.adventure')

@section('content')
<!-- MOUNTRACK COMMAND CENTER: ROLE-BASED INTELLIGENCE -->
<div class="command-center-wrapper p-1 p-md-3">
    
    <!-- --- [SAR ONLY] EMERGENCY TOP ALERT --- -->
    @if(Auth::user()->role == 'sar' && $activeSOS > 0)
    <div class="row g-2 mb-4 animate__animated animate__pulse animate__infinite">
        <div class="col-12">
            <div class="alert bg-danger-glow border-danger text-white d-flex align-items-center justify-content-between p-4 glass-card shadow-lg">
                <div class="d-flex align-items-center gap-3">
                    <div class="emergency-blinker"></div>
                    <div>
                        <h4 class="fw-black mb-0">CRITICAL: {{ $activeSOS }} ACTIVE SOS SIGNAL(S)</h4>
                        <p class="mb-0 extra-small opacity-75">IMMEDIATE DEPLOYMENT REQUIRED • COORDINATES DETECTED</p>
                    </div>
                </div>
                <a href="{{ url('/sos-center') }}" class="btn btn-light fw-black px-4 py-2 text-danger">RESPOND NOW</a>
            </div>
        </div>
    </div>
    @endif

    <!-- --- HEADER (DYNAMIC PER ROLE) --- -->
    <div class="row align-items-center mb-3 g-2">
        <div class="col-12 col-md-8">
            <div class="d-flex align-items-center gap-3">
                <div class="status-indicator-ring" style="width: 44px; height: 44px;">
                    <div class="status-dot"></div>
                </div>
                <div>
                    <h6 class="text-emerald text-uppercase fw-black ls-1 mb-0 d-flex align-items-center gap-2" style="font-size: 0.65rem;">
                        @if(Auth::user()->role == 'sar')
                            <span class="pulsing-text">{{ __('dashboard.rescue_ops') }}</span> <i class="fas fa-helicopter"></i>
                        @elseif(Auth::user()->role == 'officer')
                            <span class="pulsing-text">{{ __('dashboard.field_ops') }}</span> <i class="fas fa-shield-alt"></i>
                        @else
                            <span class="pulsing-text">{{ __('dashboard.admin_overview') }}</span> <i class="fas fa-satellite"></i>
                        @endif
                    </h6>
                    <h1 class="h3 fw-black text-white mb-0" style="letter-spacing: -0.5px;">
                        @if($assignedGunungId && Auth::user()->gunung)
                            {{ Auth::user()->gunung->nama_gunung }}
                        @else
                            Mountrack Command
                        @endif
                    </h1>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 text-md-end d-flex justify-content-md-end align-items-center gap-2">
            <div class="live-clock px-3 py-1 rounded-pill glass-card border border-secondary text-white-50 small d-none d-sm-block">
                <i class="far fa-clock me-2 text-emerald"></i> <span id="realtime-clock" style="font-size: 0.75rem;">SCANNING...</span>
            </div>
            <button class="btn btn-emerald-glow rounded-circle p-0" style="width: 40px; height: 40px;" data-bs-toggle="modal" data-bs-target="#notificationModal">
                <i class="fas fa-bell text-white small"></i>
            </button>
        </div>
    </div>

    @if($assignedGunungId && Auth::user()->gunung)
    <div class="row mb-3 mt-1">
        <div class="col-12 px-2">
            <div class="glass-card border border-emerald-glow p-2 px-3 d-inline-flex align-items-center gap-2">
                <i class="fas fa-map-marker-alt text-emerald small"></i>
                <span class="extra-small text-white-50 fw-bold">{{ __('dashboard.territory_assignment') }}: </span>
                <span class="extra-small text-white fw-black text-uppercase ls-1">{{ Auth::user()->gunung->nama_gunung }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- --- TACTICAL ACTIONS (ROLE-PRIORITY) --- -->
    <div class="row g-2 mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap gap-2">
                @if(Auth::user()->role == 'sar')
                    <a href="{{ url('/sos-center') }}" class="btn btn-glow-danger flex-grow-1 py-3 px-3 hvr-grow" style="font-size: 0.9rem; font-weight: 800;">
                        <i class="fas fa-ambulance me-2"></i> EMERGENCY RESPONSE (SOS)
                    </a>
                    <a href="{{ route('validation.index') }}" class="btn btn-glow-emerald py-3 px-4 text-white hvr-grow" style="font-size: 0.9rem; font-weight: 800;">
                        <i class="fas fa-clipboard-list"></i>
                    </a>
                @elseif(Auth::user()->role == 'officer')
                    <a href="{{ route('validation.index') }}" class="btn btn-glow-emerald flex-grow-1 py-3 px-3 text-white hvr-grow" style="font-size: 0.9rem; font-weight: 800;">
                        <i class="fas fa-clipboard-list me-2"></i> {{ __('dashboard.field_report_mgmt') }}
                    </a>
                    <a href="{{ url('/guide') }}" class="btn btn-glow-warning flex-grow-1 py-3 px-3 hvr-grow" style="font-size: 0.9rem; font-weight: 800;">
                        <i class="fas fa-users-cog me-2"></i> {{ __('dashboard.guide_deployment') }}
                    </a>
                    
                    @if(Auth::user()->gunung)
                    <form action="{{ route('gunung.toggleStatus', Auth::user()->gunung_id) }}" method="POST" class="flex-grow-1">
                        @csrf
                        <button type="submit" class="btn {{ Auth::user()->gunung->status == 'buka' ? 'btn-danger' : 'btn-success' }} w-100 py-3 hvr-grow fw-black" style="font-size: 0.9rem;">
                            <i class="fas {{ Auth::user()->gunung->status == 'buka' ? 'fa-lock' : 'fa-lock-open' }} me-2"></i>
                            {{ Auth::user()->gunung->status == 'buka' ? 'TUTUP JALUR SEKARANG' : 'BUKA JALUR SEKARANG' }}
                        </button>
                    </form>
                    @endif
                @else
                    <a href="{{ url('/sos-center') }}" class="btn btn-glow-danger flex-grow-1 py-2 px-3 text-white hvr-grow" style="font-size: 0.8rem; font-weight: 800;">
                        <i class="fas fa-ambulance me-2"></i> {{ __('dashboard.sos_ops') }}
                    </a>
                    <a href="{{ url('/reports') }}" class="btn btn-glow-emerald flex-grow-1 py-2 px-3 text-white hvr-grow" style="font-size: 0.8rem; font-weight: 800;">
                        <i class="fas fa-clipboard-list me-2"></i> {{ __('dashboard.reports') }}
                    </a>
                    <a href="{{ url('/gunung') }}" class="btn btn-glow-primary flex-grow-1 py-2 px-3 hvr-grow" style="font-size: 0.8rem; font-weight: 800;">
                        <i class="fas fa-plus-circle me-2"></i> {{ __('dashboard.asset') }}
                    </a>
                    <a href="{{ url('/guide') }}" class="btn btn-glow-warning flex-grow-1 py-2 px-3 hvr-grow" style="font-size: 0.8rem; font-weight: 800;">
                        <i class="fas fa-users-cog me-2"></i> {{ __('dashboard.guides') }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- --- PRIMARY METRICS (GLASSMORPHISM) --- -->
    <div class="row g-2 g-md-3 mb-4">
        <!-- Metric: Active SOS -->
        <div class="col-6 col-md-3">
            <div class="tactical-card h-100 p-3 border-start border-4 border-danger glass-card {{ $activeSOS > 0 ? 'bg-danger-soft' : '' }}">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="text-white-50 extra-small fw-bold d-block mb-1 text-uppercase ls-1">{{ __('dashboard.sos_active') }}</span>
                        <h2 class="fw-black text-white mb-0 @if($activeSOS > 0) glow-text-red-strong @else glow-text-red @endif">{{ $activeSOS }}</h2>
                        <span class="trend-badge trend-up text-danger mt-1">
                            <i class="fas fa-bolt"></i> +{{ $sosGrowthPct }}% Today
                        </span>
                    </div>
                    <i class="fas fa-satellite-dish text-danger {{ $activeSOS > 0 ? 'emergency-pulse' : 'opacity-25' }}" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Metric: Field Rangers -->
        <div class="col-6 col-md-3">
            <div class="tactical-card h-100 p-3 border-start border-4 border-emerald glass-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="text-white-50 extra-small fw-bold d-block mb-1 text-uppercase ls-1">{{ __('dashboard.field_unit') }}</span>
                        <h2 class="fw-black text-white mb-0 glow-text-emerald">{{ $guides }}</h2>
                        <span class="trend-badge trend-ok text-emerald mt-1">
                            <i class="fas fa-check-circle"></i> {{ $rangerStatus }}
                        </span>
                    </div>
                    <i class="fas fa-user-shield text-emerald opacity-25" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Metric: Peaks -->
        <div class="col-6 col-md-3">
            <div class="tactical-card h-100 p-3 border-start border-4 border-primary glass-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="text-white-50 extra-small fw-bold d-block mb-1 text-uppercase ls-1">{{ __('dashboard.active_peaks') }}</span>
                        <h2 class="fw-black text-white mb-0 glow-text-primary">{{ $gunung }}</h2>
                        <span class="trend-badge trend-up text-primary mt-1">
                            <i class="fas fa-mountain"></i> +{{ $peakGrowthPct }}% Load
                        </span>
                    </div>
                    <i class="fas fa-mountain text-primary opacity-25" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>

        <!-- Metric: Explorers -->
        <div class="col-6 col-md-3">
            <div class="tactical-card h-100 p-3 border-start border-4 border-warning glass-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="text-white-50 extra-small fw-bold d-block mb-1 text-uppercase ls-1">{{ __('dashboard.explorers') }}</span>
                        <h2 class="fw-black text-white mb-0 glow-text-warning">{{ $totalUsersCount }}</h2>
                        <span class="trend-badge trend-up text-warning mt-1">
                            <i class="fas fa-arrow-trend-up"></i> +{{ $userGrowthPct }}% New
                        </span>
                    </div>
                    <i class="fas fa-users text-warning opacity-25" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- 🤖 AI RISK ANALYZER WIDGET (EXHIBITION SHOWCASE) -->
    <div class="row g-3 mb-3">
        <div class="col-12">
            <div class="ai-risk-widget glass-card p-4 position-relative overflow-hidden" style="border-top: 3px solid var(--color-primary); border-left: 3px solid var(--safety-orange);">
                <!-- AI Badge -->
                <div class="position-absolute top-0 end-0 m-3">
                    <span class="badge bg-gradient-primary text-white px-3 py-2 rounded-pill shadow-lg">
                        <i class="fas fa-brain me-2"></i> AI-POWERED
                    </span>
                </div>

                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-3">
                            <div class="ai-icon-pulse me-3">
                                <i class="fas fa-robot fa-2x text-primary"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold text-white mb-1">
                                    <i class="fas fa-shield-alt text-success me-2"></i>
                                    Sistem Deteksi Resiko Pintar (AI)
                                </h4>
                                <p class="text-white-50 mb-0 small">Analisis keselamatan prediktif real-time berbasis machine learning</p>
                            </div>
                        </div>

                        @if(!empty($hikerRisks) && count($hikerRisks) > 0)
                        <!-- Active Risks Detected -->
                        <div class="alert alert-warning border-warning mb-0" role="alert">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-exclamation-triangle fa-lg me-2"></i>
                                <strong>{{ count($hikerRisks) }} Resiko Aktif Terdeteksi</strong>
                            </div>
                            @foreach($hikerRisks as $userId => $risks)
                                @foreach($risks as $risk)
                                <div class="risk-alert mb-3 p-3 rounded border-start border-4 {{ $risk['level'] === 'high' ? 'bg-danger bg-opacity-10 border-danger' : 'bg-warning bg-opacity-10 border-warning' }}">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge {{ $risk['level'] === 'high' ? 'bg-danger' : 'bg-warning' }} mb-2">
                                                {{ strtoupper($risk['level']) }} RISK
                                            </span>
                                            <h6 class="text-white fw-bold mb-1">{{ $risk['type'] }}</h6>
                                            <p class="text-white-50 small mb-2">{{ $risk['message'] }}</p>
                                            <div class="bg-dark bg-opacity-50 p-2 rounded">
                                                <small class="text-success fw-bold"><i class="fas fa-bolt me-1"></i> TINDAKAN SAR:</small>
                                                <p class="text-white small mb-0">{{ $risk['action'] }}</p>
                                            </div>
                                        </div>
                                        @if(isset($risk['is_ai']))
                                            <span class="badge bg-primary rounded-pill small">AI ANALYZED</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            @endforeach
                        </div>
                        @else
                        <!-- No Risks - All Clear -->
                        <div class="alert alert-success border-success mb-0" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-check-circle fa-lg me-2"></i>
                                <div>
                                    <strong>Status Aman - Tidak ada resiko aktif</strong>
                                    <div class="small mt-1">AI memonitor {{ $activeSignals ? $activeSignals->count() : 0 }} pendaki aktif. Sistem operasional.</div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="col-md-4 text-center">
                        <!-- AI Stats -->
                        <div class="ai-stats-display">
                            <div class="mb-3">
                                <div class="ai-circle-stat mx-auto mb-2" style="width: 100px; height: 100px; border: 4px solid var(--color-primary); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <div class="text-center">
                                        <h2 class="mb-0 text-primary fw-bold">{{ $activeSignals ? $activeSignals->count() : 0 }}</h2>
                                        <small class="text-white-50">Dimonitor</small>
                                    </div>
                                </div>
                            </div>
                            <div class="small">
                               <div class="mb-1"><i class="fas fa-check text-success me-2"></i> Deteksi Kelelahan</div>
                                <div class="mb-1"><i class="fas fa-check text-success me-2"></i> Resiko Ketinggian</div>
                                <div class="mb-1"><i class="fas fa-check text-success me-2"></i> Monitor Baterai</div>
                                <div><i class="fas fa-check text-success me-2"></i> Analisis Pola</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Demo Mode Toggle (for exhibition) -->
                <div class="mt-3 pt-3 border-top border-secondary">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-white-50">
                            <i class="fas fa-info-circle me-1"></i>
                            Last Analysis: {{ now()->format('H:i:s') }} | Next Scan: {{ now()->addSeconds(30)->format('H:i:s') }}
                        </small>
                        <a href="{{ url('/monitoring/signal') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                            <i class="fas fa-chart-line me-1"></i> View Full Analytics
                        </a>
                    </div>
                    
                    @if(app()->environment('local', 'testing'))
                        <!-- 🎮 DEMO BUTTONS (Exhibition Mode) -->
                        <div class="demo-buttons mt-3 p-3 bg-dark rounded border border-warning">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-gamepad text-warning me-2"></i>
                                <small class="text-warning fw-bold">DEMO MODE - Trigger Emergency Scenarios</small>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <button class="btn btn-sm btn-outline-warning demo-trigger" data-type="fatigue">
                                    <i class="fas fa-bed me-1"></i> Fatigue
                                </button>
                                <button class="btn btn-sm btn-outline-info demo-trigger" data-type="low_battery">
                                    <i class="fas fa-battery-quarter me-1"></i> Low Battery
                                </button>
                                <button class="btn btn-sm btn-outline-purple demo-trigger" data-type="altitude_sickness" style="border-color: #8b5cf6; color: #8b5cf6;">
                                    <i class="fas fa-mountain me-1"></i> Altitude Sick
                                </button>
                                <button class="btn btn-sm btn-outline-danger demo-trigger" data-type="sos">
                                    <i class="fas fa-exclamation-triangle me-1"></i> SOS
                                </button>
                            </div>
                            <small class="text-muted d-block mt-2"><i class="fas fa-sync-alt me-1"></i> Refresh page after clicking to see AI alerts</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- --- ANALYTICS HUB & INTELLIGENCE --- -->
    <div class="row g-3">
        <!-- Primary Feed Area -->
        <div class="col-12 col-xl-8">
            @if(Auth::user()->role == 'officer' || Auth::user()->role == 'sar')
            <!-- OFFICER/SAR: Incident Feed dominant -->
            <div class="tactical-card p-0 overflow-hidden glass-card h-100 shadow-lg" style="border-top: 3px solid var(--danger);">
                <div class="p-3 border-bottom border-secondary bg-dark-header d-flex justify-content-between">
                    <h6 class="header-tactical mb-0"><i class="fas fa-stream me-2 text-danger"></i>REAL-TIME INCIDENT FEED</h6>
                    <span class="badge bg-danger-glow extra-small">PRIORITY UNITS</span>
                </div>
                <div class="scroll-feed p-4" style="max-height: 480px; overflow-y: auto;">
                    @forelse($latestReports as $report)
                    <div class="feed-item-v2 border-secondary mb-3 p-3 rounded glass-card-dark">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="badge bg-danger mb-2">URGENT</span>
                                <h5 class="text-white fw-bold mb-0">{{ optional($report->gunung)->nama_gunung ?? 'Unknown Location' }}</h5>
                            </div>
                            <small class="text-white-50 extra-small fw-black">{{ $report->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="text-white-50 small mb-0">{{ $report->laporan }}</p>
                        <div class="mt-3 pt-3 border-top border-secondary d-flex gap-2">
                            <button class="btn btn-sm btn-outline-emerald extra-small">ACKNOWLEDGE</button>
                            <button class="btn btn-sm btn-outline-danger extra-small">DISPATCH TEAM</button>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 opacity-50">
                        <i class="fas fa-mountain-sun mb-3" style="font-size: 4rem; color: var(--emerald);"></i>
                        <h6 class="text-white small mb-1">ALL SECTORS CLEAR</h6>
                        <p class="extra-small text-white-50">No operational alerts at this time.</p>
                    </div>
                    @endforelse
                </div>
            </div>
            @else
            <!-- ADMIN: Strategic Analytics dominant -->
            <div class="tactical-card p-4 glass-card mb-3">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="header-tactical mb-0"><i class="fas fa-chart-area me-2 text-emerald"></i>NETWORK DYNAMICS</h6>
                    <span class="badge bg-emerald-glow text-emerald extra-small border border-emerald">LIVE DATA</span>
                </div>
                <div class="chart-container" style="height: 350px;">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>
            @endif

            <!-- --- APEX COMMAND: TACTICAL MINI-MAP (NEW) --- -->
            <div class="tactical-card p-0 glass-card overflow-hidden shadow-lg border-emerald" style="height: 400px; position: relative;">
                <div class="p-3 border-bottom border-secondary bg-dark-header d-flex justify-content-between align-items-center" style="position: absolute; top:0; left:0; right:0; z-index: 10; background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(10px);">
                    <h6 class="header-tactical mb-0"><i class="fas fa-satellite me-2 text-emerald"></i>{{ __('dashboard.tactical_monitor') }}</h6>
                    <div class="d-flex gap-2">
                        <span class="badge bg-emerald-glow text-emerald extra-small border border-emerald pulsing-small">
                            <i class="fas fa-user-friends me-1"></i> {{ $activeSignals->count() }} {{ __('dashboard.active') }}
                        </span>
                        <a href="{{ url('/monitoring/signal') }}" class="btn btn-xs btn-outline-light extra-small py-0 px-2" style="font-size: 0.6rem;">{{ __('dashboard.full_ops') }} <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div id="tacticalMiniMap" style="width: 100%; height: 100%;"></div>
                
                <!-- Map Legend Overlay -->
                <div class="p-2 glass-card-dark small text-white-50" style="position: absolute; bottom: 15px; left: 15px; z-index: 10; font-size: 0.65rem;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="rounded-circle" style="width: 8px; height: 8px; background: #10b981; box-shadow: 0 0 5px #10b981;"></span> {{ __('dashboard.explorer_present') }}
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle" style="width: 8px; height: 8px; background: #ef4444; box-shadow: 0 0 5px #ef4444;"></span> {{ __('dashboard.sos_signal') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary Info Area -->
        <div class="col-12 col-xl-4 d-flex flex-column gap-3">
            <!-- Peak Sentiment -->
            <div class="tactical-card p-4 glass-card flex-grow-1">
                <h6 class="header-tactical mb-4"><i class="fas fa-trophy me-2 text-warning"></i>PEAK SENTIMENT</h3>
                <div class="chart-container d-flex flex-column align-items-center justify-content-center" style="height: 150px; position: relative;">
                    <canvas id="popularityChart"></canvas>
                    <div class="chart-inner-text text-center" style="position: absolute;">
                        <h3 class="mb-0 text-white fw-black">{{ $favorites->count() }}</h3>
                    </div>
                </div>
                <div class="mt-4">
                    @foreach($popularPeaks->take(3) as $peak)
                    <div class="d-flex justify-content-between extra-small mb-2 border-bottom border-secondary pb-1">
                        <span class="text-white-50">{{ optional($peak->gunung)->nama_gunung ?? 'Unknown' }}</span>
                        <span class="text-emerald fw-bold">{{ $peak->fav_count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- System Logs (Simplified) -->
            <div class="tactical-card p-0 overflow-hidden glass-card shadow-sm" style="flex-basis: 300px;">
                <div class="p-3 border-bottom border-secondary bg-dark-header">
                    <h6 class="header-tactical mb-0"><i class="fas fa-terminal me-2 text-emerald"></i>SYSTEM LOGS</h6>
                </div>
                <div class="p-3">
                    <div class="table-responsive">
                        <table class="table table-dark table-sm mb-0 extra-small tactical-table">
                            <tbody>
                                @foreach($notifikasi->take(4) as $notif)
                                <tr class="border-0">
                                    <td><span class="text-white fw-medium">{{ $notif->judul }}</span></td>
                                    <td class="text-end text-white-50">{{ $notif->created_at->format('H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --emerald: #10b981;
        --emerald-glow: rgba(16, 185, 129, 0.4);
        --bg-dark: #020617;
        --card-bg: rgba(30, 41, 59, 0.2);
        --card-bg-dark: rgba(15, 23, 42, 0.6);
        --primary-glow: rgba(59, 130, 246, 0.4);
        --danger-glow: rgba(239, 68, 68, 0.4);
        --danger: #ef4444;
        --warning-glow: rgba(245, 158, 11, 0.4);
        --text-primary: #f8fafc;
        --text-secondary: rgba(248, 250, 252, 0.6);
    }
    
    /* Light Mode Variables */
    [data-theme="light"] {
        --bg-dark: #f8fafc;
        --card-bg: rgba(255, 255, 255, 0.8);
        --card-bg-dark: rgba(241, 245, 249, 0.9);
        --text-primary: #0f172a;
        --text-secondary: rgba(15, 23, 42, 0.6);
    }
    
    body {
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    
    .command-center-wrapper { 
        min-height: 100vh; 
        color: var(--text-primary); 
        font-family: 'Inter', sans-serif; 
        background: var(--bg-dark);
        transition: background 0.3s ease;
    }
    
    body:not(.light-mode) .command-center-wrapper {
        background: radial-gradient(circle at top right, #1e293b 0%, #020617 100%);
    }
    
    body.light-mode .command-center-wrapper {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    }
    
    .glass-card { 
        background: var(--card-bg); 
        backdrop-filter: blur(12px); 
        border: 1px solid rgba(255,255,255,0.05); 
        border-radius: 16px;
        transition: background 0.3s ease, border-color 0.3s ease;
    }
    
    body.light-mode .glass-card {
        background: rgba(255, 255, 255, 0.8) !important;
        border: 1px solid rgba(0, 0, 0, 0.08) !important;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    
    .glass-card-dark { 
        background: var(--card-bg-dark); 
        border: 1px solid rgba(255,255,255,0.03);
        transition: background 0.3s ease;
    }
    
    body.light-mode .glass-card-dark {
        background: rgba(241, 245, 249, 0.95);
        border: 1px solid rgba(0,0,0,0.06);
    }
    
    .tactical-card { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
    .tactical-card:hover { transform: translateY(-3px) scale(1.01); border-color: rgba(255,255,255,0.12); box-shadow: 0 15px 40px rgba(0,0,0,0.6); }
    
    body.light-mode .tactical-card:hover {
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    
    .text-white, .text-white-50 {
        color: var(--text-primary) !important;
        transition: color 0.3s ease;
    }
    
    body.light-mode .text-white {
        color: #0f172a !important;
    }
    
    body.light-mode .text-white-50 {
        color: rgba(15, 23, 42, 0.6) !important;
    }
    
    /* Emergency Styles */
    .bg-danger-glow { background: rgba(239, 68, 68, 0.8); backdrop-filter: blur(20px); }
    .bg-danger-soft { background: rgba(239, 68, 68, 0.1) !important; }
    .emergency-blinker { width: 12px; height: 12px; background: white; border-radius: 50%; box-shadow: 0 0 15px white; animation: blink 0.5s infinite; }
    .emergency-pulse { animation: tacticalPulse 0.8s infinite; color: white !important; opacity: 1 !important; text-shadow: 0 0 10px white; }

    /* Glow Text */
    .fw-black { font-weight: 950 !important; }
    .glow-text-emerald { text-shadow: 0 0 15px var(--emerald-glow); color: var(--text-primary); }
    .glow-text-red { text-shadow: 0 0 15px var(--danger-glow); color: var(--text-primary); }
    .glow-text-red-strong { text-shadow: 0 0 25px var(--danger-glow); color: var(--danger); }
    .glow-text-primary { text-shadow: 0 0 15px var(--primary-glow); color: var(--text-primary); }
    .glow-text-warning { text-shadow: 0 0 15px var(--warning-glow); color: var(--text-primary); }

    /* Badges & Indicators */
    .trend-badge { font-size: 0.6rem; font-weight: 800; display: inline-flex; align-items: center; gap: 4px; padding: 2px 6px; border-radius: 4px; background: rgba(255,255,255,0.05); }
    
    body.light-mode .trend-badge {
        background: rgba(0,0,0,0.05);
    }
    
    .status-indicator-ring { border-radius: 50%; border: 1px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; position: relative; }
    .status-dot { width: 10px; height: 10px; background: var(--emerald); border-radius: 50%; box-shadow: 0 0 12px var(--emerald); animation: tacticalPulse 2s infinite; }
    @keyframes tacticalPulse { 0% { transform: scale(1); opacity: 1; } 70% { transform: scale(1.6); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
    
    .pulsing-text { animation: fadeBlink 3s infinite; }
    @keyframes fadeBlink { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
    @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }

    /* Buttons Glow */
    .btn-glow-danger { background: var(--danger); border: none; box-shadow: 0 0 15px var(--danger-glow); color: white; transition: all 0.3s; }
    .btn-glow-danger:hover { background: #ff5f5f; box-shadow: 0 0 25px var(--danger-glow); transform: scale(1.05); }
    .btn-glow-emerald { background: var(--emerald); border: none; box-shadow: 0 0 15px var(--emerald-glow); color: white; }
    .btn-glow-primary { background: #3b82f6; border: none; box-shadow: 0 0 15px var(--primary-glow); color: white; }
    .btn-glow-warning { background: #f59e0b; border: none; box-shadow: 0 0 15px var(--warning-glow); color: white; }

    .tactical-table th { font-weight: 900; letter-spacing: 1px; color: var(--text-secondary); border-bottom: 1px solid rgba(255,255,255,0.05); }
    .tactical-table td { padding: 12px 8px; vertical-align: middle; }

    .header-tactical { font-weight: 900; letter-spacing: 1.5px; font-size: 0.7rem; color: var(--text-primary); text-transform: uppercase; }
    .extra-small { font-size: 0.7rem; }
    .ls-1 { letter-spacing: 1.5px; }

    .scroll-feed::-webkit-scrollbar { width: 4px; }
    .scroll-feed::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
    
    body.light-mode .scroll-feed::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.2);
    }
    
    /* Dropdown Styling */
    body.light-mode .dropdown-menu {
        background: white;
        border: 1px solid rgba(0,0,0,0.1);
    }
    
    body.light-mode .dropdown-item {
        color: #0f172a;
    }
    
    body.light-mode .dropdown-item:hover {
        background: rgba(16, 185, 129, 0.1);
    }
    
    body.light-mode .dropdown-item.active {
        background: var(--emerald);
        color: white;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // --- THEME REMOVED (Handled by Global Layout) ---

        
        // --- TACTICAL MINI MAP INITIALIZATION ---
        const activeSignals = {!! json_encode($activeSignals) !!};
        const hasAssignment = {{ $assignedGunungId ? 'true' : 'false' }};
        const assignedGunung = {!! $assignedGunungId ? json_encode(Auth::user()->gunung) : 'null' !!};

        function sanitizeMapCenter(lng, lat) {
            var lngNum = parseFloat(lng);
            var latNum = parseFloat(lat);
            if (!isFinite(lngNum) || !isFinite(latNum)) return null;
            if (latNum < -90 || latNum > 90 || lngNum < -180 || lngNum > 180) return null;
            return [lngNum, latNum];
        }

        const mapCenter = (hasAssignment && assignedGunung)
            ? (sanitizeMapCenter(assignedGunung.longitude, assignedGunung.latitude) || [118.0149, -2.5489])
            : [118.0149, -2.5489]; // Indo Center
        
        let tacticalMap = null;
        try {
            tacticalMap = new maplibregl.Map({
                container: 'tacticalMiniMap',
                style: {
                    "version": 8,
                    "sources": {
                        "satellite": {
                            "type": "raster",
                            "tiles": ["https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}"],
                            "tileSize": 256
                        }
                    },
                    "layers": [{ "id": "satellite", "type": "raster", "source": "satellite" }]
                },
                center: mapCenter,
                zoom: hasAssignment ? 12 : 4,
                pitch: hasAssignment ? 45 : 0,
                failIfMajorPerformanceCaveat: false
            });
        } catch (mapErr) {
            console.error('[Dashboard] Tactical map init failed:', mapErr);
            var mapEl = document.getElementById('tacticalMiniMap');
            if (mapEl) {
                mapEl.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;background:#0f172a;color:#94a3b8;font-size:13px;">Peta tidak tersedia</div>';
            }
        }

        if (tacticalMap) { tacticalMap.on('load', function() {
            // Add Signal Data
            const features = activeSignals.map(s => ({
                'type': 'Feature',
                'geometry': { 'type': 'Point', 'coordinates': [parseFloat(s.longitude), parseFloat(s.latitude)] },
                'properties': { 'user': s.user ? s.user.name : 'Unknown' }
            }));

            tacticalMap.addSource('active-explorers', {
                'type': 'geojson',
                'data': { 'type': 'FeatureCollection', 'features': features }
            });

            tacticalMap.addLayer({
                'id': 'explorer-points',
                'type': 'circle',
                'source': 'active-explorers',
                'paint': {
                    'circle-radius': 5,
                    'circle-color': '#10b981',
                    'circle-stroke-width': 2,
                    'circle-stroke-color': '#fff'
                }
            });
        }); }

        // --- DASHBOARD CHARTS & LOGIC ---
        Chart.defaults.color = '#94a3b8';
        Chart.defaults.font.size = 10;
        Chart.defaults.font.family = "'Inter', sans-serif";
        
        @if(Auth::user()->role == 'admin')
        // --- GROWTH CHART (ONLY FOR ADMIN) ---
        const growthCtx = document.getElementById('growthChart').getContext('2d');
        const userGrowthData = {!! json_encode($userGrowth) !!};
        
        const gradient = growthCtx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');

        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: userGrowthData.map(d => d.date),
                datasets: [{
                    label: 'New Explorers',
                    data: userGrowthData.map(d => d.total),
                    borderColor: '#10b981',
                    borderWidth: 3,
                    fill: true,
                    backgroundColor: gradient,
                    tension: 0.4,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointHoverRadius: 6,
                    pointRadius: 4,
                    shadowBlur: 10,
                    shadowColor: 'rgba(16, 185, 129, 0.5)'
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { 
                    legend: { display: false }
                },
                scales: { 
                    x: { grid: { display: false } }, 
                    y: { grid: { color: 'rgba(255,255,255,0.03)' }, beginAtZero: true } 
                } 
            }
        });
        @endif

        // --- POPULARITY CHART ---
        const popCtx = document.getElementById('popularityChart').getContext('2d');
        const popularPeaksData = {!! json_encode($popularPeaks) !!};
        new Chart(popCtx, {
            type: 'doughnut',
            data: {
                labels: popularPeaksData.map(p => p.gunung ? p.gunung.nama_gunung : 'Unknown'),
                datasets: [{
                    data: popularPeaksData.map(p => p.fav_count),
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#6366f1'],
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                cutout: '80%', 
                plugins: { legend: { display: false } }
            }
        });

        function updateClock() {
            const now = new Date();
            const el = document.getElementById('realtime-clock');
            if(el) el.textContent = now.toLocaleTimeString('id-Id', { hour12: false });
        }
        setInterval(updateClock, 1000);
        updateClock();

        @if(app()->environment('local', 'testing'))
            // 🎮 DEMO EMERGENCY TRIGGER BUTTONS
            document.querySelectorAll('.demo-trigger').forEach(btn => {
                btn.addEventListener('click', function() {
                    const type = this.dataset.type;
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Triggering...';
                    this.disabled = true;

                    fetch('{{ route("api.demo.emergency") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ type: type })
                    })
                    .then(res => res.json())
                    .then(data => {
                        alert('✅ ' + data.message + '\n\nRefresh the page to see AI alerts!');
                        this.innerHTML = originalText;
                        this.disabled = false;
                    })
                    .catch(err => {
                        alert('❌ Error: ' + err.message);
                        this.innerHTML = originalText;
                        this.disabled = false;
                    });
                });
            });
        @endif
    });
</script>
@endsection
