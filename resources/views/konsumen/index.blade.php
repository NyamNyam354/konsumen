@extends('layouts.app')

@section('title', 'Daftar Data Konsumen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Daftar Data Konsumen</h1>
    <a href="{{ route('konsumen.create') }}" class="btn btn-primary">+ Tambah Data Konsumen</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Usia</th>
            <th>TTL</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($konsumens as $konsumen)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $konsumen->nama }}</td>
                <td>{{ $konsumen->usia }}</td>
                <td>{{ $konsumen->ttl}}</td>
                <td>{{ $konsumen->jeniskelamin }}</td>
                <td>{{ $konsumen->alamat }}</td>
                <td>
                    <a href="{{ route('konsumen.edit', $konsumen) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('konsumen.destroy', $konsumen) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin mau hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data konsumen.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection