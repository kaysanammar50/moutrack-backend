@extends('layouts.user-portal')

@section('title', 'Peringkat Kontributor - Mountrack')

@section('content')
<!-- Page Header -->
<section class="page-header py-5 bg-gradient">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-4 fw-bold text-white mb-3">
                    <i class="fas fa-trophy me-2 text-warning"></i>
                    Peringkat Kontributor
                </h1>
                <p class="lead text-white-50">
                    Apresiasi bagi para pendaki yang aktif berbagi informasi untuk keselamatan bersama.
                </p>
            </div>
            <div class="col-md-4 text-end" data-aos="fade-left">
                <a href="{{ route('user-portal.download') }}" class="btn btn-primary-hero btn-lg rounded-pill">
                    <i class="fab fa-google-play me-2"></i>
                    Gabung Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Leaderboard Table Section -->
<section class="py-5" style="background-color: var(--bg-midnight);">
    <div class="container">
        <div class="glass-monitor-card p-0 overflow-hidden border-0 shadow-lg">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0 align-middle">
                    <thead class="bg-dark text-white-50">
                        <tr>
                            <th class="ps-4 py-3" style="width: 80px;">Rank</th>
                            <th class="py-3">Pendaki</th>
                            <th class="py-3 text-center">Level</th>
                            <th class="py-3 text-center">Kontribusi</th>
                            <th class="py-3 text-end pe-4">Total Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $user)
                        <tr>
                            <td class="ps-4">
                                @if($index == 0)
                                    <span class="rank-badge rank-1">1</span>
                                @elseif($index == 1)
                                    <span class="rank-badge rank-2">2</span>
                                @elseif($index == 2)
                                    <span class="rank-badge rank-3">3</span>
                                @else
                                    <span class="rank-badge rank-others">{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="position-relative">
                                        @if($user->avatar_url)
                                        <img src="{{ $user->avatar_url }}" 
                                             class="rounded-circle me-3 border border-2 border-secondary" 
                                             width="48" height="48"
                                             alt="{{ $user->name }}">
                                        @else
                                        <div class="avatar-circle me-3">
                                            {{ strtoupper(substr($user->display_name, 0, 1)) }}
                                        </div>
                                        @endif
                                        @if($index < 3)
                                        <div class="crown-icon">👑</div>
                                        @endif
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold text-white">{{ $user->display_name }}</h6>
                                        <div class="d-flex gap-1 mt-1">
                                            @foreach($user->badges as $badge)
                                            <span class="badge extra-small bg-{{ strtolower($badge) }}-subtle text-{{ strtolower($badge) }}">{{ $badge }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-outline-emerald px-3">
                                    {{ $user->level }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-3 text-white-50 small">
                                    <span title="Foto"><i class="fas fa-camera me-1"></i> {{ $user->photos_count }}</span>
                                    <span title="Review"><i class="fas fa-star me-1"></i> {{ $user->reviews_count }}</span>
                                    <span title="Laporan"><i class="fas fa-flag me-1"></i> {{ $user->trail_reports_count }}</span>
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <span class="fs-5 fw-bold text-emerald">{{ number_format($user->total_points) }}</span>
                                <small class="text-white-50 ms-1">XP</small>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5 text-center" data-aos="fade-up">
            <div class="p-4 rounded-4 bg-dark border border-secondary border-opacity-25 d-inline-block">
                <p class="mb-0 text-white-50">
                    <i class="fas fa-info-circle me-2 text-info"></i>
                    Poin dihitung berdasarkan: Foto (10), Review (15), Sumber Air (20), dan Laporan Jalur (25).
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Locked Features FOMO -->
<section class="py-5 bg-gradient-midnight">
    <div class="container text-center">
        <h2 class="fw-bold text-white mb-4">Ingin Masuk ke Jajaran Top Kontributor?</h2>
        <p class="lead text-white-50 mb-5 mx-auto" style="max-width: 700px;">
            Unduh aplikasi Mountrack untuk mulai berbagi informasi jalur, memberikan review, dan mengumpulkan poin untuk menjadi pendaki legendaris!
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('user-portal.download') }}" class="btn btn-primary-hero btn-lg px-5 py-3 rounded-pill">
                <i class="fab fa-google-play me-2"></i> Unduh Sekarang
            </a>
        </div>
    </div>
</section>

@endsection

@section('styles')
<style>
    .avatar-circle {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--accent-emerald) 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .rank-badge {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-weight: bold;
    }

    .rank-1 { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); color: #451a03; }
    .rank-2 { background: linear-gradient(135deg, #94a3b8 0%, #475569 100%); color: white; }
    .rank-3 { background: linear-gradient(135deg, #d97706 0%, #92400e 100%); color: white; }
    .rank-others { background: rgba(255,255,255,0.05); color: #94a3b8; border: 1px solid rgba(255,255,255,0.1); }

    .crown-icon {
        position: absolute;
        top: -10px;
        left: -5px;
        font-size: 1.2rem;
        transform: rotate(-15deg);
    }

    .text-emerald { color: #10b981; }
    .bg-outline-emerald {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .bg-bronze-subtle { background: rgba(217, 119, 6, 0.1); color: #fbbf24; }
    .bg-silver-subtle { background: rgba(148, 163, 184, 0.1); color: #94a3b8; }
    .bg-gold-subtle { background: rgba(251, 191, 36, 0.1); color: #fbbf24; }
    .bg-diamond-subtle { background: rgba(56, 189, 248, 0.1); color: #38bdf8; }
    .bg-platinum-subtle { background: rgba(129, 140, 248, 0.1); color: #818cf8; }
    .bg-legendary-subtle { background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(168, 85, 247, 0.1)); color: #ec4899; }

    .extra-small { font-size: 0.65rem; padding: 2px 6px; }
</style>
@endsection
