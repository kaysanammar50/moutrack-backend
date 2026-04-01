@extends('layouts.adventure')

@section('content')

<div class="container">
    <h3>Detail Aturan Pendakian</h3><br><br>

    {{-- Nama Gunung --}}
    <div class="detail- mb-3">
        <span class="detail-label"><h5><b>Nama Gunung:</b></h5></span>
        <p>{{ $aturans->gunung->nama_gunung }}</p>
    </div>

    {{-- Fungsi kecil untuk memecah paragraf panjang jadi list --}}
    @php
        function splitToList($text) {
            // Pecah kalimat berdasarkan titik diikuti huruf besar
            return preg_split('/(?<=[.])\s+(?=[A-Z])/u', $text);
        }
    @endphp

    {{-- Aturan --}}
    <div class="detail-item mb-3">
        <span class="detail-label"><b>Aturan:</b></span>
        @if(!empty($aturans->aturan))
            <ul>
                @foreach(splitToList($aturans->aturan) as $item)
                    @if(trim($item) != '')
                        <li>{{ trim($item) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p><i>Tidak ada data</i></p>
        @endif
    </div>

    {{-- Persyaratan --}}
    <div class="detail-item mb-3">
        <span class="detail-label"><b>Persyaratan:</b></span>
        @if(!empty($aturans->persyaratan))
            <ul>
                @foreach(splitToList($aturans->persyaratan) as $item)
                    @if(trim($item) != '')
                        <li>{{ trim($item) }}</li>
                    @endif
                @endforeach
            </ul>
        @else
            <p><i>Tidak ada data</i></p>
        @endif
    </div>

    {{-- Biaya --}}
    <div class="detail-item mb-3">
        <span class="detail-label"><b>Biaya:</b></span>
        <p>Rp {{ number_format($aturans->biaya, 0, ',', '.') }}</p>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ url('/aturans') }}" class="btn btn-secondary">Kembali</a>
        <div>
            <a href="{{ url('/aturans/edit/' . $aturans->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ url('/aturans/show/' . $aturans->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus?')">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
