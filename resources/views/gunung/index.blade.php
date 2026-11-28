@extends('layouts.adventure')

@section('title', __('dashboard.mountain.list'))

@section('content')
<div class="container-fluid mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 page-title text-white mb-1">{{ __('dashboard.nav.geo_master_center') }}</h1>
            <p class="text-white-50 small mb-0">{{ __('dashboard.mountain.subtitle') ?? 'Database & Track Mapping' }}</p>
        </div>
    </div>

    <!-- TACTICAL GEOGRAPHIC TABS -->
    <ul class="nav nav-tabs border-secondary mb-4" id="geoHubTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active bg-transparent border-0 border-bottom border-emerald border-3 fw-bold text-emerald" href="{{ url('/gunung') }}">
                <i class="fas fa-mountain me-2"></i>Database Gunung
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/jalur') }}">
                <i class="fas fa-route me-2"></i>Jalur Pendakian
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/gear') }}">
                <i class="fas fa-boxes-stacked me-2"></i>Inventaris Pendakian
            </a>
        </li>
    </ul>

    <!-- Gunakan class card dari theme -->
    <div class="card glass-card mb-4">
        <div class="card-body">
            {{-- Tombol Tambah Gunung --}}
            <div class="d-flex justify-content-between mb-3">
                <a href="{{ url('/gunung/create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> {{ __('dashboard.mountain.add') }}
                </a>

                {{-- 🔍 Form Search dan Filter --}}
                <form action="{{ url('/gunung') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control bg-transparent text-white border-secondary"
                           placeholder="{{ __('dashboard.mountain.search_placeholder') }}"
                           value="{{ request('search') }}">
                    <select name="sort" class="form-select bg-transparent text-white border-secondary">
                        <option value="" class="text-dark">{{ __('dashboard.mountain.sort') }}</option>
                        <option value="nama_asc" class="text-dark" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>{{ __('dashboard.mountain.name_az') }}</option>
                        <option value="nama_desc" class="text-dark" {{ request('sort') == 'nama_desc' ? 'selected' : '' }}>{{ __('dashboard.mountain.name_za') }}</option>
                        <option value="tinggi_asc" class="text-dark" {{ request('sort') == 'tinggi_asc' ? 'selected' : '' }}>{{ __('dashboard.mountain.height_low_high') }}</option>
                        <option value="tinggi_desc" class="text-dark" {{ request('sort') == 'tinggi_desc' ? 'selected' : '' }}>{{ __('dashboard.mountain.height_high_low') }}</option>
                    </select>
                    <!-- Status filter -->
                    <select name="status" class="form-select bg-transparent text-white border-secondary ms-2">
                        <option value="" class="text-dark">All</option>
                        <option value="buka" class="text-dark" {{ request('status') == 'buka' ? 'selected' : '' }}>Buka</option>
                        <option value="tutup" class="text-dark" {{ request('status') == 'tutup' ? 'selected' : '' }}>Tutup</option>
                    </select>
                    <!-- Per page selector -->
                    <select name="per_page" class="form-select bg-transparent text-white border-secondary ms-2" style="max-width:80px;">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                    <button type="submit" class="btn btn-emerald"><i class="bi bi-search"></i></button>
                </form>
            </div>

            {{-- Tabel Data --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-center text-white">{{ __('dashboard.mountain.table.no') }}</th>
                            <th class="text-white">{{ __('dashboard.mountain.table.name') }}</th>
                            <th class="text-center text-white">{{ __('dashboard.mountain.table.height') }}</th>
                            <th class="text-white">{{ __('dashboard.mountain.table.location') }}</th>
                            <th class="text-white">{{ __('dashboard.mountain.table.description') }}</th>
                            <th class="text-center text-white">{{ __('dashboard.mountain.table.photo') }}</th>
                            <th class="text-center text-white">{{ __('dashboard.mountain.table.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gunungs as $index => $g)
                            <tr>
                                <td class="text-center text-white-50">{{ $index + 1 }}</td>
                                <td class="fw-bold text-white">{{ $g->nama_gunung }}</td>
                                <td class="text-center">
                                    <span class="badge border border-warning text-warning bg-transparent shadow-sm">
                                        <i class="fas fa-ruler-vertical me-1"></i> {{ $g->tinggi_mdpl }} mdpl
                                    </span>
                                </td>
                                <td class="text-white opacity-75">{{ $g->lokasi }}</td>
                                <td class="text-white-50 small opacity-50">{{ Str::limit(strip_tags($g->deskripsi), 50) }}</td>
                                <td class="text-center">
                                    @if($g->foto)
                                        <div class="ratio ratio-1x1 mx-auto" style="width: 50px;">
                                            <img src="{{ asset('storage/'.$g->foto) }}" class="rounded object-fit-cover border border-secondary" alt="Foto">
                                        </div>
                                    @else
                                        <span class="text-muted small">{{ __('dashboard.mountain.table.no_photo') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ url('/gunung/show/'.$g->id) }}" class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                        <a href="{{ url('/gunung/'.$g->id.'/gears') }}" class="btn btn-secondary btn-sm text-white" title="Equipment"><i class="bi bi-tools"></i></a>
                                        <a href="{{ url('/gunung/edit/'.$g->id) }}" class="btn btn-warning btn-sm text-dark" title="Edit"><i class="bi bi-pencil"></i></a>
                                        
                                        {{-- Toggle Status Button --}}
                                        <form action="{{ route('gunung.toggleStatus', $g->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn {{ $g->status == 'buka' ? 'btn-danger' : 'btn-success' }} btn-sm text-white" title="{{ $g->status == 'buka' ? 'Tutup Jalur' : 'Buka Jalur' }}">
                                                <i class="fas {{ $g->status == 'buka' ? 'fa-lock' : 'fa-lock-open' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ url('/gunung/delete/'.$g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('dashboard.mountain.table.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-dark btn-sm text-white" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">{{ __('dashboard.mountain.table.empty') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex justify-content-center">
                {{ $gunungs->appends(request()->input())->links() }}
            </div>
        </div>
    </div>

    <footer class="pt-4 mt-5 border-top border-secondary text-center text-muted small opacity-50">
         <p>2025 © Mountrack Admin</p>
    </footer>
</div>
@endsection
