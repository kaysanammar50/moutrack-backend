@extends('layouts.user-portal')

@section('title', 'Rencana Trip - Rencanakan Pendakianmu | Mountrack')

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
        <h1 class="display-4 fw-bold text-white mb-3" data-aos="fade-up">Rencana Trip</h1>
        <p class="lead text-white-50 mx-auto" style="max-width: 600px;" data-aos="fade-up" data-aos-delay="100">
            Rencanakan pendakian berdasarkan data gunung, jalur, dan perlengkapan di database Mountrack — bukan tebakan acak.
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
                                        <option value="{{ $mountain->id }}" {{ $mountain->status !== 'buka' ? 'disabled' : '' }}>
                                            {{ $mountain->nama_gunung }} ({{ number_format($mountain->tinggi_mdpl) }} mdpl){{ $mountain->status !== 'buka' ? ' — TUTUP' : '' }}
                                        </option>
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
                                    <option value="beginner">Pemula</option>
                                    <option value="intermediate">Menengah</option>
                                    <option value="advanced">Mahir</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Domisili / Kota Keberangkatan <small class="text-white-50">(Untuk estimasi akurat ongkos transport)</small></label>
                                <input type="text" class="form-control" name="origin_city" placeholder="Contoh: Jakarta, Surabaya, dll..." required>
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn-generate">
                                    <i class="fas fa-route me-2"></i> BUAT RENCANA
                                </button>
                                <div id="planner-feedback" class="mt-3" style="display:none;"></div>
                            </div>
                        </div>
                    </form>

                    <div id="plan-result">
                        <div class="result-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="text-white fw-bold mb-0" id="result-title">Rencana Pendakian</h3>
                                <button onclick="window.print()" class="btn btn-sm btn-outline-light btn-print">
                                    <i class="fas fa-print me-1"></i> Cetak
                                </button>
                            </div>
                            
                            <div class="row g-4 mb-3">
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Ketinggian</h6>
                                    <div id="result-height" class="text-white fs-5 fw-bold">---</div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Durasi</h6>
                                    <div id="result-duration" class="text-white fs-5 fw-bold">---</div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Kesulitan</h6>
                                    <div id="result-difficulty" class="text-white fs-5 fw-bold">---</div>
                                </div>
                                <div class="col-md-3">
                                    <h6 class="text-white-50 text-uppercase small fw-bold">Total Estimasi</h6>
                                    <div id="result-cost" class="text-white fs-5 fw-bold">---</div>
                                    <small class="text-white-50">per orang, belum termasuk sewa alat</small>
                                </div>
                            </div>

                            <div id="result-live" class="mb-4 p-3 rounded-3" style="background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.2); display:none;">
                                <h6 class="text-success text-uppercase small fw-bold mb-2">
                                    <i class="fas fa-bolt me-1"></i> Data Langsung (saat rencana dibuat)
                                </h6>
                                <div id="result-live-body" class="text-white-50 small"></div>
                            </div>

                            <div class="mb-4" id="result-cost-section" style="display:none;">
                                <h6 class="text-white-50 text-uppercase small fw-bold mb-3">Rincian Biaya</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm text-white-50 mb-0" style="background: transparent; --bs-table-bg: transparent;">
                                        <thead>
                                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                                                <th class="text-white-50">Komponen</th>
                                                <th class="text-white-50">Estimasi</th>
                                                <th class="text-white-50">Sumber</th>
                                            </tr>
                                        </thead>
                                        <tbody id="result-cost-breakdown"></tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row g-4 mt-2">
                                <div class="col-md-7">
                                    <h6 class="text-white-50 text-uppercase small fw-bold mb-3">Itinerary</h6>
                                    <p class="text-white-50 small mb-2" id="result-jalur" style="display:none;"></p>
                                    <div id="result-best-season" class="badge bg-warning text-dark mb-3 w-100 p-2 text-start" style="white-space: normal; display:none;"></div>
                                    <div id="result-itinerary">
                                        <!-- Steps -->
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <h6 class="text-white-50 text-uppercase small fw-bold mb-3">Perlengkapan Disarankan</h6>
                                    <div id="result-gear"></div>
                                    
                                    <div id="result-nutrition" class="mt-4 p-3 rounded-3" style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); display:none;">
                                        <h6 class="text-warning text-uppercase small fw-bold mb-2">
                                            <i class="fas fa-fire-burner me-1"></i> Nutrisi & Hidrasi
                                        </h6>
                                        <div class="row g-2 text-white-50 small mb-2">
                                            <div class="col-6"><strong><i class="fas fa-fire me-1 text-danger"></i> Kalori:</strong> <span id="nutri-cal"></span></div>
                                            <div class="col-6"><strong><i class="fas fa-tint me-1 text-info"></i> Air:</strong> <span id="nutri-water"></span></div>
                                        </div>
                                        <div class="text-white-50 small">
                                            <strong>Saran Makanan:</strong><br>
                                            <ul id="nutri-food" class="ps-3 mb-0"></ul>
                                        </div>
                                    </div>

                                    <h6 class="text-white-50 text-uppercase small fw-bold mb-3 mt-4">Tips Keselamatan</h6>
                                    <ul id="result-tips" class="text-white-50 small ps-3 mb-0"></ul>
                                </div>
                            </div>

                            <hr class="my-4 border-light opacity-10">
                            <p class="text-white-50 small" id="result-disclaimer"></p>

                            <div class="alert bg-dark border-secondary bg-opacity-50 text-center mb-0">
                                <p class="text-white-50 small mb-3">
                                    <i class="fas fa-info-circle me-1"></i> Untuk peta GPX offline, manifest digital, dan SOS — gunakan aplikasi Mountrack.
                                </p>
                                <a href="{{ route('user-portal.download') }}" class="btn btn-outline-success rounded-pill px-4">
                                    <i class="fab fa-google-play me-1"></i> Lanjutkan di Aplikasi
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
        const feedback = document.getElementById('planner-feedback');

        const showFeedback = (type, message) => {
            if (!feedback) return;
            const safeMessage = (message || '').toString();
            feedback.style.display = 'block';
            feedback.innerHTML = `
                <div class="alert alert-${type} border-0 mb-0" role="alert" style="background: rgba(0,0,0,0.35); color: white;">
                    <i class="fas ${type === 'danger' ? 'fa-triangle-exclamation' : 'fa-circle-info'} me-2"></i>
                    <span>${safeMessage}</span>
                </div>
            `;
        };

        const hideFeedback = () => {
            if (!feedback) return;
            feedback.style.display = 'none';
            feedback.innerHTML = '';
        };

        hideFeedback();
        resultSection.style.display = 'none';

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> MEMBUAT RENCANA...';

        (async () => {
            try {
                const response = await fetch('{{ route("api.trip.generate") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const raw = await response.text();
                let data = null;
                try {
                    data = raw ? JSON.parse(raw) : null;
                } catch (parseErr) {
                    data = null;
                }

                if (!response.ok) {
                    let msg = (data && data.message) || `Gagal membuat rencana (HTTP ${response.status}).`;
                    if (data && data.errors) {
                        const first = Object.values(data.errors)[0];
                        if (first && first[0]) msg = first[0];
                    }
                    if (response.status === 500 && msg.includes('Malformed UTF-8')) {
                        msg = 'Data gunung mengandung karakter tidak valid. Coba gunung lain atau hubungi admin.';
                    }
                    showFeedback('danger', msg);
                    return;
                }

                if (!data || !data.mountain) {
                    showFeedback('danger', 'Respon server tidak valid. Coba lagi beberapa saat.');
                    return;
                }

                document.getElementById('result-title').innerText = 'Rencana: ' + data.mountain;
                document.getElementById('result-height').innerText = data.height || '—';
                document.getElementById('result-duration').innerText = data.duration || '—';
                document.getElementById('result-difficulty').innerText = data.difficulty || '—';
                document.getElementById('result-cost').innerText = data.estimated_cost || '—';

                const fmtRp = (n) => 'Rp ' + Number(n).toLocaleString('id-ID');
                const costSection = document.getElementById('result-cost-section');
                const costBody = document.getElementById('result-cost-breakdown');
                if (Array.isArray(data.cost_breakdown) && data.cost_breakdown.length > 0) {
                    costSection.style.display = 'block';
                    costBody.innerHTML = '';
                    data.cost_breakdown.forEach(item => {
                        const tr = document.createElement('tr');
                        tr.className = 'border-secondary';
                        const range = item.amount_min === item.amount_max
                            ? fmtRp(item.amount_min)
                            : fmtRp(item.amount_min) + ' - ' + fmtRp(item.amount_max);
                        const srcBadge = item.source === 'database'
                            ? '<span class="badge bg-success">Database</span>'
                            : '<span class="badge bg-secondary">Estimasi</span>';
                        tr.innerHTML = `
                            <td class="text-white">${item.label}<br><small class="text-white-50">${item.unit || ''}</small></td>
                            <td class="text-white fw-semibold">${range}</td>
                            <td>${srcBadge}</td>
                        `;
                        costBody.appendChild(tr);
                    });
                } else {
                    costSection.style.display = 'none';
                }

                const liveBox = document.getElementById('result-live');
                const liveBody = document.getElementById('result-live-body');
                const live = data.live_context;
                if (live) {
                    liveBox.style.display = 'block';
                    const parts = [];
                    parts.push(`<strong>Status gunung:</strong> ${live.mountain_status || '-'}`);
                    if (live.weather && live.weather.description) {
                        const t = live.weather.temperature != null ? `, ${live.weather.temperature}&deg;C` : '';
                        parts.push(`<strong>Cuaca BMKG:</strong> ${live.weather.description}${t}`);
                    }
                    if (live.trail_condition && live.trail_condition.description) {
                        parts.push(`<strong>Kondisi jalur:</strong> ${live.trail_condition.description}`);
                    }
                    if (live.guides_available > 0) {
                        parts.push(`<strong>Guide terdaftar:</strong> ${live.guides_available} orang`);
                    }
                    if (live.generated_at) {
                        const d = new Date(live.generated_at);
                        parts.push(`<small class="text-white-50 d-block mt-2">Diperbarui: ${d.toLocaleString('id-ID')}</small>`);
                    }
                    liveBody.innerHTML = parts.join('<br>');
                } else {
                    liveBox.style.display = 'none';
                }

                const jalurEl = document.getElementById('result-jalur');
                if (data.jalur) {
                    jalurEl.style.display = 'block';
                    jalurEl.innerHTML = '<i class="fas fa-hiking me-1"></i> Jalur utama: <strong>' + data.jalur + '</strong> • Level: ' + (data.skill_level || '—');
                } else {
                    jalurEl.style.display = 'none';
                }

                document.getElementById('result-disclaimer').innerText = data.disclaimer || '';
                
                const bestSeasonEl = document.getElementById('result-best-season');
                if (data.best_season) {
                    bestSeasonEl.style.display = 'block';
                    bestSeasonEl.innerHTML = '<i class="fas fa-calendar-check me-1"></i> <strong>Musim Terbaik:</strong> ' + data.best_season;
                } else {
                    bestSeasonEl.style.display = 'none';
                }

                // Nutrition
                const nutriBox = document.getElementById('result-nutrition');
                if (data.nutrition_plan) {
                    nutriBox.style.display = 'block';
                    document.getElementById('nutri-cal').innerText = data.nutrition_plan.total_calories + ' (' + data.nutrition_plan.calories_per_day + '/hari)';
                    document.getElementById('nutri-water').innerText = data.nutrition_plan.total_water_needed + ' (' + data.nutrition_plan.water_per_day + '/hari)';
                    
                    const foodList = document.getElementById('nutri-food');
                    foodList.innerHTML = '';
                    (data.nutrition_plan.food_recommendations || []).forEach(f => {
                        const li = document.createElement('li');
                        li.innerText = f;
                        foodList.appendChild(li);
                    });
                } else {
                    nutriBox.style.display = 'none';
                }

                // Itinerary
                const itinContainer = document.getElementById('result-itinerary');
                itinContainer.innerHTML = '';
                const itinerary = data.itinerary && typeof data.itinerary === 'object' ? data.itinerary : {};
                const itineraryEntries = Object.entries(itinerary);
                if (itineraryEntries.length === 0) {
                    itinContainer.innerHTML = `
                        <div class="itinerary-step">
                            <div class="text-white fw-bold">Itinerary</div>
                            <div class="text-white-50 small">Belum ada itinerary detail untuk pilihan ini.</div>
                        </div>
                    `;
                } else {
                    itineraryEntries.forEach(([day, itemData]) => {
                        const step = document.createElement('div');
                        step.className = 'itinerary-step mb-3';
                        
                        const titleText = typeof itemData === 'object' ? itemData.title : 'Perjalanan';
                        const descText = typeof itemData === 'object' ? itemData.desc : itemData;

                        step.innerHTML = `
                            <div class="d-flex align-items-center mb-1">
                                <span class="badge bg-emerald text-dark me-2" style="background-color: var(--accent-emerald)">${day}</span>
                                <span class="text-white fw-bold">${titleText}</span>
                            </div>
                            <div class="text-white-50 small">${descText}</div>
                        `;
                        itinContainer.appendChild(step);
                    });
                }

                const gearContainer = document.getElementById('result-gear');
                gearContainer.innerHTML = '';
                const gears = Array.isArray(data.recommended_gear) ? data.recommended_gear : [];
                if (gears.length === 0) {
                    const span = document.createElement('span');
                    span.className = 'gear-tag';
                    span.innerText = 'Perlengkapan dasar (detail di aplikasi)';
                    gearContainer.appendChild(span);
                } else {
                    gears.forEach(gear => {
                        const span = document.createElement('span');
                        span.className = 'gear-tag';
                        span.innerText = gear;
                        gearContainer.appendChild(span);
                    });
                }

                const tipsList = document.getElementById('result-tips');
                tipsList.innerHTML = '';
                (Array.isArray(data.tips) ? data.tips : []).forEach(tip => {
                    const li = document.createElement('li');
                    li.className = 'mb-1';
                    li.textContent = tip;
                    tipsList.appendChild(li);
                });

                resultSection.style.display = 'block';
                resultSection.scrollIntoView({ behavior: 'smooth' });
                showFeedback('success', 'Plan berhasil dibuat. Cek detailnya di bawah.');
            } catch (error) {
                console.error('Error:', error);
                showFeedback('danger', 'Koneksi bermasalah atau server sedang sibuk. Coba lagi ya.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-route me-2"></i> BUAT RENCANA';
            }
        })();
    });
</script>
@endsection
