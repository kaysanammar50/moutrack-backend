@extends('layouts.adventure')

@section('title', __('dashboard.mountain.list'))

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 page-title text-white">{{ __('dashboard.mountain.list') }}</h1>
    </div>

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
                    <button type="submit" class="btn btn-emerald"><i class="bi bi-search"></i></button>
                </form>
            </div>

            {{-- Tabel Data --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-center">{{ __('dashboard.mountain.table.no') }}</th>
                            <th>{{ __('dashboard.mountain.table.name') }}</th>
                            <th class="text-center">{{ __('dashboard.mountain.table.height') }}</th>
                            <th>{{ __('dashboard.mountain.table.location') }}</th>
                            <th>{{ __('dashboard.mountain.table.description') }}</th>
                            <th class="text-center">{{ __('dashboard.mountain.table.photo') }}</th>
                            <th class="text-center">{{ __('dashboard.mountain.table.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gunungs as $index => $g)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="fw-bold text-white">{{ $g->nama_gunung }}</td>
                                <td class="text-center">
                                    <span class="badge border border-warning text-warning bg-transparent shadow-sm">
                                        <i class="fas fa-ruler-vertical me-1"></i> {{ $g->tinggi_mdpl }} mdpl
                                    </span>
                                </td>
                                <td class="text-white">{{ $g->lokasi }}</td>
                                <td class="text-white-50 small">{{ Str::limit($g->deskripsi, 50) }}</td>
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
                                        <a href="{{ url('/gunung/show/'.$g->id) }}" class="btn btn-info btn-sm text-white"><i class="bi bi-eye"></i></a>
                                        <a href="{{ url('/gunung/'.$g->id.'/gears') }}" class="btn btn-primary btn-sm text-dark"><i class="bi bi-tools"></i></a>
                                        <a href="{{ url('/gunung/edit/'.$g->id) }}" class="btn btn-warning btn-sm text-dark"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ url('/gunung/delete/'.$g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('dashboard.mountain.table.confirm_delete') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm text-white"><i class="bi bi-trash"></i></button>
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
