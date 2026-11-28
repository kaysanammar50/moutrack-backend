@extends('layouts.adventure')

@section('title', 'Manage Checkpoints - ' . $jalur->nama_jalur)

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="text-white mb-1">Manajemen Checkpoints / Pos</h3>
            <p class="text-white-50 mb-0">Gunung {{ $jalur->gunung->nama_gunung }} &raquo; {{ $jalur->nama_jalur }}</p>
            <small class="text-success">Foto pos yang diupload di sini tampil di app Android saat pendaki tap marker pos.</small>
        </div>
        <a href="{{ url('/jalur/show/' . $jalur->id) }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card glass-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-white mb-4"><i class="fas fa-map-marker-alt text-safety-orange me-2"></i>Tambah Pos</h5>

                    <form action="{{ url('/jalur/checkpoints/' . $jalur->id . '/store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-white">Nama Pos</label>
                            <input type="text" name="name" class="form-control bg-transparent text-white border-secondary" placeholder="Pos 1, Shelter, Puncak" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label text-white">Latitude</label>
                                <input type="text" name="latitude" class="form-control bg-transparent text-white border-secondary" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-white">Longitude</label>
                                <input type="text" name="longitude" class="form-control bg-transparent text-white border-secondary" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Ketinggian (MDPL)</label>
                            <input type="number" name="altitude" class="form-control bg-transparent text-white border-secondary">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Tipe</label>
                            <select name="type" class="form-select bg-transparent text-white border-secondary" required>
                                <option value="gate" class="text-dark">🚪 Gerbang / Basecamp</option>
                                <option value="pos" class="text-dark">🚩 Pos</option>
                                <option value="water_source" class="text-dark">💧 Sumber Air</option>
                                <option value="shelter" class="text-dark">⛺ Shelter</option>
                                <option value="peak" class="text-dark">🏔 Puncak</option>
                                <option value="hazard" class="text-dark">⚠️ Area Bahaya</option>
                                <option value="landslide" class="text-dark">🌋 Longsor / Rorak</option>
                                <option value="warning" class="text-dark">📢 Peringatan Jalur</option>
                                <option value="other" class="text-dark">📍 Lainnya</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-4 mb-3">
                                <label class="form-label text-white">Urutan</label>
                                <input type="number" name="urutan" class="form-control bg-transparent text-white border-secondary" min="0" value="0">
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label text-white">Est. (mnt)</label>
                                <input type="number" name="estimasi_menit" class="form-control bg-transparent text-white border-secondary" min="0" placeholder="Opsional">
                            </div>
                            <div class="col-4 mb-3">
                                <label class="form-label text-white">Jarak (m)</label>
                                <input type="number" name="jarak_meter" class="form-control bg-transparent text-white border-secondary" min="0" placeholder="Opsional">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-white">Deskripsi</label>
                            <textarea name="description" class="form-control bg-transparent text-white border-secondary" rows="2"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-white">Foto Pos (Admin)</label>
                            <input type="file" name="foto" class="form-control bg-transparent text-white border-secondary" accept="image/*">
                            <small class="text-white-50">Referensi visual pos untuk pendaki di app</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="fas fa-plus me-1"></i> Simpan Pos
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card glass-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-white mb-4"><i class="fas fa-list text-safety-orange me-2"></i>Daftar Pos Jalur</h5>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle border-secondary">
                            <thead>
                                <tr class="text-white-50" style="font-size: 0.75rem;">
                                    <th>FOTO</th>
                                    <th>POS</th>
                                    <th>SEGMENT</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jalur->checkpoints->sortBy('urutan') as $cp)
                                <tr>
                                    <td style="width: 90px;">
                                        @if($cp->foto)
                                            <img src="{{ asset('storage/' . $cp->foto) }}" alt="" class="rounded" style="width:72px;height:54px;object-fit:cover;">
                                        @else
                                            <span class="badge bg-secondary">No foto</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-white">{{ $cp->nama_checkpoint }}</div>
                                        <small class="text-white-50">{{ $cp->type }} · #{{ $cp->urutan ?? 0 }}</small>
                                        <div class="text-white-50" style="font-size:0.75rem;">{{ $cp->description ?? '-' }}</div>
                                    </td>
                                    <td>
                                        @if($cp->estimasi_menit || $cp->jarak_meter)
                                            <span class="text-white">{{ $cp->estimasi_menit ?? '?' }} mnt</span><br>
                                            <span class="text-white-50">{{ $cp->jarak_meter ?? '?' }} m</span>
                                        @else
                                            <span class="text-white-50">Auto dari GPX</span>
                                        @endif
                                    </td>
                                    <td class="text-end" style="min-width:200px;">
                                        <form action="{{ url('/jalur/checkpoints/update/' . $cp->id) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-2 align-items-end">
                                            @csrf
                                            <input type="file" name="foto" class="form-control form-control-sm bg-transparent text-white border-secondary" accept="image/*">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Upload Foto</button>
                                        </form>
                                        <form action="{{ url('/jalur/checkpoints/delete/' . $cp->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Hapus pos ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-white-50">Belum ada pos untuk jalur ini.</td>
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
