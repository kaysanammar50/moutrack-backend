@extends('layouts.adventure')

@section('title', 'Daftar Jalur')

@section('content')
<div class="container-fluid mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 page-title text-white mb-1">{{ __('dashboard.nav.geo_master_center') }}</h1>
            <p class="text-white-50 small mb-0">{{ __('dashboard.mountain.subtitle') ?? 'Database & Track Mapping' }}</p>
        </div>
        <a href="{{ url('/jalur/create') }}" class="btn btn-emerald fw-bold">
            <i class="bi bi-plus-circle me-1"></i> Tambah Jalur Baru
        </a>
    </div>

    <!-- TACTICAL GEOGRAPHIC TABS -->
    <ul class="nav nav-tabs border-secondary mb-4" id="geoHubTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/gunung') }}">
                <i class="fas fa-mountain me-2"></i>{{ __('dashboard.nav.mountain_data') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link active bg-transparent border-0 border-bottom border-emerald border-3 fw-bold text-emerald" href="{{ url('/jalur') }}">
                <i class="fas fa-route me-2"></i>{{ __('dashboard.nav.trails') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/gear') }}">
                <i class="fas fa-boxes-stacked me-2"></i>{{ __('dashboard.nav.gear') }}
            </a>
        </li>
    </ul>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter & Search --}}
    <div class="card glass-card mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ url('/jalur') }}" class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary text-white-50"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-transparent border-secondary text-white" placeholder="Cari gunung atau jalur..." style="color: white !important;">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="tingkat_kesulitan" class="form-select bg-transparent border-secondary text-white">
                        <option value="" class="text-dark">Semua Kesulitan</option>
                        <option value="mudah" class="text-dark" {{ request('tingkat_kesulitan') == 'mudah' ? 'selected' : '' }}>Mudah</option>
                        <option value="sedang" class="text-dark" {{ request('tingkat_kesulitan') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="sulit" class="text-dark" {{ request('tingkat_kesulitan') == 'sulit' ? 'selected' : '' }}>Sulit</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Cari</button>
                    <a href="{{ url('/jalur') }}" class="btn btn-outline-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="card glass-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-center text-white">No</th>
                            <th class="text-white">Gunung</th>
                            <th class="text-white">Nama Jalur</th>
                            <th class="text-center text-white">Estimasi</th>
                            <th class="text-center text-white">Kesulitan</th>
                            <th class="text-center text-white">Peta</th>
                            <th class="text-center text-white">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jalurs as $index => $jalur)
                            <tr>
                                <td class="text-center text-white">{{ $jalurs->firstItem() + $index }}</td>
                                <td class="text-white fw-bold">{{ $jalur->gunung->nama_gunung ?? '-' }}</td>
                                <td class="text-white">{{ $jalur->nama_jalur }}</td>
                                <td class="text-center text-white-50">{{ $jalur->estimasi_waktu }}</td>
                                <td class="text-center">
                                    @php
                                        $diff = strtolower($jalur->tingkat_kesulitan);
                                        $badgeClass = match($diff) {
                                            'mudah' => 'bg-success',
                                            'sedang' => 'bg-warning text-dark',
                                            'sulit' => 'bg-danger',
                                            default => 'bg-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($jalur->tingkat_kesulitan) }}</span>
                                </td>
                                <td class="text-center">
                                    @if($jalur->foto_peta)
                                        <div class="ratio ratio-1x1 mx-auto" style="width: 40px;">
                                            <img src="{{ asset('storage/'.$jalur->foto_peta) }}" class="rounded object-fit-cover border border-secondary" alt="Peta">
                                        </div>
                                    @else
                                        <span class="text-white-50 small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ url('/jalur/show/'.$jalur->id) }}" class="btn btn-info btn-sm text-white" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ url('/jalur/edit/'.$jalur->id) }}" class="btn btn-warning btn-sm text-dark" title="Edit Data">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ url('/jalur/delete/'.$jalur->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm text-white" title="Hapus Data">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-white-50">
                                    <i class="bi bi-signpost-split fs-1 mb-2 opacity-50"></i>
                                    <p class="mb-0">Tidak ada data jalur ditemukan</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 d-flex justify-content-center">
                {{ $jalurs->appends(request()->input())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
