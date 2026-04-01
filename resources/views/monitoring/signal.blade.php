@extends('layouts.adventure')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 page-title text-white">
                <i class="fas fa-shield-alt text-warning me-2"></i>Safety Command Center
            </h1>
            <p class="text-white-50 mb-0">Real-time monitoring & 3D Intervention System</p>
        </div>
        
        <div class="d-flex gap-2">
            <div class="d-flex gap-2 align-items-center">
                <button type="button" class="btn btn-outline-light" id="enableAlarmSoundBtn" title="Enable alarm sound">
                    <i class="fas fa-volume-up me-1"></i>Enable Alarm
                </button>
                <button type="button" class="btn btn-outline-warning" id="muteAlarmBtn" title="Mute alarm" disabled>
                    <i class="fas fa-volume-mute me-1"></i>Mute
                </button>
                <audio id="sosAlarmAudio" preload="auto" loop>
                    <source src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" type="audio/ogg">
                    <source src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" type="audio/ogg">
                </audio>
            </div>
            <!-- Filter Form -->
            <form action="{{ url('/monitoring/signal') }}" method="GET" class="d-flex gap-2">
                <select name="gunung_id" class="form-select bg-dark text-white border-secondary" style="width: 200px;" onchange="this.form.submit()">
                    <option value="">-- Pilih Gunung --</option>
                    @foreach($gunungs as $g)
                        <option value="{{ $g->id }}" {{ $gunung_id == $g->id ? 'selected' : '' }}>{{ $g->nama_gunung }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Load Map</button>
            </form>

            <!-- Reset Button -->
            <form action="{{ route('monitoring.signal.reset') }}" method="POST" onsubmit="return confirm('Yakin reset data?');">
                @csrf
                <input type="hidden" name="gunung_id" value="{{ $gunung_id }}">
                <button type="submit" class="btn btn-outline-danger" title="Clear Old Data">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <!-- LEFT: 3D MAP -->
        <div class="col-lg-9">
            <div class="card glass-card border-0 shadow-lg" style="height: 75vh; overflow: hidden; position: relative;">
                <!-- Map Containers -->
                <div id="signalMap" style="width: 100%; height: 100%; min-height: 500px;"></div>
                
                <!-- Weather Widget Overlay (Dynamic) -->
                <div id="weatherWidget" style="position: absolute; top: 20px; right: 20px; z-index: 10;" class="glass-card p-2 px-3 text-white border-0 shadow d-none">
                    <div class="d-flex align-items-center gap-3">
                        <div id="weatherIcon" class="fs-2 text-warning">
                            <i class="fas fa-cloud-sun"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h4 class="mb-0 fw-bold" id="weatherTemp">--°C</h4>
                                <span class="badge bg-dark bg-opacity-50 small" id="weatherStatus">--</span>
                            </div>
                            <div class="small text-white-50 mt-1">
                                <i class="fas fa-wind me-1"></i> <span id="weatherWind">--</span> km/h
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FLEET FILTERS -->
                <div class="card glass-card border-secondary mb-3">
                    <div class="card-header border-secondary bg-transparent py-2">
                        <h6 class="text-white mb-0 small fw-bold"><i class="fas fa-users-viewfinder me-2"></i>Fleet Visibility</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="row g-0">
                            <div class="col-6">
                                <div class="form-check form-switch small">
                                    <input class="form-check-input" type="checkbox" id="filterHikers" checked onchange="refreshSignals()">
                                    <label class="form-check-label text-white-50" for="filterHikers" style="font-size: 10px;">Hikers</label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-check form-switch small">
                                    <input class="form-check-input" type="checkbox" id="filterResponders" checked onchange="refreshSignals()">
                                    <label class="form-check-label text-white-50" for="filterResponders" style="font-size: 10px;">Responders</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overlay Controls -->
                <div style="position: absolute; top: 20px; left: 20px; z-index: 10;">
                    <div class="btn-group-vertical shadow-lg">
                        <button class="btn btn-dark btn-sm bg-opacity-75" onclick="toggle3D()" title="Toggle 3D (MapLibre)"><i class="fas fa-cube"></i></button>
                        <button class="btn btn-dark btn-sm bg-opacity-75" onclick="resetCamera()" title="Reset View"><i class="fas fa-crosshairs"></i></button>
                    </div>
                </div>

                <!-- Simulation Control (Demo & Presentation) -->
                <div style="position: absolute; bottom: 20px; left: 20px; z-index: 10;" class="dropdown">
                    <button class="btn btn-dark btn-sm bg-opacity-75 shadow-lg border-secondary text-white-50 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Developer Tools">
                        <i class="fas fa-flask"></i> System Test
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark shadow-lg border-secondary mb-2" style="font-size: 0.85rem;">
                        <li>
                            <button class="dropdown-item text-warning fw-bold py-2" onclick="startEmergencySimulation()">
                                <i class="fas fa-microchip me-2"></i> Simulasi Geofence Frontend
                            </button>
                        </li>
                        <li>
                            <button class="dropdown-item text-danger fw-bold py-2" onclick="triggerPresentationSos()">
                                <i class="fas fa-broadcast-tower me-2"></i> Trigger Live SOS Demo
                            </button>
                        </li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li>
                            <button class="dropdown-item text-white-50 py-2" onclick="clearDemoData()">
                                <i class="fas fa-eraser me-2"></i> Clear Demo Data
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- RIGHT: SAFETY PANEL -->
        <!-- RIGHT: SAFETY PANEL -->
        <div class="col-lg-3">
            <div class="d-flex flex-column h-100">
                <!-- Nav tabs -->
                <ul class="nav nav-tabs border-secondary mb-3" id="rightPanelTabs" data-build="tabs-fix-20260304-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active bg-transparent text-white-50 border-0 fw-bold" id="tactical-tab" data-bs-toggle="tab" data-bs-target="#tactical" type="button" role="tab" aria-controls="tactical" aria-selected="true" style="font-size: 0.85rem;">
                            <i class="fas fa-shield-alt me-1"></i> Tactical
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link bg-transparent text-white-50 border-0 fw-bold" id="live-hikers-tab" data-bs-toggle="tab" data-bs-target="#live-hikers" type="button" role="tab" aria-controls="live-hikers" aria-selected="false" style="font-size: 0.85rem;">
                            <i class="fas fa-users me-1"></i> Live Hikers
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link bg-transparent text-white-50 border-0 fw-bold" id="resources-tab" data-bs-toggle="tab" data-bs-target="#resources" type="button" role="tab" aria-controls="resources" aria-selected="false" style="font-size: 0.85rem;">
                            <i class="fas fa-boxes me-1"></i> Assets
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link bg-transparent text-white-50 border-0 fw-bold" id="duty-logs-tab" data-bs-toggle="tab" data-bs-target="#duty-logs" type="button" role="tab" aria-controls="duty-logs" aria-selected="false" style="font-size: 0.85rem;">
                            <i class="fas fa-clipboard-list me-1"></i> Logs
                        </button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content overflow-hidden" style="min-height: 420px;">
                    <!-- TACTICAL TAB (Default) -->
                    <div class="tab-pane fade show active d-flex flex-column gap-3 h-100" id="tactical" role="tabpanel">
                        <!-- 1. LIVE SOS ALERTS -->
                        <div class="card glass-card border-danger">
                            <div class="card-header bg-danger bg-opacity-25 border-bottom border-danger text-danger fw-bold">
                                <i class="fas fa-broadcast-tower me-2 animate-pulse"></i> LIVE SOS ALERTS
                                <span class="badge bg-danger float-end">{{ count($recentSos) }}</span>
                            </div>
                            <div class="card-body p-2" style="max-height: 250px; overflow-y: auto;" id="recentSosList">
                                @forelse($recentSos as $sos)
                                    <div class="alert alert-dark border-danger mb-2 p-2">
                                        <div class="d-flex justify-content-between">
                                            <strong class="text-white">{{ $sos->user?->name ?? 'Unknown' }}</strong>
                                            <small class="text-danger fw-bold">SOS!</small>
                                        </div>
                                        <div class="small text-white-50 mt-1">
                                            <i class="fas fa-map-marker-alt me-1"></i> {{ $sos->gunung->nama_gunung ?? 'Unknown' }}<br>
                                            <i class="fas fa-quote-left me-1"></i> {{ $sos->message ?? 'No Message' }}
                                        </div>
                                        <button class="btn btn-sm btn-danger w-100 mt-2" onclick="flyToLoc({{ $sos->longitude }}, {{ $sos->latitude }}, true)">
                                            <i class="fas fa-search-location me-1"></i> Lacak Lokasi
                                        </button>
                                    </div>
                                @empty
                                    <div class="text-center py-3 text-white-50">
                                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i><br>
                                        Tidak ada SOS aktif
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- 2. ROUTE MONITOR (GEOFENCE) -->
                        <div class="card glass-card border-warning flex-grow-1 mb-2">
                            <div class="card-header bg-warning bg-opacity-10 border-bottom border-warning text-warning fw-bold">
                                <i class="fas fa-route me-2"></i> ROUTE MONITOR
                            </div>
                            <div class="card-body p-2 overflow-auto" style="max-height: calc(100vh - 450px);">
                                <!-- Alert Container (Filled by JS) -->
                                <div id="geofenceAlerts">
                                    <div class="text-center py-3 text-white-50 small">
                                        Memonitor titik pendaki...
                                    </div>
                                </div>

                                <hr class="border-secondary my-3">
                                
                                <h6 class="text-white small fw-bold mb-2">LEGENDA STATUS</h6>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-success me-2 rounded-circle" style="width:10px;height:10px;"> </span>
                                    <span class="text-white-50 small">Aman (Di Jalur)</span>
                                </div>
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-danger me-2 rounded-circle" style="width:10px;height:10px;"> </span>
                                    <span class="text-white-50 small">Bahaya (Keluar Jalur >50m)</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-warning me-2 rounded-circle" style="width:10px;height:10px;"> </span>
                                    <span class="text-white-50 small">Fatigue (Diam >10mnt)</span>
                                </div>

                                <!-- Risks Summary -->
                                <div class="mt-4">
                                    <h6 class="text-white-50 text-uppercase small fw-bold mb-3">Sistem Monitoring Cerdas</h6>
                                    <div id="riskList" class="d-flex flex-column gap-2">
                                        <div class="text-white-50 small text-center py-3">Analyzing hikers...</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Inspector placed completely within tactical to avoid overlap -->
                        <div id="hikerInspector" class="d-none mt-2 pt-3 border-top border-secondary">
                            <h6 class="text-white-50 text-uppercase small fw-bold mb-2">Target Inspector</h6>
                            <div class="glass-card p-3 mb-2 bg-opacity-25" style="background: rgba(255,255,255,0.05)">
                                <div class="d-flex align-items-center mb-3">
                                    <img id="inspAvatar" src="" class="rounded-circle me-3 border border-2 border-primary" style="width: 50px; height: 50px; object-fit: cover;">
                                    <div>
                                        <div id="inspName" class="fw-bold text-white">---</div>
                                        <div id="inspLevel" class="badge bg-primary rounded-pill mb-1" style="font-size: 10px;">---</div>
                                        <div id="inspStatus" class="small fw-bold"></div>
                                    </div>
                                </div>
                                <div class="row g-2 small text-white-50">
                                    <div class="col-6">
                                        <i class="fas fa-battery-half me-1"></i> <span id="inspBattery">--%</span>
                                    </div>
                                    <div class="col-6">
                                        <i class="fas fa-mountain me-1"></i> <span id="inspAltitude">--m</span>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <i class="fas fa-map-marker-alt me-1 text-emerald"></i> 
                                        <span id="inspCoords" class="font-monospace" style="font-size: 11px;">--</span>
                                    </div>
                                    <div class="col-12 mt-1">
                                        <i class="fas fa-phone-alt me-1 text-primary"></i> <span id="inspPhone">---</span>
                                    </div>
                                    <div class="col-12">
                                        <i class="fas fa-id-badge me-1"></i> Kontak Darurat:
                                        <div id="inspEmergency" class="text-white fw-bold mt-1">---</div>
                                    </div>
                                    <div id="inspManifestSection" class="col-12 mt-2 pt-2 border-top border-secondary border-opacity-25 d-none">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="text-white-50" style="font-size: 10px;"><i class="fas fa-ticket-alt me-1"></i> Booking Code:</span>
                                            <span id="inspBookingCode" class="badge bg-secondary" style="font-size: 9px;">---</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-1">
                                            <span class="text-white-50" style="font-size: 10px;"><i class="fas fa-calendar-check me-1"></i> Jadwal Kembali:</span>
                                            <span id="inspExpectedReturn" class="text-white fw-bold" style="font-size: 10px;">---</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-white-50 uppercase fw-bold" style="font-size: 10px;">Vertical Profile</small>
                                        <small id="inspETA" class="text-emerald fw-bold" style="font-size: 10px;">ETA: --:--</small>
                                    </div>
                                    <div style="height: 100px; width: 100%;">
                                        <canvas id="elevationChart"></canvas>
                                    </div>
                                    <div class="progress mt-2" style="height: 4px; background: rgba(255,255,255,0.1); border-radius: 10px;">
                                        <div id="inspProgress" class="progress-bar bg-emerald" role="progressbar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <button id="btnTrajectory" class="btn btn-emerald btn-sm w-100 py-2 mt-3">
                                    <i class="fas fa-route me-1"></i> Tampilkan Jejak (Trajectory)
                                </button>
                            </div>
                            <button class="btn btn-outline-light btn-sm w-100 py-2" onclick="document.getElementById('hikerInspector').classList.add('d-none')">
                                <i class="fas fa-times me-1"></i> Tutup Inspector
                            </button>
                        </div>
                    </div>
                    
                    <!-- LIVE HIKERS TAB -->
                    <div class="tab-pane fade h-100" id="live-hikers" role="tabpanel">
                        <div class="card glass-card border-secondary h-100 d-flex flex-column">
                            <div class="card-header border-secondary bg-transparent d-flex justify-content-between align-items-center">
                                <h6 class="text-white mb-0 small fw-bold"><i class="fas fa-users text-info me-2"></i>Active Transmissions</h6>
                                <span id="liveHikersCount" class="badge bg-info bg-opacity-25 text-info">0</span>
                            </div>
                            <div class="card-body p-2 d-flex flex-column" style="overflow-y: auto;">
                                <!-- Status Stats -->
                                <div class="row g-2 mb-3">
                                    <div class="col-4">
                                        <div class="bg-dark bg-opacity-50 rounded p-2 text-center border border-secondary shadow-sm">
                                            <h4 id="count-safe-hiker" class="text-success fw-bold mb-0">0</h4>
                                            <small class="text-white-50" style="font-size: 0.6rem;">Safe</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="bg-dark bg-opacity-50 rounded p-2 text-center border border-secondary shadow-sm">
                                            <h4 id="count-caution-hiker" class="text-warning fw-bold mb-0">0</h4>
                                            <small class="text-white-50" style="font-size: 0.6rem;">Caution</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="bg-dark bg-opacity-50 rounded p-2 text-center border border-secondary shadow-sm">
                                            <h4 id="count-sos-hiker" class="text-danger fw-bold mb-0">0</h4>
                                            <small class="text-white-50" style="font-size: 0.6rem;">SOS</small>
                                        </div>
                                    </div>
                                </div>
                                <hr class="border-secondary mt-0 mb-3 opacity-50">
                                <!-- Active Hikers List -->
                                <div id="live-hiker-list" class="d-flex flex-column gap-2 pb-3">
                                    <div class="text-center py-5 text-white-50 small">
                                        <div class="spinner-border spinner-border-sm mb-2 text-info" role="status"></div><br>
                                        Syncing signals...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RESOURCES TAB -->
                    <div class="tab-pane fade h-100" id="resources" role="tabpanel">
                        <div class="card glass-card border-secondary h-100 d-flex flex-column">
                            <div class="card-header border-secondary bg-transparent d-flex justify-content-between align-items-center">
                                <h6 class="text-white mb-0 small fw-bold"><i class="fas fa-tools text-warning me-2"></i>SAR Assets & Equipment</h6>
                                <span class="badge bg-warning bg-opacity-25 text-warning">{{ $sarAssets->count() }} Items</span>
                            </div>
                            <div class="card-body p-3 overflow-auto">
                                <div class="row g-3">
                                    @forelse($sarAssets as $asset)
                                        <div class="col-12">
                                            <div class="glass-card p-3 border-secondary bg-opacity-25 h-100">
                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                    <div>
                                                        <h6 class="text-white mb-1" style="font-size: 0.9rem;">{{ $asset->name }}</h6>
                                                        <span class="badge bg-secondary opacity-75" style="font-size: 0.7rem;">{{ strtoupper($asset->type) }}</span>
                                                    </div>
                                                    <span class="badge {{ $asset->status == 'ready' ? 'bg-success' : ($asset->status == 'in-use' ? 'bg-primary' : 'bg-danger') }} bg-opacity-25 {{ $asset->status == 'ready' ? 'text-success' : ($asset->status == 'in-use' ? 'text-primary' : 'text-danger') }} border {{ $asset->status == 'ready' ? 'border-success' : ($asset->status == 'in-use' ? 'border-primary' : 'border-danger') }}" style="font-size: 0.7rem;">
                                                        {{ strtoupper($asset->status) }}
                                                    </span>
                                                </div>
                                                <p class="text-white-50 small mb-2" style="font-size: 0.75rem;">{{ $asset->description }}</p>
                                                <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top border-secondary border-opacity-25">
                                                    <span class="text-white-50" style="font-size: 0.7rem;">Quantity: <strong class="text-white">{{ $asset->quantity }}</strong></span>
                                                    <a href="{{ url('/gear') }}" class="btn btn-xs btn-outline-info" style="font-size: 0.65rem;">Update</a>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-white-50">
                                            <i class="fas fa-boxes fa-3x mb-3 opacity-25"></i>
                                            <p>Belum ada aset SAR yang terdaftar untuk gunung ini.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DUTY LOGS TAB -->
                    <div class="tab-pane fade h-100" id="duty-logs" role="tabpanel">
                        <div class="card glass-card border-secondary h-100 d-flex flex-column">
                            <div class="card-header border-secondary bg-transparent d-flex justify-content-between align-items-center">
                                <h6 class="text-white mb-0 small fw-bold"><i class="fas fa-history text-info me-2"></i>Shift & Handover Logs</h6>
                                <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createDutyLogModal" style="font-size: 0.7rem;"><i class="fas fa-plus me-1"></i> New Log</button>
                            </div>
                            <div class="card-body p-2 overflow-auto">
                                <div class="timeline-sm">
                                    @forelse($dutyLogs as $log)
                                        <div class="p-3 glass-card border-secondary mb-3 bg-opacity-10">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="badge {{ $log->shift_type == 'morning' ? 'bg-warning text-dark' : ($log->shift_type == 'night' ? 'bg-indigo text-white' : 'bg-primary') }} bg-opacity-75" style="font-size: 0.65rem;">
                                                    {{ strtoupper($log->shift_type) }} SHIFT
                                                </span>
                                                <small class="text-white-50" style="font-size: 0.7rem;">{{ $log->created_at->diffForHumans() }}</small>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <img src="{{ $log->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}" class="rounded-circle me-2" style="width: 24px; height: 24px;">
                                                <span class="text-white small fw-bold">{{ $log->user?->name ?? 'Unknown User' }}</span>
                                            </div>
                                            <div class="text-white-50 small mb-3 p-2 bg-dark bg-opacity-25 rounded border border-secondary" style="font-size: 0.75rem; font-style: italic;">
                                                "{{ $log->notes }}"
                                            </div>
                                            <div class="row g-2 small">
                                                <div class="col-6">
                                                    <div class="text-white-50" style="font-size: 0.65rem;">Weather:</div>
                                                    <div class="text-info"><i class="fas fa-cloud me-1"></i>{{ $log->weather_status ?? 'Unknown' }}</div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-white-50" style="font-size: 0.65rem;">Active Hikers:</div>
                                                    <div class="text-emerald fw-bold"><i class="fas fa-walking me-1"></i>{{ $log->hiker_count_active }}</div>
                                                </div>
                                            </div>
                                            @if($log->handover_to_user_id)
                                                <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 d-flex align-items-center">
                                                    <i class="fas fa-exchange-alt text-white-50 me-2" style="font-size: 0.7rem;"></i>
                                                    <small class="text-white-50" style="font-size: 0.7rem;">Handover to: </small>
                                                    <small class="ms-1 text-white fw-bold" style="font-size: 0.7rem;">{{ $log->handoverTo?->name ?? 'Unknown Officer' }}</small>
                                                </div>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-white-50">
                                            <i class="fas fa-clipboard fa-3x mb-3 opacity-25"></i>
                                            <p>Belum ada riwayat log tugas.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    // Fallback tab switcher: keeps tabs working even if Bootstrap Tab JS is not active.
    document.addEventListener('DOMContentLoaded', function() {
        var tabRoot = document.getElementById('rightPanelTabs');
        if (!tabRoot) return;
        var tabContent = tabRoot.parentElement ? tabRoot.parentElement.querySelector('.tab-content') : null;
        if (!tabContent) return;

        function activateTab(btn) {
            var targetSelector = btn.getAttribute('data-bs-target');
            if (!targetSelector) return;
            var targetPane = tabContent.querySelector(targetSelector);
            if (!targetPane) return;

            tabRoot.querySelectorAll('.nav-link').forEach(function(link) {
                link.classList.remove('active');
                link.setAttribute('aria-selected', 'false');
            });

            tabContent.querySelectorAll('.tab-pane').forEach(function(pane) {
                pane.classList.remove('show', 'active');
                pane.style.display = 'none';
            });

            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');
            targetPane.classList.add('show', 'active');
            targetPane.style.display = 'block';
        }

        tabRoot.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                activateTab(btn);
            });
        });

        // Ensure at least one pane is visible on first load.
        if (!tabContent.querySelector('.tab-pane.active')) {
            var defaultBtn = tabRoot.querySelector('[data-bs-target="#tactical"]') || tabRoot.querySelector('[data-bs-toggle="tab"]');
            if (defaultBtn) activateTab(defaultBtn);
        } else {
            // Normalize initial state to avoid CSS collisions from legacy bootstrap/theme.
            tabContent.querySelectorAll('.tab-pane').forEach(function(pane) {
                pane.style.display = pane.classList.contains('active') ? 'block' : 'none';
            });
        }
    });
