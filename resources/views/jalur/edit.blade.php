@extends('layouts.adventure')

@section('title', 'Edit Jalur Pendakian')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="text-white mb-4">Edit Jalur</h3>

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">

                    {{-- ALERT ERROR VALIDASI --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Ups!</strong> Ada kesalahan input:<br>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- ALERT SUCCESS --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ url('/jalur/update/' . $jalur->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="gunung_id" class="form-label text-white">Pilih Gunung</label>
                            <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                <option value="" class="text-dark">-- Pilih Gunung --</option>
                                @foreach($gunungs as $gunung)
                                    <option value="{{ $gunung->id }}" 
                                        class="text-dark"
                                        {{ $gunung->id == $jalur->gunung_id ? 'selected' : '' }}>
                                        {{ $gunung->nama_gunung }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="nama_jalur" class="form-label text-white">Nama Jalur</label>
                            <input type="text" name="nama_jalur" class="form-control bg-transparent text-white border-secondary" 
                                   value="{{ old('nama_jalur', $jalur->nama_jalur) }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="estimasi_waktu" class="form-label text-white">Estimasi Waktu</label>
                                <input type="text" name="estimasi_waktu" class="form-control bg-transparent text-white border-secondary" 
                                       value="{{ old('estimasi_waktu', $jalur->estimasi_waktu) }}" required>
                            </div>
                            
                             <div class="col-md-6 mb-4">
                                <label for="tingkat_kesulitan" class="form-label text-white">Tingkat Kesulitan</label>
                                <select name="tingkat_kesulitan" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="Mudah" class="text-dark" {{ old('tingkat_kesulitan', $jalur->tingkat_kesulitan) == 'Mudah' ? 'selected' : '' }}>Mudah</option>
                                    <option value="Sedang" class="text-dark" {{ old('tingkat_kesulitan', $jalur->tingkat_kesulitan) == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="Sulit" class="text-dark" {{ old('tingkat_kesulitan', $jalur->tingkat_kesulitan) == 'Sulit' ? 'selected' : '' }}>Sulit</option>
                                    <option value="Ekstrem" class="text-dark" {{ old('tingkat_kesulitan', $jalur->tingkat_kesulitan) == 'Ekstrem' ? 'selected' : '' }}>Ekstrem</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label text-white">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control bg-transparent text-white border-secondary" rows="4">{{ old('deskripsi', $jalur->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white">Foto Peta</label>
                            <div class="mb-3">
                                @if($jalur->foto_peta)
                                    <img src="{{ asset('storage/'.$jalur->foto_peta) }}" class="img-thumbnail bg-transparent border-secondary" style="max-height: 150px;">
                                @else
                                    <span class="text-muted fst-italic">Belum ada foto peta</span>
                                @endif
                            </div>
                            <input type="file" name="foto_peta" class="form-control bg-transparent text-white border-secondary @error('foto_peta') is-invalid @enderror" accept="image/*,application/pdf">
                            <small class="text-secondary d-block mt-2">Max size: 50MB | Formats: JPG, PNG, PDF, WebP, SVG</small>
                            @error('foto_peta')
                                <div class="invalid-feedback d-block mt-2" style="color: #ff6b6b;">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="form-label text-white">Data Rute Peta (GeoJSON / GPX)</label>
                            <div class="mb-3">
                                @if($jalur->path_json)
                                    <span class="badge bg-success px-3 py-2">
                                        <i class="fas fa-check-circle me-1"></i> Data Rute Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-secondary px-3 py-2 text-white-50">
                                        <i class="fas fa-times-circle me-1"></i> Belum ada data rute
                                    </span>
                                @endif
                            </div>
                            <input type="file" name="geo_json" class="form-control bg-transparent text-white border-secondary @error('geo_json') is-invalid @enderror" accept=".json,.geojson,.gpx">
                            <small class="text-secondary d-block mt-2">Max size: 5MB | Formats: .geojson, .json, .gpx</small>
                            @error('geo_json')
                                <div class="invalid-feedback d-block mt-2" style="color: #ff6b6b;">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ url('/jalur') }}" class="btn btn-secondary bg-transparent border-secondary text-white">Batal</a>
                            <button type="submit" class="btn btn-warning shadow-lg px-5 text-dark fw-bold">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        CKEDITOR.replace('deskripsi', {
            uiColor: '#1E293B',
            language: 'id',
            removePlugins: 'elementspath',
            resize_enabled: false,
            height: 300,
            contentsCss: [
                'body { background-color: #0F172A; color: #F1F5F9; font-family: sans-serif; }',
                'a { color: #10B981; }'
            ]
        });
    });
</script>
@endsection
