@extends('layouts.adventure')

@section('content')
<div class="container-fluid p-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold mb-0">{{ __('dashboard.analytics.title') }}</h2>
            <p class="text-muted">{{ __('dashboard.analytics.subtitle') }}</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-dark border-secondary"><i class="fas fa-filter me-2"></i>{{ __('dashboard.analytics.filter') }}</button>
            <button class="btn btn-primary"><i class="fas fa-download me-2"></i>{{ __('dashboard.analytics.export_report') }}</button>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card h-100 border-0" style="background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(15,23,42,0.9)); border: 1px solid rgba(239,68,68,0.3) !important; box-shadow: 0 4px 20px rgba(239,68,68,0.15);">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">{{ __('dashboard.analytics.incident_rate') }}</small>
                        <i class="fas fa-chart-line text-danger p-2 bg-danger bg-opacity-10 rounded"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-1">{{ $incidentRate }}%</h3>
                    <div class="text-{{ $incidentRate > 5 ? 'danger' : 'success' }} small"><i class="fas fa-chart-bar me-1"></i> Based on active SOS</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0" style="background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(15,23,42,0.9)); border: 1px solid rgba(245,158,11,0.3) !important; box-shadow: 0 4px 20px rgba(245,158,11,0.15);">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">{{ __('dashboard.analytics.avg_response_time') }}</small>
                        <i class="fas fa-stopwatch text-warning p-2 bg-warning bg-opacity-10 rounded"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-1">{{ $avgResponseTime }}m</h3>
                    <div class="text-info small"><i class="fas fa-clock me-1"></i> SAR response avg</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0" style="background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(15,23,42,0.9)); border: 1px solid rgba(16,185,129,0.3) !important; box-shadow: 0 4px 20px rgba(16,185,129,0.15);">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">{{ __('dashboard.analytics.safe_returns') }}</small>
                        <i class="fas fa-check-circle text-success p-2 bg-success bg-opacity-10 rounded"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-1">{{ number_format($safeReturns, 1) }}%</h3>
                    <div class="text-success small"><i class="fas fa-shield-alt me-1"></i> Operational goal: 100%</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card h-100 border-0" style="background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(15,23,42,0.9)); border: 1px solid rgba(59,130,246,0.3) !important; box-shadow: 0 4px 20px rgba(59,130,246,0.15);">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">{{ __('dashboard.analytics.active_hikers') }}</small>
                        <i class="fas fa-users text-info p-2 bg-info bg-opacity-10 rounded"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-1">{{ number_format($activeHikersCount) }}</h3>
                    <div class="text-info small"><i class="fas fa-satellite me-1"></i> Real-time tracking active</div>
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
                        <small class="text-white-50">Last 30 Days · Auto-refreshed</small>
                    </div>
                    <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25" style="font-size:0.65rem;">LIVE</span>
                </div>
                <div class="card-body">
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
                            <small>AI Prediction: All hikers in safe parameters. System: Optimal.</small>
                        </div>
                    @endif

                    <!-- Mountain Safety Matrix -->
                    <div class="mt-4 pt-3" style="border-top: 1px solid rgba(255,255,255,0.08);">
                        <h6 class="text-white-50 text-uppercase fw-bold mb-3 small"><i class="fas fa-mountain me-2"></i>{{ __('dashboard.analytics.mountain_matrix') }}</h6>
                        <table class="table table-dark table-sm border-0 small" style="--bs-table-bg: transparent;">
                            <thead>
                                <tr class="text-white-50">
                                    <th class="border-0">Mountain</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Temp</th>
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
                                <tr><td colspan="3" class="text-center text-muted py-3">No active mountains</td></tr>
                                @endforelse
                            </tbody>
                        </table>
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
                    <h5 class="text-white mb-0 fw-bold">{{ __('dashboard.analytics.heatmap') }}</h5>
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
<link href="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.css" rel="stylesheet" />
<style>
    .card { transition: transform 0.2s; }
    .card:hover { transform: translateY(-2px); }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.js"></script>
<script>
    // Enable Bootstrap tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el, { trigger: 'hover', placement: 'top' });
    });

    document.addEventListener('DOMContentLoaded', function() {

        // === CHART DEFAULTS (Midnight Premium theme) ===
        Chart.defaults.color = 'rgba(255,255,255,0.6)';
        Chart.defaults.borderColor = 'rgba(255,255,255,0.06)';

        // === 1. INCIDENT BREAKDOWN CHART ===
        fetch('{{ route("api.analytics.incidents") }}', { credentials: 'same-origin' })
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
        const map = new maplibregl.Map({
            container: 'heatmap-map',
            style: 'https://basemaps.cartocdn.com/gl/dark-matter-gl-style/style.json',
            center: [101.2831, -1.7758],
            zoom: 12, pitch: 45
        });

        map.on('load', () => {
            map.addSource('terrain', {
                type: 'raster-dem',
                tiles: ['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
                encoding: 'terrarium', tileSize: 256
            });
            map.setTerrain({ source: 'terrain', exaggeration: 1.5 });

            fetch('{{ route("api.analytics.heatmap") }}', { credentials: 'same-origin' })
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
        });
    });
</script>
@endsection
