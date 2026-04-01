@extends('layouts.adventure')

@section('content')
<div class="container-fluid p-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold mb-0">Emergency Response Center</h2>
            <p class="text-muted">Real-time SOS Dispatch & Operation Management</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-danger pulse-danger d-none d-flex align-items-center me-2" id="liveSosIndicator">
                <i class="fas fa-broadcast-tower me-2"></i> LIVE PENDING
            </span>
            <button type="button" class="btn btn-dark border-secondary" id="enableAlarmSoundBtn" title="Enable alarm sound">
                <i class="fas fa-volume-up me-2"></i>Enable Alarm
            </button>
            <button type="button" class="btn btn-outline-warning" id="muteAlarmBtn" title="Mute alarm" disabled>
                <i class="fas fa-volume-mute me-2"></i>Mute
            </button>
            <audio id="sosAlarmAudio" preload="auto" loop>
                <source src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" type="audio/ogg">
                <source src="https://actions.google.com/sounds/v1/alarms/alarm_clock.ogg" type="audio/ogg">
            </audio>
            <button class="btn btn-primary" onclick="location.reload()"><i class="fas fa-sync-alt me-2"></i>Refresh</button>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card bg-dark border-danger h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">Critical (Pending)</small>
                        <i class="fas fa-exclamation-triangle text-danger p-2 bg-danger bg-opacity-10 rounded"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-1">{{ $stats['pending'] }}</h3>
                    <div class="text-danger small"><i class="fas fa-clock me-1"></i> Awaiting Dispatch</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-warning h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">Active Operation</small>
                        <i class="fas fa-ambulance text-warning p-2 bg-warning bg-opacity-10 rounded"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-1">{{ $stats['responding'] }}</h3>
                    <div class="text-warning small"><i class="fas fa-running me-1"></i> Teams Deployed</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-dark border-success h-100 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <small class="text-white-50 text-uppercase fw-bold">Resolved</small>
                        <i class="fas fa-check-circle text-success p-2 bg-success bg-opacity-10 rounded"></i>
                    </div>
                    <h3 class="text-white fw-bold mb-1">{{ $stats['resolved'] }}</h3>
                    <div class="text-success small"><i class="fas fa-shield-alt me-1"></i> Target Secured</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active SOS Table -->
    <div class="card bg-dark border-secondary shadow-lg">
        <div class="card-header border-secondary bg-transparent py-3">
            <h5 class="text-white mb-0 fw-bold"><i class="fas fa-satellite-dish text-danger me-2"></i>Live Alert Feed</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead class="text-white-50 small text-uppercase">
                        <tr>
                            <th class="ps-4">ID & Time</th>
                            <th>Target Info</th>
                            <th>Coordinates</th>
                            <th>Operation Status</th>
                            <th>Handler</th>
                            <th class="text-end pe-4">Command Actions</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($alerts as $sos)
                        <tr class="{{ $sos->status == 'pending' ? 'bg-danger bg-opacity-10' : '' }}">
                            <td class="ps-4">
                                <strong class="text-white">#{{ $sos->id }}</strong><br>
                                <small class="text-muted">{{ $sos->created_at->format('d M H:i') }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center overflow-hidden" style="width: 40px; height: 40px;">
                                        @if($sos->user && $sos->user->profile_photo)
                                            <img src="{{ asset('storage/' . $sos->user->profile_photo) }}" class="w-100 h-100" style="object-fit:cover;">
                                        @else
                                            <i class="fas fa-user text-white-50"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-white">{{ $sos->user->name ?? 'Unknown' }}</h6>
                                        <small class="badge bg-dark border border-secondary text-white-50 mt-1">
                                            <i class="fas fa-mountain me-1"></i>{{ $sos->gunung->nama_gunung ?? 'Unknown Location' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="font-monospace text-info small">{{ number_format($sos->latitude, 5) }}, {{ number_format($sos->longitude, 5) }}</div>
                                @if($sos->altitude)
                                    <small class="text-white-50"><i class="fas fa-arrow-up me-1"></i>{{ $sos->altitude }}m Elev</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $badgeClass = match($sos->status) {
                                        'pending' => 'bg-danger text-white',
                                        'acknowledged' => 'bg-info bg-opacity-25 text-info border border-info',
                                        'responding' => 'bg-warning bg-opacity-25 text-warning border border-warning',
                                        'resolved' => 'bg-success bg-opacity-25 text-success border border-success',
                                        'false_alarm' => 'bg-secondary bg-opacity-50 text-white',
                                        default => 'bg-secondary text-white'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} px-2 py-1">{{ $sos->getStatusLabel() }}</span>
                            </td>
                            <td>
                                @if($sos->handler)
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-2 py-1">
                                        <i class="fas fa-user-shield me-1"></i>{{ $sos->handler->name }}
                                    </span>
                                @else
                                    <span class="text-muted small"><i class="fas fa-user-slash me-1"></i>Unassigned</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group">
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $sos->latitude }},{{ $sos->longitude }}" 
                                       target="_blank" class="btn btn-sm btn-outline-info" title="Open Map">
                                        <i class="fas fa-map-marked-alt"></i>
                                    </a>
                                    <!-- Bootstrap 5 format with #processModal -->
                                    <button class="btn btn-sm btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#processModal{{ $sos->id }}">
                                        <i class="fas fa-bolt me-1"></i> Dispatch
                                    </button>
                                </div>
                                <form action="{{ route('sos.destroy', $sos->id) }}" method="POST" class="d-inline ms-1" onsubmit="return confirm('Archive record #{{ $sos->id }}?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Dispatch -->
                        <div class="modal fade" id="processModal{{ $sos->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered text-start">
                                <div class="modal-content bg-dark border-secondary">
                                    <form action="{{ route('sos.updateStatus', $sos->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-secondary">
                                            <h5 class="modal-title text-white fw-bold"><i class="fas fa-headset text-primary me-2"></i>Dispatch Center - #{{ $sos->id }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Message Summary -->
                                            <div class="bg-dark border border-secondary p-3 rounded mb-4">
                                                <small class="text-white-50 text-uppercase fw-bold d-block mb-2">Victim Message</small>
                                                <p class="text-white mb-0 fst-italic">"{{ $sos->message ?? 'No specific message provided by sender.' }}"</p>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label text-white-50 small fw-bold">OPERATION STATUS</label>
                                                <select name="status" class="form-select bg-dark text-white border-secondary" required>
                                                    <option value="pending" {{ $sos->status == 'pending' ? 'selected' : '' }}>🚨 Pending</option>
                                                    <option value="acknowledged" {{ $sos->status == 'acknowledged' ? 'selected' : '' }}>👁️ Acknowledged (Dilihat)</option>
                                                    <option value="responding" {{ $sos->status == 'responding' ? 'selected' : '' }}>🚑 Responding (Menuju Lokasi)</option>
                                                    <option value="resolved" {{ $sos->status == 'resolved' ? 'selected' : '' }}>✅ Secured (Selesai/Selamat)</option>
                                                    <option value="false_alarm" {{ $sos->status == 'false_alarm' ? 'selected' : '' }}>❌ False Alarm</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label text-white-50 small fw-bold">DELEGATE TO (SAR/OFFICER)</label>
                                                <select name="officer_id" class="form-select bg-dark text-white border-secondary">
                                                    <option value="">-- Let System Auto-Assign / Leave Blank --</option>
                                                    @foreach($availableOfficers as $off)
                                                        <option value="{{ $off->id_user }}" {{ $sos->handled_by == $off->id_user ? 'selected' : '' }}>
                                                            {{ $off->name }} [{{ strtoupper($off->role) }}]
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="mb-0">
                                                <label class="form-label text-white-50 small fw-bold">DISPATCH NOTES / LOGS</label>
                                                <textarea name="handler_notes" class="form-control bg-dark text-white border-secondary" rows="3" placeholder="Ex: Dispatching Alpha team from Basecamp 1...">{{ $sos->handler_notes }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-secondary">
                                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary fw-bold"><i class="fas fa-save me-2"></i>Commit Update</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-success mb-3"><i class="fas fa-shield-alt fa-3x opacity-50"></i></div>
                                <h5 class="text-white mb-1">All Clear</h5>
                                <p class="text-white-50 mb-0">No active emergency signals currently detected.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .pulse-danger {
        animation: pulseDanger 1.5s infinite;
    }
    @keyframes pulseDanger {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var alarmEnabled = localStorage.getItem('mountrack_alarm_enabled') === '1';
        var alarmMuted = false;
        var pendingSeen = new Set();
        var sosAlarmAudio = document.getElementById('sosAlarmAudio');
        var enableAlarmSoundBtn = document.getElementById('enableAlarmSoundBtn');
        var muteAlarmBtn = document.getElementById('muteAlarmBtn');
        var liveSosIndicator = document.getElementById('liveSosIndicator');

        function updateAlarmButtons() {
            if (alarmEnabled) {
                enableAlarmSoundBtn.classList.remove('btn-dark');
                enableAlarmSoundBtn.classList.add('btn-success');
                enableAlarmSoundBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Alarm Active';
                muteAlarmBtn.disabled = false;
            } else {
                enableAlarmSoundBtn.classList.add('btn-dark');
                enableAlarmSoundBtn.classList.remove('btn-success');
                enableAlarmSoundBtn.innerHTML = '<i class="fas fa-volume-up me-2"></i>Enable Alarm';
                muteAlarmBtn.disabled = true;
            }
        }

        function stopAlarm() {
            try { sosAlarmAudio.pause(); sosAlarmAudio.currentTime = 0; } catch (e) {}
        }

        function playAlarm() {
            if (!alarmEnabled || alarmMuted) return;
            try {
                sosAlarmAudio.currentTime = 0;
                sosAlarmAudio.play();
            } catch (e) {}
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
            } catch (e) {}
        });

        muteAlarmBtn.addEventListener('click', function() {
            alarmMuted = true;
            stopAlarm();
        });

        updateAlarmButtons();

        var initialLoad = true;
        function refreshSos() {
            fetch('/monitoring/sos-data')
                .then(r => r.json())
                .then(payload => {
                    if (!payload || !payload.success) return;
                    var data = payload.data || [];
                    var pendingNow = data.filter(s => s.status === 'pending');

                    if (pendingNow.length > 0) {
                        liveSosIndicator.classList.remove('d-none');
                    } else {
                        liveSosIndicator.classList.add('d-none');
                    }

                    var hasNewPending = false;
                    pendingNow.forEach(s => {
                        var key = String(s.id);
                        if (!pendingSeen.has(key)) {
                            pendingSeen.add(key);
                            if (!initialLoad) {
                                hasNewPending = true;
                            }
                        }
                    });

                    if (hasNewPending) {
                        alarmMuted = false;
                        playAlarm();
                        // Only reload if we are NOT in the middle of a modal interaction
                        var isModalOpen = !!document.querySelector('.modal.show');
                        if (!isModalOpen) {
                            setTimeout(() => location.reload(), 1500); 
                        }
                    }

                    if (pendingNow.length === 0) {
                        stopAlarm();
                    }
                    initialLoad = false;
                })
                .catch(() => {});
        }

        setInterval(refreshSos, 5000);
        refreshSos();
    });
</script>
@endsection

