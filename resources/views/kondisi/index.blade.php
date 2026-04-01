@extends('layouts.adventure')

@section('title', 'Data Kondisi')   

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 page-title text-white">Data Kondisi Jalur</h1>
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
            <div class="mb-3">
                <a href="{{ url('/kondisi/create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Kondisi
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th class="text-white text-center">No</th>     
                            <th class="text-white">Nama Gunung</th>
                            <th class="text-white">Nama Jalur</th>
                            <th class="text-white">Kondisi</th>
                            <th class="text-white">Sumber</th>
                            <th class="text-white text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kondisis as $index => $kondisi)
                        <tr>
                            <td class="text-center text-white">{{ $index + 1 }}</td>           
                            <td class="text-white fw-bold">{{ $kondisi->gunung ? $kondisi->gunung->nama_gunung : '-' }}</td>
                            <td class="text-white">{{ $kondisi->jalur ? $kondisi->jalur->nama_jalur : '-' }}</td>
                            <td class="text-white-50 small">{{ Str::limit($kondisi->kondisi, 50) }}</td> 
                            <td class="text-white small">{{ Str::limit($kondisi->sumber, 40 )}}</td>  
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ url('/kondisi/show/' . $kondisi->id) }}" class="btn btn-info btn-sm text-white" title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ url('/kondisi/edit/' . $kondisi->id) }}" class="btn btn-warning btn-sm text-dark" title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ url('/kondisi/delete/' . $kondisi->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus?')">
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
                {{ $kondisis->appends(request()->input())->links() }}
            </div>

            @if($kondisis->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-x text-white-50 fs-1"></i>
                    <p class="text-white-50 mt-2">Belum ada data kondisi.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection