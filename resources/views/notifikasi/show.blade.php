@extends('template-master')

@section('content')
<div class="container">
    <h2>Detail Gunung</h2>
    <div class="card">
        <div class="card-body">
            <h4>{{ $gunung->nama_gunung }}</h4>
            <p><b>Tinggi:</b> {{ $gunung->tinggi_mdpl }} mdpl</p>
            <p><b>Lokasi:</b> {{ $gunung->lokasi }}</p>
            <p><b>Deskripsi:</b></p>
            <div class="mt-1">{!! $gunung->deskripsi ?? '<em class="text-muted">Belum ada deskripsi.</em>' !!}</div>

            @if($gunung->foto)
                <img src="{{ asset('storage/' . $gunung->foto) }}" 
     onerror="this.src='{{ asset('storage/foto/' . $gunung->foto) }}'; 
              if(this.src.includes('storage/foto/')) { 
                  // Fallback ke placeholder jika foto tidak ada
              }">
            @endif

            <br><br>
            <a href="{{ url('/gunung') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
