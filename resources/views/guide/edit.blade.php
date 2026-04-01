@extends('layouts.adventure')
@section('title', 'Edit Guide')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-white">Edit Data Guide</h3>
                <a href="{{ url('/guide') }}" class="btn btn-secondary bg-transparent border-secondary text-white">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/guide/update/'.$guide->id) }}" method="POST">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="gunung_id" class="form-label text-white">Pilih Gunung <span class="text-danger">*</span></label>
                                <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Gunung --</option>
                                    @foreach($gunungs as $gunung)
                                        <option value="{{ $gunung->id }}" class="text-dark" {{ $gunung->id == $guide->gunung_id ? 'selected' : '' }}>
                                            {{ $gunung->nama_gunung }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="nama_guide" class="form-label text-white">Nama Guide <span class="text-danger">*</span></label>
                                <input type="text" name="nama_guide" class="form-control bg-transparent text-white border-secondary" value="{{ $guide->nama_guide }}" required>
                            </div>
                        </div>

                        <div class="row mb-4">
                             <div class="col-md-6">
                                <label for="kontak" class="form-label text-white">Kontak <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-secondary text-secondary"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="kontak" class="form-control bg-transparent text-white border-secondary" value="{{ $guide->kontak }}" required>
                                </div>
                            </div>
                             <div class="col-md-6">
                                <label for="bahasa_dikuasai" class="form-label text-white">Bahasa Dikuasai</label>
                                <input type="text" name="bahasa_dikuasai" class="form-control bg-transparent text-white border-secondary" value="{{ $guide->bahasa_dikuasai }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="pengalaman" class="form-label text-white">Pengalaman</label>
                            <textarea name="pengalaman" class="form-control bg-transparent text-white border-secondary" rows="4">{{ $guide->pengalaman }}</textarea>
                        </div>

                        <div class="mb-5">
                            <label for="rating" class="form-label text-white">Rating</label>
                            <input type="number" name="rating" class="form-control bg-transparent text-white border-secondary" min="0" max="5" step="0.1" value="{{ $guide->rating }}">
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-warning shadow-lg px-5 text-dark fw-bold">
                                <i class="bi bi-save me-2"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