</script>

<!-- MAPLIBRE GL JS -->
<link href="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.css" rel="stylesheet" />
<script src="https://unpkg.com/maplibre-gl@3.6.2/dist/maplibre-gl.js"></script>

<!-- TURF.JS for Geofencing Logic -->
<script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>
<!-- Chart.js for Elevation Profile -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .animate-pulse { animation: pulse 1.5s infinite; }
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
    /* Hiker Avatar Marker CSS */
    .hiker-avatar-marker {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #1e293b;
        background-size: cover;
        background-position: center;
        border: 2px solid;
        box-shadow: 0 4px 6px rgba(0,0,0,0.5);
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.4s ease;
        position: relative;
    }
    .hiker-avatar-marker:hover {
        transform: scale(1.15) translateY(-5px);
        z-index: 100;
    }
    .hiker-avatar-marker.online {
        border-color: #10b981;
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.6);
    }
    .hiker-avatar-marker.offline {
        border-color: #f59e0b;
        box-shadow: 0 0 10px rgba(245, 158, 11, 0.4);
        filter: grayscale(80%);
    }
    .hiker-badge-lkp {
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        background: #f59e0b;
        color: #000;
        font-size: 8px;
        font-weight: 900;
        padding: 1px 4px;
        border-radius: 4px;
        white-space: nowrap;
        border: 1px solid #000;
        display: none;
    }
    .hiker-avatar-marker.offline .hiker-badge-lkp {
        display: block;
    }
    /* Responder Specific Styles (Phase 5) */
    .hiker-avatar-marker.sar {
        border-color: #3b82f6 !important; /* Blue for SAR */
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.8) !important;
    }
    .hiker-avatar-marker.officer {
        border-color: #8b5cf6 !important; /* Purple for Officer */
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.8) !important;
    }
    .responder-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #fff;
        color: #1e293b;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.3);
        border: 1px solid #cbd5e1;
        z-index: 10;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- DATA ---
        var rawSignals = [];
        var selectedGunung = {!! $selectedGunung ? json_encode($selectedGunung) : 'null' !!};
        var hazardZones = {!! json_encode($hazardZones) !!};
        var allGunungs = @json($allGunungs);
        
        // --- GLOBAL STATE ---
        window.isMapMoving = false;
        var hikers = {}; 
        var hikerMarkers = {}; // Store MapLibre HTML Markers
        var currentInspectorId = null; 

        // --- SOS STATE ---
        var alarmEnabled = localStorage.getItem('mountrack_alarm_enabled') === '1';
        var alarmMuted = false;
        var pendingSeen = new Set();
        var sosAlarmAudio = document.getElementById('sosAlarmAudio');
        var enableAlarmSoundBtn = document.getElementById('enableAlarmSoundBtn');
        var muteAlarmBtn = document.getElementById('muteAlarmBtn');

        function updateAlarmButtons() {
            if (alarmEnabled) {
                enableAlarmSoundBtn.classList.remove('btn-outline-light');
                enableAlarmSoundBtn.classList.add('btn-success');
                enableAlarmSoundBtn.innerHTML = '<i class="fas fa-check me-1"></i>Alarm Enabled';
                muteAlarmBtn.disabled = false;
            } else {
                enableAlarmSoundBtn.classList.add('btn-outline-light');
                enableAlarmSoundBtn.classList.remove('btn-success');
                enableAlarmSoundBtn.innerHTML = '<i class="fas fa-volume-up me-1"></i>Enable Alarm';
                muteAlarmBtn.disabled = true;
            }
        }

        function stopAlarm() {
            try { sosAlarmAudio.pause(); sosAlarmAudio.currentTime = 0; } catch (e) {}
        }

        function playAlarmOnce() {
            if (!alarmEnabled || alarmMuted) return;
            try {
                sosAlarmAudio.currentTime = 0;
                const playPromise = sosAlarmAudio.play();
                if (playPromise && typeof playPromise.catch === 'function') {
                    playPromise.catch(() => {});
                }
            } catch (e) {
                // If blocked by browser autoplay policy, admin needs to click Enable Alarm again.
            }
        }

        enableAlarmSoundBtn.addEventListener('click', async function() {
            try {
                alarmEnabled = true;
                alarmMuted = false;
                localStorage.setItem('mountrack_alarm_enabled', '1');
                updateAlarmButtons();
                await sosAlarmAudio.play();
                sosAlarmAudio.pause();
                sosAlarmAudio.currentTime = 0;
            } catch (e) {
                // ignore
            }
        });

        muteAlarmBtn.addEventListener('click', function() {
            alarmMuted = true;
            stopAlarm();
        });

        updateAlarmButtons();
        
        // OFFICIAL TRAIL COORDINATES (Tugu Macan -> Puncak)
        // Used for Geofencing Visual & Logic
        var officialTrail = [
            [101.2831, -1.7758], // Tugu Macan
            [101.2592, -1.7483],
            [101.2600, -1.7406],
            [101.2603, -1.7347],
            [101.2622, -1.7289],
            [101.2636, -1.7203],
            [101.2678, -1.7094],
            [101.2669, -1.7056],
            [101.2655, -1.7011],
            [101.2642, -1.6967]  // Puncak
        ];

        // --- MAP CONFIG ---
        var userRole = '{{ Auth::user()->role }}';
        var userGunungId = {{ Auth::user()->gunung_id ?? 'null' }};
        var userGunung = {!! Auth::user()->gunung_id && Auth::user()->gunung ? json_encode(Auth::user()->gunung) : 'null' !!};
        var activeGunung = selectedGunung || userGunung || null;
        
        // Performance Flag: Pause polling during camera movement
        var isMapMoving = false;

        // Determine initial map center and zoom based on role and assignment
        var initialCenter = [118.0149, -2.5489]; // Default Indonesia Center
        var initialZoom = 5;
        var initialPitch = 0;
        var initialBearing = 0;
        
        // If officer/SAR with assigned mountain, focus on their mountain
        if ((userRole === 'officer' || userRole === 'sar') && userGunung) {
            initialCenter = [parseFloat(userGunung.longitude), parseFloat(userGunung.latitude)];
            initialZoom = 12;
            initialPitch = 60;
            initialBearing = -20;
        }
        // If selectedGunung from filter, use that
        else if (selectedGunung && selectedGunung.longitude && selectedGunung.latitude) {
            initialCenter = [parseFloat(selectedGunung.longitude), parseFloat(selectedGunung.latitude)];
            initialZoom = 13;
            initialPitch = 60;
            initialBearing = -20;
        }
        
        var map = new maplibregl.Map({
            container: 'signalMap',
            style: {
                "version": 8,
                "sources": {
                    "satellite": {
                        "type": "raster",
                        "tiles": ["https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}"],
                        "tileSize": 256
                    },
                    "terrain": {
                        "type": "raster-dem",
                        "tiles": ["https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png"],
                        "encoding": "terrarium",
                        "tileSize": 256
                    }
                },
                "layers": [
                    { "id": "satellite", "type": "raster", "source": "satellite" }
                ],
                "terrain": { "source": "terrain", "exaggeration": 1.5 }
            },
            center: initialCenter,
            zoom: initialZoom,
            pitch: initialPitch,
            bearing: initialBearing,
            maxPitch: 85,
            fadeDuration: 300 // Faster tile fading for smoothness
        });

        function isMapReady() {
            try {
                return !!(map && map.isStyleLoaded && map.isStyleLoaded());
            } catch (e) {
                return false;
            }
        }

        // Track map movement to pause high-bandwidth polling
        map.on('movestart', () => { isMapMoving = true; });
        map.on('moveend', () => { 
            // Give extra 500ms after move for tiles to stabilize
            setTimeout(() => { isMapMoving = false; }, 500); 
        });

        // --- LOAD EVENT ---
        map.on('load', function () {
            
            // 1. ADD OFFICIAL TRAIL (GREEN LINE)
            map.addSource('trail-route', {
                'type': 'geojson',
                'data': {
                    'type': 'Feature',
                    'geometry': { 'type': 'LineString', 'coordinates': officialTrail }
                }
            });
            map.addLayer({
                'id': 'trail-line',
                'type': 'line',
                'source': 'trail-route',
                'layout': { 'line-join': 'round', 'line-cap': 'round' },
                'paint': { 'line-color': '#00ff00', 'line-width': 5, 'line-opacity': 0.8 }
            });

            // 1.1 ADD HAZARD ZONES (RED CIRCLES)
            map.addSource('hazard-zones-source', {
                'type': 'geojson',
                'data': { 'type': 'FeatureCollection', 'features': [] }
            });

            map.addLayer({
                'id': 'hazard-zones-fill',
                'type': 'fill',
                'source': 'hazard-zones-source',
                'paint': {
                    'fill-color': [
                        'match', ['get', 'type'],
                        'forbidden', '#ef4444',
                        'danger', '#f97316',
                        'caution', '#eab308',
                        '#ef4444'
                    ],
                    'fill-opacity': 0.4
                }
            });

            map.addLayer({
                'id': 'hazard-zones-outline',
                'type': 'line',
                'source': 'hazard-zones-source',
                'paint': {
                    'line-color': '#ffffff',
                    'line-width': 2,
                    'line-dasharray': [2, 1]
                }
            });

            // Click listener for Hazard Zones
            map.on('click', 'hazard-zones-fill', (e) => {
                const props = e.features[0].properties;
                new maplibregl.Popup()
                    .setLngLat(e.lngLat)
                    .setHTML(`
                        <div style="color: #000; padding: 5px;">
                            <strong class="text-danger text-uppercase">${props.type}: ${props.name}</strong><br>
                            <small class="text-muted">${props.description || 'No description'}</small><br>
                            <small>Radius: ${props.radius}m</small>
                        </div>
                    `)
                    .addTo(map);
            });

            map.on('mouseenter', 'hazard-zones-fill', () => { map.getCanvas().style.cursor = 'pointer'; });
            map.on('mouseleave', 'hazard-zones-fill', () => { map.getCanvas().style.cursor = ''; });

            // Render INITIAL Hazard Zones
            updateHazardZonesLayer(hazardZones);

            // 2. USER SIGNALS INITIALIZATION
            // We no longer use a generic GeoJSON 'circle' layer (user-points).
            // Instead, we will render rich HTML Avatar Markers inside refreshSignals().
            // Call it once immediately to populate initial points:
            refreshSignals();

            // 3. SKY LAYER disabled: current map style/engine rejects `type: sky` and floods console errors.

            // 4. PSAR SEARCH ZONES LAYER (Phase 3)
            map.addSource('search-zones', {
                'type': 'geojson',
                'data': { 'type': 'FeatureCollection', 'features': [] }
            });
            map.addLayer({
                'id': 'search-zones-layer',
                'type': 'fill',
                'source': 'search-zones',
                'paint': {
                    'fill-color': '#ef4444',
                    'fill-opacity': 0.3,
                    'fill-outline-color': '#ef4444'
                }
            });

            // 2.5 ADD GLOBAL MOUNTAIN MARKERS (RED & LABELED)
            if (typeof allGunungs !== 'undefined' && allGunungs.length > 0) {
                allGunungs.forEach(function(g) {
                    if (g.latitude && g.longitude) {
                        var statusColor = '#ef4444'; // ALWAYS RED as requested
                        
                        // 1. Create Marker Element
                        var el = document.createElement('div');
                        el.className = 'mountain-marker';
                        el.style.backgroundColor = statusColor;
                        el.style.width = '24px';
                        el.style.height = '24px';
                        el.style.borderRadius = '50%';
                        el.style.border = '2px solid white';
                        el.style.boxShadow = '0 0 10px rgba(239, 68, 68, 0.6)'; // Red Glow
                        el.style.display = 'flex';
                        el.style.alignItems = 'center';
                        el.style.justifyContent = 'center';
                        el.style.cursor = 'pointer';
                        el.innerHTML = '<i class="fas fa-mountain" style="color: white; font-size: 12px;"></i>';

                        // 2. Add Marker to Map
                        new maplibregl.Marker(el)
                            .setLngLat([parseFloat(g.longitude), parseFloat(g.latitude)])
                            .setPopup(new maplibregl.Popup({ offset: 25 })
                                .setHTML(`
                                    <div class="p-2" style="min-width: 150px;">
                                        <h6 class="mb-1 fw-bold text-dark">${g.nama_gunung}</h6>
                                        <div class="small text-muted mb-2">${g.tinggi_mdpl} mdpl</div>
                                        <a href="/monitoring/signal?gunung_id=${g.id}" class="btn btn-sm btn-danger w-100 text-white">
                                            <i class="fas fa-crosshairs me-1"></i> Pantau Area Ini
                                        </a>
                                    </div>
                                `))
                            .addTo(map);

                        // 3. Add Permanent Text Label (TagName) using Popup (Hack for simple labels) 
                        // or better: Create a secondary invisible marker with text
                        var labelEl = document.createElement('div');
                        labelEl.className = 'mountain-label';
                        labelEl.innerHTML = `<div class="px-2 py-1 rounded text-white fw-bold shadow-lg" style="font-size: 0.85rem; background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(4px); white-space: nowrap; pointer-events: none;">${g.nama_gunung}</div>`;
                        
                        new maplibregl.Marker({
                            element: labelEl,
                            offset: [0, 25], // Render below the icon
                            anchor: 'top'
                        })
                        .setLngLat([parseFloat(g.longitude), parseFloat(g.latitude)])
                        .addTo(map);
                    }
                });
            }

            // 3. SOS ALERTS LAYER
            map.addSource('sos-alerts', {
                'type': 'geojson',
                'data': { 'type': 'FeatureCollection', 'features': [] }
            });

            // Pending SOS (Blink)
            map.addLayer({
                'id': 'sos-pending',
                'type': 'circle',
                'source': 'sos-alerts',
                'filter': ['==', ['get', 'status'], 'pending'],
                'paint': {
                    'circle-radius': 10,
                    'circle-color': '#ff0000',
                    'circle-opacity': 1,
                    'circle-stroke-width': 3,
                    'circle-stroke-color': '#ffffff'
                }
            });

            // Acknowledged/Responding SOS (Solid Red)
            map.addLayer({
                'id': 'sos-active',
                'type': 'circle',
                'source': 'sos-alerts',
                'filter': ['in', ['get', 'status'], ['literal', ['acknowledged', 'responding']]],
                'paint': {
                    'circle-radius': 9,
                    'circle-color': '#ff0000',
                    'circle-opacity': 0.9,
                    'circle-stroke-width': 2,
                    'circle-stroke-color': '#ffffff'
                }
            });

            // Blink animation by toggling opacity
            var blinkOn = true;
            setInterval(function() {
                blinkOn = !blinkOn;
                if (map.getLayer('sos-pending')) {
                    map.setPaintProperty('sos-pending', 'circle-opacity', blinkOn ? 1 : 0.2);
                }
            }, 700);

            // Popup Logic is now handled per-marker in refreshSignals()
        });

        // --- HELPERS FOR HAZARD ZONES ---
        function updateHazardZonesLayer(zones) {
            if (!isMapReady()) return;
            if (!map.getSource('hazard-zones-source')) return;

            const features = zones.map(z => {
                const center = [parseFloat(z.longitude), parseFloat(z.latitude)];
                const radius = parseFloat(z.radius_meter) / 1000; // Turf uses KM
                const options = { steps: 64, units: 'kilometers', properties: { 
                    id: z.id, 
                    name: z.name, 
                    type: z.type, 
                    description: z.description,
                    radius: z.radius_meter
                }};
                return turf.circle(center, radius, options);
            });

            map.getSource('hazard-zones-source').setData({
                'type': 'FeatureCollection',
                'features': features
            });
        }

        function normalizeAvatarUrl(url, fallbackName = 'User') {
            var fallback = `https://ui-avatars.com/api/?name=${encodeURIComponent(fallbackName)}&background=random&color=fff&bold=true`;
            if (!url) return fallback;

            var normalized = String(url).trim();
            if (!normalized) return fallback;

            if (normalized.startsWith('/')) {
                return normalized;
            }

            if (normalized.startsWith('storage/')) {
                return `/${normalized}`;
            }

            if (/^https?:\/\//i.test(normalized)) {
                normalized = normalized
                    .replace('http://10.0.2.2:8000', window.location.origin)
                    .replace('https://10.0.2.2:8000', window.location.origin)
                    .replace('http://127.0.0.1:8000', window.location.origin)
                    .replace('https://127.0.0.1:8000', window.location.origin)
                    .replace('http://localhost:8000', window.location.origin)
                    .replace('https://localhost:8000', window.location.origin);
                return normalized;
            }

            return `/storage/${normalized}`;
        }

        // --- REAL-TIME POLLING ---
        function getActiveGunungId() {
            if (selectedGunung && selectedGunung.id) return selectedGunung.id;
            if (activeGunung && activeGunung.id) return activeGunung.id;
            const fromQuery = new URLSearchParams(window.location.search).get('gunung_id');
            return fromQuery || '';
        }

        function refreshSignals() {
            if (isMapMoving) return; // PAUSE during camera movement for performance

            var gunId = getActiveGunungId();
            fetch(`/monitoring/signal-data?gunung_id=${gunId}&t=${Date.now()}`)
                .then(response => response.json())
                .then(payload => {
                    const data = payload.signals || [];
                    const fetchedZones = payload.hazardZones || [];
                    const mapReady = isMapReady();
                    
                    rawSignals = data; // Update global state
                    
                    // Update Hazard Zones on every signal sync (to keep them fresh)
                    updateHazardZonesLayer(fetchedZones);

                    // Track active IDs to clean up stale markers
                    var activeIds = new Set();

                    data.forEach(s => {
                        // Calculate Online Status (Last 5 mins)
                        var lastSeen = new Date(s.active_at || s.created_at);
                        var now = new Date();
                        var diffMinutes = (now - lastSeen) / 60000;
                        var isOnline = diffMinutes < 2; 
                        var stateClass = isOnline ? 'online' : 'offline';
                        var roleClass = (s.user && s.user.role) ? s.user.role : 'hiker';
                        var isResponder = roleClass === 'sar' || roleClass === 'officer';
                        
                        // Visibility Filters
                        var showHikers = document.getElementById('filterHikers').checked;
                        var showResponders = document.getElementById('filterResponders').checked;
                        var shouldShow = (isResponder && showResponders) || (!isResponder && showHikers);
                        
                        // Update Hiker State Dictionary
                        if (!hikers[s.user_id]) hikers[s.user_id] = {};
                        hikers[s.user_id].lng = parseFloat(s.longitude);
                        hikers[s.user_id].lat = parseFloat(s.latitude);
                        hikers[s.user_id].status = isOnline ? 'Online' : 'Offline';
                        hikers[s.user_id].name = s.user ? (s.user.name || s.user.username) : 'Pendaki';
                        hikers[s.user_id].lastSeen = lastSeen;

                        // Create full hiker data object for Inspector
                        var hikerData = {
                            user: s.user,
                            user_id: s.user_id,
                            altitude: s.altitude,
                            battery_level: s.battery_level,
                            latitude: s.latitude,
                            longitude: s.longitude,
                            active_at: s.active_at || s.created_at
                        };

                        activeIds.add(s.user_id);

                        if (!mapReady) return;

                        // If marker already exists, update position & styling
                        if (hikerMarkers[s.user_id]) {
                            hikerMarkers[s.user_id].marker.setLngLat([parseFloat(s.longitude), parseFloat(s.latitude)]);
                            
                            // Update avatar CSS state (Online/Offline)
                            var el = hikerMarkers[s.user_id].element;
                            el.className = 'hiker-avatar-marker ' + stateClass + ' ' + roleClass;
                            el.style.display = shouldShow ? 'block' : 'none';
                            
                            // Update the click handler data secretly by reassigning the property
                            el._hikerData = hikerData;
                        } else {
                            // Create NEW HTML Marker
                            var el = document.createElement('div');
                            el.className = 'hiker-avatar-marker ' + stateClass + ' ' + roleClass;
                            el.style.display = shouldShow ? 'block' : 'none';
                            
                            // Add Responder Badge if SAR/Officer
                            if (roleClass === 'sar' || roleClass === 'officer') {
                                var badge = document.createElement('div');
                                badge.className = 'responder-badge';
                                badge.innerHTML = roleClass === 'sar' ? '<i class="fas fa-helicopter"></i>' : '<i class="fas fa-user-shield"></i>';
                                el.appendChild(badge);
                            }
                            
                            // Add Avatar Image
                            var avatarUrl = normalizeAvatarUrl(
                                s.user && (s.user.avatar_url || s.user.avatar) ? (s.user.avatar_url || s.user.avatar) : null,
                                hikers[s.user_id].name
                            );
                            el.style.backgroundImage = `url('${avatarUrl}')`;
                            
                            // Add LKP Badge
                            el.innerHTML = `<div class="hiker-badge-lkp">LKP</div>`;
                            
                            // Bind Inspector logic
                            el._hikerData = hikerData;
                            el.addEventListener('click', function(e) {
                                e.stopPropagation(); // prevent map click
                                inspectHiker(this._hikerData);
                            });

                            var marker = new maplibregl.Marker({ element: el })
                                .setLngLat([parseFloat(s.longitude), parseFloat(s.latitude)])
                                .addTo(map);

                            hikerMarkers[s.user_id] = { marker: marker, element: el };
                        }
                    });

                    // Cleanup markers that are no longer in the API response
                    if (mapReady) {
                        Object.keys(hikerMarkers).forEach(id => {
                            if (!activeIds.has(parseInt(id))) {
                                hikerMarkers[id].marker.remove();
                                delete hikerMarkers[id];
                            }
                        });
                    }
                    
                    // Check Geofence Violation for Simulation User (Optional - if we want real users to trigger alerts too)
                    // ...
                    
                    // --- LIVE INSPECTOR SYNC ---
                    if (currentInspectorId) {
                        var updatedHiker = data.find(s => String(s.user_id) === String(currentInspectorId));
                        if (updatedHiker) {
                            // Update UI gracefully without closing the panel
                            var hikerData = {
                                user: updatedHiker.user,
                                user_id: updatedHiker.user_id,
                                altitude: updatedHiker.altitude,
                                battery_level: updatedHiker.battery_level,
                                latitude: updatedHiker.latitude,
                                longitude: updatedHiker.longitude,
                                active_at: updatedHiker.active_at || updatedHiker.created_at
                            };
                            inspectHiker(hikerData, false); // false means don't flyTo (don't hijack camera)
                        }
                    }

                    // --- UPDATE LIVE HIKERS TAB ---
                    renderLiveHikerList(data);
                    updateHikerCounters(data);
                })
                .catch(err => {
                    console.error("Error fetching signals", err);
                    const list = document.getElementById('live-hiker-list');
                    if (list) {
                        list.innerHTML = '<div class="text-center py-5 text-white-50 small">Gagal mengambil data sinyal. Coba refresh halaman.</div>';
                    }
                    if (document.getElementById('liveHikersCount')) document.getElementById('liveHikersCount').innerText = '0';
                    if (document.getElementById('count-safe-hiker')) document.getElementById('count-safe-hiker').innerText = '0';
                    if (document.getElementById('count-caution-hiker')) document.getElementById('count-caution-hiker').innerText = '0';
                    if (document.getElementById('count-sos-hiker')) document.getElementById('count-sos-hiker').innerText = '0';
                });
        }

        function updateHikerCounters(data) {
            const counts = { safe: 0, caution: 0, sos: 0 };
            data.forEach(s => {
                // Determine status based on signal data (logic consistent with live-monitoring)
                // In a real scenario, this status would come from the backend. 
                // For now we use the color/role logic or just count the signals.
                // If the user has an active SOS, we count as SOS.
                const lastSeen = new Date(s.active_at || s.created_at);
                const isOnline = (new Date() - lastSeen) < 300000; // 5 mins
                
                if (s.sos_active) counts.sos++;
                else if (!isOnline || s.battery_level < 20) counts.caution++;
                else counts.safe++;
            });

            if (document.getElementById('count-safe-hiker')) document.getElementById('count-safe-hiker').innerText = counts.safe;
            if (document.getElementById('count-caution-hiker')) document.getElementById('count-caution-hiker').innerText = counts.caution;
            if (document.getElementById('count-sos-hiker')) document.getElementById('count-sos-hiker').innerText = counts.sos;
            if (document.getElementById('liveHikersCount')) document.getElementById('liveHikersCount').innerText = data.length;
        }

        function renderLiveHikerList(data) {
            const list = document.getElementById('live-hiker-list');
            if (!list) return;

            if (!data || data.length === 0) {
                list.innerHTML = '<div class="text-center py-5 text-white-50 small">No active transmissions found.</div>';
                return;
            }

            list.innerHTML = data.map(s => {
                const name = s.user ? (s.user.name || s.user.username) : 'Hiker';
                const lastSeen = new Date(s.active_at || s.created_at);
                const isOnline = (new Date() - lastSeen) < 120000; // 2 mins
                let statusColor = '#10b981';
                let statusLabel = 'Safe';

                if (s.sos_active) { statusColor = '#ef4444'; statusLabel = 'SOS'; }
                else if (s.user && s.user.current_manifest && s.user.current_manifest.status === 'overdue') { statusColor = '#ef4444'; statusLabel = 'Overdue'; }
                else if (!isOnline) { statusColor = '#64748b'; statusLabel = 'Offline'; }
                else if (s.battery_level < 20) { statusColor = '#f59e0b'; statusLabel = 'Caution'; }

                const avatarUrl = normalizeAvatarUrl(
                    s.user ? (s.user.avatar_url || s.user.avatar) : null,
                    name
                );

                return `
                    <div class="hiker-item p-2 rounded bg-dark bg-opacity-50 border border-secondary d-flex align-items-center gap-2 shadow-sm" 
                         style="cursor:pointer; transition: transform 0.1s;" 
                         onclick="flyToLoc(${s.longitude}, ${s.latitude}); inspectHiker(${JSON.stringify({
                             user: s.user,
                             user_id: s.user_id,
                             altitude: s.altitude,
                             battery_level: s.battery_level,
                             latitude: s.latitude,
                             longitude: s.longitude,
                             active_at: s.active_at || s.created_at
                         }).replace(/"/g, '&quot;')})">
                        <div class="position-relative">
                            <img src="${avatarUrl}" class="rounded-circle" width="32" height="32" style="object-fit:cover;">
                            <span class="position-absolute bottom-0 end-0 p-1 border border-dark rounded-circle"
                                  style="background:${statusColor}; width:10px; height:10px;"></span>
                        </div>
                        <div class="flex-grow-1 overflow-hidden" style="line-height:1.1;">
                            <div class="fw-bold text-white small text-truncate">${name}</div>
                            <div class="d-flex justify-content-between text-white-50 mt-1" style="font-size:0.65rem;">
                                <span><i class="fas fa-mountain me-1"></i>${Math.round(s.altitude)}m</span>
                                <span><i class="fas fa-battery-half me-1"></i>${s.battery_level}%</span>
                            </div>
                        </div>
                    </div>`;
            }).join('');
        }

        function renderSosList(items) {
            var container = document.getElementById('recentSosList');
            if (!container) return;

            if (!items || items.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-3 text-white-50">
                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i><br>
                        Tidak ada SOS aktif
                    </div>
                `;
                return;
            }

            container.innerHTML = items.map(sos => {
                var msg = sos.message ? sos.message : 'No Message';
                var uname = sos.user_name ? sos.user_name : 'Unknown';
                var gname = sos.gunung_name ? sos.gunung_name : 'Unknown';
                return `
                    <div class="alert alert-dark border-danger mb-2 p-2">
                        <div class="d-flex justify-content-between">
                            <div class="d-flex align-items-center gap-2">
                                <img src="${normalizeAvatarUrl(sos.user_avatar, uname)}" class="rounded-circle" width="32" height="32" style="object-fit:cover;">
                                <div>
                                    <strong class="text-white d-block" style="line-height:1.1;">${uname}</strong>
                                    <div class="small text-white-50">
                                        ${sos.user_gender === 'L' ? '<i class="fas fa-mars text-info" title="Laki-laki"></i>' : (sos.user_gender === 'P' ? '<i class="fas fa-venus text-pink" title="Perempuan"></i>' : '')}
                                        <a href="tel:${sos.user_phone}" class="text-white-50 ms-1" title="Call"><i class="fas fa-phone"></i> ${sos.user_phone || '-'}</a>
                                    </div>
                                </div>
                            </div>
                            <small class="text-danger fw-bold">SOS!</small>
                        </div>
                        <div class="small text-white-50 mt-1">
                            <i class="fas fa-map-marker-alt me-1"></i> ${gname}<br>
                            <i class="fas fa-quote-left me-1"></i> ${msg}
                        </div>
                        <button class="btn btn-sm btn-danger w-100 mt-2" onclick="flyToLoc(${sos.longitude}, ${sos.latitude}, true)">
                            <i class="fas fa-search-location me-1"></i> Lacak Lokasi
                        </button>
                    </div>
                `;
            }).join('');
        }

        function refreshSos() {
            if (isMapMoving) return;

            var gunId = getActiveGunungId();
            fetch(`/monitoring/sos-data?gunung_id=${gunId}&t=${Date.now()}`)
                .then(response => response.json())
                .then(payload => {
                    if (!payload || payload.success !== true) return;
                    var data = payload.data || [];

                    // Update map SOS source
                    var features = data.map(sos => ({
                        'type': 'Feature',
                        'geometry': { 'type': 'Point', 'coordinates': [parseFloat(sos.longitude), parseFloat(sos.latitude)] },
                        'properties': {
                            'id': sos.id,
                            'user': sos.user_name || 'Unknown',
                            'status': sos.status,
                            'message': sos.message || ''
                        }
                    }));

                    if (isMapReady() && map.getSource('sos-alerts')) {
                        map.getSource('sos-alerts').setData({
                            'type': 'FeatureCollection',
                            'features': features
                        });
                    }

                    // Alarm trigger only for NEW pending SOS
                    var pendingNow = data.filter(s => s.status === 'pending');
                    var hasNewPending = false;
                    pendingNow.forEach(s => {
                        var key = String(s.id);
                        if (!pendingSeen.has(key)) {
                            pendingSeen.add(key);
                            hasNewPending = true;
                        }
                    });

                    if (hasNewPending) {
                        alarmMuted = false;
                        playAlarmOnce();
                    }

                    // Stop alarm if no pending exists anymore
                    if (pendingNow.length === 0) {
                        stopAlarm();
                    }

                    renderSosList(data);
                })
                .catch(err => {
                    console.error('Error fetching sos', err);
                    renderSosList([]);
                });
        }
        function refreshRisks() {
            if (isMapMoving) return;

            var gunId = getActiveGunungId();
            var url = `/api/monitoring/risks?t=${Date.now()}${gunId ? '&gunung_id='+gunId : ''}`;
            
            fetch(url)
                .then(r => r.json())
                .then(payload => {
                    var alertPanel = document.getElementById('geofenceAlerts');
                    
                    // Update Search Zones (Phase 3 PSAR)
                    const searchZoneFeatures = [];
                    
                    if (!payload || !payload.success || !payload.data || Object.keys(payload.data).length === 0) {
                        alertPanel.innerHTML = '<div class="text-center py-3 text-white-50 small">Semua pendaki dalam kondisi aman. Kondisi sistem: Optimal.</div>';
                        if (isMapReady() && map.getSource('search-zones')) map.getSource('search-zones').setData({ 'type': 'FeatureCollection', 'features': [] });
                        return;
                    }
                    
                    let html = '';
                    const riskData = payload.data;
                    let hasHighRisk = false;
                    
                    for (const [userId, risks] of Object.entries(riskData)) {
                        risks.forEach(risk => {
                            const levelClass = risk.level === 'high' ? 'danger' : 'warning';
                            if (risk.level === 'high') hasHighRisk = true;

                            // Fitur Unggulan: Deteksi AI Gemini
                            const aiBadge = risk.is_ai ? `<span class="badge bg-indigo ms-1" style="font-size: 8px; background: #6366f1;"><i class="fas fa-brain me-1"></i>COGNITIVE AI</span>` : '';
                            const reasoningStyle = risk.is_ai ? `font-style: italic; color: #eef2ff; border-left: 2px solid #6366f1; padding-left: 8px; margin-top: 5px;` : '';

                            html += `
                            <div class="alert alert-${levelClass} border-${levelClass} mb-2 p-2 small animate-pulse" style="${risk.is_ai ? 'background: rgba(99, 102, 241, 0.15);' : ''}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <strong class="text-uppercase" style="font-size: 10px;">${risk.type}</strong>
                                        ${aiBadge}
                                    </div>
                                    <span class="badge bg-${levelClass}" style="font-size: 9px;">${risk.level.toUpperCase()}</span>
                                </div>
                                <div class="mt-1" style="font-size: 11px; ${reasoningStyle}">${risk.message}</div>
                                ${risk.action ? `<div class="mt-1 text-white-50" style="font-size: 10px;"><i class="fas fa-lightbulb text-warning me-1"></i>Saran: ${risk.action}</div>` : ''}
                                <button class="btn btn-xs btn-outline-light w-100 mt-2 py-0" style="font-size: 9px;" onclick="focusHiker('${userId}')">LACAK TARGET</button>
                            </div>
                            `;

                            // Handle PSAR Search Zone for LOST Hikers (Phase 5)
                            if (risk.type === 'SINYAL HILANG') {
                                const s = rawSignals.find(sig => String(sig.user_id) === String(userId));
                                if (s) {
                                    // Use refined radius from backend or fallback to simple calculation
                                    const radiusKm = risk.probability_radius_km || ((risk.minutes_lost || 5) * 60 / 1000);
                                    
                                    // Layer 1: High Probability Area (Inner)
                                    const innerBuffer = turf.buffer(turf.point([parseFloat(s.longitude), parseFloat(s.latitude)]), radiusKm, { units: 'kilometers' });
                                    searchZoneFeatures.push(innerBuffer);
                                    
                                    // Layer 2: Extrapolated Area (Outer) - 1.5x radius for extended search
                                    const outerBuffer = turf.buffer(turf.point([parseFloat(s.longitude), parseFloat(s.latitude)]), radiusKm * 1.5, { units: 'kilometers' });
                                    searchZoneFeatures.push(outerBuffer);
                                }
                            }
                        });
                    }
                    alertPanel.innerHTML = html;

                    // Play alarm if high risks found and not muted
                    if (hasHighRisk && !alarmMuted) {
                        playAlarmOnce();
                    }

                    if (isMapReady() && map.getSource('search-zones')) {
                        map.getSource('search-zones').setData({
                            'type': 'FeatureCollection',
                            'features': searchZoneFeatures
                        });
                    }
                })
                .catch(err => {
                    console.error('Error fetching risks:', err);
                    var alertPanel = document.getElementById('geofenceAlerts');
                    if (alertPanel) {
                        alertPanel.innerHTML = '<div class="text-center py-3 text-white-50 small">Gagal mengambil data risk monitoring.</div>';
                    }
                });
        }

        // --- WEATHER LOGIC ---
        function getWeatherIcon(iconName) {
            const map = {
                'sunny': 'fa-sun',
                'cloudy': 'fa-cloud',
                'fog': 'fa-smog',
                'drizzle': 'fa-cloud-rain',
                'rain': 'fa-cloud-showers-heavy',
                'snow': 'fa-snowflake',
                'heavy_rain': 'fa-cloud-showers-water',
                'thunderstorm': 'fa-bolt-lightning'
            };
            return map[iconName] || 'fa-cloud-sun';
        }

        function refreshWeather() {
            var gunId = getActiveGunungId();
            if (!gunId) {
                document.getElementById('weatherWidget').classList.add('d-none');
                return;
            }

            fetch(`/api/gunung/${gunId}/weather`)
                .then(r => r.json())
                .then(payload => {
                    if (!payload.success) return;
                    const w = payload.data;
                    const widget = document.getElementById('weatherWidget');
                    
                    widget.classList.remove('d-none');
                    document.getElementById('weatherTemp').innerText = `${Math.round(w.temp)}°C`;
                    document.getElementById('weatherStatus').innerText = w.status;
                    document.getElementById('weatherWind').innerText = w.windspeed;
                    document.getElementById('weatherIcon').innerHTML = `<i class="fas ${getWeatherIcon(w.icon)}"></i>`;

                    // Logic Peringatan Dini (Early Warning System BMKG & OpenMeteo Fallback)
                    if (w.is_warning) { 
                        const alertPanel = document.getElementById('geofenceAlerts');
                        const weatherAlertId = 'weather-danger-alert';
                        
                        document.querySelectorAll('.' + weatherAlertId).forEach(e => e.remove()); // Bersihkan yg lama agar update text

                        const sourceBadge = w.bmkg_code !== 0 ? '<span class="badge bg-primary ms-1" style="font-size: 8px;">BMKG EARLY WARNING</span>' : '<span class="badge bg-secondary ms-1" style="font-size: 8px;">METEO FALLBACK</span>';

                        const weatherAlert = `
                            <div class="${weatherAlertId} alert alert-danger border-danger animate-pulse shadow-sm mb-3">
                                <div class="d-flex justify-content-between">
                                    <strong><i class="fas fa-bolt me-1"></i> AWAS CUACA BURUK!</strong>
                                    ${sourceBadge}
                                </div>
                                <div class="small mt-1 text-dark fw-bold">
                                    <i class="fas fa-exclamation-triangle"></i> ${w.warning_msg}
                                </div>
                                <div class="small mt-1 text-muted" style="font-size: 10px;">
                                    Status: ${w.status} | Suhu: ${w.temp}°C | Angin: ${w.windspeed} KPH<br>
                                    Area Referensi: ${w.area_ref || 'Lokal'} 
                                </div>
                            </div>
                        `;
                        alertPanel.insertAdjacentHTML('afterbegin', weatherAlert);
                        
                        if (!alarmMuted) playAlarmOnce();
                    } else {
                        // Bersihkan kalau udah aman
                        document.querySelectorAll('.weather-danger-alert').forEach(e => e.remove());
                    }
                })
                .catch(err => console.error('Error fetching weather:', err));
        }

        // Poll every 2 seconds for intense real-time feel
        setInterval(refreshSignals, 2000);
        setInterval(refreshSos, 2000);
        setInterval(refreshWeather, 30000); // 30 seconds for weather
        setInterval(refreshRisks, 3000);

        // initial load
        refreshSos();
        refreshRisks();
        refreshWeather();

        // --- HELPER FUNCTIONS ---
        function getDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // km
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        }

        // --- GLOBAL ACTIONS ---
        window.flyToLoc = function(lng, lat, isSos = false) {
            // MapLibre 2D fly to
            map.flyTo({ center: [lng, lat], zoom: 15, pitch: 70, speed: 1.5 });

            if (isSos) {
                // Find nearest responder
                let nearest = null;
                let minBox = Infinity;
                
                rawSignals.forEach(s => {
                    const role = s.user?.role;
                    if (role === 'sar' || role === 'officer') {
                        const dist = getDistance(lat, lng, parseFloat(s.latitude), parseFloat(s.longitude));
                        if (dist < minBox) {
                            minBox = dist;
                            nearest = s;
                        }
                    }
                });
                
                if (nearest) {
                    const lineCoords = [
                        [lng, lat],
                        [parseFloat(nearest.longitude), parseFloat(nearest.latitude)]
                    ];
                    
                    if (map.getSource('nearest-responder-line')) {
                        map.getSource('nearest-responder-line').setData({
                            'type': 'Feature',
                            'geometry': { 'type': 'LineString', 'coordinates': lineCoords }
                        });
                    } else {
                        map.addSource('nearest-responder-line', {
                            'type': 'geojson',
                            'data': { 'type': 'Feature', 'geometry': { 'type': 'LineString', 'coordinates': lineCoords } }
                        });
                        map.addLayer({
                            'id': 'responder-connect-line',
                            'type': 'line',
                            'source': 'nearest-responder-line',
                            'paint': {
                                'line-color': '#3b82f6',
                                'line-width': 3,
                                'line-dasharray': [2, 2]
                            }
                        });
                    }
                    
                    const responderName = nearest.user?.name || 'Tim SAR';
                    Toast.fire({
                        icon: 'info',
                        title: `Responder Terdekat: ${responderName}`,
                        text: `Jarak: ${minBox.toFixed(2)} km`
                    });
                }
            } else {
                // Clear responder line if focusing on regular hiker
                if (map.getSource('nearest-responder-line')) {
                    map.getSource('nearest-responder-line').setData({ 'type': 'FeatureCollection', 'features': [] });
                }
            }
        };

        window.focusHiker = function(userId) {
            // 1. Find hiker data in rawSignals
            const s = rawSignals.find(sig => String(sig.user_id) === String(userId));
            if (!s) {
                alert('Data pendaki tidak ditemukan atau sudah tidak aktif.');
                return;
            }

            // 2. Fly to location
            flyToLoc(parseFloat(s.longitude), parseFloat(s.latitude));

            // 3. Open Inspector
            const hikerData = {
                user: s.user,
                user_id: s.user_id,
                altitude: s.altitude,
                battery_level: s.battery_level,
                latitude: s.latitude,
                longitude: s.longitude,
                active_at: s.active_at || s.created_at
            };
            inspectHiker(hikerData);
        };

        window.resetCamera = function() {
            // MapLibre 2D fly to (Cesium removed for performance)
            map.flyTo({ center: [101.2881, -1.7708], zoom: 12, pitch: 0, bearing: 0 }); // Default Kerinci
        };

        // --- HIKER INSPECTOR (Phase 3) ---
        let elevationChart = null;

        window.inspectHiker = function(hiker, shouldFly = true) {
            const inspector = document.getElementById('hikerInspector');
            if(!inspector) return;
            
            currentInspectorId = hiker.user_id; // TRACK the active target
            inspector.classList.remove('d-none');
            
            document.getElementById('inspName').innerText = hiker.user ? (hiker.user.name || hiker.user.username) : 'Guest';
            document.getElementById('inspLevel').innerText = (hiker.user?.hiking_level || 'Beginner').toUpperCase();
            document.getElementById('inspBattery').innerText = (hiker.battery_level || 0) + '%';
            document.getElementById('inspAltitude').innerText = Math.round(hiker.altitude || 0) + 'm';
            document.getElementById('inspPhone').innerText = hiker.user?.phone_number || 'Tidak ada nomor';
            document.getElementById('inspEmergency').innerText = hiker.user?.emergency_contact || 'Tidak ada kontak';
            document.getElementById('inspCoords').innerText = `${parseFloat(hiker.latitude).toFixed(5)}, ${parseFloat(hiker.longitude).toFixed(5)}`;
            
            // Populate Manifest Data
            const manifestSec = document.getElementById('inspManifestSection');
            if (hiker.user && hiker.user.current_manifest) {
                const m = hiker.user.current_manifest;
                manifestSec.classList.remove('d-none');
                document.getElementById('inspBookingCode').innerText = m.booking_code;
                
                const expDate = new Date(m.expected_return_at);
                document.getElementById('inspExpectedReturn').innerText = expDate.toLocaleString('id-ID', { 
                    day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' 
                }) + ' WIB';
                
                // If overdue, highlight expected return
                if (m.status === 'overdue') {
                    document.getElementById('inspExpectedReturn').classList.add('text-danger');
                    document.getElementById('inspExpectedReturn').classList.remove('text-white');
                } else {
                    document.getElementById('inspExpectedReturn').classList.remove('text-danger');
                    document.getElementById('inspExpectedReturn').classList.add('text-white');
                }
            } else {
                manifestSec.classList.add('d-none');
            }
            
            // Check for LOST status from risk detections or offline status
            const isOnline = hikers[hiker.user_id]?.status === 'Online';
            if (!isOnline) {
                document.getElementById('inspStatus').innerHTML = '<span class="text-warning fw-bold"><i class="fas fa-exclamation-triangle me-1"></i>SINYAL TERPUTUS (LAST KNOWN)</span>';
                document.getElementById('inspLevel').innerHTML = `<span class="text-white-50">Last seen: ${new Date(hiker.active_at).toLocaleTimeString()}</span>`;
            } else {
                document.getElementById('inspStatus').innerHTML = '<span class="text-emerald fw-bold"><i class="fas fa-signal me-1"></i>TERHUBUNG</span>';
                document.getElementById('inspLevel').innerText = (hiker.user?.hiking_level || 'Beginner').toUpperCase();
            }

            const avatarPath = hiker.user?.avatar_url || hiker.user?.avatar || hiker.user?.profile_photo_path;
            if (avatarPath) {
                document.getElementById('inspAvatar').src = normalizeAvatarUrl(avatarPath, hiker.user?.name || 'U');
            } else {
                document.getElementById('inspAvatar').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(hiker.user?.name || 'U')}&background=0D8ABC&color=fff`;
            }

            // ETA & Elevation Chart Calculation
            if (activeGunung && activeGunung.tinggi_mdpl) {
                const summitHeight = activeGunung.tinggi_mdpl;
                const currentHeight = hiker.altitude || 0;
                const remainingHeight = summitHeight - currentHeight;
                
                // Progress
                const progress = (currentHeight / summitHeight) * 100;
                document.getElementById('inspProgress').style.width = Math.min(100, Math.max(0, progress)) + '%';
                
                if (remainingHeight > 0) {
                    const verticalSpeedPerHour = 250; 
                    const hoursRemaining = remainingHeight / verticalSpeedPerHour;
                    const minsTotal = Math.round(hoursRemaining * 60);
                    document.getElementById('inspETA').innerText = minsTotal < 60 ? `ETA: ${minsTotal}men` : `ETA: ${Math.floor(minsTotal/60)}j ${minsTotal%60}m`;
                } else {
                    document.getElementById('inspETA').innerText = 'TELAH SAMPAI';
                }

                // Render Elevation Chart
                renderElevationChart(currentHeight, summitHeight);

                // Set Trajectory Button Action
                const btnTraj = document.getElementById('btnTrajectory');
                btnTraj.onclick = () => showTrajectory(hiker.user_id || hiker.user?.id_user);
            }
        };

        window.showTrajectory = function(userId) {
            if (!userId) {
                alert('ID User tidak valid');
                return;
            }
            
            fetch(`/monitoring/signal/trajectory/${userId}`)
                .then(r => r.json())
                .then(res => {
                    if (!res.success || !res.data) throw new Error('Gagal ambil data jejak');
                    
                    const points = res.data;
                    if (points.length < 2) {
                        alert('Data jejak belum cukup untuk ditampilkan.');
                        return;
                    }

                    const coordinates = points.map(p => [parseFloat(p.longitude), parseFloat(p.latitude)]);
                    
                    // Add/Update Trajectory Layer
                    if (map.getSource('user-trajectory')) {
                        map.getSource('user-trajectory').setData({
                            'type': 'Feature',
                            'geometry': { 'type': 'LineString', 'coordinates': coordinates }
                        });
                    } else {
                        map.addSource('user-trajectory', {
                            'type': 'geojson',
                            'data': { 'type': 'Feature', 'geometry': { 'type': 'LineString', 'coordinates': coordinates } }
                        });
                        map.addLayer({
                            'id': 'trajectory-line',
                            'type': 'line',
                            'source': 'user-trajectory',
                            'layout': { 'line-join': 'round', 'line-cap': 'round' },
                            'paint': { 'line-color': '#fbbf24', 'line-width': 4, 'line-dasharray': [2, 1] }
                        });
                    }
                    
                    // Fly to start of trajectory
                    map.flyTo({ center: coordinates[0], zoom: 15 });
                })
                .catch(err => alert(err.message));
        };

        function renderElevationChart(current, summit) {
            const ctx = document.getElementById('elevationChart').getContext('2d');
            
            if (elevationChart) elevationChart.destroy();

            // Create slope data for visualization
            const labels = ['Basecamp', 'Pos 1', 'Pos 2', 'Pos 3', 'Summit'];
            const profileData = [1000, 1500, 2200, 3000, summit]; // Mock slope
            
            elevationChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Elevation Profile',
                        data: profileData,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.2)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: (context) => {
                            // Highlight nearest point to current altitude
                            return 0;
                        }
                    }, {
                        label: 'Current Position',
                        data: labels.map(() => current), // Horizontal line for current altitude
                        borderColor: '#ef4444',
                        borderDash: [5, 5],
                        borderWidth: 2,
                        pointRadius: 0,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { 
                            beginAtZero: false, 
                            grid: { display: false },
                            ticks: { color: 'rgba(255,255,255,0.5)', font: { size: 9 } }
                        },
                        x: { 
                            grid: { display: false },
                            ticks: { color: 'rgba(255,255,255,0.5)', font: { size: 8 } }
                        }
                    }
                }
            });
        }
        
        window.toggle3D = function() {
            var p = map.getPitch();
            map.easeTo({ pitch: p < 10 ? 60 : 0 });
        };
        
        window.resetCamera = function() {
            map.flyTo({ center: [101.2642, -1.72], zoom: 12, pitch: 60, bearing: -20 });
        };

        // --- EMERGENCY SIMULATION (DEMO) ---
        window.startEmergencySimulation = function() {
            if(!confirm('Mulai simulasi pendaki keluar jalur?')) return;

            // Mock Data User "Pendaki Demo"
            var simUser = { name: "Pendaki Demo (Simulasi)", pos: [101.2622, -1.7289] }; // Start at Pos 3
            
            // Sim Marker
            var el = document.createElement('div');
            el.className = 'marker';
            el.style.backgroundColor = '#ffff00';
            el.style.width = '15px';
            el.style.height = '15px';
            el.style.borderRadius = '50%';
            el.style.border = '2px solid white';
            el.style.boxShadow = '0 0 10px yellow';

            var marker = new maplibregl.Marker(el)
                .setLngLat(simUser.pos)
                .addTo(map);

            // Simulation Loop
            var step = 0;
            var interval = setInterval(() => {
                step++;
                
                // Gerakkan user ke arah TIMUR (Keluar Jalur)
                simUser.pos[0] += 0.0001; // Geser Longitude
                marker.setLngLat(simUser.pos);

                // Cek Jarak ke Jalur (Geofence Logic w/ Turf.js)
                // Simplifikasi: Cek jarak ke garis lurus
                // Untuk demo visual: Kita trigger alert di step ke-10
                
                if (step === 10) {
                    // TRIGGER ALERT MERAH!
                    el.style.backgroundColor = 'red';
                    el.style.boxShadow = '0 0 20px red';
                    
                    // Add Alert to Panel
                    var alertPanel = document.getElementById('geofenceAlerts');
                    alertPanel.innerHTML = `
                        <div class="alert alert-danger border-danger animate-pulse shadown-sm">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>PERINGATAN BAHAYA!</strong><br>
                            User: ${simUser.name}<br>
                            Status: <span class="badge bg-danger">KELUAR JALUR > 50m</span><br>
                            Lokasi: Pos 3 (Arah Timur)<br>
                            <button class="btn btn-sm btn-light mt-2 w-100" onclick="flyToLoc(${simUser.pos[0]}, ${simUser.pos[1]})">Lacak Target</button>
                        </div>
                    `;
                    
                    // Fly camera to incident
                    flyToLoc(simUser.pos[0], simUser.pos[1]);
                }

                if (step > 30) clearInterval(interval); // Stop sim
            }, 1000); // Tiap 1 detik
        };

        // --- PRESENTATION SOS DEMO (BACKEND TRIGGER) ---
        window.triggerPresentationSos = function() {
            if(!confirm('Kirim sinyal SOS palsu ke database untuk demo?')) return;
            
            fetch('/admin/demo/trigger-sos', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    alert('SUCCESS: SOS DEMO TERKIRIM. Cek panel kanan dalam beberapa detik!');
                    refreshSos();
                    // Fly to Kerinci peak where demo SOS is created
                    flyToLoc(101.2881, -1.7708);
                }
            })
            .catch(err => alert('Gagal trigger SOS demo: ' + err));
        };


        // --- Hook into existing MapLibre updates ---
        // I will later modify the updateHiker function to also call updateCesiumMarker

        window.clearDemoData = function() {
            if(!confirm('Bersihkan semua data demo dari database?')) return;
            
            fetch('/admin/demo/reset', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    alert('Data demo berhasil dibersihkan.');
                    refreshSos();
                    alert('Data demo berhasil dibersihkan.');
                    refreshSos();
                }
            });
        };
    });
</script>
@endsection

@push('modals')
<!-- CREATE DUTY LOG MODAL -->
<div class="modal fade" id="createDutyLogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card border-secondary text-white shadow-lg" style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(20px);">
            <div class="modal-header border-secondary">
                <h5 class="modal-title fw-bold"><i class="fas fa-clipboard-check text-primary me-2"></i>New Duty Log & Handover</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('monitoring.duty-log.store') }}" method="POST">
                @csrf
                <input type="hidden" name="gunung_id" value="{{ $gunung_id ?: (Auth::user()->gunung_id ?? '') }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-white-50">SHIF TYPE</label>
                        <select name="shift_type" class="form-select bg-dark border-secondary text-white" required>
                            <option value="morning">Morning Shift (06:00 - 14:00)</option>
                            <option value="afternoon">Afternoon Shift (14:00 - 22:00)</option>
                            <option value="night">Night Shift (22:00 - 06:00)</option>
                            <option value="emergency" class="text-danger fw-bold">Emergency/Incident Response</option>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small text-white-50">WEATHER STATUS</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary"><i class="fas fa-cloud text-info"></i></span>
                                <input type="text" name="weather_status" class="form-control bg-dark border-secondary text-white" placeholder="e.g. Cerah, Berawan" value="Cerah">
                            </div>
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-white-50">ACTIVE HIKERS</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary"><i class="fas fa-walking text-emerald"></i></span>
                                <input type="number" name="hiker_count_active" class="form-control bg-dark border-secondary text-white" value="{{ count($signals) }}" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-white-50">SHIFT NOTES & OBSERVATIONS</label>
                        <textarea name="notes" class="form-control bg-dark border-secondary text-white" rows="4" placeholder="Describe main events, security status, and any pending issues..." required></textarea>
                        <div class="form-text text-white-50" style="font-size: 0.7rem;">This log will be permanent and visible to the Command Center management.</div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small text-white-50">HANDOVER TO (OPTIONAL)</label>
                        <select name="handover_to_user_id" class="form-select bg-dark border-secondary text-white">
                            <option value="">-- No Handover (End of Service) --</option>
                            @foreach($officers as $officer)
                                <option value="{{ $officer->id_user }}">{{ $officer->name }} ({{ strtoupper($officer->role) }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-link text-white-50" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="fas fa-save me-2"></i>SAVE LOG
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush
