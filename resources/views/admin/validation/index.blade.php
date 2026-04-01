@extends('layouts.adventure')

@section('title', 'Validation Hub - Admin Command Center')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between bg-dark p-4 rounded-3 border-start border-4 border-success shadow-sm">
                <div>
                    <h6 class="text-success fw-bold text-uppercase mb-1" style="letter-spacing: 2px;">Command Center</h6>
                    <h2 class="text-white fw-black mb-0">INTELLIGENCE HUB</h2>
                    <p class="text-white-50 mb-0 mt-2 small">Moderate user-generated content and reports in real-time.</p>
                </div>
                <div class="d-flex gap-2">
                    <div class="bg-white bg-opacity-10 p-3 rounded-3 text-center" style="min-width: 100px;">
                        <span class="d-block text-white-50 small mb-1 uppercase">Pending</span>
                        <span class="h4 fw-bold text-white mb-0">{{ count($trailPending) + count($waterPending) + count($photosPending) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="row mb-4">
        <div class="col-12">
            <ul class="nav nav-pills bg-dark p-2 rounded-3 border border-secondary border-opacity-25 shadow-sm">
                <li class="nav-item">
                    <a class="nav-link {{ $tab == 'trail' ? 'active bg-success' : 'text-white' }}" href="?tab=trail">
                        <i class="fas fa-route me-2"></i> Trail Reports
                        @if(count($trailPending) > 0)
                        <span class="badge bg-danger ms-2">{{ count($trailPending) }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item ms-2">
                    <a class="nav-link {{ $tab == 'water' ? 'active bg-success' : 'text-white' }}" href="?tab=water">
                        <i class="fas fa-droplet me-2"></i> Water Sources
                        @if(count($waterPending) > 0)
                        <span class="badge bg-danger ms-2">{{ count($waterPending) }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item ms-2">
                    <a class="nav-link {{ $tab == 'photos' ? 'active bg-success' : 'text-white' }}" href="?tab=photos">
                        <i class="fas fa-images me-2"></i> Community Photos
                        @if(count($photosPending) > 0)
                        <span class="badge bg-danger ms-2">{{ count($photosPending) }}</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Content Area -->
    <div class="row">
        <div class="col-12">
            @if($tab == 'trail')
                @include('admin.validation.partials.trail')
            @elseif($tab == 'water')
                @include('admin.validation.partials.water')
            @elseif($tab == 'photos')
                @include('admin.validation.partials.photos')
            @endif
        </div>
    </div>
</div>

<style>
    .validation-card {
        background: #1e293b;
        border: 1px solid rgba(255,255,255,0.1);
        transition: all 0.3s ease;
        border-radius: 16px;
        overflow: hidden;
    }
    .validation-card:hover {
        border-color: #10b981;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .img-validation, .validation-card img {
        height: 100%;
        min-height: 250px;
        width: 100%;
        object-fit: cover;
    }
    .fw-black { font-weight: 900 !important; }
    .bg-success-soft { background: rgba(16, 185, 129, 0.1); }
    .bg-warning-soft { background: rgba(245, 158, 11, 0.1); }
    .bg-primary-soft { background: rgba(59, 130, 246, 0.1); }
    .status-badge-pending {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.2);
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: bold;
        text-transform: uppercase;
    }
    .btn-action {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .btn-action:hover {
        transform: scale(1.1);
    }
</style>
@endsection
