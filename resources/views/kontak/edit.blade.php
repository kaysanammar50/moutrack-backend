@extends('layouts.adventure')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ url('/kontak') }}" class="btn btn-outline-light border-secondary rounded-circle me-3" style="width: 40px; height: 40px; padding: 0; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h6 class="text-safety-orange text-uppercase fw-bold ls-1 mb-1">Update Data</h6>
                <h2 class="text-white fw-bold mb-0">Edit Kontak Darurat</h2>
            </div>
        </div>

        <div class="glass-card p-4">
            <form action="{{ url('/kontak/update/'.$kontak->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold">Pilih Gunung</label>
                    <select name="gunung_id" class="form-select bg-transparent text-white border-secondary h-50-px" required>
                        <option value="" class="bg-dark text-white-50">-- Pilih Lokasi Gunung --</option>
                        @foreach($gunungs as $g)
                            <option value="{{ $g->id }}" class="bg-dark" {{ $g->id == $kontak->gunung_id ? 'selected' : '' }}>{{ $g->nama_gunung }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold">Nama Pos / Unit</label>
                    <input type="text" name="nama_pos" class="form-control bg-transparent text-white border-secondary h-50-px" value="{{ $kontak->nama_pos }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold">Nomor Telepon</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-secondary text-white-50"><i class="fas fa-phone"></i></span>
                        <input type="text" name="no_telp" class="form-control bg-transparent text-white border-secondary h-50-px" value="{{ $kontak->no_telp }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-5">
                    <div class="col-md-6">
                        <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold">Latitude (Opsional)</label>
                        <input type="text" name="latitude" class="form-control bg-transparent text-white border-secondary h-50-px" value="{{ $kontak->latitude }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold">Longitude (Opsional)</label>
                        <input type="text" name="longitude" class="form-control bg-transparent text-white border-secondary h-50-px" value="{{ $kontak->longitude }}">
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-info text-white fw-bold px-5 py-2">
                        <i class="fas fa-save me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
