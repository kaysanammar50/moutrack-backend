@extends('layouts.adventure')

@section('content')
<div class="container-fluid p-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold mb-0">{{ __('dashboard.analytics.title') }}</h2>
            <p class="text-muted">{{ __('dashboard.analytics.subtitle') }}</p>
            <div class="small text-white-50">
                {{ __('dashboard.analytics.scope') }}: <span class="text-white fw-semibold">{{ $selectedGunungId ? optional($availableGunungs->firstWhere('id', $selectedGunungId))->nama_gunung : 'Semua gunung' }}</span>
                @if($assignedGunungId)
                    <span class="badge bg-info bg-opacity-25 text-info ms-2">{{ __('dashboard.analytics.auto_scoped') }}</span>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('dashboard.analytics') }}" method="GET" class="d-flex gap-2">
                <select name="gunung_id" class="form-select bg-dark text-white border-secondary" {{ $assignedGunungId ? 'disabled' : '' }}>
                    <option value="">Semua gunung</option>
                    @foreach($availableGunungs as $gunung)
                        <option value="{{ $gunung->id }}" {{ (string) $selectedGunungId === (string) $gunung->id ? 'selected' : '' }}>{{ $gunung->nama_gunung }}</option>
                    @endforeach
                </select>
                @if($assignedGunungId)
                    <input type="hidden" name="gunung_id" value="{{ $assignedGunungId }}">
                @endif
                <button class="btn btn-dark border-secondary" type="submit"><i class="fas fa-filter me-2"></i>{{ __('dashboard.analytics.filter') }}</button>
            </form>
            <a href="{{ route('dashboard.analytics.export', ['gunung_id' => $selectedGunungId]) }}" class="btn btn-primary"><i class="fas fa-download me-2"></i>{{ __('dashboard.analytics.export_report') }}</a>
        </div>
    </div>

    <!-- 🏆 PREMIUM METRICS HUB -->
    <div class="row g-4 mb-5">
        <!-- Main Priority: Active Operations -->
        <div class="col-lg-4">
            <div class="card h-100 border-0 shadow-lg overflow-hidden tactical-card" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border: 2px solid rgba(16,185,129,0.3) !important; border-radius: 24px;">
                <div class="card-body p-4 position-relative">
                    <div class="position-absolute top-0 end-0 m-3 opacity-10">
                        <i class="fas fa-hiking fa-6x text-emerald"></i>
                    </div>
                    <h6 class="text-emerald text-uppercase fw-black ls-2 mb-4" style="font-size: 0.8rem; letter-spacing: 2px;">
                        <i class="fas fa-satellite-dish me-2 animate-pulse"></i>{{ __('dashboard.analytics.live_operations') }}
                    </h6>
                    <div class="d-flex align-items-end mb-2">
                        <h1 class="display-3 text-white fw-black mb-0" style="text-shadow: 0 0 20px rgba(16,185,129,0.4);">{{ number_format($activeHikersCount) }}</h1>
                        <span class="text-emerald ms-2 mb-3 small fw-bold"><i class="fas fa-user-check me-1"></i>{{ __('dashboard.analytics.active') }}</span>
                    </div>
                    <p class="text-white-50 mb-0 fw-medium">{{ __('dashboard.analytics.hikers_manifest_desc') }}</p>
                    
                    <div class="mt-4 pt-4 border-top border-white border-opacity-10 d-flex gap-3">
                         <div class="p-3 rounded-4 flex-grow-1 border border-white border-opacity-10 shadow-inner" style="background: rgba(255,255,255,0.05);">
                            <small class="d-block text-white-50 mb-1 fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">{{ __('dashboard.analytics.incident_rate') }}</small>
                            <span class="text-danger fw-black" style="font-size: 1.4rem; text-shadow: 0 0 10px rgba(239,68,68,0.3);">{{ number_format((float)$incidentRate, 1) }}%</span>
                         </div>
                         <div class="p-3 rounded-4 flex-grow-1 border border-white border-opacity-10 shadow-inner" style="background: rgba(255,255,255,0.05);">
                            <small class="d-block text-white-50 mb-1 fw-bold" style="font-size: 0.65rem; letter-spacing: 1px;">{{ __('dashboard.analytics.sar_response') }}</small>
                            <span class="text-warning fw-black" style="font-size: 1.4rem; text-shadow: 0 0 10px rgba(245,158,11,0.3);">{{ number_format((float)$avgResponseTime, 1) }}m</span>
                         </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary metrics in a neat grid -->
        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden tactical-card" style="background: rgba(15,23,42,0.8); backdrop-filter: blur(12px); border: 2px solid rgba(16,185,129,0.2) !important; border-radius: 24px;">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="rounded-4 bg-emerald bg-opacity-10 p-4 me-3 border border-emerald border-opacity-20 shadow-glow-emerald">
                                <i class="fas fa-shield-check text-emerald fa-3x"></i>
                            </div>
                            <div>
                                <h6 class="text-white-50 small fw-black mb-1 text-uppercase ls-2">{{ __('dashboard.analytics.safe_returns') }}</h6>
                                <h2 class="text-white fw-black mb-0" style="font-size: 2.2rem;">{{ number_format($safeReturns, 1) }}%</h2>
                                <span class="badge bg-emerald bg-opacity-10 text-emerald border border-emerald border-opacity-20 mt-1">
                                    <i class="fas fa-check-double me-1"></i>{{ __('dashboard.analytics.verified_protocol') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden tactical-card" style="background: rgba(15,23,42,0.8); backdrop-filter: blur(12px); border: 2px solid rgba(129,140,248,0.2) !important; border-radius: 24px;">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="rounded-4 bg-indigo bg-opacity-10 p-4 me-3 border border-indigo border-opacity-20 shadow-glow-indigo">
                                <i class="fas fa-mountain-peaks text-indigo fa-3x" style="color: #818cf8;"></i>
                            </div>
                            <div>
                                <h6 class="text-white-50 small fw-black mb-1 text-uppercase ls-2">{{ __('dashboard.analytics.summit_success') }}</h6>
                                <h2 class="text-white fw-black mb-0" style="font-size: 2.2rem;">{{ $summitRate }}%</h2>
                                <div class="d-flex align-items-center mt-1">
                                    <span class="text-indigo-light small fw-bold">{{ $summitCount }} {{ __('dashboard.analytics.hikers_reached_peak') }}</span>
                                    <button class="btn btn-link btn-sm text-indigo p-0 ms-2 text-decoration-none fw-black" data-bs-toggle="modal" data-bs-target="#summitModal">
                                        DETIL <i class="fas fa-arrow-right ms-1" style="font-size: 0.7rem;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Weather & System Status -->
                <div class="col-12">
                    <div class="card border-0 bg-dark bg-opacity-50" style="border: 1px solid rgba(255,255,255,0.05) !important; border-radius: 20px;">
                        <div class="card-body px-4 py-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <span class="badge bg-{{ $weatherSeverity > 40 ? 'warning' : 'success' }} p-2 rounded-circle"><i class="fas fa-wind"></i></span>
                                <div>
                                    <small class="text-white-50 d-block" style="font-size: 0.7rem;">{{ __('dashboard.analytics.system_integrity') }}</small>
                                    <span class="text-white small fw-bold">{{ __('dashboard.analytics.all_signals_synced') }}</span>
                                </div>
                            </div>
                            <div class="vr bg-white bg-opacity-10 mx-3"></div>
                            <div class="flex-grow-1 mx-3">
                                <div class="progress" style="height: 6px; background: rgba(255,255,255,0.05);">
                                    <div class="progress-bar bg-info shadow-glow" style="width: 94%;"></div>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1">{{ __('dashboard.analytics.stable') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Main: Incident Types -->
        <div class="col-lg-8">
            <div class="card border-0 h-100" style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.08) !important; box-shadow: 0 8px 32px rgba(0,0,0,0.4);">
                <div class="card-header border-0 bg-transparent d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.06) !important;">
                    <div>
                        <h5 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.incident_breakdown') }}</h5>
                        <small class="text-white-50">{{ __('dashboard.analytics.last_30_days') }} · {{ __('dashboard.analytics.auto_refreshed') }}</small>
                    </div>
                    <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25" style="font-size:0.65rem;">{{ __('dashboard.analytics.live') }}</span>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-3 mb-3 small opacity-75">
                        <span class="text-white"><i class="fas fa-circle text-info me-1" style="font-size: 8px;"></i> Kondisi Saat Ini (Patokan)</span>
                        <span class="text-white"><i class="fas fa-circle text-danger me-1" style="font-size: 8px;"></i> Zona Bahaya</span>
                    </div>
                    <div style="height: 300px;">
                        <canvas id="incidentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Risk Factors -->
        <div class="col-lg-4">
            <div class="card border-0 h-100" style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.08) !important; box-shadow: 0 8px 32px rgba(0,0,0,0.4);">
                <div class="card-header border-0 bg-transparent" style="border-bottom: 1px solid rgba(255,255,255,0.06) !important;">
                    <h5 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.smart_monitoring') }}</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-white-50 mb-1 small">
                            <span>{{ __('dashboard.analytics.weather_severity') }}</span>
                            <span class="fw-bold text-{{ $weatherSeverity > 70 ? 'danger' : ($weatherSeverity > 40 ? 'warning' : 'success') }}">{{ $weatherSeverity > 70 ? 'CRITICAL' : ($weatherSeverity > 40 ? 'CAUTION' : 'OPTIMAL') }}</span>
                        </div>
                        <div class="progress" style="height: 6px; background: rgba(255,255,255,0.05);">
                            <div class="progress-bar bg-{{ $weatherSeverity > 70 ? 'danger' : ($weatherSeverity > 40 ? 'warning' : 'success') }}"
                                 role="progressbar" style="width: {{ $weatherSeverity }}%; box-shadow: 0 0 6px currentColor;"></div>
                        </div>
                    </div>
                    @php
                        $totalRisks   = !empty($hikerRisks) ? collect($hikerRisks)->flatten(1)->count() : 0;
                        $fatigueRisks = !empty($hikerRisks) ? collect($hikerRisks)->flatten(1)->where('type', 'fatigue')->count() : 0;
                        $batteryRisks = !empty($hikerRisks) ? collect($hikerRisks)->flatten(1)->where('type', 'low_battery')->count() : 0;
                    @endphp

                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-white-50 mb-1 small">
                            <span>{{ __('dashboard.analytics.active_risks') }}</span>
                            <span>{{ $totalRisks }} Alerts</span>
                        </div>
                        <div class="progress" style="height: 6px; background: rgba(255,255,255,0.05);">
                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ min(100, $totalRisks * 20) }}%;"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-white-50 mb-1 small">
                            <span>{{ __('dashboard.analytics.fatigue_alerts') }}</span>
                            <span>{{ $fatigueRisks > 0 ? 'High' : 'Low' }}</span>
                        </div>
                        <div class="progress" style="height: 6px; background: rgba(255,255,255,0.05);">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $fatigueRisks > 0 ? '80' : '10' }}%;"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-white-50 mb-1 small">
                            <span>{{ __('dashboard.analytics.battery_critical') }}</span>
                            <span>{{ $batteryRisks }} Users</span>
                        </div>
                        <div class="progress" style="height: 6px; background: rgba(255,255,255,0.05);">
                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ min(100, $batteryRisks * 25) }}%;"></div>
                        </div>
                    </div>

                    @if(!empty($hikerRisks) && count($hikerRisks) > 0)
                        @foreach($hikerRisks as $userId => $risks)
                            @foreach($risks as $risk)
                            <div class="alert alert-{{ $risk['level'] == 'critical' ? 'danger' : 'warning' }} border-0 bg-opacity-10 mb-2 d-flex align-items-start gap-2" style="border-radius:8px;">
                                <i class="fas fa-exclamation-{{ $risk['level'] == 'critical' ? 'circle' : 'triangle' }} mt-1"></i>
                                <small><strong>{{ strtoupper($risk['type']) }}:</strong> {{ $risk['message'] }}</small>
                            </div>
                            @endforeach
                        @endforeach
                    @else
                        <div class="alert alert-success border-0 bg-opacity-10 mb-0 mt-4 d-flex align-items-start gap-2" style="border-radius:8px;">
                            <i class="fas fa-check-circle mt-1"></i>
                            <small>{{ __('dashboard.analytics.ai_prediction_safe') }}</small>
                        </div>
                    @endif

                    <!-- Mountain Safety Matrix -->
                    <div class="mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.08);">
                        <h6 class="text-white-50 text-uppercase fw-bold mb-3 small"><i class="fas fa-mountain me-2"></i>{{ __('dashboard.analytics.mountain_matrix') }}</h6>
                        <table class="table table-dark table-sm border-0 small" style="--bs-table-bg: transparent;">
                            <thead>
                                <tr class="text-white-50">
                                    <th class="border-0">{{ __('dashboard.analytics.mountain') ?? 'Gunung' }}</th>
                                    <th class="border-0">{{ __('dashboard.analytics.status') ?? 'Status' }}</th>
                                    <th class="border-0">{{ __('dashboard.analytics.temp') ?? 'Suhu' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mountainWeather as $id => $data)
                                <tr>
                                    <td class="border-0 py-2">{{ $data['name'] }}</td>
                                    <td class="border-0 py-2">
                                        <span class="badge bg-{{ $data['is_warning'] ? 'danger' : 'success' }} bg-opacity-15 text-{{ $data['is_warning'] ? 'danger' : 'success' }}">
                                            {{ $data['status'] }}
                                        </span>
                                    </td>
                                    <td class="border-0 py-2">{{ round($data['temp']) }}°C</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada gunung aktif</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Actionable Intelligence (NEW) -->
                    <div class="mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.08);">
                        <h6 class="text-warning text-uppercase fw-bold mb-3 small">
                            <i class="fas fa-bolt text-warning animate-pulse me-2"></i>{{ __('dashboard.analytics.smart_recommendation') }}
                        </h6>
                        
                        @if($weatherSeverity > 70)
                            <div class="card bg-danger bg-opacity-10 border border-danger border-opacity-50 mb-3 shadow-lg" style="transition: all 0.3s;">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-cloud-showers-heavy text-danger me-2 fs-5"></i>
                                        <h6 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.weather_threat') }}</h6>
                                    </div>
                                    <p class="text-white-50 small mb-3">{{ __('dashboard.analytics.weather_threat_desc') }}</p>
                                    <div class="d-flex gap-2">
                                        <a href="{{ url('/broadcast') }}" class="btn btn-sm btn-danger w-100 fw-bold border border-danger shadow-sm"><i class="fas fa-bullhorn me-1"></i>{{ __('dashboard.analytics.emergency_broadcast') }}</a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @php
                            $hasActiveRisks = !empty($hikerRisks) && collect($hikerRisks)->flatten(1)->count() > 0;
                        @endphp

                        @if($hasActiveRisks)
                            <div class="card bg-warning bg-opacity-10 border border-warning border-opacity-50 mb-2 shadow-lg">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-heartbeat text-warning me-2 fs-5"></i>
                                        <h6 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.incident_potential') }}</h6>
                                    </div>
                                    <p class="text-white-50 small mb-3">{{ __('dashboard.analytics.incident_potential_desc') }}</p>
                                    <div class="d-flex gap-2">
                                        <a href="{{ url('/sos-center') }}" class="btn btn-sm btn-warning text-dark w-100 fw-bold shadow-sm"><i class="fas fa-motorcycle me-1"></i>{{ __('dashboard.analytics.alert_patrol') }}</a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($weatherSeverity <= 70 && !$hasActiveRisks)
                            <div class="alert bg-success bg-opacity-10 border border-success border-opacity-50 d-flex align-items-center text-success small py-3 mb-0 shadow-sm rounded-3">
                                <i class="fas fa-shield-check fs-4 me-3"></i>
                                <div>
                                    <strong class="d-block mb-1">{{ __('dashboard.analytics.safe_situation') }}</strong>
                                    <span class="opacity-75">{{ __('dashboard.analytics.safe_situation_desc') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Analytics Row -->
    <div class="row g-4 mb-4">
        <!-- Resource Availability -->
        <div class="col-lg-5">
            <div class="card border-0 h-100" style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.08) !important; box-shadow: 0 8px 32px rgba(0,0,0,0.4);">
                <div class="card-header border-0 bg-transparent" style="border-bottom: 1px solid rgba(255,255,255,0.06) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.resource_chart') }}</h5>
                        <span data-bs-toggle="tooltip" title="Menampilkan status kesiapan tim SAR di lapangan. Hijau=Standby, Biru=Patroli, Merah=Aksi Penyelamatan.">
                            <i class="fas fa-info-circle text-white-50" style="cursor:help;"></i>
                        </span>
                    </div>
                    <small class="text-white-50 d-block mt-2">Fokus pada personel dan kesiapan operasi SAR, bukan inventaris umum gunung.</small>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="height: 250px; width: 100%;">
                        <canvas id="resourceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Predictive Matrix -->
        <div class="col-lg-7">
            <div class="card border-0 h-100" style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.08) !important; box-shadow: 0 8px 32px rgba(0,0,0,0.4);">
                <div class="card-header border-0 bg-transparent d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.06) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.predictive_matrix') }}</h5>
                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25" style="font-size:0.65rem;">ESTIMATED</span>
                        <span data-bs-toggle="tooltip" title="Korelasi antara tingkat keparahan cuaca dan probabilitas insiden. Semakin besar gelembung, semakin luas area terdampak. Gunakan ini untuk mitigasi dini.">
                            <i class="fas fa-info-circle text-white-50" style="cursor:help;"></i>
                        </span>
                    </div>
                    <small class="text-white-50"><i class="fas fa-chart-bubble me-1"></i>{{ __('dashboard.analytics.weather_vs_risk') }}</small>
                </div>
                <div class="card-body">
                    <div style="height: 250px; width: 100%;">
                        <canvas id="predictiveChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Heatmap -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0" style="background: rgba(15,23,42,0.8); border: 1px solid rgba(255,255,255,0.08) !important; box-shadow: 0 8px 32px rgba(0,0,0,0.4);">
                <div class="card-header border-0 bg-transparent" style="border-bottom: 1px solid rgba(255,255,255,0.06) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <h5 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.heatmap') }}</h5>
                        <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25" style="font-size:0.65rem;">LIVE DATA</span>
                    </div>
                </div>
                <div class="card-body p-0 position-relative">
                    <div id="heatmap-map" style="height: 420px; width: 100%;" class="rounded-bottom"></div>
                    <div class="position-absolute bottom-0 start-0 m-3 p-2 rounded" style="background: rgba(15,23,42,0.85); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.08);">
                        <small class="text-white d-block mb-1">Signal Strength</small>
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-white-50 small">Low</span>
                            <div style="width: 100px; height: 8px; background: linear-gradient(to right, #3b82f6, #10b981, #f59e0b, #ef4444); border-radius: 4px;"></div>
                            <span class="text-white-50 small">High</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0,0,0,0.6) !important; }
    
    .tactical-card {
        border-width: 2px !important;
    }
    
    .text-emerald { color: #10b981; }
    .bg-emerald { background-color: #10b981; }
    .border-emerald { border-color: #10b981; }
    
    .ls-2 { letter-spacing: 0.15em; }
    .fw-black { font-weight: 900; }
    
    .shadow-glow-emerald {
        box-shadow: 0 0 20px rgba(16,185,129,0.15);
    }
    
    .shadow-glow-indigo {
        box-shadow: 0 0 20px rgba(129,140,248,0.15);
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: .5; }
    }

    .shadow-glow {
        box-shadow: 0 0 10px currentColor;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Enable Bootstrap tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el, { trigger: 'hover', placement: 'top' });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const analyticsScope = @json($selectedGunungId);
        const scopeQuery = analyticsScope ? `?gunung_id=${analyticsScope}` : '';

        // === CHART DEFAULTS (Midnight Premium theme) ===
        Chart.defaults.color = 'rgba(255,255,255,0.6)';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';

        // === 1. INCIDENT BREAKDOWN CHART ===
        fetch(`{{ route("api.analytics.incidents") }}${scopeQuery}`, { credentials: 'same-origin' })
            .then(r => r.json())
            .then(data => {
                const ctx = document.getElementById('incidentChart').getContext('2d');

                // Premium gradient bars
                const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(16,185,129,0.9)');
                gradient.addColorStop(1, 'rgba(16,185,129,0.2)');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Incidents Reported',
                            data: data.data,
                            backgroundColor: gradient,
                            borderColor: '#10b981',
                            borderWidth: 1,
                            borderRadius: 8,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(255,255,255,0.05)' },
                                ticks: { color: 'rgba(255,255,255,0.5)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: { color: 'rgba(255,255,255,0.5)' }
                            }
                        }
                    }
                });
            });

        // === 2. SAR RESOURCE DOUGHNUT ===
        const resCtx = document.getElementById('resourceChart').getContext('2d');
        const resData = @json($resourceAvailability);
        new Chart(resCtx, {
            type: 'doughnut',
            data: {
                labels: resData.labels,
                datasets: [{
                    data: resData.data,
                    backgroundColor: ['rgba(16,185,129,0.85)', 'rgba(59,130,246,0.85)', 'rgba(239,68,68,0.85)'],
                    borderColor:     ['#10b981', '#3b82f6', '#ef4444'],
                    borderWidth: 2,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: 'rgba(255,255,255,0.7)', padding: 14, font: { size: 12 } }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15,23,42,0.95)',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        callbacks: {
                            label: ctx => ` ${ctx.label}: ${ctx.parsed} orang`
                        }
                    }
                }
            }
        });

        // === 3. PREDICTIVE SAFETY MATRIX (Bubble) ===
        const predCtx = document.getElementById('predictiveChart').getContext('2d');
        const predRaw = @json($predictiveMatrix);
        const bubbleColors = [
            { bg: 'rgba(16,185,129,0.7)', border: '#10b981' },
            { bg: 'rgba(245,158,11,0.7)', border: '#f59e0b' },
            { bg: 'rgba(239,68,68,0.7)',  border: '#ef4444' },
            { bg: 'rgba(220,38,38,0.9)',  border: '#dc2626' },
        ];

        new Chart(predCtx, {
            type: 'bubble',
            data: {
                datasets: predRaw.map((d, i) => ({
                    label: d.label,
                    data: [{ x: d.x, y: d.y, r: d.r }],
                    backgroundColor: (bubbleColors[i] || bubbleColors[3]).bg,
                    borderColor:     (bubbleColors[i] || bubbleColors[3]).border,
                    borderWidth: 2,
                }))
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { color: 'rgba(255,255,255,0.6)', boxWidth: 12, padding: 10, font: { size: 11 } }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15,23,42,0.95)',
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        callbacks: {
                            label: ctx => `${ctx.dataset.label}: Cuaca ${ctx.raw.x}%, Risiko SOS ${ctx.raw.y}%`
                        }
                    }
                },
                scales: {
                    x: {
                        title: { display: true, text: 'Weather Severity Index', color: 'rgba(255,255,255,0.4)' },
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.5)' },
                        min: 0, max: 100
                    },
                    y: {
                        title: { display: true, text: 'Incident Probability (%)', color: 'rgba(255,255,255,0.4)' },
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: 'rgba(255,255,255,0.5)' },
                        min: 0, max: 100
                    }
                }
            }
        });

        // === 4. MAPLIBRE HEATMAP ===
        let map = null;
        try {
            map = new maplibregl.Map({
                container: 'heatmap-map',
                style: {
                    "version": 8,
                    "sources": {
                        "carto-dark": {
                            "type": "raster",
                            "tiles": [
                                "https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}"
                            ],
                            "tileSize": 256,
                            "attribution": "&copy; Esri",
                            "maxzoom": 16
                        }
                    },
                    "layers": [{ "id": "carto-base", "type": "raster", "source": "carto-dark" }]
                },
                center: @json($mapCenter),
                zoom: 12,
                pitch: 45,
                failIfMajorPerformanceCaveat: false
            });
        } catch (mapErr) {
            console.error('[Analytics] Map init failed:', mapErr);
            var mapEl = document.getElementById('heatmap-map');
            if (mapEl) {
                mapEl.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;background:#0f172a;color:#94a3b8;font-size:13px;border-radius:0 0 8px 8px;">Peta tidak tersedia (WebGL tidak didukung browser ini)</div>';
            }
        }

        if (map) { map.on('load', () => {
            map.addSource('terrain', {
                type: 'raster-dem',
                tiles: ['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
                encoding: 'terrarium', tileSize: 256
            });
            map.setTerrain({ source: 'terrain', exaggeration: 1.5 });

            fetch(`{{ route("api.analytics.heatmap") }}${scopeQuery}`, { credentials: 'same-origin' })
                .then(r => r.json())
                .then(data => {
                    const features = data.map(pt => ({
                        type: 'Feature',
                        geometry: { type: 'Point', coordinates: [pt[1], pt[0]] },
                        properties: { intensity: pt[2] }
                    }));
                    map.addSource('heatmap-src', {
                        type: 'geojson',
                        data: { type: 'FeatureCollection', features }
                    });
                    map.addLayer({
                        id: 'heat', type: 'heatmap', source: 'heatmap-src', maxzoom: 15,
                        paint: {
                            'heatmap-weight': ['get', 'intensity'],
                            'heatmap-intensity': ['interpolate', ['linear'], ['zoom'], 0, 1, 15, 3],
                            'heatmap-color': [
                                'interpolate', ['linear'], ['heatmap-density'],
                                0,   'rgba(0,0,0,0)',
                                0.2, '#3b82f6',
                                0.5, '#10b981',
                                0.8, '#f59e0b',
                                1,   '#ef4444'
                            ],
                            'heatmap-radius': ['interpolate', ['linear'], ['zoom'], 0, 5, 15, 30],
                            'heatmap-opacity': 0.85
                        }
                    });
                });
        }); } // end if (map)
    });
