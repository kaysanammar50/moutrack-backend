@extends('layouts.user-portal')

@section('title', 'Community Leaderboard - Kontributor Terbaik | Mountrack')

@section('styles')
<style>
    .leaderboard-header {
        background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 1)), url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        padding: 120px 0 60px;
        text-align: center;
    }

    .top-three-container {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 20px;
        margin-bottom: 60px;
        flex-wrap: wrap;
    }

    .podium-item {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 24px;
        padding: 30px;
        text-align: center;
        transition: transform 0.3s;
        position: relative;
    }

    .podium-item:hover {
        transform: translateY(-10px);
        border-color: var(--accent-emerald);
    }

    .podium-1 { order: 2; border-color: rgba(255, 215, 0, 0.3); min-width: 250px; padding-top: 50px; }
    .podium-2 { order: 1; border-color: rgba(192, 192, 192, 0.3); min-width: 220px; }
    .podium-3 { order: 3; border-color: rgba(205, 127, 50, 0.3); min-width: 220px; }

    .rank-badge {
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .rank-1 { background: linear-gradient(135deg, #ffd700, #b8860b); color: #453601; }
    .rank-2 { background: linear-gradient(135deg, #c0c0c0, #708090); color: #2d3436; }
    .rank-3 { background: linear-gradient(135deg, #cd7f32, #8b4513); color: #fff; }

    .podium-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 3px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 15px;
        object-fit: cover;
    }

    .podium-1 .podium-avatar { width: 100px; height: 100px; border-color: #ffd700; }

    .leaderboard-table {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .table {
        margin-bottom: 0;
        color: white;
    }

    .table thead th {
        background: rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 20px;
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .table tbody td {
        background: transparent;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding: 20px;
        vertical-align: middle;
    }

    .table tbody tr:hover td {
        background: rgba(255, 255, 255, 0.03);
    }

    .user-pill {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-avatar-sm {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        background: var(--bg-midnight-light);
    }

    .stat-badge {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .points-text {
        font-weight: 800;
        color: var(--accent-emerald);
        font-size: 1.1rem;
    }

    .fomo-banner {
        background: linear-gradient(to right, rgba(16, 185, 129, 0.1), transparent);
        border-left: 4px solid var(--accent-emerald);
        padding: 20px;
        border-radius: 0 12px 12px 0;
        margin-top: 40px;
    }
</style>
@endsection

@php
    function getUserBadge($user, $rank) {
        if ($user->username === 'mountrack_operator') return ['label' => 'Verified Admin', 'icon' => 'fa-shield-check', 'color' => '#3b82f6'];
        if ($rank === 0) return ['label' => 'Grandmaster', 'icon' => 'fa-crown', 'color' => '#fbbf24'];
        if ($user->photos_count >= 10) return ['label' => 'Visual Pioneer', 'icon' => 'fa-camera', 'color' => '#10b981'];
        if ($user->reviews_count >= 5) return ['label' => 'Top Reviewer', 'icon' => 'fa-comment-alt', 'color' => '#8b5cf6'];
        return ['label' => 'Active Explorer', 'icon' => 'fa-hiking', 'color' => '#64748b'];
    }
@endphp

<section class="leaderboard-header">
    <div class="container">
        <h1 class="display-4 fw-bold text-white mb-3" data-aos="fade-up">Community Heroes</h1>
        <p class="lead text-white-50 mx-auto" style="max-width: 600px;" data-aos="fade-up" data-aos-delay="100">
            Apresiasi untuk para pendaki yang berkontribusi paling aktif membagikan info jalur dan keindahan gunung Indonesia.
        </p>
    </div>
</section>

<section class="py-5" style="background-color: var(--bg-midnight);">
    <div class="container pb-5">
        
        <!-- Top 3 Podium -->
        <div class="top-three-container">
            @foreach($topContributors->take(3) as $index => $user)
                @php $badge = getUserBadge($user, $index); @endphp
                <div class="podium-item podium-{{ $index + 1 }}" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                    <div class="rank-badge rank-{{ $index + 1 }}">{{ $index + 1 }}</div>
                    <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=10b981&color=fff' }}" class="podium-avatar" alt="{{ $user->name }}">
                    <h5 class="text-white fw-bold mb-1">
                        {{ $user->name }}
                        @if($user->username === 'mountrack_operator')
                            <i class="fas fa-check-circle text-primary ms-1" title="Verified Staff"></i>
                        @endif
                    </h5>
                    
                    <div class="mb-3">
                        <span class="badge rounded-pill px-3 py-1" style="background: {{ $badge['color'] }}20; color: {{ $badge['color'] }}; border: 1px solid {{ $badge['color'] }}40;">
                            <i class="fas {{ $badge['icon'] }} me-1"></i> {{ $badge['label'] }}
                        </span>
                    </div>

                    <div class="points-text">{{ number_format($user->photos_count + $user->reviews_count) }} Points</div>
                    <div class="mt-2 text-white-50 small">
                        {{ $user->photos_count }} Photos • {{ $user->reviews_count }} Reviews
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Leaderboard Table -->
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="leaderboard-table" data-aos="fade-up">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>User</th>
                                    <th>Achievement</th>
                                    <th class="text-center">Contributions</th>
                                    <th class="text-end">Total Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topContributors as $index => $user)
                                @php $badge = getUserBadge($user, $index); @endphp
                                <tr class="{{ $index < 3 ? 'bg-white bg-opacity-5' : '' }}">
                                    <td class="fw-bold ps-4">
                                        @if($index < 3)
                                            <i class="fas fa-trophy text-warning me-2"></i>
                                        @endif
                                        #{{ $index + 1 }}
                                    </td>
                                    <td>
                                        <div class="user-pill">
                                            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=334155&color=fff' }}" class="user-avatar-sm" alt="{{ $user->name }}">
                                            <div>
                                                <div class="fw-bold">
                                                    {{ $user->name }}
                                                    @if($user->username === 'mountrack_operator')
                                                        <i class="fas fa-check-circle text-primary ms-1"></i>
                                                    @endif
                                                </div>
                                                <small class="text-white-50">{{ '@' . $user->username }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="small" style="color: {{ $badge['color'] }}">
                                            <i class="fas {{ $badge['icon'] }} me-1"></i> {{ $badge['label'] }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <span class="stat-badge"><i class="fas fa-camera me-1"></i> {{ $user->photos_count }}</span>
                                            <span class="stat-badge"><i class="fas fa-comment me-1"></i> {{ $user->reviews_count }}</span>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="points-text">{{ number_format($user->photos_count + $user->reviews_count) }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- CTA Banner -->
                <div class="fomo-banner d-flex align-items-center justify-content-between flex-wrap gap-3" data-aos="fade-right">
                    <div>
                        <h5 class="text-white fw-bold mb-1">Ingin Namamu Ada di Sini?</h5>
                        <p class="text-white-50 mb-0 small">Berkontribusilah dengan membagikan foto & review jalur di gunung tujuanmu.</p>
                    </div>
                    <a href="{{ route('user-portal.download') }}" class="btn btn-emerald rounded-pill px-4">
                        Mulai Berkontribusi di App <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
