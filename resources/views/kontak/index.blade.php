@extends('layouts.adventure')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h6 class="text-safety-orange text-uppercase fw-bold ls-1 mb-1">Safety First</h6>
        <h2 class="text-white fw-bold mb-0">Kontak Darurat<i class="fas fa-kit-medical ms-3 text-danger"></i></h2>
    </div>
    <a href="{{ url('/kontak/create') }}" class="btn btn-safety-orange text-dark fw-bold">
        <i class="fas fa-plus me-2"></i>Tambah Kontak
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success bg-success bg-opacity-25 text-white border-success mb-4">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="glass-card p-4">
    <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0">
            <thead class="border-bottom border-secondary" style="border-color: rgba(255,255,255,0.1) !important;">
                <tr class="text-white-50 text-uppercase small ls-1">
                    <th>Gunung</th>
                    <th>Nama Pos / Unit</th>
                    <th>Nomor Telepon</th>
                    <th>Koordinat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-white">
                @forelse($kontaks as $k)
                <tr>
                    <td class="fw-bold text-safety-orange">{{ $k->gunung->nama_gunung ?? '-' }}</td>
                    <td><span class="fw-bold">{{ $k->nama_pos }}</span></td>
                    <td>
                        <a href="tel:{{ $k->no_telp }}" class="text-white text-decoration-none bg-dark px-2 py-1 rounded">
                            <i class="fas fa-phone me-2 text-success"></i>{{ $k->no_telp }}
                        </a>
                    </td>
                    <td class="small text-white-50">
                        @if($k->latitude && $k->longitude)
                            <a href="https://maps.google.com/?q={{ $k->latitude }},{{ $k->longitude }}" target="_blank" class="text-info text-decoration-none">
                                <i class="fas fa-map-marker-alt me-1"></i> {{ $k->latitude }}, {{ $k->longitude }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ url('/kontak/edit/'.$k->id) }}" class="btn btn-warning btn-sm text-dark"><i class="fas fa-pencil-alt"></i></a>
                        <form action="{{ url('/kontak/delete/'.$k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kontak ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm text-white"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-white-50">
                        <i class="fas fa-phone-slash fa-3x mb-3 text-secondary opacity-50"></i>
                        <p>Belum ada data kontak darurat.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-center">
        {{ $kontaks->links() }}
    </div>
</div>
@endsection
