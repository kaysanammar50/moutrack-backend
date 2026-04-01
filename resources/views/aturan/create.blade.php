@extends('layouts.adventure')
@section('title', 'Tambah Aturan')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="text-white mb-4">Tambah Data Aturan</h3>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/aturan/store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="gunung_id" class="form-label text-white">Pilih Gunung <span class="text-danger">*</span></label>
                            <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                <option value="" class="text-dark">-- Pilih Gunung --</option>
                                @foreach($gunungs as $gunung)
                                    <option value="{{ $gunung->id }}" class="text-dark">{{ $gunung->nama_gunung }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="aturan" class="form-label text-white">Aturan Pendakian <span class="text-danger">*</span></label>
                            <textarea name="aturan" id="aturan" class="form-control bg-transparent text-white border-secondary" rows="4" placeholder="Masukkan aturan pendakian..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="persyaratan" class="form-label text-white">Persyaratan</label>
                            <textarea name="persyaratan" id="persyaratan" class="form-control bg-transparent text-white border-secondary" rows="3" placeholder="Masukkan persyaratan pendakian..."></textarea>
                        </div>

                        <div class="mb-5">
                            <label for="biaya" class="form-label text-white">Biaya (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-secondary text-secondary">Rp</span>
                                <input type="number" name="biaya" id="biaya" class="form-control bg-transparent text-white border-secondary" placeholder="0">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url('/aturan') }}" class="btn btn-secondary bg-transparent border-secondary text-white">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-lg px-5">
                                <i class="bi bi-save me-2"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
