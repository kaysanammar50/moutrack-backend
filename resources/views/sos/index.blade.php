@extends('layouts.adventure')

@section('content')
<div class="container-fluid p-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold mb-1">{{ __('dashboard.nav.rescue_command_hub') }}</h2>
            <p class="text-muted mb-0">{{ __('dashboard.live_monitor.subtitle') }}</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-danger pulse-danger d-none d-flex align-items-center me-2" id="liveSosIndicator">
                <i class="fas fa-broadcast-tower me-2"></i> LIVE PENDING
            </span>
            <button type="button" class="btn btn-dark border-secondary btn-sm" id="enableAlarmSoundBtn" title="Enable alarm sound">
                <i class="fas fa-volume-up me-2"></i>Alarm
            </button>
            <button type="button" class="btn btn-outline-warning btn-sm" id="muteAlarmBtn" title="Mute alarm" disabled>
                <i class="fas fa-volume-mute me-2"></i>Mute
            </button>
            <button class="btn btn-primary btn-sm" onclick="location.reload()"><i class="fas fa-sync-alt me-2"></i>Refresh</button>
        </div>
    </div>

    <!-- TACTICAL RESCUE TABS -->
    <ul class="nav nav-tabs border-secondary mb-4" id="rescueHubTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active bg-transparent border-0 border-bottom border-danger border-3 fw-bold text-danger" href="{{ url('/sos-center') }}">
                <i class="fas fa-satellite-dish me-2"></i>{{ __('dashboard.nav.sos_center') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/kontak') }}">
                <i class="fas fa-phone-alt me-2"></i>{{ __('dashboard.nav.emergency_contacts') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/emergency-toolkit') }}">
                <i class="fas fa-toolbox me-2"></i>{{ __('dashboard.nav.emergency_toolkit') }}
            </a>
        </li>
    </ul>

    <!-- SOS FLASH OVERLAY -->
    <div id="sosFlashOverlay" style="position: fixed; inset: 0; z-index: 9999; background: rgba(220,38,38,0.0); pointer-events: none; transition: background 0.1s;"></div>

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
        <div class="card-header border-secondary bg-transparent py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="text-white mb-0 fw-bold"><i class="fas fa-satellite-dish text-danger me-2"></i>Live Alert Feed ({{ $alerts->total() }})</h5>
            <form id="bulkSosForm" action="{{ route('sos.bulkUpdate') }}" method="POST" class="d-flex flex-wrap align-items-center gap-2 d-none">
                @csrf
                <span class="badge bg-warning text-dark" id="bulkSelectedCount">0 dipilih</span>
                <select name="status" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: auto;" required>
                    <option value="acknowledged">👁️ Acknowledged</option>
                    <option value="responding">🚑 Responding</option>
                    <option value="resolved">✅ Resolved</option>
                    <option value="false_alarm">❌ False Alarm</option>
                </select>
                <select name="officer_id" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: auto;">
                    <option value="">Handler: Saya</option>
                    @foreach($availableOfficers as $off)
                        <option value="{{ $off->id_user }}">{{ $off->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-warning fw-bold">
                    <i class="fas fa-tasks me-1"></i>Terapkan Massal
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead class="text-white-50 small text-uppercase">
                        <tr>
                            <th class="ps-4" style="width: 36px;">
                                <input type="checkbox" class="form-check-input" id="selectAllSos" title="Pilih semua">
                            </th>
                            <th>ID & Time</th>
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
                                <input type="checkbox" class="form-check-input sos-checkbox" value="{{ $sos->id }}">
                            </td>
                            <td>
                                <strong class="text-white">#{{ $sos->id }}</strong>
                                @if(($sos->priority_score ?? 0) >= 30)
                                    <span class="badge bg-danger ms-1">P{{ $sos->priority_score }}</span>
                                @endif
                                <br>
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
                                @if($sos->audio_note)
                                    <br>
                                    <button class="btn btn-sm btn-outline-warning mt-1" onclick="playSosAudio('{{ Storage::url($sos->audio_note) }}', this)">
                                        <i class="fas fa-play me-1"></i> Rekaman
                                    </button>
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
                            <td colspan="7" class="text-center py-5">
                                <div class="text-success mb-3"><i class="fas fa-shield-alt fa-3x opacity-50"></i></div>
                                <h5 class="text-white mb-1">All Clear</h5>
                                <p class="text-white-50 mb-0">No active emergency signals currently detected.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($alerts->hasPages())
                <div class="p-3 border-top border-secondary d-flex justify-content-end">
                    {{ $alerts->links('pagination::bootstrap-4') }}
                </div>
            @endif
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
        var enableAlarmSoundBtn = document.getElementById('enableAlarmSoundBtn');
        var muteAlarmBtn = document.getElementById('muteAlarmBtn');
        var liveSosIndicator = document.getElementById('liveSosIndicator');
        var flashOverlay = document.getElementById('sosFlashOverlay');

        // ── WEB AUDIO API ALARM (no external files needed) ─────────────────
        var audioCtx = null;
        var alarmNodes = [];
        var alarmInterval = null;

        function getAudioCtx() {
            if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            return audioCtx;
        }

        function playBeep(frequency, duration, startTime) {
            try {
                var ctx = getAudioCtx();
                var oscillator = ctx.createOscillator();
                var gainNode = ctx.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(ctx.destination);

                oscillator.type = 'sawtooth'; // harsh, attention-grabbing
                oscillator.frequency.setValueAtTime(frequency, startTime);

                // Sharp attack, fast decay
                gainNode.gain.setValueAtTime(0, startTime);
                gainNode.gain.linearRampToValueAtTime(1.0, startTime + 0.02);
                gainNode.gain.linearRampToValueAtTime(0.8, startTime + duration * 0.5);
                gainNode.gain.linearRampToValueAtTime(0, startTime + duration);

                oscillator.start(startTime);
                oscillator.stop(startTime + duration);
                alarmNodes.push(oscillator);
            } catch(e) {}
        }

        function playSirenCycle() {
            try {
                var ctx = getAudioCtx();
                var now = ctx.currentTime;
                // Pattern: HIGH-HIGH-LOW-LOW (like emergency siren)
                playBeep(1100, 0.18, now);
                playBeep(1100, 0.18, now + 0.2);
                playBeep(700,  0.18, now + 0.45);
                playBeep(700,  0.18, now + 0.65);
            } catch(e) {}
        }

        function startAlarm() {
            if (!alarmEnabled || alarmMuted) return;
            stopAlarm(); // clear any existing
            try {
                playSirenCycle();
                alarmInterval = setInterval(function() {
                    if (!alarmMuted) playSirenCycle();
                }, 1000);
            } catch(e) {}
        }

        function stopAlarm() {
            if (alarmInterval) { clearInterval(alarmInterval); alarmInterval = null; }
            alarmNodes.forEach(function(n) { try { n.stop(); } catch(e){} });
            alarmNodes = [];
        }

        // ── FLASH OVERLAY ─────────────────────────────────────────────────
        var flashTimeout = null;
        function triggerFlash() {
            if (!flashOverlay) return;
            var count = 0;
            function flash() {
                if (count >= 8) { flashOverlay.style.background = 'rgba(220,38,38,0)'; return; }
                flashOverlay.style.background = (count % 2 === 0)
                    ? 'rgba(220,38,38,0.45)'
                    : 'rgba(220,38,38,0)';
                count++;
                flashTimeout = setTimeout(flash, 180);
            }
            if (flashTimeout) clearTimeout(flashTimeout);
            flash();
        }

        // ── ALARM BUTTON LOGIC ────────────────────────────────────────────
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

        enableAlarmSoundBtn.addEventListener('click', async function() {
            alarmEnabled = true;
            alarmMuted = false;
            localStorage.setItem('mountrack_alarm_enabled', '1');
            updateAlarmButtons();
            // Unlock AudioContext with a user gesture
            try {
                var ctx = getAudioCtx();
                if (ctx.state === 'suspended') await ctx.resume();
                // Play a short test beep to confirm it works
                playBeep(880, 0.12, ctx.currentTime);
            } catch(e) {}
        });

        muteAlarmBtn.addEventListener('click', function() {
            alarmMuted = true;
            stopAlarm();
        });

        updateAlarmButtons();

        // ── POLL SOS DATA ──────────────────────────────────────────────────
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
                        stopAlarm();
                    }

                    var hasNewPending = false;
                    pendingNow.forEach(s => {
                        var key = String(s.id);
                        if (!pendingSeen.has(key)) {
                            pendingSeen.add(key);
                            if (!initialLoad) hasNewPending = true;
                        }
                    });

                    if (hasNewPending) {
                        alarmMuted = false;
                        startAlarm();
                        triggerFlash();
                    }

                    initialLoad = false;
                })
                .catch(() => {});
        }

        // Increase polling frequency for critical safety (2s)
        setInterval(refreshSos, 2000);
        refreshSos();

        // ── BULK SOS SELECTION ────────────────────────────────────────────
        var selectAllCheckbox = document.getElementById('selectAllSos');
        var bulkForm = document.getElementById('bulkSosForm');
        var bulkCount = document.getElementById('bulkSelectedCount');

        function syncBulkSelection() {
            var checked = Array.from(document.querySelectorAll('.sos-checkbox:checked'));
            if (checked.length > 0) {
                bulkForm.classList.remove('d-none');
                bulkCount.textContent = checked.length + ' dipilih';
            } else {
                bulkForm.classList.add('d-none');
            }
            // Rebuild hidden inputs for sos_ids[]
            bulkForm.querySelectorAll('input[name="sos_ids[]"]').forEach(el => el.remove());
            checked.forEach(cb => {
                var hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'sos_ids[]';
                hidden.value = cb.value;
                bulkForm.appendChild(hidden);
            });
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                document.querySelectorAll('.sos-checkbox').forEach(cb => {
                    cb.checked = selectAllCheckbox.checked;
                });
                syncBulkSelection();
            });
        }

        document.querySelectorAll('.sos-checkbox').forEach(cb => {
            cb.addEventListener('change', syncBulkSelection);
        });
    });

    function playSosAudio(url, btn) {
        var audio = new Audio(url);
        audio.onended = function() {
            btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman';
            btn.disabled = false;
        };
        audio.onerror = function() {
            btn.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i> Gagal';
            btn.disabled = false;
            setTimeout(function() {
                btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman';
            }, 3000);
        };
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memutar...';
        btn.disabled = true;
        audio.play().then(function() {
            btn.innerHTML = '<i class="fas fa-stop me-1"></i> Stop';
            btn.onclick = function() { audio.pause(); audio.currentTime = 0; btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman'; btn.disabled = false; btn.onclick = function() { playSosAudio(url, btn); }; };
        }).catch(function() {
            btn.innerHTML = '<i class="fas fa-play me-1"></i> Rekaman';
            btn.disabled = false;
        });
    }
</script>
@endsection
