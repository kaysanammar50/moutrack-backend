@extends('layouts.adventure')

@section('title', 'Manage Checkpoints - ' . $jalur->nama_jalur)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-white mb-1">Manajemen Checkpoints</h3>
            <p class="text-white-50">Gunung {{ $jalur->gunung->nama_gunung }} &raquo; {{ $jalur->nama_jalur }}</p>
        </div>
        <a href="{{ url('/jalur/show/' . $jalur->id) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- Form Tambah Checkpoint -->
        <div class="col-md-4 mb-4">
            <div class="card glass-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-white mb-4"><i class="fas fa-map-marker-alt text-safety-orange me-2"></i>Tambah Checkpoint</h5>
                    
                    <form action="{{ url('/jalur/checkpoints/' . $jalur->id . '/store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-white">Nama Checkpoint</label>
                            <input type="text" name="name" class="form-control bg-transparent text-white border-secondary" placeholder="Contoh: Pos 1, Sumber Air" required>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label text-white">Latitude</label>
                                <input type="text" name="latitude" class="form-control bg-transparent text-white border-secondary" placeholder="-1.234" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-white">Longitude</label>
                                <input type="text" name="longitude" class="form-control bg-transparent text-white border-secondary" placeholder="101.567" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Ketinggian (MDPL)</label>
                            <input type="number" name="altitude" class="form-control bg-transparent text-white border-secondary" placeholder="1500">
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Tipe</label>
                            <select name="type" class="form-select bg-transparent text-white border-secondary" required>
                                <option value="pos" class="text-dark">🚩 Pos / Shelter</option>
                                <option value="water_source" class="text-dark">💧 Sumber Air</option>
                                <option value="summit" class="text-dark">🏔️ Puncak</option>
                                <option value="basecamp" class="text-dark">🏠 Basecamp</option>
                                <option value="hazard" class="text-dark">⚠️ Area Bahaya</option>
                                <option value="other" class="text-dark">📍 Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white">Deskripsi Singkat</label>
                            <textarea name="description" class="form-control bg-transparent text-white border-secondary" rows="3" placeholder="Opsional..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 shadow-lg fw-bold">
                            <i class="fas fa-plus me-1"></i> Tambah ke Map
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel List Checkpoints -->
        <div class="col-md-8">
            <div class="card glass-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-white mb-4"><i class="fas fa-list text-safety-orange me-2"></i>Daftar Checkpoint Jalur</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle border-secondary">
                            <thead>
                                <tr class="text-white-50" style="font-size: 0.8rem; text-uppercase: true; letter-spacing: 1px;">
                                    <th>TIPE</th>
                                    <th>NAMA</th>
                                    <th>KOORDINAT</th>
                                    <th>ALTITUDE</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jalur->checkpoints as $cp)
                                <tr>
                                    <td>
                                        @switch($cp->type)
                                            @case('pos') <span class="badge bg-danger">🚩 Pos</span> @break
                                            @case('water_source') <span class="badge bg-info text-dark">💧 Air</span> @break
                                            @case('summit') <span class="badge bg-warning text-dark">🏔️ Puncak</span> @break
                                            @case('basecamp') <span class="badge bg-success">🏠 BC</span> @break
                                            @default <span class="badge bg-secondary">📍 Lainnya</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="fw-bold text-white">{{ $cp->nama_checkpoint }}</div>
                                        <div class="text-white-50" style="font-size: 0.75rem;">{{ $cp->description ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="text-white" style="font-family: monospace;">{{ number_format($cp->latitude, 6) }}</div>
                                        <div class="text-white-50" style="font-family: monospace; font-size: 0.75rem;">{{ number_format($cp->longitude, 6) }}</div>
                                    </td>
                                    <td>
                                        <span class="text-white fw-bold">{{ $cp->altitude ?? '-' }}</span> <small class="text-white-50">MDPL</small>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ url('/jalur/checkpoints/delete/' . $cp->id) }}" method="POST" onsubmit="return confirm('Hapus checkpoint ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-white-50">
                                        <i class="fas fa-map-marked-alt fa-3x mb-3 d-block opacity-25"></i>
                                        Belum ada data checkpoint untuk jalur ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
