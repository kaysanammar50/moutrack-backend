@extends('layouts.adventure')
@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('/gunung') }}" class="btn btn-outline-light btn-sm me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h2 page-title text-white mb-0">Persyaratan Alat: {{ $gunung->nama_gunung }}</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        {{-- Form Tambah Alat ke Gunung --}}
        <div class="col-md-4">
            <div class="card glass-card mb-4">
                <div class="card-header border-secondary">
                    <h5 class="card-title text-white mb-0">Tambah Persyaratan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ url('/gunung/'.$gunung->id.'/gears') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-white">Pilih Alat</label>
                            <select name="gear_id" class="form-select bg-dark text-white border-secondary" required>
                                <option value="">-- Pilih Master Alat --</option>
                                @foreach($allGears as $g)
                                    <option value="{{ $g->id }}">{{ $g->nama_gear }} ({{ $g->kategori }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Tipe Trip</label>
                            <select name="trip_type" class="form-select bg-dark text-white border-secondary" required>
                                <option value="both">Keduanya (Tektok & Camp)</option>
                                <option value="tektok">Khusus Tektok</option>
                                <option value="camp">Khusus Camping</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-8">
                                <div class="mb-3">
                                    <label class="form-label text-white">Min. Jumlah</label>
                                    <input type="number" name="min_quantity" class="form-control bg-dark text-white border-secondary" value="1" min="1" required>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="form-label text-white">Unit</label>
                                    <input type="text" name="unit" class="form-control bg-dark text-white border-secondary" placeholder="L, Pcs, dll" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" name="is_per_day" class="form-check-input" id="perDayCheck">
                            <label class="form-check-label text-white-50" for="perDayCheck">Kalikan dengan jumlah hari (Logistik)</label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Catatan Khusus</label>
                            <textarea name="catatan_khusus" class="form-control bg-dark text-white border-secondary" rows="2" placeholder="Contoh: Harus minimal 3 layer"></textarea>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-lg"></i> Tambahkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Daftar Alat yang Sudah Terpasang --}}
        <div class="col-md-8">
            <div class="card glass-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th class="text-white">Alat</th>
                                    <th class="text-white">Trip</th>
                                    <th class="text-white">Ketentuan</th>
                                    <th class="text-white">Catatan</th>
                                    <th class="text-center text-white">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($gunung->gears as $gear)
                                <tr>
                                    <td>
                                        <div class="text-white fw-bold">{{ $gear->nama_gear }}</div>
                                        <span class="badge bg-secondary small">{{ $gear->kategori }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info px-2">
                                            {{ ucfirst($gear->pivot->trip_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="text-white">{{ $gear->pivot->min_quantity }} {{ $gear->pivot->unit }}</div>
                                        @if($gear->pivot->is_per_day)
                                            <span class="text-warning small"><i class="bi bi-calendar-event"></i> Per Hari</span>
                                        @endif
                                    </td>
                                    <td class="text-white-50 small">{{ $gear->pivot->catatan_khusus ?? '-' }}</td>
                                    <td class="text-center">
                                        <form action="{{ url('/gunung/'.$gunung->id.'/gears/'.$gear->id) }}" method="POST" onsubmit="return confirm('Hapus persyaratan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-white-50">
                                        Belum ada persyaratan alat untuk gunung ini.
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
