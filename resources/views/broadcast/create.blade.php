@extends('layouts.adventure')

@section('title', 'Dispatch Alert - Broadcast Center')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-xl-8 col-lg-10">
        <!-- Dashboard Breadcrumb & Title -->
        <div class="d-flex align-items-center mb-4">
            <a href="{{ url('/broadcast') }}" class="btn btn-dark border-secondary rounded-circle me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; transition: all 0.3s ease;">
                <i class="fas fa-arrow-left text-white-50"></i>
            </a>
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ url('/broadcast') }}" class="text-white-50 text-decoration-none small uppercase fw-bold">Registry</a></li>
                        <li class="breadcrumb-item active text-white small uppercase fw-bold" aria-current="page">New Dispatch</li>
                    </ol>
                </nav>
                <h2 class="text-white fw-black mb-0">ALERT DISPATCH CONSOLE <i class="fas fa-signal-stream ms-2 text-danger opacity-50"></i></h2>
            </div>
        </div>

        <div class="card bg-dark border-secondary border-opacity-25 shadow-lg overflow-hidden">
            <!-- Alert Ribbon -->
            <div id="dispatch-ribbon" class="py-2 text-center bg-info text-black fw-bold small uppercase" style="transition: background 0.5s ease;">
                Operational Mode: Standard Information
            </div>

            <form action="{{ url('/broadcast/store') }}" method="POST" class="p-4 p-md-5">
                @csrf
                
                <!-- URGENCY SELECTION -->
                <div class="mb-5">
                    <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold mb-3 d-block">Urgency Level Protocol</label>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="radio" class="btn-check urgency-trigger" name="type" id="info" value="info" data-ribbon="info" checked>
                            <label class="btn btn-outline-info w-100 py-4 border-2" for="info" style="border-style: dashed;">
                                <i class="fas fa-circle-info fs-3 mb-2 d-block"></i>
                                <span class="fw-bold">GENERAL INFO</span>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <input type="radio" class="btn-check urgency-trigger" name="type" id="warning" value="warning" data-ribbon="warning">
                            <label class="btn btn-outline-warning w-100 py-4 border-2 shadow-sm" for="warning" style="border-style: dotted;">
                                <i class="fas fa-triangle-exclamation fs-3 mb-2 d-block"></i>
                                <span class="fw-bold">WARNING ALERT</span>
                            </label>
                        </div>
                        <div class="col-md-4">
                            <input type="radio" class="btn-check urgency-trigger" name="type" id="danger" value="danger" data-ribbon="danger">
                            <label class="btn btn-outline-danger w-100 py-4 border-2 shadow-lg" for="danger">
                                <i class="fas fa-radiation fs-3 mb-2 d-block glow-red"></i>
                                <span class="fw-bold">IMMEDIATE DANGER</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-5">
                    <!-- TARGETING -->
                    <div class="col-md-6">
                        <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold mb-3">Transmission Channel Target</label>
                        <div class="bg-black bg-opacity-20 p-1 rounded-3 border border-white border-opacity-10">
                            <select name="target" class="form-select bg-transparent text-white border-0 shadow-none py-3" required>
                                <option value="all" class="bg-dark fw-bold">🌎 ALL ACTIVE DEVICES (GLOBAL)</option>
                                <optgroup label="MOUNTAIN TOPIC CHANNELS" class="bg-dark text-white-50">
                                    @foreach($gunungs as $g)
                                        <option value="{{ $g->id }}" class="bg-dark">🏔️ AREA: {{ strtoupper($g->nama_gunung) }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </div>
                        <div class="form-text text-white-25 small mt-2">
                             <i class="fas fa-satellite me-1"></i> Targeted broadcast will only alert climbers in specific zones.
                        </div>
                    </div>

                    <!-- TITLE -->
                    <div class="col-md-6">
                        <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold mb-3">Transmission Identifier (Title)</label>
                        <div class="bg-black bg-opacity-20 p-1 rounded-3 border border-white border-opacity-10">
                            <input type="text" name="judul" class="form-control bg-transparent text-white border-0 shadow-none py-3 h-auto" placeholder="E.g. SEVERE STORM APPROACHING" required>
                        </div>
                    </div>
                </div>

                <!-- PAYLOAD -->
                <div class="mb-5">
                    <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold mb-3">Dispatch Payload (Message Content)</label>
                    <div class="bg-black bg-opacity-20 p-1 rounded-3 border border-white border-opacity-10">
                        <textarea name="isi" class="form-control bg-transparent text-white border-0 shadow-none p-4" rows="6" placeholder="Provide detailed instructions, impact zones, and emergency procedures..." required style="resize: none;"></textarea>
                    </div>
                </div>

                <!-- SUBMIT -->
                <div class="d-flex justify-content-between align-items-center p-4 bg-black bg-opacity-30 rounded-3 border border-white border-opacity-5">
                    <div class="d-flex align-items-center text-white-50 small">
                        <i class="fas fa-lock me-2 text-warning"></i>
                        <span>Authenticated Auth Session Required</span>
                    </div>
                    <button type="submit" class="btn btn-danger btn-lg fw-black px-5 rounded-pill shadow-lg border-0 bg-gradient-danger" id="dispatch-submit">
                        <i class="fas fa-paper-plane me-2"></i> INITIATE BROADCAST
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const triggers = document.querySelectorAll('.urgency-trigger');
        const ribbon = document.getElementById('dispatch-ribbon');
        const submitBtn = document.getElementById('dispatch-submit');
        
        triggers.forEach(trigger => {
            trigger.addEventListener('change', function() {
                const mode = this.getAttribute('data-ribbon');
                
                if (mode === 'danger') {
                    ribbon.style.background = '#ef4444';
                    ribbon.innerText = 'CRITICAL: EMERGENCY BROADCAST MODE ACTIVE';
                    ribbon.classList.add('text-white');
                    ribbon.classList.remove('text-black');
                    submitBtn.style.boxShadow = '0 0 20px rgba(239, 68, 68, 0.5)';
                } else if (mode === 'warning') {
                    ribbon.style.background = '#f59e0b';
                    ribbon.innerText = 'SYSTEM: DEPLOYING REGULATORY WARNING';
                    ribbon.classList.add('text-black');
                    ribbon.classList.remove('text-white');
                    submitBtn.style.boxShadow = 'none';
                } else {
                    ribbon.style.background = '#0ea5e9';
                    ribbon.innerText = 'OPERATIONAL MODE: STANDARD INFORMATION';
                    ribbon.classList.add('text-white');
                    ribbon.classList.remove('text-black');
                    submitBtn.style.boxShadow = 'none';
                }
            });
        });
    });
</script>

<style>
    .fw-black { font-weight: 900 !important; }
    .ls-1 { letter-spacing: 1px; }
    .bg-gradient-danger {
        background: linear-gradient(135deg, #ef4444, #991b1b);
    }
    .bg-gradient-danger:hover {
        background: linear-gradient(135deg, #f87171, #ef4444);
        transform: translateY(-2px);
    }
    .form-select option {
        background-color: #0f172a !important;
        color: white !important;
    }
    .glow-red {
        text-shadow: 0 0 10px rgba(239, 68, 68, 0.5);
    }
    @keyframes pulse-red {
        0% { opacity: 1; }
        50% { opacity: 0.5; }
        100% { opacity: 1; }
    }
    .urgency-trigger[value="danger"]:checked + label i {
        animation: pulse-red 1s infinite;
    }
</script>
@endsection
