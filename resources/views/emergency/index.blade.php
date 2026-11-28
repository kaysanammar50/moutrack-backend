@extends('layouts.adventure')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-white fw-bold mb-1">{{ __('dashboard.nav.rescue_command_hub') }}</h2>
            <p class="text-muted mb-0">{{ __('dashboard.live_monitor.subtitle') }}</p>
        </div>
        <div class="text-md-end">
            <button type="button" class="btn btn-outline-info border-secondary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-import me-2"></i> Import CSV
            </button>
            <a href="{{ url('/emergency-toolkit/create') }}" class="btn btn-danger fw-bold btn-sm">
                <i class="fas fa-plus me-2"></i> {{ __('dashboard.nav.emergency_toolkit') }}
            </a>
        </div>
    </div>

    <!-- TACTICAL RESCUE TABS -->
    <ul class="nav nav-tabs border-secondary mb-4" id="rescueHubTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/sos-center') }}">
                <i class="fas fa-satellite-dish me-2"></i>{{ __('dashboard.nav.sos_center') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link bg-transparent border-0 text-white-50" href="{{ url('/kontak') }}">
                <i class="fas fa-phone-alt me-2"></i>{{ __('dashboard.nav.emergency_contacts') }}
            </a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link active bg-transparent border-0 border-bottom border-danger border-3 fw-bold text-danger" href="{{ url('/emergency-toolkit') }}">
                <i class="fas fa-toolbox me-2"></i>{{ __('dashboard.nav.emergency_toolkit') }}
            </a>
        </li>
    </ul>

<div class="row">
    <div class="col-12">
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table align-middle text-white">
                    <thead>
                        <tr>
                            <th class="text-white-50">Judul Panduan</th>
                            <th class="text-white-50">Kategori</th>
                            <th class="text-white-50">Deskripsi Singkat</th>
                            <th class="text-white-50">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guides as $guide)
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <td class="fw-bold">
                                <i class="fas fa-kit-medical text-danger me-2"></i> {{ $guide->judul }}
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-25 text-info border border-info">{{ $guide->kategori }}</span>
                            </td>
                            <td class="text-white-50 small">
                                {{ Str::limit($guide->deskripsi, 80) }}
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ url('/emergency-toolkit/edit/'.$guide->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ url('/emergency-toolkit/delete/'.$guide->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus panduan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-white-50">
                                <i class="fas fa-folder-open fa-3x mb-3 opacity-20"></i>
                                <p>Belum ada panduan darurat yang ditambahkan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card bg-dark text-white border-0">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title">Import Panduan Darurat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('/emergency-toolkit/import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Pilih File CSV</label>
                        <input type="file" name="file_csv" class="form-control bg-transparent text-white border-secondary" required>
                        <div class="mt-2 small text-white-50">
                            Download <a href="#" class="text-info">Template CSV</a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info px-4">Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
    </div>
</div>
@endsection
