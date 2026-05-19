@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Tambah Pensil</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pensil.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Pensil</label>
            <input type="text" name="nama_pensil" class="form-control" value="{{ old('nama_pensil') }}">
        </div>

        <div class="mb-3">
            <label>Merk</label>
            <input type="text" name="merk" class="form-control" value="{{ old('merk') }}">
        </div>
        
        <div class="mb-3">
            <label>Jenis</label>
            <input type="text" name="jenis" class="form-control" value="{{ old('jenis') }}">
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="text" name="jumlah" class="form-control" value="{{ old('jumlah') }}">
        </div>

        <div class="mb-3">
            <label>Gambar Pensil</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pensil.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection