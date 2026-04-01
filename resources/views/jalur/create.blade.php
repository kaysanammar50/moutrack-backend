@extends('layouts.adventure') {{-- layout utama --}}
@section('title', 'Tambah Jalur Pendakian')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h3 class="text-white mb-4">Tambah Jalur Baru</h3>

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

                    <form action="{{ url('/jalur/store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-4">
                            <label for="gunung_id" class="form-label text-white">Pilih Gunung</label>
                            <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                <option value="" class="text-dark">-- Pilih Gunung --</option>
                                @foreach($gunungs as $gunung)
                                    <option value="{{ $gunung->id }}" class="text-dark">{{ $gunung->nama_gunung }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="nama_jalur" class="form-label text-white">Nama Jalur</label>
                            <input type="text" name="nama_jalur" class="form-control bg-transparent text-white border-secondary" value="{{ old('nama_jalur') }}" placeholder="Contoh: Jalur Selo" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="estimasi_waktu" class="form-label text-white">Estimasi Waktu</label>
                                <input type="text" name="estimasi_waktu" class="form-control bg-transparent text-white border-secondary" value="{{ old('estimasi_waktu') }}" placeholder="Contoh: 4-5 Jam" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="tingkat_kesulitan" class="form-label text-white">Tingkat Kesulitan</label>
                                <select name="tingkat_kesulitan" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Kesulitan --</option>
                                    <option value="Mudah" class="text-dark" {{ old('tingkat_kesulitan') == 'Mudah' ? 'selected' : '' }}>Mudah</option>
                                    <option value="Sedang" class="text-dark" {{ old('tingkat_kesulitan') == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="Sulit" class="text-dark" {{ old('tingkat_kesulitan') == 'Sulit' ? 'selected' : '' }}>Sulit</option>
                                    <option value="Ekstrem" class="text-dark" {{ old('tingkat_kesulitan') == 'Ekstrem' ? 'selected' : '' }}>Ekstrem</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label text-white">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control bg-transparent text-white border-secondary" rows="4" placeholder="Jelaskan detail jalur ini...">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="foto_peta" class="form-label text-white">Foto Peta</label>
                            <input type="file" name="foto_peta" class="form-control bg-transparent text-white border-secondary">
                        </div>

                        <div class="mb-5">
                            <label for="geo_json" class="form-label text-white">Upload File GeoJSON (Rute Peta)</label>
                            <input type="file" name="geo_json" class="form-control bg-transparent text-white border-secondary">
                            <small class="text-white-50">Upload file .geojson atau .json untuk menampilkan rute di peta Android.</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ url('/jalur') }}" class="btn btn-secondary bg-transparent border-secondary text-white">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-lg px-5">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
