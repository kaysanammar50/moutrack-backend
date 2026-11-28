@extends('layouts.adventure')

@section('content')
    <div class="container-fluid signal-monitor-page">
        <style>
            .emergency-overlay {
                position: absolute;
                inset: 0;
                z-index: 1000;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(8px);
                transition: all 0.5s ease;
            }

            .overlay-content {
                background: var(--panel-bg);
                border: 1px solid rgba(239, 68, 68, 0.5);
                border-radius: 24px;
                width: 90%;
                max-width: 700px;
                box-shadow: 0 0 50px rgba(239, 68, 68, 0.3);
                position: relative;
                overflow: hidden;
            }

            .emergency-badge {
                background: #ef4444;
                color: white;
                padding: 8px 16px;
                border-radius: 100px;
                font-weight: 800;
                font-size: 0.75rem;
                letter-spacing: 1px;
            }

            .pulse-red {
                animation: pulse-red-border 1.5s infinite;
            }

            @keyframes pulse-red-border {
                0% {
                    box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
                }

                70% {
                    box-shadow: 0 0 0 15px rgba(239, 68, 68, 0);
                }

                100% {
                    box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
                }
            }

            .sos-avatar-wrapper {
                position: relative;
                display: inline-block;
            }

            .sos-avatar {
                width: 120px;
                height: 120px;
                border-radius: 50%;
                object-fit: cover;
                position: relative;
                z-index: 2;
            }

            .sos-ping-rings {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 100%;
                height: 100%;
                border: 2px solid #ef4444;
                border-radius: 50%;
                animation: ping 2s cubic-bezier(0, 0, 0.2, 1) infinite;
            }

            @keyframes ping {

                75%,
                100% {
                    transform: translate(-50%, -50%) scale(2);
                    opacity: 0;
                }
            }

            .btn-close-overlay {
                background: rgba(255, 255, 255, 0.1);
                border: none;
                color: white;
                width: 32px;
                height: 32px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }

            .btn-close-overlay:hover {
                background: rgba(239, 68, 68, 0.2);
            }

            .data-box {
                background: rgba(255, 255, 255, 0.03) !important;
                border: 1px solid rgba(255, 255, 255, 0.05) !important;
            }

            .shadow-glow {
                box-shadow: 0 0 20px rgba(239, 68, 68, 0.4);
            }

            .btn-emergency-action {
                transition: transform 0.2s;
            }

            .btn-emergency-action:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(239, 68, 68, 0.4) !important;
            }

            /* Timeline Styles */
            .response-timeline {
                margin-top: 15px;
            }

            .timeline-line {
                position: absolute;
                top: 12px;
                left: 10px;
                right: 10px;
                height: 2px;
                background: rgba(255, 255, 255, 0.1);
                z-index: 1;
            }

            .timeline-step {
                position: relative;
                z-index: 2;
                display: flex;
                flex-direction: column;
                align-items: center;
                cursor: pointer;
            }

            .step-dot {
                width: 24px;
                height: 24px;
                background: #334155;
                border: 4px solid #0f172a;
                border-radius: 50%;
                transition: all 0.3s;
            }

            .timeline-step.active .step-dot {
                background: #ef4444;
                box-shadow: 0 0 15px #ef4444;
                transform: scale(1.2);
            }

            .step-label {
                font-size: 9px;
                color: rgba(255, 255, 255, 0.4);
                margin-top: 8px;
                font-weight: 800;
                letter-spacing: 0.5px;
            }

            .timeline-step.active .step-label {
                color: #ef4444;
            }

            /* Duty Log Instagram Style */
            .avatar-ring-wrapper {
                position: relative;
                width: 42px;
                height: 42px;
                flex-shrink: 0;
            }

            .log-avatar {
                width: 38px;
                height: 38px;
                position: absolute;
                top: 2px;
                left: 2px;
                z-index: 2;
                border: 2px solid #0f172a;
            }

            .avatar-ring {
                position: absolute;
                inset: 0;
                border-radius: 50%;
                padding: 2px;
                background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
                animation: rotate-ring 3s linear infinite;
            }

            .ring-warning {
                background: linear-gradient(45deg, #f59e0b, #fbbf24);
            }

            .ring-indigo {
                background: linear-gradient(45deg, #6366f1, #818cf8);
            }

            .ring-primary {
                background: linear-gradient(45deg, #3b82f6, #60a5fa);
            }

            @keyframes rotate-ring {
                from {
                    transform: rotate(0deg);
                }

                to {
                    transform: rotate(360deg);
                }
            }

            .duty-log-item {
                transition: all 0.3s ease;
                border-radius: 12px;
                padding: 10px;
                margin-bottom: 8px;
            }

            .duty-log-item:hover {
                transform: translateX(5px);
                background: rgba(255, 255, 255, 0.03);
            }

            .log-notes {
                line-height: 1.4;
                color: rgba(255, 255, 255, 0.85) !important;
            }

            .extra-small {
                font-size: 0.65rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .signal-side-panel .tab-pane {
                padding-top: 5px;
            }

            .text-emerald {
                color: #10b981 !important;
            }

            .text-pink {
                color: #f472b6 !important;
            }

            /* Summit Status WOW Effect */
            .hiker-avatar-marker.summit {
                border-color: #fbbf24 !important;
                box-shadow: 0 0 20px rgba(251, 191, 36, 0.8), 0 0 40px rgba(251, 191, 36, 0.4) !important;
                z-index: 100 !important;
            }

            .hiker-avatar-marker.summit::before {
                content: '\f521';
                font-family: 'Font Awesome 5 Free';
                font-weight: 900;
                position: absolute;
                top: -15px;
                left: 50%;
                transform: translateX(-50%);
                color: #fbbf24;
                font-size: 14px;
                text-shadow: 0 0 5px rgba(0, 0, 0, 0.8);
                z-index: 101;
            }

            @keyframes summit-pulse {
                0% {
                    transform: scale(1);
                    box-shadow: 0 0 20px rgba(251, 191, 36, 0.8);
                }

                50% {
                    transform: scale(1.1);
                    box-shadow: 0 0 35px rgba(251, 191, 36, 1);
                }

                100% {
                    transform: scale(1);
                    box-shadow: 0 0 20px rgba(251, 191, 36, 0.8);
                }
            }

            .hiker-avatar-marker.summit {
                animation: summit-pulse 2s infinite ease-in-out;
            }

            /* Tactical Mountain Markers */
            .mountain-marker-glowing {
                transition: all 0.3s ease;
                animation: mountain-pulse 3s infinite;
            }

            @keyframes mountain-pulse {
                0% {
                    transform: scale(1);
                    opacity: 1;
                }

                50% {
                    transform: scale(1.3);
                    opacity: 0.7;
                }

                100% {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            .mountain-label div {
                pointer-events: none;
                transition: opacity 0.3s;
            }

            #signalMap.maplibregl-map-moving .mountain-label {
                opacity: 0.3;
            }
        </style>
        <!-- Header -->
        <div
            class="d-flex flex-column flex-xxl-row justify-content-between align-items-start align-items-xxl-center gap-3 mb-4">
            <div>
                <h1 class="h2 page-title dynamic-text">
                    <i class="fas fa-shield-alt text-warning me-2"></i>Safety Command Center
                </h1>
                <p class="dynamic-text-muted mb-0">Real-time monitoring & 3D Intervention System</p>
                <div class="small text-info mt-2">
                    Update mode: live polling `signals 2s`, `SOS 2s`, `risks 3s`, `weather 30s`
                </div>
            </div>

            <div
                class="d-flex flex-column flex-xl-row gap-2 w-100 w-xxl-auto justify-content-start justify-content-xxl-end">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <button type="button" class="btn btn-outline-light dynamic-text" id="enableAlarmSoundBtn"
                        title="Enable alarm sound">
                        <i class="fas fa-volume-up me-1"></i>Enable Alarm
                    </button>
                    <button type="button" class="btn btn-outline-warning" id="muteAlarmBtn" title="Mute alarm" disabled>
                        <i class="fas fa-volume-mute me-1"></i>Mute
                    </button>
                    <button type="button" class="btn btn-outline-secondary dynamic-text" id="quietModeBtn"
                        title="Reduce noise: alarm only for SOS/high risk">
                        <i class="fas fa-moon me-1"></i>Quiet
                    </button>
                    <button type="button" class="btn btn-outline-info" id="desktopNotifyBtn"
                        title="Desktop notification for SOS/high risk">
                        <i class="fas fa-bell me-1"></i>Notify
                    </button>
                    <div class="d-flex align-items-center gap-1 ms-1" title="Data heartbeat (last successful refresh)">
                        <span class="badge bg-dark border border-secondary text-white-50" id="hbSignals"
                            style="font-size: 9px;">SIG --</span>
                        <span class="badge bg-dark border border-secondary text-white-50" id="hbSos"
                            style="font-size: 9px;">SOS --</span>
                        <span class="badge bg-dark border border-secondary text-white-50" id="hbRisks"
                            style="font-size: 9px;">RISK --</span>
                    </div>
                    <audio id="sosAlarmAudio" preload="auto" loop>
                        <source src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" type="audio/ogg">
                        <source src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" type="audio/ogg">
                    </audio>
                </div>
                <!-- Filter Form -->
                <form action="{{ url('/monitoring/signal') }}" method="GET" class="d-flex flex-wrap gap-2">
                    <select name="gunung_id" class="form-select bg-transparent dynamic-text border-secondary"
                        style="width: 200px;" onchange="this.form.submit()">
                        <option value="" class="dynamic-text" style="background: var(--panel-bg)">-- Pilih Gunung --
                        </option>
                        @foreach($gunungs as $g)
                            <option value="{{ $g->id }}" {{ $gunung_id == $g->id ? 'selected' : '' }} class="dynamic-text"
                                style="background: var(--panel-bg)">{{ $g->nama_gunung }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-success fw-bold shadow-sm px-3">
                        <i class="fas fa-sync-alt me-1"></i> LOAD DATA
                    </button>
                </form>

                <!-- Reset Button -->
                <form action="{{ route('monitoring.signal.reset') }}" method="POST"
                    onsubmit="return confirm('Yakin reset data?');">
                    @csrf
                    <input type="hidden" name="gunung_id" value="{{ $gunung_id }}">
                    <button type="submit" class="btn btn-outline-danger" title="Clear Old Data">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <!-- LEFT: 3D MAP -->
            <div class="col-md-8 col-xl-9">
                <div class="card glass-card border-0 shadow-lg" style="height: 75vh; overflow: hidden; position: relative;">
                    <!-- Map Containers -->
                    <div id="signalMap" style="width: 100%; height: 100%; min-height: 500px;"></div>

                    <!-- Map Overlay Indicators -->
                    <div class="position-absolute top-0 start-0 m-3 d-flex flex-column gap-2" style="z-index: 5;">
                        <div class="badge bg-dark bg-opacity-75 border border-info border-opacity-50 text-info p-2 shadow-lg"
                            style="backdrop-filter: blur(4px);">
                            <i class="fas fa-satellite-dish fa-spin me-2"></i> SYSTEM STATUS: <span
                                class="fw-bold text-white">SCANNING</span>
                        </div>
                    </div>

                    <!-- 🆘 EMERGENCY RESPONSE OVERLAY (NEW) -->
                    <div id="sosCommandOverlay" class="emergency-overlay d-none">
                        <div class="overlay-blur"></div>
                        <div class="overlay-content p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="emergency-badge pulse-red">
                                    <i class="fas fa-exclamation-triangle me-2"></i> EMERGENCY RESPONSE ACTIVE
                                </div>
                                <button class="btn-close-overlay" onclick="closeSosOverlay()"><i
                                        class="fas fa-times"></i></button>
                            </div>
                            <div class="row align-items-center">
                                <div class="col-md-5 text-center mb-3 mb-md-0">
                                    <div class="sos-avatar-wrapper mb-3">
                                        <div class="sos-ping-rings"></div>
                                        <img id="sosHudAvatar"
                                            src="https://ui-avatars.com/api/?name=Pendaki&background=10B981&color=fff"
                                            class="sos-avatar shadow-lg border border-4 border-danger">
                                    </div>
                                    <h3 id="sosHudName" class="text-white fw-bold mb-1 underline-glitch">PENDING DATA...
                                    </h3>
                                    <div id="sosHudStatus"
                                        class="badge bg-danger text-uppercase tracking-widest px-3 py-2 shadow-glow">PENDING
                                        RESPONSE</div>
                                </div>
                                <div class="col-md-7">
                                    <div class="row g-3">
                                        <div class="col-6">
                                            <div class="data-box p-3 rounded glass-card border-0">
                                                <div class="small text-white-50 uppercase fw-bold" style="font-size: 10px;">
                                                    Gunung / Lokasi</div>
                                                <div id="sosHudLoc" class="h6 text-white mb-0 mt-1">---</div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="data-box p-3 rounded glass-card border-0">
                                                <div class="small text-white-50 uppercase fw-bold" style="font-size: 10px;">
                                                    Baterai Pendaki</div>
                                                <div id="sosHudBattery" class="h6 text-white mb-0 mt-1">--%</div>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-3">
                                            <div
                                                class="response-timeline d-flex justify-content-between position-relative px-2">
                                                <div class="timeline-line"></div>
                                                <div class="timeline-step active" title="Emergency Triggered">
                                                    <div class="step-dot"></div>
                                                    <span class="step-label">ALARM</span>
                                                </div>
                                                <div class="timeline-step" id="step-verify" title="Admin Verification">
                                                    <div class="step-dot"></div>
                                                    <span class="step-label">VERIFIKASI</span>
                                                </div>
                                                <div class="timeline-step" id="step-dispatch" title="SAR Dispatch">
                                                    <div class="step-dot"></div>
                                                    <span class="step-label">DISPATCH</span>
                                                </div>
                                                <div class="timeline-step" id="step-rescue" title="On-site Rescue">
                                                    <div class="step-dot"></div>
                                                    <span class="step-label">RESCUE</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-4">
                                            <div class="d-flex gap-2">
                                                <button
                                                    class="btn btn-danger btn-lg flex-grow-1 fw-bold shadow-lg py-3 btn-emergency-action"
                                                    onclick="window.location.href='/sos-center'">
                                                    <i class="fas fa-paper-plane me-2"></i> KELOLA RESPON SAR
                                                </button>
                                                <button class="btn btn-dark btn-lg flex-grow-0 px-4 border-danger"
                                                    id="sosLockBtn" title="Lock-on Target">
                                                    <i class="fas fa-bullseye text-danger animate-pulse"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Weather Widget Overlay (Dynamic) -->
                    <div id="weatherWidget" style="position: absolute; top: 20px; right: 20px; z-index: 10;"
                        class="glass-card p-2 px-3 text-white border-0 shadow d-none">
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
                            <h6 class="text-white mb-0 small fw-bold"><i class="fas fa-users-viewfinder me-2"></i>Fleet
                                Visibility</h6>
                        </div>
                        <div class="card-body p-2">
                            <div class="row g-0">
                                <div class="col-4">
                                    <div class="form-check form-switch small">
                                        <input class="form-check-input" type="checkbox" id="filterHikers" checked
                                            onchange="refreshSignals()">
                                        <label class="form-check-label text-white-50" for="filterHikers"
                                            style="font-size: 10px;">Hikers</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check form-switch small">
                                        <input class="form-check-input" type="checkbox" id="filterResponders" checked
                                            onchange="refreshSignals()">
                                        <label class="form-check-label text-white-50" for="filterResponders"
                                            style="font-size: 10px;">Responders</label>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-check form-switch small">
                                        <input class="form-check-input" type="checkbox" id="filterTrails"
                                            onchange="refreshSignals()">
                                        <label class="form-check-label text-white-50" for="filterTrails"
                                            style="font-size: 10px;">Trails</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Overlay Controls -->
                    <div style="position: absolute; top: 20px; left: 20px; z-index: 10;">
                        <div class="btn-group-vertical shadow-lg">
                            <button class="btn btn-dark btn-sm bg-opacity-75" onclick="toggle3D()"
                                title="Toggle 3D (MapLibre)"><i class="fas fa-cube"></i></button>
                            <button class="btn btn-dark btn-sm bg-opacity-75" onclick="resetCamera()" title="Reset View"><i
                                    class="fas fa-crosshairs"></i></button>
                        </div>
                    </div>

                    @if(app()->environment('local', 'testing'))
                        <!-- Simulation Control (Demo & Presentation) -->
                        <div style="position: absolute; bottom: 20px; left: 20px; z-index: 10;" class="dropdown">
                            <button
                                class="btn btn-dark btn-sm bg-opacity-75 shadow-lg border-secondary text-white-50 dropdown-toggle"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Developer Tools">
                                <i class="fas fa-flask"></i> System Test
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark shadow-lg border-secondary mb-2"
                                style="font-size: 0.85rem;">
                                <li>
                                    <button class="dropdown-item text-warning fw-bold py-2"
                                        onclick="startEmergencySimulation()">
                                        <i class="fas fa-microchip me-2"></i> Simulasi Geofence Frontend
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger fw-bold py-2" onclick="triggerPresentationSos()">
                                        <i class="fas fa-broadcast-tower me-2"></i> Trigger Live SOS Demo
                                    </button>
                                </li>
                                <li>
                                    <hr class="dropdown-divider border-secondary">
                                </li>
                                <li>
                                    <button class="dropdown-item text-white-50 py-2" onclick="clearDemoData()">
                                        <i class="fas fa-eraser me-2"></i> Clear Demo Data
                                    </button>
                                </li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT: SAFETY PANEL -->
            <!-- RIGHT: SAFETY PANEL -->
            <div class="col-md-4 col-xl-3 h-100">
                <div class="d-flex flex-column h-100 signal-side-panel shadow-lg">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs border-secondary mb-3" id="rightPanelTabs" data-build="tabs-fix-20260304-3"
                        role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active bg-transparent text-white-50 border-0 fw-bold" id="tactical-tab"
                                data-bs-toggle="tab" data-bs-target="#tactical" type="button" role="tab"
                                aria-controls="tactical" aria-selected="true" style="font-size: 0.85rem;">
                                <i class="fas fa-shield-alt me-1"></i> {{ __('dashboard.signal.tactical') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link bg-transparent text-white-50 border-0 fw-bold" id="live-hikers-tab"
                                data-bs-toggle="tab" data-bs-target="#live-hikers" type="button" role="tab"
                                aria-controls="live-hikers" aria-selected="false" style="font-size: 0.85rem;">
                                <i class="fas fa-users me-1"></i> {{ __('dashboard.signal.live_hikers') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link bg-transparent text-white-50 border-0 fw-bold" id="duty-logs-tab"
                                data-bs-toggle="tab" data-bs-target="#duty-logs" type="button" role="tab"
                                aria-controls="duty-logs" aria-selected="false" style="font-size: 0.85rem;">
                                <i class="fas fa-history me-1"></i> {{ __('dashboard.signal.logs') }}
                            </button>
                        </li>
                    </ul>
                    <div id="panelTabExplain" class="small text-white-50 mb-3 px-1">
                        Status <strong>Online</strong> di radar = titik lokasi terakhir &lt; 12 menit (medan gunung:
                        interval GPS bisa jarang). Lihat waktu terakhir pada daftar pendaki.
                    </div>

                    <!-- Tab panes -->
                    <div class="tab-content flex-grow-1" style="min-height: 420px; overflow-y: auto; overflow-x: hidden;">
                        <!-- TACTICAL TAB (Default) -->
                        <div class="tab-pane fade show active d-flex flex-column gap-3 h-100" id="tactical" role="tabpanel">
                            <!-- 0. SMART AI RISK DETECTION (PREVENTIVE) -->
                            <div class="card glass-card border-indigo border-opacity-50 mb-3" style="background: rgba(99, 102, 241, 0.05);">
                                <div class="card-header bg-indigo bg-opacity-25 border-bottom border-indigo text-indigo fw-bold d-flex justify-content-between align-items-center" style="color: #818cf8 !important; border-color: rgba(99, 102, 241, 0.3) !important;">
                                    <span><i class="fas fa-brain me-2"></i> RISK PREDICTION (AI)</span>
                                    <span class="badge bg-indigo" style="font-size: 9px; background: #6366f1;">GROQ ACTIVE</span>
                                </div>
                                <div class="card-body p-2" id="aiRiskContainer">
                                    <div class="text-center py-3 text-white-50 small">
                                        <i class="fas fa-microchip fa-spin me-2"></i> Analyzing hikmeter data...
                                    </div>
                                </div>
                            </div>

                            <!-- 1. LIVE SOS ALERTS -->
                            <div class="card glass-card border-danger">
                                <div
                                    class="card-header bg-danger bg-opacity-25 border-bottom border-danger text-danger fw-bold">
                                    <i class="fas fa-broadcast-tower me-2 animate-pulse"></i> LIVE SOS ALERTS
                                    <span class="badge bg-danger float-end">{{ count($recentSos) }}</span>
                                </div>
                                <div class="card-body p-2" style="max-height: 250px; overflow-y: auto;" id="recentSosList">
                                    @forelse($recentSos as $sos)
                                        <div class="alert alert-dark border-danger mb-2 p-2">
                                            <div class="d-flex justify-content-between">
                                                <strong
                                                    class="text-white">{{ $sos->user?->name ?? $sos->user?->username ?? ('Pendaki #' . $sos->user_id) }}</strong>
                                                <small class="text-danger fw-bold">SOS!</small>
                                            </div>
                                            <div class="small text-white-50 mt-1">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                {{ $sos->gunung->nama_gunung ?? 'Unknown' }}
                                                @if($sos->altitude)
                                                    <span class="small text-white-50"><i class="fas fa-arrow-up"></i> {{ $sos->altitude }}m</span>
                                                @endif
                                                <br>
                                                <i class="fas fa-quote-left me-1"></i> {{ $sos->message ?? 'No Message' }}
                                            </div>
                                            @if($sos->audio_note)
                                                <button class="btn btn-sm btn-outline-light mt-1"
                                                    onclick="playSosAudio('{{ Storage::url($sos->audio_note) }}', this)">
                                                    <i class="fas fa-play me-1"></i> Rekaman Suara
                                                </button>
                                            @endif
                                            <button class="btn btn-sm btn-danger w-100 mt-2"
                                                onclick="flyToLoc({{ $sos->longitude }}, {{ $sos->latitude }}, true)">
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
                                <div
                                    class="card-header bg-warning bg-opacity-10 border-bottom border-warning text-warning fw-bold">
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
                                        <span class="badge bg-success me-2 rounded-circle" style="width:10px;height:10px;">
                                        </span>
                                        <span class="text-white-50 small">Aman (Di Jalur)</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="badge bg-danger me-2 rounded-circle" style="width:10px;height:10px;">
                                        </span>
                                        <span class="text-white-50 small">Bahaya (Keluar Jalur >50m)</span>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-warning me-2 rounded-circle" style="width:10px;height:10px;">
                                        </span>
                                        <span class="text-white-50 small">Fatigue (Diam >10mnt)</span>
                                    </div>

                                    <!-- Risks Summary -->
                                    <div class="mt-4">
                                        <h6 class="text-white-50 text-uppercase small fw-bold mb-3">Sistem Monitoring Cerdas
                                        </h6>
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
                                        <img id="inspAvatar" src=""
                                            class="rounded-circle me-3 border border-2 border-primary"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <div id="inspName" class="fw-bold text-white">---</div>
                                            <div id="inspLevel" class="badge bg-primary rounded-pill mb-1"
                                                style="font-size: 10px;">---</div>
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
                                            <i class="fas fa-phone-alt me-1 text-primary"></i> <span
                                                id="inspPhone">---</span>
                                        </div>
                                        <div class="col-12">
                                            <i class="fas fa-id-badge me-1"></i> Kontak Darurat:
                                            <div id="inspEmergency" class="text-white fw-bold mt-1">---</div>
                                        </div>
                                        <div id="inspManifestSection"
                                            class="col-12 mt-2 pt-2 border-top border-secondary border-opacity-25 d-none">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="text-white-50" style="font-size: 10px;"><i
                                                        class="fas fa-ticket-alt me-1"></i> Booking Code:</span>
                                                <span id="inspBookingCode" class="badge bg-secondary"
                                                    style="font-size: 9px;">---</span>
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center mt-1">
                                                <span class="text-white-50" style="font-size: 10px;"><i
                                                        class="fas fa-calendar-check me-1"></i> Jadwal Kembali:</span>
                                                <span id="inspExpectedReturn" class="text-white fw-bold"
                                                    style="font-size: 10px;">---</span>
                                            </div>
                                        </div>

                                        <div class="col-12 mt-2 pt-2 border-top border-secondary border-opacity-25">
                                            <h6 class="text-white-50 text-uppercase fw-bold"
                                                style="font-size: 10px; letter-spacing: 1px;">Medical & Safety Profile</h6>
                                            <div class="row g-2 mt-1">
                                                <div class="col-4">
                                                    <div
                                                        class="bg-dark bg-opacity-50 rounded p-1 border border-secondary text-center">
                                                        <div class="text-white-50" style="font-size: 8px;">BLOOD</div>
                                                        <div id="inspBlood" class="text-danger fw-bold"
                                                            style="font-size: 12px;">--</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="bg-dark bg-opacity-50 rounded p-1 border border-secondary text-center">
                                                        <div class="text-white-50" style="font-size: 8px;">WEIGHT</div>
                                                        <div id="inspWeight" class="text-white fw-bold"
                                                            style="font-size: 12px;">--</div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="bg-dark bg-opacity-50 rounded p-1 border border-secondary text-center">
                                                        <div class="text-white-50" style="font-size: 8px;">HEIGHT</div>
                                                        <div id="inspHeight" class="text-white fw-bold"
                                                            style="font-size: 12px;">--</div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="bg-dark bg-opacity-50 rounded p-2 border border-secondary">
                                                        <div class="text-white-50 mb-1" style="font-size: 9px;"><i
                                                                class="fas fa-allergies me-1 text-warning"></i>ALLERGIES
                                                        </div>
                                                        <div id="inspAllergies" class="text-white small"
                                                            style="line-height: 1.2;">None reported.</div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="bg-dark bg-opacity-50 rounded p-2 border border-secondary">
                                                        <div class="text-white-50 mb-1" style="font-size: 9px;"><i
                                                                class="fas fa-notes-medical me-1 text-info"></i>MEDICAL
                                                            HISTORY</div>
                                                        <div id="inspMedHistory" class="text-white-50"
                                                            style="font-size: 10px; line-height: 1.2;">No history records
                                                            found.</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-3 pt-3 border-top border-secondary border-opacity-25">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <small class="text-white-50 uppercase fw-bold" style="font-size: 10px;">Vertical
                                                Profile</small>
                                            <small id="inspETA" class="text-emerald fw-bold" style="font-size: 10px;">ETA:
                                                --:--</small>
                                        </div>
                                        <div style="height: 100px; width: 100%;">
                                            <canvas id="elevationChart"></canvas>
                                        </div>
                                        <div class="progress mt-2"
                                            style="height: 4px; background: rgba(255,255,255,0.1); border-radius: 10px;">
                                            <div id="inspProgress" class="progress-bar bg-emerald" role="progressbar"
                                                style="width: 0%"></div>
                                        </div>
                                    </div>
                                    <button id="btnTrajectory" class="btn btn-emerald btn-sm w-100 py-2 mt-3">
                                        <i class="fas fa-route me-1"></i> Tampilkan Jejak (Trajectory)
                                    </button>
                                </div>
                                <button class="btn btn-outline-light btn-sm w-100 py-2" onclick="closeHikerInspector()">
                                    <i class="fas fa-times me-1"></i> Tutup Inspector
                                </button>
                            </div>
                        </div>

                        <!-- LIVE HIKERS TAB -->
                        <div class="tab-pane fade h-100" id="live-hikers" role="tabpanel">
                            <div class="card glass-card border-secondary d-flex flex-column h-100"
                                style="min-height: 400px; z-index: 10;">
                                <div class="card-header border-secondary bg-transparent d-flex flex-column gap-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="text-white mb-0 small fw-bold"><i
                                                class="fas fa-users text-info me-2"></i>Active Transmissions</h6>
                                        <span id="liveHikersCount" class="badge bg-info bg-opacity-25 text-info">0</span>
                                    </div>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-transparent border-secondary text-white-50"><i
                                                class="fas fa-search"></i></span>
                                        <input type="text" id="hikerSearchInput"
                                            class="form-control bg-transparent border-secondary text-white"
                                            placeholder="Cari pendaki..." style="font-size: 0.75rem;">
                                    </div>
                                </div>
                                <div class="card-body p-2 d-flex flex-column" style="overflow-y: auto;">
                                    <!-- Status Stats -->
                                    <div class="row g-2 mb-3">
                                        <div class="col-4">
                                            <div
                                                class="bg-dark bg-opacity-50 rounded p-2 text-center border border-secondary shadow-sm">
                                                <h4 id="count-safe-hiker" class="text-success fw-bold mb-0">0</h4>
                                                <small class="text-white-50" style="font-size: 0.6rem;">Safe</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div
                                                class="bg-dark bg-opacity-50 rounded p-2 text-center border border-secondary shadow-sm">
                                                <h4 id="count-caution-hiker" class="text-warning fw-bold mb-0">0</h4>
                                                <small class="text-white-50" style="font-size: 0.6rem;">Caution</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div
                                                class="bg-dark bg-opacity-50 rounded p-2 text-center border border-secondary shadow-sm">
                                                <h4 id="count-sos-hiker" class="text-danger fw-bold mb-0">0</h4>
                                                <small class="text-white-50" style="font-size: 0.6rem;">SOS</small>
                                            </div>
                                        </div>
                                    </div>
                                    <hr class="border-secondary mt-0 mb-3 opacity-50">
                                    <!-- Active Hikers List -->
                                    <div id="live-hiker-list" class="d-flex flex-column gap-2 pb-3">
                                        <div class="empty-state-card text-center my-4">
                                            <div class="mb-3">
                                                <i class="fas fa-satellite-dish fa-3x text-info animate-pulse"></i>
                                            </div>
                                            <h6 class="text-white fw-bold mb-1">Radar Aktif & Memindai</h6>
                                            <p class="text-white-50 small px-4">Sistem sedang memantau jalur pendakian.
                                                Menunggu transmisi sinyal dari perangkat pendaki.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DUTY LOGS TAB -->
                        <div class="tab-pane fade h-100" id="duty-logs" role="tabpanel">
                            <div class="card glass-card border-secondary d-flex flex-column h-100"
                                style="min-height: 400px; z-index: 10;">
                                <div
                                    class="card-header border-secondary bg-transparent d-flex justify-content-between align-items-center">
                                    <h6 class="text-white mb-0 small fw-bold"><i
                                            class="fas fa-history text-info me-2"></i>Shift & Handover Logs</h6>
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="badge bg-secondary bg-opacity-25 text-white-50">{{ $dutyLogs->count() }}
                                            Logs</span>
                                        <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#createDutyLogModal" style="font-size: 0.7rem;"><i
                                                class="fas fa-plus me-1"></i> New Log</button>
                                    </div>
                                </div>
                                <div class="card-body p-2 overflow-auto">
                                    <div class="timeline-sm">
                                        @forelse($dutyLogs as $log)

                                            <div class="duty-log-item mb-4 animate__animated animate__fadeInUp">
                                                <div class="d-flex align-items-start gap-3">
                                                    <div class="avatar-ring-wrapper">
                                                        <div
                                                            class="avatar-ring {{ $log->shift_type == 'morning' ? 'ring-warning' : ($log->shift_type == 'night' ? 'ring-indigo' : 'ring-primary') }}">
                                                        </div>
                                                        <img src="{{ $log->user?->avatar_url ?? 'https://ui-avatars.com/api/?name=User' }}"
                                                            class="rounded-circle log-avatar" alt="User">
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <div>
                                                                <span
                                                                    class="text-white fw-black small">{{ $log->user?->name ?? 'Unknown Officer' }}</span>
                                                                <span
                                                                    class="ms-2 badge bg-{{ $log->shift_type == 'morning' ? 'warning text-dark' : ($log->shift_type == 'night' ? 'indigo' : 'primary') }} bg-opacity-25 extra-small border border-{{ $log->shift_type == 'morning' ? 'warning' : ($log->shift_type == 'night' ? 'indigo' : 'primary') }} border-opacity-50">
                                                                    {{ strtoupper($log->shift_type) }}
                                                                </span>
                                                            </div>
                                                            <small
                                                                class="text-white-50 extra-small">{{ $log->created_at->diffForHumans() }}</small>
                                                        </div>
                                                        <div class="log-notes text-white-50 small mb-2">
                                                            <span class="text-white fw-bold me-1">Notes:</span>{{ $log->notes }}
                                                        </div>
                                                        <div
                                                            class="d-flex gap-3 align-items-center extra-small text-info opacity-75">
                                                            <span><i
                                                                    class="fas fa-cloud me-1"></i>{{ $log->weather_status ?? 'Clear' }}</span>
                                                            <span><i
                                                                    class="fas fa-walking me-1"></i>{{ $log->hiker_count_active }}
                                                                hikers</span>
                                                            @if($log->handover_to_user_id)
                                                                <span class="text-warning"><i
                                                                        class="fas fa-exchange-alt me-1"></i>To:
                                                                    {{ $log->handoverTo?->name }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="mt-2 d-flex gap-4">
                                                            <button class="btn p-0 extra-small text-white-50 hvr-icon-pulse"
                                                                onclick="handleLogInteraction(this, 'like')"
                                                                title="Acknowledge">
                                                                <i class="far fa-heart me-1 hvr-icon"></i> <span
                                                                    class="like-label">Like</span>
                                                            </button>
                                                            <button class="btn p-0 extra-small text-white-50 hvr-icon-forward"
                                                                onclick="handleLogInteraction(this, 'reply')" title="Reply">
                                                                <i class="far fa-comment me-1 hvr-icon"></i> Reply
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="empty-state-card text-center my-4">
                                                <div class="mb-3">
                                                    <i class="fas fa-file-contract fa-3x text-info"></i>
                                                </div>
                                                <h6 class="text-white fw-bold mb-1">Log Harian Kosong</h6>
                                                <p class="text-white-50 small px-3">Belum ada catatan tugas atau handover untuk
                                                    shift hari ini.</p>
                                                <button class="btn btn-xs btn-outline-primary mt-2" data-bs-toggle="modal"
                                                    data-bs-target="#createDutyLogModal">
                                                    <i class="fas fa-edit me-1"></i> Catat Log Pertama
                                                </button>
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
        /** Nama tampilan SOS: heartbeat JSON sekarang selalu kirim user_name; ini cadangan jika format berubah. */
        function normalizeSosDisplayName(sos) {
            if (!sos) return 'Pendaki';
            if (sos.user_name) return sos.user_name;
            if (sos.user) return sos.user.name || sos.user.username || 'Pendaki';
            return sos.user_id ? ('Pendaki #' + sos.user_id) : 'Pendaki';
        }

        /** Konsisten dengan prosesSignalsData / marker: medan gunung, interval GPS bisa >2 mnt */
        var HIKER_ONLINE_MAX_MS = 12 * 60 * 1000;

        function formatLastSeenHuman(lastSeenDate) {
            var ms = Date.now() - lastSeenDate.getTime();
            if (ms < 0) ms = 0;
            var min = Math.floor(ms / 60000);
            if (min < 1) return 'baru saja';
            if (min < 60) return min + ' mnt lalu';
            var h = Math.floor(min / 60);
            return h + ' jam lalu';
        }

        // Fallback tab switcher: keeps tabs working even if Bootstrap Tab JS is not active
        // or the page is navigated without a full reload (so DOMContentLoaded might not re-fire).
        (function () {
            var tabDescriptions = {
                '#tactical': 'Tactical: SOS aktif, geofence, risk alert. Online = titik lokasi &lt; 12 menit.',
                '#live-hikers': 'Live Hikers: daftar pendaki/responder terbaru beserta status sinyal, baterai, dan posisi terakhir.',
                '#duty-logs': 'Logs: catatan shift, handover, dan ringkasan operasi petugas.'
            };

            function syncTabDescription(btn) {
                var explain = document.getElementById('panelTabExplain');
                if (!explain || !btn) return;
                var targetSelector = btn.getAttribute('data-bs-target');
                explain.textContent = tabDescriptions[targetSelector] || 'Panel operasi aktif.';
            }

            function initRightPanelTabs() {
                var tabRoot = document.getElementById('rightPanelTabs');
                if (!tabRoot) return;
                if (tabRoot.dataset.fallbackTabsBound === '1') return; // avoid double-binding

                var tabContent = tabRoot.parentElement ? tabRoot.parentElement.querySelector('.tab-content') : null;
                if (!tabContent) return;

                function getTargetPane(btn) {
                    if (!btn) return null;
                    var targetSelector = btn.getAttribute('data-bs-target');
                    if (!targetSelector) return null;
                    return tabContent.querySelector(targetSelector);
                }

                function activateTab(btn) {
                    var targetPane = getTargetPane(btn);
                    if (!targetPane) return;

                    tabRoot.querySelectorAll('.nav-link').forEach(function (link) {
                        link.classList.remove('active');
                        link.setAttribute('aria-selected', 'false');
                    });

                    tabContent.querySelectorAll('.tab-pane').forEach(function (pane) {
                        pane.classList.remove('show', 'active');
                        pane.style.display = 'none';
                    });

                    btn.classList.add('active');
                    btn.setAttribute('aria-selected', 'true');
                    targetPane.classList.add('show', 'active');
                    targetPane.style.display = 'block';
                    syncTabDescription(btn);
                }

                function ensureActivePaneMatchesButton() {
                    var activeBtn = tabRoot.querySelector('.nav-link.active[data-bs-toggle="tab"]')
                        || tabRoot.querySelector('[data-bs-target="#tactical"]')
                        || tabRoot.querySelector('[data-bs-toggle="tab"]');
                    if (!activeBtn) return;

                    var targetPane = getTargetPane(activeBtn);
                    if (!targetPane) return;

                    // If Bootstrap worked, panes will have show/active; still ensure it's not hidden by inline style.
                    var isBootstrapActive = targetPane.classList.contains('active') && targetPane.classList.contains('show');
                    if (isBootstrapActive && targetPane.style.display !== 'none') return;

                    activateTab(activeBtn);
                }

                tabRoot.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        // Let Bootstrap handle it first if present; enforce after one tick.
                        setTimeout(function () { activateTab(btn); }, 0);
                    });
                    btn.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            setTimeout(function () { activateTab(btn); }, 0);
                        }
                    });
                });

                // Mark as bound and run a first sync immediately.
                tabRoot.dataset.fallbackTabsBound = '1';
                ensureActivePaneMatchesButton();
                syncTabDescription(tabRoot.querySelector('.nav-link.active[data-bs-toggle="tab"]'));

                // Watchdog: if some JS/theme breaks Bootstrap’s pane toggle, we still keep it visible.
                if (window.__moutrackTabsWatchdog) {
                    clearInterval(window.__moutrackTabsWatchdog);
                }
                window.__moutrackTabsWatchdog = setInterval(ensureActivePaneMatchesButton, 500);
            }

            function boot() { initRightPanelTabs(); }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', boot);
            } else {
                boot();
            }

            // Extra hooks for non-full reload navigations (harmless if not used).
            window.addEventListener('load', boot);
            document.addEventListener('turbo:load', boot);
            document.addEventListener('livewire:navigated', boot);
        })();
    </script>

    <!-- TURF.JS for Geofencing Logic -->
    <script src="https://unpkg.com/@turf/turf@6/turf.min.js"></script>
    <!-- Chart.js for Elevation Profile -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .signal-monitor-page .signal-side-panel {
            height: calc(100vh - 110px);
            overflow: hidden;
        }

        @media (min-width: 768px) {
            .signal-monitor-page .signal-side-panel {
                position: sticky;
                top: 1rem;
                max-height: calc(100vh - 110px);
            }
        }

        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 0.25;
            }

            50% {
                opacity: 0.6;
            }
        }

        .active-tab-fix.active {
            display: flex !important;
            flex-direction: column;
        }

        .tab-pane.fade.show.active {
            display: flex !important;
            flex-direction: column;
        }

        .empty-state-card {
            border: 1px dashed rgba(0, 212, 255, 0.3) !important;
            background: rgba(0, 212, 255, 0.05) !important;
            box-shadow: 0 0 15px rgba(0, 212, 255, 0.1);
            border-radius: 12px;
            padding: 3rem 1rem;
            margin: 1rem;
            transition: all 0.3s ease;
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.5);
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
            animation: marker-online-pulse 2s infinite;
        }

        @keyframes marker-online-pulse {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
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
            border-color: #3b82f6 !important;
            /* Blue for SAR */
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.8) !important;
        }

        .hiker-avatar-marker.officer {
            border-color: #8b5cf6 !important;
            /* Purple for Officer */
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
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            border: 1px solid #cbd5e1;
            z-index: 10;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- DATA ---
            var rawSignals = [];
            var selectedGunung = {!! $selectedGunung ? json_encode($selectedGunung) : 'null' !!};
            var hazardZones = {!! json_encode($hazardZones) !!};
            var allGunungs = @json($allGunungs);
            var initialJalurs = @json($jalurs); // GPX trails from DB for selected mountain

            // --- GLOBAL STATE ---
            window.isMapMoving = false;
            var hikers = {};
            var hikerMarkers = {}; // Store MapLibre HTML Markers
            var currentInspectorId = null;

            // --- SOS STATE ---
            var alarmEnabled = localStorage.getItem('mountrack_alarm_enabled') === '1';
            var alarmMuted = false;
            var quietMode = localStorage.getItem('mountrack_quiet_mode') === '1';
            var desktopNotifyEnabled = localStorage.getItem('mountrack_desktop_notify') === '1';
            var pendingSeen = new Set();
            var highRiskSeen = new Set();
            var sosAlarmAudio = document.getElementById('sosAlarmAudio');
            var enableAlarmSoundBtn = document.getElementById('enableAlarmSoundBtn');
            var muteAlarmBtn = document.getElementById('muteAlarmBtn');
            var quietModeBtn = document.getElementById('quietModeBtn');
            var desktopNotifyBtn = document.getElementById('desktopNotifyBtn');
            var hbSignalsEl = document.getElementById('hbSignals');
            var hbSosEl = document.getElementById('hbSos');
            var hbRisksEl = document.getElementById('hbRisks');

            var heartbeat = {
                signalsOkAt: 0,
                sosOkAt: 0,
                risksOkAt: 0,
                signalsErrAt: 0,
                sosErrAt: 0,
                risksErrAt: 0,
            };

            function setHeartbeat(kind, ok) {
                var now = Date.now();
                if (kind === 'signals') {
                    if (ok) heartbeat.signalsOkAt = now; else heartbeat.signalsErrAt = now;
                } else if (kind === 'sos') {
                    if (ok) heartbeat.sosOkAt = now; else heartbeat.sosErrAt = now;
                } else if (kind === 'risks') {
                    if (ok) heartbeat.risksOkAt = now; else heartbeat.risksErrAt = now;
                }
            }

            function fmtAge(ts) {
                if (!ts) return '--';
                var s = Math.floor((Date.now() - ts) / 1000);
                if (s < 60) return s + 's';
                var m = Math.floor(s / 60);
                return m + 'm';
            }

            function updateHeartbeatPills() {
                if (hbSignalsEl) {
                    var ok = heartbeat.signalsOkAt && (Date.now() - heartbeat.signalsOkAt) < 15000;
                    hbSignalsEl.className = 'badge ' + (ok ? 'bg-success' : 'bg-secondary');
                    hbSignalsEl.textContent = 'SIG ' + fmtAge(heartbeat.signalsOkAt);
                }
                if (hbSosEl) {
                    var ok2 = heartbeat.sosOkAt && (Date.now() - heartbeat.sosOkAt) < 15000;
                    hbSosEl.className = 'badge ' + (ok2 ? 'bg-danger' : 'bg-secondary');
                    hbSosEl.textContent = 'SOS ' + fmtAge(heartbeat.sosOkAt);
                }
                if (hbRisksEl) {
                    var ok3 = heartbeat.risksOkAt && (Date.now() - heartbeat.risksOkAt) < 15000;
                    hbRisksEl.className = 'badge ' + (ok3 ? 'bg-warning text-dark' : 'bg-secondary');
                    hbRisksEl.textContent = 'RISK ' + fmtAge(heartbeat.risksOkAt);
                }
            }

            function updateQuietButton() {
                if (!quietModeBtn) return;
                quietModeBtn.classList.toggle('btn-secondary', quietMode);
                quietModeBtn.classList.toggle('btn-outline-secondary', !quietMode);
                quietModeBtn.innerHTML = quietMode
                    ? '<i class="fas fa-moon me-1"></i>Quiet ON'
                    : '<i class="fas fa-moon me-1"></i>Quiet';
            }

            function updateNotifyButton() {
                if (!desktopNotifyBtn) return;
                var supported = ('Notification' in window);
                if (!supported) {
                    desktopNotifyBtn.disabled = true;
                    desktopNotifyBtn.title = 'Desktop notification not supported in this browser';
                    return;
                }
                var allowed = Notification.permission === 'granted';
                desktopNotifyBtn.classList.toggle('btn-info', desktopNotifyEnabled && allowed);
                desktopNotifyBtn.classList.toggle('btn-outline-info', !(desktopNotifyEnabled && allowed));
                desktopNotifyBtn.innerHTML = (desktopNotifyEnabled && allowed)
                    ? '<i class="fas fa-bell me-1"></i>Notify ON'
                    : '<i class="fas fa-bell me-1"></i>Notify';
            }

            function notifyOnce(key, title, body) {
                if (!desktopNotifyEnabled) return;
                if (!('Notification' in window)) return;
                if (Notification.permission !== 'granted') return;
                if (!window.__mountrackNotifySeen) window.__mountrackNotifySeen = new Set();
                if (window.__mountrackNotifySeen.has(key)) return;
                window.__mountrackNotifySeen.add(key);
                try {
                    new Notification(title, { body: body || '', silent: true });
                } catch (e) { }
            }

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
                try { sosAlarmAudio.pause(); sosAlarmAudio.currentTime = 0; } catch (e) { }
            }

            function playAlarmOnce() {
                if (!alarmEnabled || alarmMuted) return;
                try {
                    sosAlarmAudio.currentTime = 0;
                    const playPromise = sosAlarmAudio.play();
                    if (playPromise && typeof playPromise.catch === 'function') {
                        playPromise.catch(() => { });
                    }
                } catch (e) {
                    // If blocked by browser autoplay policy, admin needs to click Enable Alarm again.
                }
            }

            function playAlarmFor(level) {
                // Quiet mode: only ring for high-severity.
                if (quietMode && level !== 'high') return;
                playAlarmOnce();
            }

            function playSosAudio(url, btn) {
                var audio = new Audio(url);
                audio.onended = function() {
                    btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman Suara';
                    btn.disabled = false;
                };
                audio.onerror = function() {
                    btn.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Gagal Putar';
                    btn.disabled = false;
                    setTimeout(function() {
                        btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman Suara';
                    }, 3000);
                };
                btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memutar...';
                btn.disabled = true;
                audio.play().then(function() {
                    btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
                    btn.onclick = function() { audio.pause(); audio.currentTime = 0; btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman Suara'; btn.disabled = false; btn.onclick = function() { playSosAudio(url, btn); }; };
                }).catch(function() {
                    btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman Suara';
                    btn.disabled = false;
                });
            }

            enableAlarmSoundBtn.addEventListener('click', async function () {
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

            muteAlarmBtn.addEventListener('click', function () {
                alarmMuted = true;
                stopAlarm();
            });

            if (quietModeBtn) {
                quietModeBtn.addEventListener('click', function () {
                    quietMode = !quietMode;
                    localStorage.setItem('mountrack_quiet_mode', quietMode ? '1' : '0');
                    updateQuietButton();
                });
                updateQuietButton();
            }

            if (desktopNotifyBtn) {
                desktopNotifyBtn.addEventListener('click', async function () {
                    if (!('Notification' in window)) return;
                    desktopNotifyEnabled = !desktopNotifyEnabled;
                    localStorage.setItem('mountrack_desktop_notify', desktopNotifyEnabled ? '1' : '0');
                    if (desktopNotifyEnabled && Notification.permission === 'default') {
                        try { await Notification.requestPermission(); } catch (e) { }
                    }
                    updateNotifyButton();
                });
                updateNotifyButton();
            }

            updateAlarmButtons();
            updateHeartbeatPills();
            setInterval(updateHeartbeatPills, 1000);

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

            var DEFAULT_MAP_CENTER = [118.0149, -2.5489]; // Indonesia [lng, lat]

            function sanitizeMapCenter(lng, lat) {
                var lngNum = parseFloat(lng);
                var latNum = parseFloat(lat);
                if (!isFinite(lngNum) || !isFinite(latNum)) return null;
                if (latNum < -90 || latNum > 90 || lngNum < -180 || lngNum > 180) return null;
                return [lngNum, latNum];
            }

            // Determine initial map center and zoom based on role and assignment
            var initialCenter = DEFAULT_MAP_CENTER.slice();
            var initialZoom = 5;
            var initialPitch = 0;
            var initialBearing = 0;

            // If officer/SAR with assigned mountain, focus on their mountain
            if ((userRole === 'officer' || userRole === 'sar') && userGunung) {
                var officerCenter = sanitizeMapCenter(userGunung.longitude, userGunung.latitude);
                if (officerCenter) {
                    initialCenter = officerCenter;
                    initialZoom = 12;
                    initialPitch = 60;
                    initialBearing = -20;
                }
            }
            // If selectedGunung from filter, use that
            else if (selectedGunung) {
                var filterCenter = sanitizeMapCenter(selectedGunung.longitude, selectedGunung.latitude);
                if (filterCenter) {
                    initialCenter = filterCenter;
                    initialZoom = 13;
                    initialPitch = 60;
                    initialBearing = -20;
                }
            }

            var map;
            var mapTileErrorShown = false;

            function showMapTileWarning(message) {
                if (mapTileErrorShown) return;
                mapTileErrorShown = true;
                var mapEl = document.getElementById('signalMap');
                if (!mapEl) return;
                var banner = document.createElement('div');
                banner.id = 'signalMapTileWarning';
                banner.style.cssText = 'position:absolute;bottom:12px;left:12px;right:12px;z-index:6;background:rgba(15,23,42,0.92);color:#fbbf24;border:1px solid rgba(251,191,36,0.4);border-radius:8px;padding:10px 12px;font-size:12px;';
                banner.innerHTML = '<i class="fas fa-map me-2"></i><strong>Peta dasar gagal dimuat.</strong> ' + (message || 'Periksa koneksi internet atau firewall tile server.');
                if (mapEl.parentElement) {
                    mapEl.parentElement.appendChild(banner);
                }
            }

            if (typeof maplibregl === 'undefined') {
                console.error('[Signal] maplibregl tidak tersedia — pastikan layout adventure memuat MapLibre.');
                var mapHost = document.getElementById('signalMap');
                if (mapHost) {
                    mapHost.innerHTML = '<div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#0f172a;color:#ef4444;padding:20px;text-align:center;"><h5>MapLibre tidak dimuat</h5><small style="color:#94a3b8;">Refresh halaman atau cek blokir CDN unpkg.</small></div>';
                }
            }

            try {
                if (typeof maplibregl === 'undefined') throw new Error('maplibregl tidak tersedia');

                map = new maplibregl.Map({
                    container: 'signalMap',
                    style: {
                        "version": 8,
                        "sources": {
                            "osm": {
                                "type": "raster",
                                "tiles": [
                                    "https://a.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}@2x.png",
                                    "https://b.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}@2x.png",
                                    "https://c.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}@2x.png"
                                ],
                                "tileSize": 256,
                                "attribution": "&copy; OpenStreetMap contributors &copy; CARTO",
                                "maxzoom": 19
                            },
                            "esri-satellite": {
                                "type": "raster",
                                "tiles": ["https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}"],
                                "tileSize": 256
                            },
                            "esri-labels": {
                                "type": "raster",
                                "tiles": ["https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}"],
                                "tileSize": 256
                            }
                        },
                        "layers": [
                            { "id": "osm-base", "type": "raster", "source": "osm" },
                            { "id": "sat-overlay", "type": "raster", "source": "esri-satellite", "paint": { "raster-opacity": 0.85 } },
                            { "id": "label-overlay", "type": "raster", "source": "esri-labels" }
                        ]
                    },
                    center: initialCenter,
                    zoom: initialZoom,
                    pitch: initialPitch,
                    bearing: initialBearing,
                    maxPitch: 85,
                    dragRotate: true,
                    touchZoomRotate: true,
                    antialias: true,
                    failIfMajorPerformanceCaveat: false
                });

                map.addControl(new maplibregl.NavigationControl(), 'top-right');
                map.addControl(new maplibregl.FullscreenControl(), 'top-right');
                map.addControl(new maplibregl.GeolocateControl({
                    positionOptions: { enableHighAccuracy: true },
                    trackUserLocation: true
                }), 'top-right');
                console.log('[Signal] MapLibre Map object created ✅ container:', document.getElementById('signalMap'));
            } catch (mapInitError) {
                console.error('[Signal] FATAL: Map init failed:', mapInitError);
                var mapEl = document.getElementById('signalMap');
                if (mapEl) {
                    mapEl.innerHTML = '<div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#0f172a;color:#ef4444;padding:20px;text-align:center;">' +
                        '<i class="fas fa-exclamation-triangle fa-3x mb-3"></i>' +
                        '<h5>Map Init Error</h5>' +
                        '<small style="color:#94a3b8;">' + mapInitError.message + '</small>' +
                        '</div>';
                }
            }

            // Confirm map init
            console.log('[Signal] MapLibre Map object created, waiting for load event...');

            if (map) {
                map.on('error', (e) => {
                    var msg = e.error ? e.error.message : JSON.stringify(e);
                    console.warn("[Signal] MapLibre Error:", msg);
                    if (e.sourceId === 'osm' || e.sourceId === 'esri-satellite' || e.sourceId === 'esri-labels' || !e.sourceId) {
                        showMapTileWarning(msg);
                    }
                });

                map.on('styledata', () => {
                    console.log('[Signal] Style data loaded');
                });
            }

            function isMapReady() {
                try {
                    return !!(map && map.isStyleLoaded());
                } catch (e) {
                    return false;
                }
            }

            if (map) {
                map.on('movestart', () => { isMapMoving = true; });
                map.on('moveend', () => { setTimeout(() => { isMapMoving = false; }, 500); });
            }

            // --- LOAD EVENT ---
            if (map) map.on('load', function () {
                console.log('[Signal] Map load event fired ✅');

                try {
                    map.resize();
                    setTimeout(function () { map.resize(); }, 200);
                    setTimeout(function () { map.resize(); }, 800);
                } catch (resizeErr) {
                    console.warn('[Signal] map.resize failed:', resizeErr);
                }

                // 1. ADD OFFICIAL TRAIL(S) from GPX DB — supports all mountains
                // Render trails from DB jalur GPX data on initial load
                if (initialJalurs && initialJalurs.length > 0) {
                    renderTrails(initialJalurs);
                }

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

                // 1.5 ADD TACTICAL GRID (For "Command Center" feel when empty)
                function generateGrid() {
                    const features = [];
                    for (let lng = 95; lng <= 141; lng += 1) {
                        features.push({ 'type': 'Feature', 'geometry': { 'type': 'LineString', 'coordinates': [[lng, -11], [lng, 6]] } });
                    }
                    for (let lat = -11; lat <= 6; lat += 1) {
                        features.push({ 'type': 'Feature', 'geometry': { 'type': 'LineString', 'coordinates': [[95, lat], [141, lat]] } });
                    }
                    return { 'type': 'FeatureCollection', 'features': features };
                }

                map.addSource('tactical-grid', {
                    'type': 'geojson',
                    'data': generateGrid()
                });
                map.addLayer({
                    'id': 'tactical-grid-layer',
                    'type': 'line',
                    'source': 'tactical-grid',
                    'paint': { 'line-color': 'rgba(0, 212, 255, 0.1)', 'line-width': 1 }
                });

                // 3.5 ADD 3D TERRAIN (CONTOURS)
                map.addSource('terrain', {
                    type: 'raster-dem',
                    tiles: ['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
                    encoding: 'terrarium',
                    tileSize: 256
                });
                map.setTerrain({ source: 'terrain', exaggeration: 1.5 });

                // 2.5 ADD GLOBAL MOUNTAIN MARKERS (RED & GLOWING)
                if (typeof allGunungs !== 'undefined' && allGunungs.length > 0) {
                    allGunungs.forEach(function (g) {
                        if (g.latitude && g.longitude) {
                            // 1. Create Marker Element
                            var el = document.createElement('div');
                            el.className = 'mountain-marker-glowing';
                            el.style.backgroundColor = '#ef4444';
                            el.style.width = '12px';
                            el.style.height = '12px';
                            el.style.borderRadius = '50%';
                            el.style.border = '2px solid white';
                            el.style.boxShadow = '0 0 20px rgba(239, 68, 68, 0.8), 0 0 40px rgba(239, 68, 68, 0.4)';
                            el.style.cursor = 'pointer';

                            // 2. Add Marker to Map
                            new maplibregl.Marker(el)
                                .setLngLat([parseFloat(g.longitude), parseFloat(g.latitude)])
                                .setPopup(new maplibregl.Popup({ offset: 25 })
                                    .setHTML(`
                                        <div class="p-2" style="min-width: 180px; color: #000;">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-danger rounded-circle p-1 me-2"><i class="fas fa-mountain text-white" style="font-size: 10px;"></i></div>
                                                <h6 class="mb-0 fw-bold">${g.nama_gunung}</h6>
                                            </div>
                                            <div class="small text-muted mb-2">
                                                <i class="fas fa-arrows-alt-v me-1"></i> ${g.tinggi_mdpl} mdpl<br>
                                                <i class="fas fa-map-marker-alt me-1"></i> ${g.lokasi || 'Unknown Location'}
                                            </div>
                                            <a href="/monitoring/signal?gunung_id=${g.id}" class="btn btn-sm btn-danger w-100 text-white fw-bold shadow-sm">
                                                <i class="fas fa-crosshairs me-1"></i> MASUKI AREA
                                            </a>
                                        </div>
                                    `))
                                .addTo(map);

                            // 3. Add Label
                            var labelEl = document.createElement('div');
                            labelEl.className = 'mountain-label';
                            labelEl.innerHTML = `<div class="px-2 py-1 rounded text-white fw-bold shadow-lg" style="font-size: 0.7rem; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(4px); white-space: nowrap; pointer-events: none; letter-spacing: 1px; text-transform: uppercase;">${g.nama_gunung}</div>`;

                            new maplibregl.Marker({
                                element: labelEl,
                                offset: [0, 15],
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
                setInterval(function () {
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
                    const options = {
                        steps: 64, units: 'kilometers', properties: {
                            id: z.id,
                            name: z.name,
                            type: z.type,
                            description: z.description,
                            radius: z.radius_meter
                        }
                    };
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

            function clearFocusedTrail() {
                if (!isMapReady()) return;
                if (map.getSource('focused-hiker-trail')) {
                    map.getSource('focused-hiker-trail').setData({
                        'type': 'FeatureCollection',
                        'features': []
                    });
                }
            }

            function syncFocusedTrail() {
                if (!isMapReady()) return;

                var showTrails = document.getElementById('filterTrails') ? document.getElementById('filterTrails').checked : false;
                if (!showTrails || !currentInspectorId) {
                    clearFocusedTrail();
                    return;
                }

                var selectedSignal = rawSignals.find(function (sig) {
                    return String(sig.user_id) === String(currentInspectorId);
                });

                if (!selectedSignal || !selectedSignal.history || selectedSignal.history.length < 2) {
                    clearFocusedTrail();
                    return;
                }

                var roleClass = (selectedSignal.user && selectedSignal.user.role) ? selectedSignal.user.role : 'hiker';
                var pathColor = '#10b981';
                if (selectedSignal.sos_active) pathColor = '#ef4444';
                else if (roleClass === 'sar') pathColor = '#3b82f6';
                else if (roleClass === 'officer') pathColor = '#8b5cf6';

                var coordinates = selectedSignal.history.map(function (pt) {
                    return [pt.lng, pt.lat];
                });

                var data = {
                    'type': 'Feature',
                    'geometry': { 'type': 'LineString', 'coordinates': coordinates }
                };

                if (map.getSource('focused-hiker-trail')) {
                    map.getSource('focused-hiker-trail').setData(data);
                    if (map.getLayer('focused-hiker-trail-line')) {
                        map.setPaintProperty('focused-hiker-trail-line', 'line-color', pathColor);
                        map.setLayoutProperty('focused-hiker-trail-line', 'visibility', 'visible');
                    }
                    return;
                }

                map.addSource('focused-hiker-trail', {
                    'type': 'geojson',
                    'data': data
                });
                map.addLayer({
                    'id': 'focused-hiker-trail-line',
                    'type': 'line',
                    'source': 'focused-hiker-trail',
                    'layout': { 'line-join': 'round', 'line-cap': 'round', 'visibility': 'visible' },
                    'paint': {
                        'line-color': pathColor,
                        'line-width': 4,
                        'line-opacity': 0.7,
                        'line-dasharray': [1, 2]
                    }
                });
            }

            window.closeHikerInspector = function () {
                currentInspectorId = null;
                var inspector = document.getElementById('hikerInspector');
                if (inspector) inspector.classList.add('d-none');
                clearFocusedTrail();
            };

            // --- REAL-TIME POLLING ---
            function getActiveGunungId() {
                if (selectedGunung && selectedGunung.id) return selectedGunung.id;
                if (activeGunung && activeGunung.id) return activeGunung.id;
                const fromQuery = new URLSearchParams(window.location.search).get('gunung_id');
                return fromQuery || '';
            }

            // --- ULTRALIGHT UNIFIED HEARTBEAT ---
            function runUnifiedHeartbeat() {
                if (isMapMoving) return;

                var gunId = getActiveGunungId();
                fetch(`/monitoring/heartbeat?gunung_id=${gunId}&t=${Date.now()}`)
                    .then(response => response.json())
                    .then(payload => {
                        if (!payload || !payload.success) return;

                        // 1. Update Signals & Map Markers
                        processSignalsData(payload.signals || []);

                        // 2. Update SOS Alerts
                        processSosData(payload.sos || []);

                        // 3. Update Risks
                        processRisksData(payload.risks || []);

                        // 4. Update Duty Logs
                        processDutyLogsData(payload.dutyLogs || []);

                        // Update heartbeat indicators
                        setHeartbeat('signals', true);
                        setHeartbeat('sos', true);
                        setHeartbeat('risks', true);
                    })
                    .catch(err => {
                        console.error("Heartbeat error:", err);
                        setHeartbeat('signals', false);
                        setHeartbeat('sos', false);
                        setHeartbeat('risks', false);
                    });
            }

            function processSignalsData(data) {
                const mapReady = isMapReady();
                rawSignals = data;
                var activeIds = new Set();

                data.forEach(s => {
                    var lastSeen = new Date(s.active_at || s.created_at);
                    var now = new Date();
                    var isOnline = (now - lastSeen) < HIKER_ONLINE_MAX_MS;
                    var stateClass = isOnline ? 'online' : 'offline';
                    var roleClass = (s.user && s.user.role) ? s.user.role : 'hiker';
                    var isResponder = roleClass === 'sar' || roleClass === 'officer';

                    var filterH = document.getElementById('filterHikers');
                    var filterR = document.getElementById('filterResponders');
                    var showHikers = filterH ? filterH.checked : true;
                    var showResponders = filterR ? filterR.checked : true;
                    var shouldShow = (isResponder && showResponders) || (!isResponder && showHikers);

                    if (!hikers[s.user_id]) hikers[s.user_id] = {};
                    hikers[s.user_id].lng = parseFloat(s.longitude);
                    hikers[s.user_id].lat = parseFloat(s.latitude);
                    hikers[s.user_id].status = isOnline ? 'Online' : 'Offline';
                    hikers[s.user_id].name = s.user ? (s.user.name || s.user.username) : 'Pendaki';
                    hikers[s.user_id].lastSeen = lastSeen;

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

                    if (hikerMarkers[s.user_id]) {
                        hikerMarkers[s.user_id].marker.setLngLat([parseFloat(s.longitude), parseFloat(s.latitude)]);
                        var el = hikerMarkers[s.user_id].element;
                        var extraClasses = (s.status && s.status.toUpperCase() === 'SUMMIT') ? ' summit' : '';
                        el.className = 'hiker-avatar-marker ' + stateClass + ' ' + roleClass + extraClasses;
                        el.innerHTML = isOnline ? '' : `<div class="hiker-badge-lkp">LKP</div>`;
                        el.style.display = shouldShow ? 'block' : 'none';
                        el._hikerData = hikerData;
                    } else {
                        var el = document.createElement('div');
                        var extraClasses = (s.status && s.status.toUpperCase() === 'SUMMIT') ? ' summit' : '';
                        el.className = 'hiker-avatar-marker ' + stateClass + ' ' + roleClass + extraClasses;
                        el.style.display = shouldShow ? 'block' : 'none';

                        if (roleClass === 'sar' || roleClass === 'officer') {
                            var badge = document.createElement('div');
                            badge.className = 'responder-badge';
                            badge.innerHTML = roleClass === 'sar' ? '<i class="fas fa-helicopter"></i>' : '<i class="fas fa-user-shield"></i>';
                            el.appendChild(badge);
                        }

                        var avatarUrl = normalizeAvatarUrl(
                            s.user && (s.user.avatar_url || s.user.avatar) ? (s.user.avatar_url || s.user.avatar) : null,
                            hikers[s.user_id].name
                        );
                        el.style.backgroundImage = `url('${avatarUrl}')`;
                        el.innerHTML = isOnline ? '' : `<div class="hiker-badge-lkp">LKP</div>`;
                        el._hikerData = hikerData;
                        el.addEventListener('click', function (e) {
                            e.stopPropagation();
                            inspectHiker(this._hikerData);
                        });

                        var marker = new maplibregl.Marker({ element: el })
                            .setLngLat([parseFloat(s.longitude), parseFloat(s.latitude)])
                            .addTo(map);

                        hikerMarkers[s.user_id] = { marker: marker, element: el };
                    }
                });

                if (mapReady) {
                    Object.keys(hikerMarkers).forEach(id => {
                        if (!activeIds.has(parseInt(id))) {
                            hikerMarkers[id].marker.remove();
                            delete hikerMarkers[id];
                        }
                    });
                }

                if (currentInspectorId) {
                    var updatedHiker = data.find(s => String(s.user_id) === String(currentInspectorId));
                    if (updatedHiker) {
                        inspectHiker({
                            user: updatedHiker.user,
                            user_id: updatedHiker.user_id,
                            altitude: updatedHiker.altitude,
                            battery_level: updatedHiker.battery_level,
                            latitude: updatedHiker.latitude,
                            longitude: updatedHiker.longitude,
                            active_at: updatedHiker.active_at || updatedHiker.created_at
                        }, false);
                    } else {
                        closeHikerInspector();
                    }
                }

                syncFocusedTrail();
                renderLiveHikerList(data);
                updateHikerCounters(data);
            }

            function processSosData(data) {
                // Update map SOS source
                var features = data.map(sos => ({
                    'type': 'Feature',
                    'geometry': { 'type': 'Point', 'coordinates': [parseFloat(sos.longitude), parseFloat(sos.latitude)] },
                    'properties': {
                        'id': sos.id,
                        'user': normalizeSosDisplayName(sos),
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
                    playAlarmFor('high');
                    notifyOnce('sos:new', 'Mountrack SOS', 'Ada SOS pending baru.');
                }

                if (pendingNow.length === 0) stopAlarm();

                renderSosList(data);

                if (data.length > 0) {
                    updateSosEmergencyHud(data[0]);
                } else {
                    closeSosOverlay();
                }
            }

            function processRisksData(data) {
                var alertPanel = document.getElementById('geofenceAlerts');
                if (!alertPanel) return;

                // Note: AI status is now hardcoded for simplicity in demo, or we could pass it from backend
                const aiHint = '<div class="text-center py-2 text-white-50 small">AI Risk Monitoring: ACTIVE</div>';
                const searchZoneFeatures = [];

                if (!data || Object.keys(data).length === 0) {
                    alertPanel.innerHTML = aiHint + '<div class="text-center py-3 text-white-50 small">Semua pendaki dalam kondisi aman. Kondisi sistem: Optimal.</div>';
                    if (isMapReady() && map.getSource('search-zones')) map.getSource('search-zones').setData({ 'type': 'FeatureCollection', 'features': [] });
                    return;
                }

                let html = '';
                let hasHighRisk = false;

                for (const [userId, risks] of Object.entries(data)) {
                    risks.forEach(risk => {
                        const levelClass = risk.level === 'high' ? 'danger' : 'warning';
                        if (risk.level === 'high') hasHighRisk = true;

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
                            <button class="btn btn-xs btn-outline-light w-100 mt-2 py-0" style="font-size: 9px;" onclick="focusHiker('${userId}', ${risk.longitude}, ${risk.latitude})">LACAK TARGET</button>
                        </div>
                        `;

                        // PSAR Search Zone logic
                        if (risk.type === 'SINYAL HILANG') {
                            const s = rawSignals.find(sig => String(sig.user_id) === String(userId));
                            if (s && typeof turf !== 'undefined') {
                                const radiusKm = risk.probability_radius_km || 0.5;
                                const innerBuffer = turf.buffer(turf.point([parseFloat(s.longitude), parseFloat(s.latitude)]), radiusKm, { units: 'kilometers' });
                                searchZoneFeatures.push(innerBuffer);
                            }
                        }
                    });
                }
                alertPanel.innerHTML = aiHint + html;

                if (hasHighRisk && !alarmMuted) playAlarmFor('high');

                if (isMapReady() && map.getSource('search-zones')) {
                    map.getSource('search-zones').setData({
                        'type': 'FeatureCollection',
                        'features': searchZoneFeatures
                    });
                }
            }

            function processDutyLogsData(logs) {
                const container = document.querySelector('#duty-logs .timeline-sm');
                if (!container) return;

                if (!logs || logs.length === 0) {
                    container.innerHTML = `<div class="text-center py-3 text-white-50 small">Belum ada log tugas.</div>`;
                    return;
                }

                container.innerHTML = logs.map(log => `
                    <div class="duty-log-item mb-3">
                        <div class="d-flex justify-content-between">
                            <strong class="text-white small">${log.user_name}</strong>
                            <small class="text-white-50" style="font-size: 9px;">${log.time_ago}</small>
                        </div>
                        <div class="text-white-50 small">${log.notes}</div>
                    </div>
                `).join('');
            }

            // --- STUBS ---
            function refreshSignals() { runUnifiedHeartbeat(); }
            function refreshSos() { /* Part of heartbeat */ }
            function refreshRisks() { /* Part of heartbeat */ }
            function refreshDutyLogs() { /* Part of heartbeat */ }

            // --- RENDER UTILS ---
            window.currentTrailLayers = window.currentTrailLayers || [];

            function renderTrails(jalurs) {
                if (!isMapReady()) return;

                // Clear existing trail layers & sources
                window.currentTrailLayers.forEach(id => {
                    if (map.getLayer(id)) map.removeLayer(id);
                    if (map.getSource(id)) map.removeSource(id);
                });
                window.currentTrailLayers = [];

                if (!jalurs || jalurs.length === 0) return;

                jalurs.forEach((jalur, index) => {
                    try {
                        let pathData = typeof jalur.path_json === 'string' ? JSON.parse(jalur.path_json) : jalur.path_json;
                        if (!pathData) return;

                        // Normalise berbagai format path_json ke plain array of [lng, lat]
                        let rawCoords = null;

                        if (pathData.type === 'FeatureCollection' && Array.isArray(pathData.features)) {
                            // Format: { type: "FeatureCollection", features: [{ geometry: { type: "LineString", coordinates: [...] } }] }
                            const lineFeature = pathData.features.find(f => f.geometry && f.geometry.type === 'LineString');
                            rawCoords = lineFeature ? lineFeature.geometry.coordinates : null;
                        } else if (pathData.type === 'Feature' && pathData.geometry) {
                            // Format: { type: "Feature", geometry: { type: "LineString", coordinates: [...] } }
                            rawCoords = pathData.geometry.coordinates ?? null;
                        } else if (pathData.type === 'LineString' && Array.isArray(pathData.coordinates)) {
                            // Format: { type: "LineString", coordinates: [...] }
                            rawCoords = pathData.coordinates;
                        } else if (Array.isArray(pathData)) {
                            // Format: plain array of coords
                            rawCoords = pathData;
                        }

                        if (!rawCoords || !Array.isArray(rawCoords) || rawCoords.length < 2) return;

                        const formattedPath = rawCoords.map(point => {
                            if (Array.isArray(point)) {
                                // GeoJSON standard: [lng, lat] — longitude biasanya > 90 untuk Indonesia
                                // Koordinat Indonesia: lat antara -11 s/d 6, lng antara 95 s/d 141
                                const a = parseFloat(point[0]);
                                const b = parseFloat(point[1]);
                                // Jika point[0] dalam range longitude Indonesia (95-141), sudah benar [lng, lat]
                                if (a >= 95 && a <= 141) return [a, b];
                                // Jika point[1] dalam range longitude Indonesia, swap
                                if (b >= 95 && b <= 141) return [b, a];
                                // Fallback: pakai as-is
                                return [a, b];
                            } else if (point && point.lat !== undefined && point.lng !== undefined) {
                                return [parseFloat(point.lng), parseFloat(point.lat)];
                            } else if (point && point.latitude !== undefined && point.longitude !== undefined) {
                                return [parseFloat(point.longitude), parseFloat(point.latitude)];
                            }
                            return null;
                        }).filter(p => p !== null);

                        const sourceId = 'trail-source-' + jalur.id;
                        const layerId = 'trail-layer-' + jalur.id;
                        const glowId = 'trail-glow-' + jalur.id;

                        map.addSource(sourceId, {
                            'type': 'geojson',
                            'data': {
                                'type': 'Feature',
                                'geometry': { 'type': 'LineString', 'coordinates': formattedPath }
                            }
                        });

                        map.addLayer({
                            'id': glowId,
                            'type': 'line',
                            'source': sourceId,
                            'layout': { 'line-join': 'round', 'line-cap': 'round' },
                            'paint': {
                                'line-color': '#10B981',
                                'line-width': 8,
                                'line-opacity': 0.15
                            }
                        });

                        map.addLayer({
                            'id': layerId,
                            'type': 'line',
                            'source': sourceId,
                            'layout': { 'line-join': 'round', 'line-cap': 'round' },
                            'paint': {
                                'line-color': '#10B981',
                                'line-width': 3,
                                'line-opacity': 0.8,
                                'line-dasharray': [2, 1]
                            }
                        });

                        window.currentTrailLayers.push(layerId, glowId, sourceId);
                    } catch (e) {
                        console.error('Error rendering GPX path:', e);
                    }
                });
            }

            function syncFocusedTrail() {
                if (!isMapReady()) return;
                var gunId = getActiveGunungId();
                if (!gunId) return;

                fetch(`/api/monitoring/trails?gunung_id=${gunId}`)
                    .then(r => r.json())
                    .then(payload => {
                        if (payload.success) renderTrails(payload.data);
                    })
                    .catch(err => console.error('Error syncing trails:', err));
            }



            function updateHikerCounters(data) {
                const counts = { safe: 0, caution: 0, sos: 0 };
                data.forEach(s => {
                    const lastSeen = new Date(s.active_at || s.created_at);
                    const isOnline = (new Date() - lastSeen) < HIKER_ONLINE_MAX_MS;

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
                    list.innerHTML = `
                        <div class="empty-state-card text-center my-4">
                            <div class="mb-3">
                                <i class="fas fa-satellite-dish fa-3x text-info animate-pulse"></i>
                            </div>
                            <h6 class="text-white fw-bold mb-1">Radar Aktif & Memindai</h6>
                            <p class="text-white-50 px-4" style="font-size: 0.75rem;">Radius monitor bersih dari gangguan. Menunggu transmisi data telemetri berikutnya secara real-time.</p>
                        </div>`;
                    return;
                }

                list.innerHTML = data.map(s => {
                    const name = s.user ? (s.user.name || s.user.username) : 'Hiker';
                    const lastSeen = new Date(s.active_at || s.created_at);
                    const isOnline = (new Date() - lastSeen) < HIKER_ONLINE_MAX_MS;
                    const lastSeenLabel = formatLastSeenHuman(lastSeen);
                    const onlineLabel = isOnline ? 'Online (&lt;12 mnt)' : 'Terakhir ' + lastSeenLabel;
                    let statusColor = '#10b981';

                    if (s.sos_active) statusColor = '#ef4444';
                    else if (s.user && s.user.current_manifest && s.user.current_manifest.status === 'overdue') statusColor = '#ef4444';
                    else if (!isOnline) statusColor = '#64748b';
                    else if (s.battery_level < 20) statusColor = '#f59e0b';

                    const avatarUrl = normalizeAvatarUrl(s.user ? (s.user.avatar_url || s.user.avatar) : null, name);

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
                                <div class="text-white-50 mt-1" style="font-size:0.6rem;"><i class="fas fa-clock me-1"></i>${onlineLabel}</div>
                            </div>
                        </div>`;
                }).join('');

                // 🔍 Re-apply search filter
                const searchQuery = document.getElementById('hikerSearchInput')?.value.toLowerCase();
                if (searchQuery) {
                    list.querySelectorAll('.hiker-item').forEach(item => {
                        const name = item.querySelector('.fw-bold').innerText.toLowerCase();
                        item.style.display = name.includes(searchQuery) ? 'flex' : 'none';
                    });
                }
            }

            // 🔍 GLOBAL SEARCH LISTENER
            document.addEventListener('input', function (e) {
                if (e.target && e.target.id === 'hikerSearchInput') {
                    const query = e.target.value.toLowerCase();
                    document.querySelectorAll('#live-hiker-list .hiker-item').forEach(item => {
                        const name = item.querySelector('.fw-bold').innerText.toLowerCase();
                        item.style.display = name.includes(query) ? 'flex' : 'none';
                    });
                }
            });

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
                    var uname = normalizeSosDisplayName(sos);
                    var gname = sos.gunung_name ? sos.gunung_name : 'Unknown';
                    var audioHtml = sos.audio_note
                        ? `<button class="btn btn-sm btn-outline-light mt-1 me-1" onclick="playSosAudio('${sos.audio_note}', this)"><i class="fas fa-play me-1"></i> Rekaman Suara</button>`
                        : '';
                    var altHtml = sos.altitude
                        ? ` <span class="text-white-50 small"><i class="fas fa-arrow-up"></i> ${sos.altitude}m</span>`
                        : '';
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
                                <i class="fas fa-map-marker-alt me-1"></i> ${gname}${altHtml}<br>
                                <i class="fas fa-quote-left me-1"></i> ${msg}
                            </div>
                            ${audioHtml}
                            <button class="btn btn-sm btn-danger w-100 mt-1" onclick="flyToLoc(${sos.longitude}, ${sos.latitude}, true)">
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
                        setHeartbeat('sos', true);
                        if (!payload || payload.success !== true) return;
                        var data = payload.data || [];

                        // Update map SOS source
                        var features = data.map(sos => ({
                            'type': 'Feature',
                            'geometry': { 'type': 'Point', 'coordinates': [parseFloat(sos.longitude), parseFloat(sos.latitude)] },
                            'properties': {
                                'id': sos.id,
                                'user': normalizeSosDisplayName(sos),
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
                            playAlarmFor('high');
                            notifyOnce('sos:new', 'Mountrack SOS', 'Ada SOS pending baru. Buka Command Center untuk detail.');
                        }

                        // Stop alarm if no pending exists anymore
                        if (pendingNow.length === 0) {
                            stopAlarm();
                        }

                        renderSosList(data);

                        if (data.length > 0) {
                            updateSosEmergencyHud(data[0]);
                        } else {
                            closeSosOverlay();
                        }
                    })
                    .catch(err => {
                        setHeartbeat('sos', false);
                        console.error('Error fetching sos', err);
                        renderSosList([]);
                        closeSosOverlay();
                    });
            }

            window.updateSosEmergencyHud = function (sos) {
                var overlay = document.getElementById('sosCommandOverlay');
                if (!overlay) return;

                if (overlay.classList.contains('d-none')) {
                    overlay.classList.remove('d-none');
                    overlay.style.opacity = '0';
                    setTimeout(function () {
                        overlay.style.transition = 'opacity 0.5s ease';
                        overlay.style.opacity = '1';
                        speakEmergencyAlert("Sinyal S O S terdeteksi dari pendaki " + (sos.user_name || ''));
                    }, 10);
                }

                var nameEl = document.getElementById('sosHudName');
                var locEl = document.getElementById('sosHudLoc');
                var battEl = document.getElementById('sosHudBattery');
                var avatarEl = document.getElementById('sosHudAvatar');
                var lockBtn = document.getElementById('sosLockBtn');

                if (nameEl) nameEl.innerText = sos.user_name || 'PENDAKI';
                if (locEl) locEl.innerText = sos.gunung_name || 'Lokasi Tidak Diketahui';
                if (battEl) battEl.innerText = (sos.battery_level || '--') + '%';

                if (avatarEl) {
                    if (sos.user_avatar) {
                        avatarEl.src = sos.user_avatar;
                    } else if (sos.user_gender) {
                        var defaultAva = (sos.user_gender === 'perempuan') ? '/assets/img/perempuan.png' : '/assets/img/laki_laki.png';
                        avatarEl.src = defaultAva;
                    }
                }

                if (lockBtn) {
                    lockBtn.onclick = function () {
                        if (typeof flyToLoc === 'function') {
                            flyToLoc(sos.longitude, sos.latitude, true);
                        }
                    };
                }
            };

            window.closeSosOverlay = function () {
                var overlay = document.getElementById('sosCommandOverlay');
                if (!overlay) return;

                overlay.style.opacity = '0';
                setTimeout(function () {
                    overlay.classList.add('d-none');
                    if (window.speechSynthesis) window.speechSynthesis.cancel();
                }, 300);
            };

            window.speakEmergencyAlert = function (message) {
                if ('speechSynthesis' in window) {
                    var msg = new SpeechSynthesisUtterance();
                    msg.text = message;
                    msg.lang = 'id-ID';
                    msg.rate = 0.9;
                    msg.pitch = 1.0;
                    window.speechSynthesis.speak(msg);
                }
            };

            function refreshDutyLogs() {
                var gunId = getActiveGunungId();
                fetch(`/monitoring/duty-log-data?gunung_id=${gunId}&t=${Date.now()}`)
                    .then(r => r.json())
                    .then(payload => {
                        if (!payload.success) return;
                        renderDutyLogs(payload.data);
                    })
                    .catch(err => console.error('Error fetching logs:', err));
            }

            function renderDutyLogs(logs) {
                const container = document.querySelector('#duty-logs .timeline-sm');
                if (!container) return;

                if (!logs || logs.length === 0) {
                    container.innerHTML = `
                            <div class="empty-state-card text-center my-4">
                                <div class="mb-3">
                                    <i class="fas fa-file-contract fa-3x text-info"></i>
                                </div>
                                <h6 class="text-white fw-bold mb-1">Log Harian Kosong</h6>
                                <p class="text-white-50 small px-3">Belum ada catatan tugas atau handover untuk shift hari ini.</p>
                                <button class="btn btn-xs btn-outline-primary mt-2" data-bs-toggle="modal" data-bs-target="#createDutyLogModal">
                                    <i class="fas fa-edit me-1"></i> Catat Log Pertama
                                </button>
                            </div>`;
                    return;
                }

                container.innerHTML = logs.map(log => {
                    const ringClass = log.shift_type === 'morning' ? 'ring-warning' : (log.shift_type === 'night' ? 'ring-indigo' : 'ring-primary');
                    const badgeClass = log.shift_type === 'morning' ? 'warning text-dark' : (log.shift_type === 'night' ? 'indigo' : 'primary');
                    const handoverHtml = log.handover_name ? `<span class="text-warning"><i class="fas fa-exchange-alt me-1"></i>To: ${log.handover_name}</span>` : '';
                    const avatarUrl = normalizeAvatarUrl(log.user_avatar, log.user_name);

                    return `
                            <div class="duty-log-item mb-4">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="avatar-ring-wrapper">
                                        <div class="avatar-ring ${ringClass}"></div>
                                        <img src="${avatarUrl}" class="rounded-circle log-avatar" alt="User">
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div>
                                                <span class="text-white fw-black small">${log.user_name}</span>
                                                <span class="ms-2 badge bg-${badgeClass} bg-opacity-25 extra-small border border-${log.shift_type === 'morning' ? 'warning' : (log.shift_type === 'night' ? 'indigo' : 'primary')} border-opacity-50">
                                                    ${log.shift_type.toUpperCase()}
                                                </span>
                                            </div>
                                            <small class="text-white-50 extra-small">${log.time_ago}</small>
                                        </div>
                                        <div class="log-notes text-white-50 small mb-2">
                                            <span class="text-white fw-bold me-1">Notes:</span>${log.notes}
                                        </div>
                                        <div class="d-flex gap-3 align-items-center extra-small text-info opacity-75">
                                            <span><i class="fas fa-cloud me-1"></i>${log.weather_status || 'Clear'}</span>
                                            <span><i class="fas fa-walking me-1"></i>${log.hiker_count_active} hikers</span>
                                            ${handoverHtml}
                                        </div>
                                        <div class="mt-2 d-flex gap-4">
                                            <button class="btn p-0 extra-small text-white-50" title="Acknowledge">
                                                <i class="far fa-heart me-1"></i> Like
                                            </button>
                                            <button class="btn p-0 extra-small text-white-50" title="Reply">
                                                <i class="far fa-comment me-1"></i> Reply
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>`;
                }).join('');
            }

            window.handleLogInteraction = function (btn, type) {
                if (type === 'like') {
                    const icon = btn.querySelector('i');
                    const label = btn.querySelector('.like-label');
                    if (icon.classList.contains('far')) {
                        icon.classList.replace('far', 'fas');
                        icon.classList.add('text-danger', 'animate__animated', 'animate__heartBeat');
                        label.innerText = 'Liked';
                        Toast.fire({ icon: 'success', title: 'Log Acknowledged' });
                    } else {
                        icon.classList.replace('fas', 'far');
                        icon.classList.remove('text-danger', 'animate__animated', 'animate__heartBeat');
                        label.innerText = 'Like';
                    }
                } else if (type === 'reply') {
                    Toast.fire({ icon: 'info', title: 'Reply feature coming soon in version 2.1' });
                }
            };

            const aiRiskSeen = new Set();

            function refreshRisks() {
                if (isMapMoving) return;

                var gunId = getActiveGunungId();
                var url = `/api/monitoring/risks?t=${Date.now()}${gunId ? '&gunung_id=' + gunId : ''}`;

                fetch(url)
                    .then(r => r.json())
                    .then(payload => {
                        setHeartbeat('risks', true);
                        var alertPanel = document.getElementById('geofenceAlerts');
                        var aiPanel = document.getElementById('aiRiskContainer');
                        
                        if (!payload || !payload.success || !payload.data || Object.keys(payload.data).length === 0) {
                            alertPanel.innerHTML = '<div class="text-center py-3 text-white-50 small">Semua pendaki dalam kondisi aman.</div>';
                            aiPanel.innerHTML = '<div class="text-center py-3 text-white-50 small">Tidak ada anomali terdeteksi.</div>';
                            return;
                        }

                        let html = '';
                        let aiHtml = '';
                        const riskData = payload.data;
                        let hasHighRisk = false;

                        for (const [userId, risks] of Object.entries(riskData)) {
                            risks.forEach(risk => {
                                const levelClass = risk.level === 'high' ? 'danger' : 'warning';
                                if (risk.level === 'high') hasHighRisk = true;

                                if (risk.is_ai) {
                                    // Tactical AI Card
                                    const riskKey = `ai:${userId}:${risk.message}`;
                                    if (!aiRiskSeen.has(riskKey)) {
                                        aiRiskSeen.add(riskKey);
                                        if (risk.level === 'high') {
                                            speakEmergencyAlert(`Peringatan Intelijen AI: ${risk.message}`);
                                        }
                                    }

                                    aiHtml += `
                                    <div class="alert border-indigo mb-2 p-2 small animate-pulse" style="background: rgba(99, 102, 241, 0.15); border-left: 3px solid #6366f1;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-indigo" style="font-size: 10px; color: #818cf8;">${risk.type}</strong>
                                            <span class="badge bg-${levelClass}" style="font-size: 8px;">${risk.level.toUpperCase()}</span>
                                        </div>
                                        <div class="text-white fw-bold" style="font-size: 11px;">${risk.message}</div>
                                        <div class="mt-2 p-2 rounded bg-dark bg-opacity-50 border border-indigo border-opacity-25">
                                            <div class="extra-small text-indigo" style="font-size: 8px; color: #818cf8;"><i class="fas fa-bullseye me-1"></i>REKOMENDASI TAKTIS</div>
                                            <div class="text-white-50" style="font-size: 10px;">${risk.action}</div>
                                        </div>
                                        <button class="btn btn-xs btn-indigo w-100 mt-2 py-1" style="font-size: 9px; background: #6366f1; color: white;" onclick="focusHiker('${userId}', ${risk.longitude}, ${risk.latitude})">INTERVENSI SEKARANG</button>
                                    </div>`;
                                } else {
                                    // Deterministic Rule Alert
                                    html += `
                                    <div class="alert alert-${levelClass} border-${levelClass} mb-2 p-2 small">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <strong class="text-uppercase" style="font-size: 10px;">${risk.type}</strong>
                                            <span class="badge bg-${levelClass}" style="font-size: 9px;">${risk.level.toUpperCase()}</span>
                                        </div>
                                        <div class="mt-1" style="font-size: 11px;">${risk.message}</div>
                                        <button class="btn btn-xs btn-outline-light w-100 mt-2 py-0" style="font-size: 9px;" onclick="focusHiker('${userId}', ${risk.longitude}, ${risk.latitude})">LACAK</button>
                                    </div>`;
                                }
                            });
                        }
                        
                        alertPanel.innerHTML = html || '<div class="text-center py-2 text-white-50 small">Rule monitor: OK.</div>';
                        aiPanel.innerHTML = aiHtml || '<div class="text-center py-2 text-white-50 small">AI analysis: OK.</div>';

                        if (hasHighRisk && !alarmMuted) {
                            playAlarmFor('high');
                        }
                    })
                    .catch(err => {
                        setHeartbeat('risks', false);
                        console.error('Error fetching risks:', err);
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

                            if (!alarmMuted) playAlarmFor('medium');
                        } else {
                            // Bersihkan kalau udah aman
                            document.querySelectorAll('.weather-danger-alert').forEach(e => e.remove());
                        }
                    })
                    .catch(err => console.error('Error fetching weather:', err));
            }

            // Poll every 2 seconds for intense real-time feel
            let pollingIntervals = [];
            function startAllPolling() {
                stopAllPolling();
                // 🚀 UNIFIED HEARTBEAT: One request, five data sets. Total optimization.
                pollingIntervals.push(setInterval(runUnifiedHeartbeat, 2000));

                // Weather remains separate as it's very slow (30s)
                pollingIntervals.push(setInterval(refreshWeather, 30000));
            }
            function stopAllPolling() {
                pollingIntervals.forEach(clearInterval);
                pollingIntervals = [];
            }
            document.addEventListener("visibilitychange", function () {
                if (document.hidden) stopAllPolling();
                else startAllPolling();
            });
            startAllPolling();

            // initial load
            runUnifiedHeartbeat(); // Fetch signals immediately
            refreshSos();
            refreshRisks();
            refreshWeather();
            // Re-render trails on initial load (in case map was ready before renderTrails was first called)
            if (isMapReady() && initialJalurs && initialJalurs.length > 0) {
                renderTrails(initialJalurs);
            }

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
            window.flyToLoc = function (lng, lat, isSos = false) {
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

            window.focusHiker = function (userId, lng = null, lat = null) {
                // 1. Find hiker data in rawSignals
                const s = rawSignals.find(sig => String(sig.user_id) === String(userId));
                
                if (s) {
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
                } else if (lng && lat) {
                    // ✅ FIX: Fallback untuk sinyal baru dari AI yang belum masuk ke heartbeat reguler
                    flyToLoc(parseFloat(lng), parseFloat(lat));
                    
                    // Coba ambil detail user dari API last-seen agar inspector tetap bisa terbuka
                    fetch(`/monitoring/signal/last-seen/${userId}`)
                        .then(r => r.json())
                        .then(res => {
                            if (res.success && res.data) {
                                const hiker = res.data;
                                inspectHiker({
                                    user: hiker.user,
                                    user_id: hiker.user_id,
                                    altitude: hiker.altitude,
                                    battery_level: hiker.battery_level,
                                    latitude: hiker.latitude,
                                    longitude: hiker.longitude,
                                    active_at: hiker.active_at || hiker.created_at
                                });
                            }
                        })
                        .catch(err => console.warn("Gagal fetch detail user untuk inspector:", err));
                } else {
                    alert('Data pendaki tidak ditemukan atau sudah tidak aktif.');
                }
            };

            window.resetCamera = function () {
                // MapLibre 2D fly to (Cesium removed for performance)
                map.flyTo({ center: [101.2881, -1.7708], zoom: 12, pitch: 0, bearing: 0 }); // Default Kerinci
            };

            // --- HIKER INSPECTOR (Phase 3) ---
            let elevationChart = null;

            window.inspectHiker = function (hiker, shouldFly = true) {
                const inspector = document.getElementById('hikerInspector');
                if (!inspector) return;

                currentInspectorId = hiker.user_id; // TRACK the active target
                inspector.classList.remove('d-none');

                // AUTO-SCROLL to inspector so operator doesn't have to scroll manually
                setTimeout(() => {
                    inspector.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }, 100);

                syncFocusedTrail();

                document.getElementById('inspName').innerText = hiker.user ? (hiker.user.name || hiker.user.username) : 'Guest';
                document.getElementById('inspLevel').innerText = (hiker.user?.hiking_level || 'Beginner').toUpperCase();
                document.getElementById('inspBattery').innerText = (hiker.battery_level || 0) + '%';
                document.getElementById('inspAltitude').innerText = Math.round(hiker.altitude || 0) + 'm';
                document.getElementById('inspPhone').innerText = hiker.user?.phone_number || 'Tidak ada nomor';

                // Medical & Emergency Details
                const ecName = hiker.user?.emergency_contact_name || '';
                const ecPhone = hiker.user?.emergency_contact_phone || hiker.user?.emergency_contact || '';
                document.getElementById('inspEmergency').innerText = ecName ? `${ecName} (${ecPhone})` : (ecPhone || 'Tidak ada kontak');

                document.getElementById('inspBlood').innerText = hiker.user?.blood_type || '--';
                document.getElementById('inspWeight').innerText = hiker.user?.weight ? hiker.user.weight + 'kg' : '--';
                document.getElementById('inspHeight').innerText = hiker.user?.height ? hiker.user.height + 'cm' : '--';
                document.getElementById('inspAllergies').innerText = hiker.user?.allergies || 'None reported.';
                document.getElementById('inspMedHistory').innerText = hiker.user?.medical_history || 'No history records found.';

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
                        document.getElementById('inspETA').innerText = minsTotal < 60 ? `ETA: ${minsTotal}men` : `ETA: ${Math.floor(minsTotal / 60)}j ${minsTotal % 60}m`;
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

            window.showTrajectory = function (userId) {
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

            window.toggle3D = function () {
                var p = map.getPitch();
                map.easeTo({ pitch: p < 10 ? 60 : 0 });
            };

            window.resetCamera = function () {
                map.flyTo({ center: [101.2642, -1.72], zoom: 12, pitch: 60, bearing: -20 });
            };

            @if(app()->environment('local', 'testing'))
                // --- EMERGENCY SIMULATION (DEMO) ---
                window.startEmergencySimulation = function () {
                    if (!confirm('Mulai simulasi pendaki keluar jalur?')) return;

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
                window.triggerPresentationSos = function () {
                    if (!confirm('Kirim sinyal SOS palsu ke database untuk demo?')) return;

                    fetch('/admin/demo/trigger-sos', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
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

                window.clearDemoData = function () {
                    if (!confirm('Bersihkan semua data demo dari database?')) return;

                    fetch('/admin/demo/reset', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                alert('Data demo berhasil dibersihkan.');
                                refreshSos();
                            }
                        });
                };
            @endif
        });
    </script>
@endsection
@push('modals')
    <!-- CREATE DUTY LOG MODAL -->
    <div class="modal fade" id="createDutyLogModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content glass-card border-secondary text-white shadow-lg"
                style="background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(20px);">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold"><i class="fas fa-clipboard-check text-primary me-2"></i>New Duty Log &
                        Handover</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form action="{{ route('monitoring.duty-log.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        @if(!$gunung_id && !Auth::user()->gunung_id)
                            <div class="mb-3">
                                <label class="form-label small text-white-50">TARGET MOUNTAIN</label>
                                <select name="gunung_id" class="form-select bg-dark border-secondary text-white" required>
                                    <option value="">-- Select Mountain --</option>
                                    @foreach($allGunungs as $g)
                                        <option value="{{ $g->id }}">{{ $g->nama_gunung }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="gunung_id" value="{{ $gunung_id ?: (Auth::user()->gunung_id ?? '') }}">
                        @endif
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
                                    <span class="input-group-text bg-dark border-secondary"><i
                                            class="fas fa-cloud text-info"></i></span>
                                    <input type="text" name="weather_status"
                                        class="form-control bg-dark border-secondary text-white"
                                        placeholder="e.g. Cerah, Berawan" value="Cerah">
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-white-50">ACTIVE HIKERS</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary"><i
                                            class="fas fa-walking text-emerald"></i></span>
                                    <input type="number" name="hiker_count_active"
                                        class="form-control bg-dark border-secondary text-white"
                                        value="{{ count($signals) }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small text-white-50">SHIFT NOTES & OBSERVATIONS</label>
                            <textarea name="notes" class="form-control bg-dark border-secondary text-white" rows="4"
                                placeholder="Describe main events, security status, and any pending issues..."
                                required></textarea>
                            <div class="form-text text-white-50" style="font-size: 0.7rem;">This log will be permanent and
                                visible to the Command Center management.</div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small text-white-50">HANDOVER TO (OPTIONAL)</label>
                            <select name="handover_to_user_id" class="form-select bg-dark border-secondary text-white">
                                <option value="">-- No Handover (End of Service) --</option>
                                @foreach($officers as $officer)
                                    <option value="{{ $officer->id_user }}">{{ $officer->name }}
                                        ({{ strtoupper($officer->role) }})</option>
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
