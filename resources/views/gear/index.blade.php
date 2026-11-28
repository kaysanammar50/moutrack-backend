@extends('layouts.adventure')

@section('title', 'Inventory Hub')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 page-title text-white mb-1 fw-bold">Inventory Hub</h1>
            <p class="text-white small mb-0 opacity-75">Master peralatan & aset SAR dalam satu manajemen.</p>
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
        <button class="btn btn-sm rounded-pill px-4 fw-bold" id="tab-gear-btn"
            onclick="switchTab('gear')"
            style="background: rgba(16,185,129,0.2); border: 1px solid #10B981; color: #10B981;">
            <i class="fas fa-tools me-2"></i> Master Gear ({{ $gears->total() }})
        </button>
        <button class="btn btn-sm rounded-pill px-4 fw-bold" id="tab-sar-btn"
            onclick="switchTab('sar')"
            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.5);">
            <i class="fas fa-helicopter me-2"></i> Aset SAR ({{ $sarAssets->count() }})
        </button>
    </div>

    {{-- TAB: MASTER GEAR --}}
    <div id="tab-gear" class="tab-content-pane">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-white fw-bold mb-0"><i class="fas fa-tools me-2 text-emerald"></i>Master Peralatan</h5>
                <a href="{{ url('/gear/create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Peralatan
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">#</th>
                            <th>Nama Gear</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($gears as $index => $gear)
                        <tr>
                            <td class="text-center text-white-50">{{ $gears->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($gear->icon_url)
                                        <img src="{{ asset('storage/' . $gear->icon_url) }}" alt="" class="me-2 rounded bg-dark border border-secondary p-1" style="width: 32px; height: 32px; object-fit: contain;">
                                    @else
                                        <div class="me-2 rounded bg-dark border border-secondary d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <i class="fas fa-box text-white-50 small"></i>
                                        </div>
                                    @endif
                                    <span class="text-white fw-semibold">{{ $gear->nama_gear }}</span>
                                </div>
                            </td>
                            <td>
                                @php
                                    $badgeClass = match($gear->kategori) {
                                        'Wajib' => 'bg-danger bg-opacity-20 text-danger border border-danger',
                                        'Teknis' => 'bg-warning bg-opacity-20 text-warning border border-warning',
                                        default  => 'bg-info bg-opacity-20 text-info border border-info',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}" style="font-size:0.65rem;">{{ $gear->kategori }}</span>
                            </td>
                            <td class="text-white small opacity-75">{{ Str::limit($gear->deskripsi, 55) }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ url('/gear/edit/'.$gear->id) }}" class="btn btn-warning btn-sm text-dark" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ url('/gear/delete/'.$gear->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus peralatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm text-white" title="Hapus"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-white-50">
                                <i class="bi bi-tools fa-2x mb-2 opacity-25"></i>
                                <p class="mb-0">Belum ada data peralatan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Pagination --}}
            <div class="mt-3 d-flex justify-content-center">
                {{ $gears->links() }}
            </div>
        </div>
    </div>

    {{-- TAB: SAR ASSETS --}}
    <div id="tab-sar" class="tab-content-pane" style="display: none;">
        <div class="glass-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="text-white fw-bold mb-0"><i class="fas fa-helicopter me-2 text-warning"></i>Aset SAR</h5>
                <small class="text-white opacity-75">Aset dapat dikelola di panel Signal Monitoring</small>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 40px;">#</th>
                            <th>Nama Aset</th>
                            <th>Tipe</th>
                            <th>Gunung</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sarAssets as $index => $asset)
                        <tr>
                            <td class="text-center text-white-50">{{ $index + 1 }}</td>
                            <td class="text-white fw-semibold">
                                <i class="fas fa-helicopter me-2 text-warning opacity-50"></i>{{ $asset->name }}
                            </td>
                            <td>
                                <span class="badge bg-warning bg-opacity-20 text-warning border border-warning" style="font-size:0.65rem;">{{ $asset->type }}</span>
                            </td>
                            <td class="text-white-50 small">{{ $asset->gunung->nama_gunung ?? '-' }}</td>
                            <td class="text-center text-white">{{ $asset->quantity }}</td>
                            <td class="text-center">
                                @php
                                    $statusClass = match($asset->status) {
                                        'ready'   => 'bg-success bg-opacity-20 text-success border border-success',
                                        'in-use'  => 'bg-warning bg-opacity-20 text-warning border border-warning',
                                        'damaged' => 'bg-danger bg-opacity-20 text-danger border border-danger',
                                        default   => 'bg-secondary bg-opacity-20 text-white-50 border border-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}" style="font-size:0.65rem;">{{ ucfirst($asset->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-white-50">
                                <i class="fas fa-helicopter fa-2x mb-2 opacity-25"></i>
                                <p class="mb-0">Belum ada data aset SAR.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function switchTab(tab) {
    document.getElementById('tab-gear').style.display = 'none';
    document.getElementById('tab-sar').style.display = 'none';

    document.getElementById('tab-gear-btn').style.background = 'rgba(255,255,255,0.05)';
    document.getElementById('tab-gear-btn').style.borderColor = 'rgba(255,255,255,0.1)';
    document.getElementById('tab-gear-btn').style.color = 'rgba(255,255,255,0.5)';
    document.getElementById('tab-sar-btn').style.background = 'rgba(255,255,255,0.05)';
    document.getElementById('tab-sar-btn').style.borderColor = 'rgba(255,255,255,0.1)';
    document.getElementById('tab-sar-btn').style.color = 'rgba(255,255,255,0.5)';

    if (tab === 'gear') {
        document.getElementById('tab-gear').style.display = 'block';
        document.getElementById('tab-gear-btn').style.background = 'rgba(16,185,129,0.2)';
        document.getElementById('tab-gear-btn').style.borderColor = '#10B981';
        document.getElementById('tab-gear-btn').style.color = '#10B981';
    } else {
        document.getElementById('tab-sar').style.display = 'block';
        document.getElementById('tab-sar-btn').style.background = 'rgba(245,158,11,0.2)';
        document.getElementById('tab-sar-btn').style.borderColor = '#F59E0B';
        document.getElementById('tab-sar-btn').style.color = '#F59E0B';
    }
}
</script>
@endsection
@endsection
