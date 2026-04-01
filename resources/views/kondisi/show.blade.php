@extends('layouts.adventure')

@section('content')
<div class="container">
    <h2>Detail Kondisi</h2>
    <div class="card">
        <div class="card-body">
            <p><b>Gunung:</b> {{ $kondisi->gunung->nama_gunung ?? '-' }}</p>
            <p><b>Jalur:</b> {{ $kondisi->jalur->nama_jalur ?? '-' }}</p>
            <p><b>Kondisi:</b> {{ $kondisi->kondisi }}</p>
            <p><b>Sumber:</b> {{ $kondisi->sumber ?? 'Tidak ada' }}</p>
            <p><b>Tanggal Input:</b> {{ $kondisi->created_at->format('d M Y H:i') }}</p>
            
            <a href="{{ url('/kondisi') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
        </div>
    </div>