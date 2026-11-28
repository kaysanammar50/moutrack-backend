@extends('layouts.adventure') {{-- sesuaikan kalau layout kamu beda --}}
@section('content')
<div class="container-fluid mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 page-title text-white mb-1">{{ __('dashboard.nav.info_rules_hub') }}</h1>
            <p class="text-white-50 small mb-0">{{ __('dashboard.analytics.subtitle') }}</p>
        </div>
    </div>

    <!-- TACTICAL INFORMATION TABS -->
    <ul class="nav nav-tabs border-secondary mb-4" id="infoHubTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active bg-transparent border-0 border-bottom border-primary border-3 fw-bold text-primary" href="{{ url('/edukasi') }}">
                <i class="fas fa-book-open me-2"></i>{{ __('dashboard.nav.education') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/aturan') }}">
                <i class="fas fa-gavel me-2"></i>{{ __('dashboard.nav.rules_fees') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/kondisi') }}">
                <i class="fas fa-wind me-2"></i>{{ __('dashboard.nav.current_conditions') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/guide') }}">
                <i class="fas fa-walking me-2"></i>{{ __('dashboard.nav.guides') }}
            </a>
        </li>
    </ul>

    {{-- Pesan sukses setelah create/update/delete --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card glass-card mb-4">
        <div class="card-body">
            {{-- Tombol tambah edukasi --}}
            <a href="{{ url('/edukasi/create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Tambah Edukasi
            </a>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-center text-white">No</th>
                            <th class="text-white">Gunung</th>
                            <th class="text-white">Judul</th>
                            <th class="text-white">Kategori</th>
                            <th class="text-white">Sumber</th>
                            <th class="text-center text-white">Foto</th>
                            <th class="text-center text-white">Link Video</th>
                            <th class="text-center text-white">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Looping data edukasi --}}
                        @forelse($edukasis as $index => $edukasi)
                        <tr>
                            <td class="text-center text-white">{{ $index + 1 }}</td>
                            <td class="text-white fw-bold">{{ $edukasi->gunung ? $edukasi->gunung->nama_gunung : '-' }}</td>
                            <td class="text-white">{{ $edukasi->judul }}</td>
                            <td>
                                <span class="badge bg-info bg-opacity-25 text-info border border-info">{{ $edukasi->kategori }}</span>
                            </td>
                            <td class="text-white-50">{{ $edukasi->sumber }}</td>
                            <td class="text-center">
                                @if($edukasi->foto)
                                    <div class="ratio ratio-1x1 mx-auto" style="width: 50px;">
                                        <img src="{{ asset('storage/'.$edukasi->foto) }}" alt="Foto Edukasi" class="rounded object-fit-cover">
                                    </div>
                                @else
                                    <span class="text-muted small">Tidak ada foto</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($edukasi->link_video)
                                    <a href="{{ $edukasi->link_video }}" target="_blank" class="btn btn-sm btn-outline-light border-secondary">
                                        <i class="bi bi-play-btn me-1"></i> Lihat
                                    </a>
                                @else
                                    <span class="text-muted small">Tidak ada video</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ url('/edukasi/show/'.$edukasi->id) }}" class="btn btn-info btn-sm text-white" data-bs-toggle="tooltip" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ url('/edukasi/edit/'.$edukasi->id) }}" class="btn btn-warning btn-sm text-dark" data-bs-toggle="tooltip" title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ url('/edukasi/delete/'.$edukasi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm text-white" data-bs-toggle="tooltip" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center text-white-50">
                                    <i class="bi bi-inbox fs-1 mb-2 opacity-50"></i>
                                    <p class="mb-0">Belum ada data edukasi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex justify-content-center">
                {{ $edukasis->links() }}
            </div>
        </div>
    </div>
    
    <footer class="pt-5 mt-5 border-top border-secondary text-center text-muted small opacity-50">
        <p>2025 © Mountrack Admin</p>
    </footer>
</div>
@endsection