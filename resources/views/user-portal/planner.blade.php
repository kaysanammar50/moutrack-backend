@extends('layouts.user-portal')

@section('title', 'Trip Planner - Rencanakan Pendakianmu | Mountrack')

@section('styles')
<style>
    .planner-header {
        background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.9)), url('https://images.unsplash.com/photo-1551632432-c735e524397b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        padding: 100px 0 60px;
        text-align: center;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 24px;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }

    .form-label {
        color: white;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .form-control, .form-select {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        border-radius: 12px;
        padding: 12px 20px;
    }

    .form-control:focus, .form-select:focus {
        background: rgba(255, 255, 255, 0.1);
        border-color: var(--accent-emerald);
        color: white;
        box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
    }

    .form-select option {
        background: var(--bg-midnight);
        color: white;
    }

    .btn-generate {
        background: var(--accent-emerald);
        color: #064e3b;
        font-weight: 700;
        border: none;
        padding: 15px 30px;
        border-radius: 12px;
        transition: all 0.3s;
        width: 100%;
        margin-top: 20px;
    }

    .btn-generate:hover {
        background: #34d399;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
    }

    #plan-result {
        display: none;
        margin-top: 40px;
    }

    .result-card {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(6, 182, 212, 0.1) 100%);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 20px;
        padding: 30px;
    }

    .gear-tag {
        display: inline-block;
        background: rgba(16, 185, 129, 0.2);
        color: var(--accent-emerald);
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.85rem;
        margin: 5px;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .itinerary-step {
        border-left: 2px dashed rgba(255, 255, 255, 0.2);
        padding-left: 25px;
        position: relative;
        padding-bottom: 20px;
    }

    .itinerary-step::before {
        content: '';
        position: absolute;
        left: -9px;
        top: 0;
        width: 16px;
        height: 16px;
        background: var(--accent-emerald);
        border-radius: 50%;
        box-shadow: 0 0 10px var(--accent-emerald);
    }

    @media print {
        .planner-header, #planner-form, .btn-print, .alert, footer, nav {
            display: none !important;
        }
        body { background: white !important; color: black !important; }
        .result-card { border: 2px solid #333 !important; background: white !important; color: black !important; padding: 0 !important; }
        .text-white, .text-white-50 { color: black !important; }
        .gear-tag { border: 1px solid #333 !important; color: black !important; }
    }
</style>
@endsection

@section('content')
<section class="planner-header">
    <div class="container">
        <h1 class="display-4 fw-bold text-white mb-3" data-aos="fade-up">Trip Planner</h1>
        <p class="lead text-white-50 mx-auto" style="max-width: 600px;" data-aos="fade-up" data-aos-delay="100">
            Rencanakan petualanganmu berikutnya dengan cerdas. Pilih gunung dan durasi, biarkan Mountrack membantu persiapannya.
        </p>
    </div>
</section>

<section class="py-5" style="background-color: var(--bg-midnight);">
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-card" data-aos="zoom-in">
                    <form id="planner-form">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label">Pilih Gunung</label>
                                <select class="form-select" name="gunung_id" required>
                                    <option value="" disabled selected>Pilih destinasi...</option>
                                    @foreach($mountains as $mountain)
                                        <option value="{{ $mountain->id }}">{{ $mountain->nama_gunung }} ({{ number_format($mountain->tinggi_mdpl) }} mdpl)</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Durasi (Hari)</label>
                                <input type="number" class="form-control" name="duration" min="1" max="7" value="2" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tingkat Pengalaman</label>
                                <select class="form-select" name="skill_level" required>
                                    <option value="beginner">Beginner</option>
                                    <option value="intermediate">Intermediate</option>
                                    <option value="advanced">Advanced</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn-generate">
                                    <i class="fas fa-magic me-2"></i> GENERATE PLAN
                                </button>
                            </div>
                        </div>
                    </form>

                    <div id="plan-result">
                        <div class="result-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="text-white fw-bold mb-0" id="result-title">Mountain Adventure Plan</h3>
                                <button onclick="window.print()" class="btn btn-sm btn-outline-light btn-print">
                                    <i class="fas fa-print me-1"></i> Print Plan
                                </button>
                            </div>
                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Height</h6>
                                    <div id="result-height" class="text-white fs-5 fw-bold">---</div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Duration</h6>
                                    <div id="result-duration" class="text-white fs-5 fw-bold">---</div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Difficulty</h6>
                                    <div id="result-difficulty" class="text-white fs-5 fw-bold">---</div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Estimated Cost</h6>
                                    <div id="result-cost" class="text-white fs-5 fw-bold">---</div>
                                </div>
                            </div>

                            <div class="row g-4 mt-2">
                                <div class="col-md-7">
                                    <h6 class="text-white-50 text-uppercase small fw-bold mb-3">Itinerary Preview</h6>
                                    <div id="result-itinerary">
                                        <!-- Steps -->
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <h6 class="text-white-50 text-uppercase small fw-bold mb-3">Recommended Gear</h6>
                                    <div id="result-gear">
                                        <!-- Gear tags will appear here -->
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 border-light opacity-10">

                            <div class="alert bg-dark border-secondary bg-opacity-50 text-center mb-0">
                                <p class="text-white-50 small mb-3">
                                    <i class="fas fa-info-circle me-1"></i> Ini adalah rencana dasar hasil simulasi AI. Dapatkan fitur navigasi offline, live tracking, dan monitoring SAR full-time dengan mendownload aplikasi Mountrack.
                                </p>
                                <a href="{{ route('user-portal.download') }}" class="btn btn-outline-success rounded-pill px-4">
                                    <i class="fab fa-google-play me-1"></i> Get Detailed Plan in App
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.getElementById('planner-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const resultSection = document.getElementById('plan-result');
        const submitBtn = this.querySelector('button[type="submit"]');

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> GENERATING...';

        fetch('{{ route("user-portal.planner.generate") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('result-title').innerText = data.mountain + ' Expedition';
            document.getElementById('result-height').innerText = data.height;
            document.getElementById('result-duration').innerText = data.duration;
            document.getElementById('result-difficulty').innerText = data.difficulty;
            document.getElementById('result-cost').innerText = data.estimated_cost;
            
            // Itinerary
            const itinContainer = document.getElementById('result-itinerary');
            itinContainer.innerHTML = '';
            for (const [day, desc] of Object.entries(data.itinerary)) {
                itinContainer.innerHTML += `
                    <div class="itinerary-step">
                        <div class="text-white fw-bold">${day}</div>
                        <div class="text-white-50 small">${desc}</div>
                    </div>
                `;
            }

            const gearContainer = document.getElementById('result-gear');
            gearContainer.innerHTML = '';
            data.recommended_gear.forEach(gear => {
                const span = document.createElement('span');
                span.className = 'gear-tag';
                span.innerText = gear;
                gearContainer.appendChild(span);
            });

            resultSection.style.display = 'block';
            resultSection.scrollIntoView({ behavior: 'smooth' });
            
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-magic me-2"></i> GENERATE PLAN';
        })
        .catch(error => {
            console.error('Error:', error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-magic me-2"></i> GENERATE PLAN';
            alert('Something went wrong. Please try again.');
        });
    });
</script>
@endsection
