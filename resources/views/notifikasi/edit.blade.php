@extends('template-master')

@section('title', 'Edit Gunung')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Gunung</h1>
    <form action="{{ url('/gunung/update/'.$gunung->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label>Nama Gunung:</label><br>
        <input type="text" name="nama" value="{{ $gunung->nama_gunung }}" required><br><br>

        <label>Tinggi (mdpl):</label><br>
        <input type="number" name="tinggi" value="{{ $gunung->tinggi_mdpl }}" required><br><br>

        <label>Lokasi:</label><br>
        <input type="text" name="lokasi" value="{{ $gunung->lokasi }}" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi">{{ $gunung->deskripsi }}</textarea><br><br>

        <label>Foto:</label><br>
        @if($gunung->foto)
            <img src="{{ asset('storage/'.$gunung->foto) }}" width="100"><br>
        @endif
        <input type="file" name="foto"><br><br>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
