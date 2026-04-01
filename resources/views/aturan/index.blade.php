@extends('layouts.adventure')

@section('title', 'Data Aturan')

@section('content')
@php
    use Illuminate\Support\Str;
@endphp
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 page-title text-white">Data Aturan Pendakian</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card glass-card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <a href="{{ url('/aturan/create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Aturan
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-white text-center">No</th>
                            <th class="text-white">Nama Gunung</th>
                            <th class="text-white">Aturan</th>
                            <th class="text-white">Biaya</th>
                            <th class="text-white text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($aturans as $index => $aturan)
                        <tr>
                            <td class="text-white text-center">{{ $index + 1 }}</td>
                            <td class="text-white fw-bold">{{ $aturan->gunung->nama_gunung }}</td>
                            <td class="text-white-50 small text-wrap" style="max-width: 300px;">{{ Str::limit($aturan->aturan, 100) }}</td>
                            <td class="text-warning fw-bold">Rp {{ number_format($aturan->biaya, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                <div class="btn-group" role="group">
                                    <a href="{{ url('/aturan/show/' . $aturan->id) }}" class="btn btn-info btn-sm text-white" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ url('/aturan/edit/' . $aturan->id) }}" class="btn btn-warning btn-sm text-dark" title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ url('/aturan/delete/' . $aturan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm text-white" title="Hapus Data">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 d-flex justify-content-center">
                {{ $aturans->appends(request()->input())->links() }}
            </div>
            
            {{-- Pesan Empty State jika tidak ada data --}}
            @if($aturans->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-x text-white-50 fs-1"></i>
                    <p class="text-white-50 mt-2">Belum ada data aturan.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
