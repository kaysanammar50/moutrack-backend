@extends('layouts.adventure')

@section('title', 'Guide Center')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 page-title text-white mb-1">Guide Center</h1>
            <p class="text-white-50 small mb-0">Kelola panduan & guide pendakian dalam satu tempat.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tab Navigation --}}
    <div class="d-flex gap-2 mb-3">
        <button class="btn btn-sm rounded-pill px-4 fw-bold" id="tab-guides-btn"
            onclick="switchTab('guides')"
            style="background: rgba(16,185,129,0.2); border: 1px solid #10B981; color: #10B981;">
            <i class="fas fa-user-shield me-2"></i> Guide ({{ $guides->count() }})
        </button>
        <button class="btn btn-sm rounded-pill px-4 fw-bold" id="tab-emergency-btn"
            onclick="switchTab('emergency')"
            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.5);">
            <i class="fas fa-kit-medical me-2"></i> Emergency Guides ({{ $emergencies->count() }})
        </button>
    </div>

    {{-- TAB: GUIDES --}}
    <div id="tab-guides" class="tab-content-pane">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-white fw-bold mb-0"><i class="fas fa-user-shield me-2 text-emerald"></i>Daftar Guide</h5>
                <a href="{{ url('/guide/create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Guide
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">#</th>
                            <th>Nama Guide</th>
                            <th>Kontak</th>
                            <th>Bahasa</th>
                            <th>Pengalaman</th>
                            <th class="text-center">Rating</th>
                            <th>Gunung</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guides as $index => $guide)
                        <tr>
                            <td class="text-center text-white-50">{{ $guides->firstItem() + $index }}</td>
                            <td class="text-white fw-semibold">{{ $guide->nama_guide }}</td>
                            <td class="text-white-50 small">
                                <i class="bi bi-telephone-fill me-1 text-safety-orange"></i>
                                {{ $guide->kontak }}
                            </td>
                            <td>
                                @if($guide->bahasa_dikuasai)
                                    @foreach(array_slice(explode(',', $guide->bahasa_dikuasai), 0, 2) as $bahasa)
                                        <span class="badge bg-secondary bg-opacity-50 me-1" style="font-size:0.65rem;">{{ trim($bahasa) }}</span>
                                    @endforeach
                                @else
                                    <span class="text-white-50">-</span>
                                @endif
                            </td>
                            <td class="text-white-50 small">{{ Str::limit($guide->pengalaman, 35) }}</td>
                            <td class="text-center">
                                @if($guide->rating)
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-star-fill me-1"></i>{{ $guide->rating }}
                                    </span>
                                @else
                                    <span class="text-white-50">-</span>
                                @endif
                            </td>
                            <td class="text-white small">{{ $guide->gunung ? $guide->gunung->nama_gunung : '-' }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ url('/guide/show/'.$guide->id) }}" class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ url('/guide/edit/'.$guide->id) }}" class="btn btn-warning btn-sm text-dark" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ url('/guide/delete/'.$guide->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus guide ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm text-white" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-white-50">
                                <i class="fas fa-user-shield fa-2x mb-2 opacity-25"></i>
                                <p class="mb-0">Belum ada data guide.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex justify-content-center">
                {{ $guides->links() }}
            </div>
        </div>
    </div>

    {{-- TAB: EMERGENCY GUIDES --}}
    <div id="tab-emergency" class="tab-content-pane" style="display: none;">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-white fw-bold mb-0"><i class="fas fa-kit-medical me-2 text-danger"></i>Emergency Guides</h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-file-import me-1"></i> Import CSV
                    </button>
                    <a href="{{ url('/emergency-toolkit/create') }}" class="btn btn-danger btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Manual
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">#</th>
                            <th>Judul Panduan</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($emergencies as $index => $guide)
                        <tr>
                            <td class="text-center text-white-50">{{ $emergencies->firstItem() + $index }}</td>
                            <td class="text-white fw-semibold">
                                <i class="fas fa-kit-medical text-danger me-2 opacity-50"></i>{{ $guide->judul }}
                            </td>
                            <td>
                                <span class="badge bg-danger bg-opacity-25 text-danger border border-danger" style="font-size:0.65rem;">{{ $guide->kategori }}</span>
                            </td>
                            <td class="text-white-50 small">{{ Str::limit($guide->deskripsi, 60) }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ url('/emergency-toolkit/edit/'.$guide->id) }}" class="btn btn-warning btn-sm text-dark" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form action="{{ url('/emergency-toolkit/delete/'.$guide->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus panduan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-white-50">
                                <i class="fas fa-folder-open fa-2x mb-2 opacity-25"></i>
                                <p class="mb-0">Belum ada panduan darurat.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3 d-flex justify-content-center">
                {{ $emergencies->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Import Modal --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card bg-dark text-white border-0">
            <div class="modal-header border-bottom border-secondary">
                <h5 class="modal-title">Import Panduan Darurat</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ url('/emergency-toolkit/import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <label class="form-label text-white-50 small fw-bold text-uppercase">Pilih File CSV</label>
                    <input type="file" name="file_csv" class="form-control bg-transparent text-white border-secondary" required>
                </div>
                <div class="modal-footer border-top border-secondary">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info px-4">Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
function switchTab(tab) {
    // Reset semua
    document.getElementById('tab-guides').style.display = 'none';
    document.getElementById('tab-emergency').style.display = 'none';

    document.getElementById('tab-guides-btn').style.background = 'rgba(255,255,255,0.05)';
    document.getElementById('tab-guides-btn').style.borderColor = 'rgba(255,255,255,0.1)';
    document.getElementById('tab-guides-btn').style.color = 'rgba(255,255,255,0.5)';
    document.getElementById('tab-emergency-btn').style.background = 'rgba(255,255,255,0.05)';
    document.getElementById('tab-emergency-btn').style.borderColor = 'rgba(255,255,255,0.1)';
    document.getElementById('tab-emergency-btn').style.color = 'rgba(255,255,255,0.5)';

    if (tab === 'guides') {
        document.getElementById('tab-guides').style.display = 'block';
        document.getElementById('tab-guides-btn').style.background = 'rgba(16,185,129,0.2)';
        document.getElementById('tab-guides-btn').style.borderColor = '#10B981';
        document.getElementById('tab-guides-btn').style.color = '#10B981';
    } else {
        document.getElementById('tab-emergency').style.display = 'block';
        document.getElementById('tab-emergency-btn').style.background = 'rgba(220,53,69,0.2)';
        document.getElementById('tab-emergency-btn').style.borderColor = '#dc3545';
        document.getElementById('tab-emergency-btn').style.color = '#ff6b6b';
    }
}
</script>
@endsection
@endsection
