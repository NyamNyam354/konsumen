@extends('layouts.app')

@section('title', 'Tambah Data Konsumen')

@section('content')
<h1 class="h3 mb-3">Tambah Data Konsumen</h1>

<form action="{{ route('konsumen.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" name="nama" id="nama"
               class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama') }}">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="usia" class="form-label">Usia</label>
        <input type="number" name="usia" id="usia"
               class="form-control @error('usia') is-invalid @enderror"
               value="{{ old('usia') }}">
        @error('usia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="ttl" class="form-label">TTL</label>
        <input type="text" name="ttl" id="ttl"
               class="form-control @error('ttl') is-invalid @enderror"
               value="{{ old('ttl') }}">
        @error('ttl')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="jeniskelamin" class="form-label">Jenis Kelamin</label>
        <input type="text" name="jeniskelamin" id="jeniskelamin"
               class="form-control @error('jeniskelamin') is-invalid @enderror"
               value="{{ old('jeniskelamin') }}">
        @error('jeniskelamin')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

    </div>

        <div class="mb-3">
        <label for="alamat" class="form-label">Alamat</label>
        <input type="text" name="alamat" id="alamat"
               class="form-control @error('alamat') is-invalid @enderror"
               value="{{ old('alamat') }}">
        @error('alamat')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('konsumen.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection