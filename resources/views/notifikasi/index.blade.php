@extends('template-master')

@section('title', 'Data Gunung')
 
                      >
@section('content')
<div class="container">
    <h1 class="mb-4">Daftar Gunung</h1>
    <a href="{{ url('/gunung/create') }}" class="btn btn-success mb-3">Tambah Gunung</a>
    <div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Gunung</th>
                <th>Tinggi (mdpl)</th>
                <th>Lokasi</th>
                <th>Deskripsi</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($gunung as $index => $g)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $g->nama_gunung }}</td>
                <td>{{ $g->tinggi_mdpl }}</td>
                <td>{{ $g->lokasi }}</td>
                <td>{{ Str::limit($g->deskripsi, 50) }}</td>
                <td>
                    @if($g->foto)
                        <img src="{{ asset('storage/'.$g->foto) }}" width="80">
                    @else
                        Tidak ada
                    @endif
                </td>
                <td>
                    <td>
            <a href="{{ url('/gunung/show/'.$g->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <!-- EDIT -->
                    <a href="{{ url('/gunung/edit/'.$g->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <!-- DELETE -->
                    <form action="{{ url('/gunung/delete/'.$g->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
