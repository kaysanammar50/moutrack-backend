@extends('layouts.adventure')

@section('content')
<div class="container-fluid adventure-hub-page">
    <style>
        /* MISSION CONTROL AESTHETIC */
        .hub-header {
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.9) 0%, rgba(30, 41, 59, 0.4) 100%);
            border-left: 5px solid #00d2ff;
            border-radius: 0 15px 15px 0;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .voice-visualizer {
            height: 40px;
            display: flex;
            align-items: center;
            gap: 3px;
        }
        
        .voice-bar {
            width: 3px;
            height: 100%;
            background: #00d2ff;
            border-radius: 10px;
            animation: voice-pulse 1s ease-in-out infinite;
        }
        
        @keyframes voice-pulse {
            0%, 100% { height: 10%; opacity: 0.3; }
            50% { height: 80%; opacity: 1; }
        }
        
        .stat-card {
            background: rgba(30, 41, 59, 0.3);
            border: 1px solid rgba(255,255,255,0.05);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background: rgba(30, 41, 59, 0.5);
            border-color: #00d2ff;
            transform: translateY(-5px);
        }
        
        .terrain-badge {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 4px 8px;
            border-radius: 4px;
        }
        
        .mission-map-container {
            height: 600px;
            background: #020617;
            border-radius: 20px;
            border: 1px solid rgba(0, 210, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .pulse-dot {
            width: 12px;
            height: 12px;
            background: #00d2ff;
            border-radius: 50%;
            position: absolute;
            box-shadow: 0 0 15px #00d2ff;
            animation: dot-pulse 2s infinite;
        }
        
        @keyframes dot-pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 210, 255, 0.7); }
            70% { transform: scale(1.5); box-shadow: 0 0 0 10px rgba(0, 210, 255, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(0, 210, 255, 0); }
        }

        /* 3D TOGGLE BUTTON */
        .map-3d-toggle {
            position: absolute;
            top: 100px;
            right: 10px;
            z-index: 10;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(0, 210, 255, 0.3);
            color: #00d2ff;
            width: 32px;
            height: 32px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        .map-3d-toggle:hover {
            background: #00d2ff;
            color: #0f172a;
            box-shadow: 0 0 15px #00d2ff;
        }
        .map-3d-toggle.active {
            background: #00d2ff;
            color: #0f172a;
        }
    </style>

    <!-- HEADER -->
    <div class="hub-header glass-sky d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-white mb-1"><i class="fas fa-globe-americas text-info me-3"></i>ADVENTURE HUB</h1>
            <p class="text-white-50 small mb-0">Universal Command Center &bull; Monitoring across all terrains</p>
        </div>
        <div class="text-end">
            <div class="voice-visualizer mb-1">
                @for($i=0; $i<15; $i++)
                <div class="voice-bar" style="animation-delay: {{ $i * 0.1 }}s"></div>
                @endfor
            </div>
            <small class="text-info fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">VOICE ASSISTANT: ACTIVE</small>
        </div>
    </div>

    <div class="row g-4">
        <!-- STATS OVERVIEW -->
        <div class="col-md-3">
            <div class="card glass-card border-0 mb-4">
                <div class="card-body">
                    <h6 class="text-white-50 small uppercase mb-3">Active Explorers</h6>
                    <div class="d-flex align-items-end justify-content-between">
                        <h2 class="text-white fw-bold mb-0">{{ $signals->count() }}</h2>
                        <span class="text-success fw-bold small"><i class="fas fa-circle me-1" style="font-size: 8px;"></i> Live</span>
                    </div>
                </div>
            </div>
            
            <div class="card glass-amber border-0 mb-4">
                <div class="card-body">
                    <h6 class="text-warning small uppercase mb-3">Global SOS Alert</h6>
                    <div class="d-flex align-items-end justify-content-between">
                        <h2 class="text-warning fw-bold mb-0">{{ $recentSos->count() }}</h2>
                        <span class="text-warning animate-pulse small fw-bold">MONITORING</span>
                    </div>
                </div>
            </div>

            <!-- TERRAIN TYPES -->
            <div class="card glass-card border-0 shadow-lg">
                <div class="card-header bg-transparent border-bottom border-secondary border-opacity-25">
                    <h6 class="text-white fw-bold mb-0">Active Terrains</h6>
                </div>
                <div class="card-body">
                    @foreach($terrains as $terrain)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white-50"><i class="fas fa-map-marked-alt me-2 text-info"></i> {{ ucfirst($terrain ?: 'General') }}</span>
                        <span class="badge glass-sky text-info border-0">{{ $signals->where('gunung.terrain_type', $terrain)->count() }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- MAIN MAP -->
        <div class="col-md-9">
            <div class="mission-map-container shadow-2xl card-premium">
                <!-- Placeholder for actual map or visualizer -->
                <div id="adventureMap" style="width: 100%; height: 100%;"></div>
                
                <div id="btn3DToggle" class="map-3d-toggle" title="Toggle 3D View">
                    <i class="fas fa-cube"></i>
                </div>
                
                <!-- HUD OVERLAY -->
                <div style="position: absolute; bottom: 20px; left: 20px; right: 20px;" class="d-flex gap-3">
                    <div class="glass-emerald flex-grow-1 p-3 border-0 bg-opacity-75" style="background: rgba(15, 23, 42, 0.85);">
                        <div class="row">
                            <div class="col-md-4">
                                <small class="text-white-50 d-block mb-1">Latest Voice Command</small>
                                <div class="text-emerald fw-bold">"Sistem, cek status cuaca."</div>
                            </div>
                            <div class="col-md-4 border-start border-secondary border-opacity-25">
                                <small class="text-white-50 d-block mb-1">Geofence Status</small>
                                <div class="text-white">All Hikers in Bound <i class="fas fa-check-circle text-success ms-1"></i></div>
                            </div>
                            <div class="col-md-4 border-start border-secondary border-opacity-25 text-end">
                                <button class="btn btn-emerald btn-sm rounded-pill px-4">Export Log</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof maplibregl === 'undefined') {
            document.getElementById('adventureMap').innerHTML = '<div class="d-flex align-items-center justify-content-center h-100"><p class="text-white-50 p-4">Map library gagal dimuat. Coba refresh halaman.</p></div>';
            return;
        }

        var hubMap = null;
        try {
        hubMap = new maplibregl.Map({
            container: 'adventureMap',
            style: {
                "version": 8,
                "sources": {
                    "carto-dark": {
                        "type": "raster",
                        "tiles": ["https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}"],
                        "tileSize": 256,
                        "attribution": "&copy; Esri",
                        "maxzoom": 16
                    },
                    "esri-sat": {
                        "type": "raster",
                        "tiles": ["https://services.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}"],
                        "tileSize": 256
                    },
                    "esri-lbl": {
                        "type": "raster",
                        "tiles": ["https://services.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}"],
                        "tileSize": 256
                    }
                },
                "layers": [
                    {"id":"bg","type":"raster","source":"carto-dark"},
                    {"id":"sat","type":"raster","source":"esri-sat","paint":{"raster-opacity":0.7}},
                    {"id":"lbl","type":"raster","source":"esri-lbl"}
                ]
            },
            center: [118.0149, -2.5489],
            zoom: 5,
            antialias: true,
            failIfMajorPerformanceCaveat: false
        });

        hubMap.addControl(new maplibregl.NavigationControl(), 'top-right');

        hubMap.on('load', function() {
            console.log('[Adventure Hub] Map loaded ✅');

            // --- ADD 3D TERRAIN ---
            hubMap.addSource('terrain', {
                type: 'raster-dem',
                tiles: ['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
                encoding: 'terrarium',
                tileSize: 256
            });
            hubMap.setTerrain({ source: 'terrain', exaggeration: 1.5 });

            // Plot all mountains
            var mountains = {!! json_encode($gunungs ?? []) !!};
            mountains.forEach(function(g) {
                if (!g.latitude || !g.longitude) return;
                var el = document.createElement('div');
                el.style.cssText = 'width:12px;height:12px;border-radius:50%;background:#00d2ff;border:2px solid white;box-shadow:0 0 15px rgba(0,210,255,0.8);cursor:pointer;';
                new maplibregl.Marker({ element: el })
                    .setLngLat([parseFloat(g.longitude), parseFloat(g.latitude)])
                    .setPopup(new maplibregl.Popup({ offset: 20 }).setHTML(
                        '<div style="padding:8px;min-width:150px;color:#000;">' +
                        '<strong>' + g.nama_gunung + '</strong><br>' +
                        '<small>' + g.tinggi_mdpl + ' mdpl</small><br>' +
                        '<a href="/monitoring/signal?gunung_id=' + g.id + '" class="btn btn-sm btn-primary w-100 mt-1">Monitor</a>' +
                        '</div>'
                    ))
                    .addTo(hubMap);
            });

            // Plot active signals
            var signals = {!! json_encode($signals ?? []) !!};
            signals.forEach(function(s) {
                if (!s.latitude || !s.longitude) return;
                var el2 = document.createElement('div');
                el2.style.cssText = 'width:8px;height:8px;border-radius:50%;background:#10b981;border:1px solid white;box-shadow:0 0 8px #10b981;';
                new maplibregl.Marker({ element: el2 })
                    .setLngLat([parseFloat(s.longitude), parseFloat(s.latitude)])
                    .addTo(hubMap);
            });
        });

        hubMap.on('error', function(e) {
            console.warn('[Adventure Hub] Map error:', e.error ? e.error.message : e);
        });

        // --- 3D TOGGLE LOGIC ---
        var is3D = false;
        document.getElementById('btn3DToggle').addEventListener('click', function() {
            is3D = !is3D;
            this.classList.toggle('active', is3D);
            
            if (is3D) {
                hubMap.easeTo({
                    pitch: 60,
                    bearing: -20,
                    duration: 1000
                });
            } else {
                hubMap.easeTo({
                    pitch: 0,
                    bearing: 0,
                    duration: 1000
                });
            }
        });
    });
</script>
@endsection