</script>

<!-- Summit Modal -->
<div class="modal fade" id="summitModal" tabindex="-1" aria-labelledby="summitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background: rgba(15,23,42,0.95); backdrop-filter: blur(16px); border: 1px solid rgba(129,140,248,0.3); border-radius: 16px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-white fw-bold d-flex align-items-center" id="summitModalLabel">
                    <div class="rounded-circle bg-indigo bg-opacity-10 p-2 me-2 border border-indigo border-opacity-20" style="--bs-bg-opacity: 0.1;">
                        <i class="fas fa-mountain text-indigo"></i>
                    </div>
                    Summit Achievers
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-white-50 small mb-4">Daftar pendaki yang berhasil mencapai puncak dan terekam oleh sistem sinyal dalam 30 hari terakhir.</p>
                
                @if(isset($summitHikers) && $summitHikers->count() > 0)
                    <div class="list-group list-group-flush gap-2">
                        @foreach($summitHikers as $hiker)
                            <div class="list-group-item bg-white bg-opacity-5 border border-white border-opacity-10 rounded-3 text-white d-flex justify-content-between align-items-center p-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="fas fa-user text-white-50"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $hiker->user->name ?? 'Unknown Hiker' }}</h6>
                                        <small class="text-emerald"><i class="fas fa-check-circle me-1"></i>Verified Summit</small>
                                    </div>
                                </div>
                                <div class="text-end text-white-50 small">
                                    <i class="fas fa-clock me-1"></i><br>
                                    {{ \Carbon\Carbon::parse($hiker->reached_at)->diffForHumans() }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-flag text-white-50 fa-3x mb-3 opacity-50"></i>
                        <h6 class="text-white-50">Belum ada data pendaki yang mencapai puncak bulan ini.</h6>
                    </div>
                @endif
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary bg-opacity-10 border-0 text-white w-100" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection
