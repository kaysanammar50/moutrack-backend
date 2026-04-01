@extends('layouts.adventure')
@section('title', 'Galeri Gunung & Jalur')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 page-title text-white">📸 Galeri Foto Gunung & Jalur</h1>
        <a href="{{ url('/photos/create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Foto
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        @foreach($photos as $photo)
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 glass-card border-0 overflow-hidden">
                <div class="ratio ratio-4x3">
                    <img src="{{ $photo->photo_url }}" class="card-img-top object-fit-cover" alt="Foto">
                </div>
                <div class="card-body d-flex flex-column">
                    <h6 class="card-title text-white mb-1">
                        <i class="fas fa-mountain me-1 text-safety-orange"></i>
                        {{ $photo->gunung->nama_gunung ?? '-' }}
                    </h6>
                    <p class="card-text text-white-50 small mb-2">
                        <i class="fas fa-route me-1 text-info"></i>
                        {{ $photo->jalur->nama_jalur ?? '-' }}
                    </p>
                    <p class="card-text text-white small flex-grow-1 fst-italic">
                        "{{ Str::limit($photo->caption, 50) }}"
                    </p>
                    <div class="mt-3 pt-3 border-top border-secondary">
                        <form action="{{ url('/photos/'.$photo->id_photo) }}" method="POST" onsubmit="return confirm('Yakin hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm w-100 border-0 btn-outline-danger">
                                <i class="bi bi-trash me-1"></i> Hapus Foto
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($photos->isEmpty())
        <div class="text-center py-5 glass-card rounded-4 mt-3">
            <i class="bi bi-images text-white-50 fs-1"></i>
            <p class="text-white-50 mt-2">Belum ada foto yang diunggah.</p>
        </div>
    @endif
</div>
@endsection
