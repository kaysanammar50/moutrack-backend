@extends('layouts.adventure')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold mb-1">{{ __('dashboard.nav.rescue_command_hub') }}</h2>
            <p class="text-muted mb-0">{{ __('dashboard.live_monitor.subtitle') }}</p>
        </div>
        <a href="{{ url('/kontak/create') }}" class="btn btn-danger fw-bold">
            <i class="fas fa-plus me-2"></i>{{ __('dashboard.nav.emergency_contacts') }}
        </a>
    </div>

    <!-- TACTICAL RESCUE TABS -->
    <ul class="nav nav-tabs border-secondary mb-4" id="rescueHubTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/sos-center') }}">
                <i class="fas fa-satellite-dish me-2"></i>{{ __('dashboard.nav.sos_center') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link active bg-transparent border-0 border-bottom border-danger border-3 fw-bold text-danger" href="{{ url('/kontak') }}">
                <i class="fas fa-phone-alt me-2"></i>{{ __('dashboard.nav.emergency_contacts') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/emergency-toolkit') }}">
                <i class="fas fa-toolbox me-2"></i>{{ __('dashboard.nav.emergency_toolkit') }}
            </a>
        </li>
    </ul>

@if(session('success'))
    <div class="alert alert-success bg-success bg-opacity-25 text-white border-success mb-4">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0">
            <thead class="border-bottom border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                <tr class="text-white-50 text-uppercase small ls-1">
                    <th>Gunung</th>
                    <th>Nama Pos / Unit</th>
                    <th>Nomor Telepon</th>
                    <th>Koordinat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-white">
                @forelse($kontaks as $k)
                <tr>
                    <td class="fw-bold text-safety-orange">{{ $k->gunung->nama_gunung ?? '-' }}</td>
                    <td><span class="fw-bold">{{ $k->nama_pos }}</span></td>
                    <td>
                        <a href="tel:{{ $k->no_telp }}" class="text-white text-decoration-none bg-dark px-2 py-1 rounded">
                            <i class="fas fa-phone me-2 text-success"></i>{{ $k->no_telp }}
                        </a>
                    </td>
                    <td class="small text-white-50">
                        @if($k->latitude && $k->longitude)
                            <a href="https://maps.google.com/?q={{ $k->latitude }},{{ $k->longitude }}" target="_blank" class="text-info text-decoration-none">
                                <i class="fas fa-map-marker-alt me-1"></i> {{ $k->latitude }}, {{ $k->longitude }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ url('/kontak/edit/'.$k->id) }}" class="btn btn-warning btn-sm text-dark"><i class="fas fa-pencil-alt"></i></a>
                        <form action="{{ url('/kontak/delete/'.$k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kontak ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm text-white"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-white-50">
                        <i class="fas fa-phone-slash fa-3x mb-3 text-secondary opacity-50"></i>
                        <p>Belum ada data kontak darurat.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-center">
        {{ $kontaks->links() }}
    </div>
    </div>
</div>
@endsection
