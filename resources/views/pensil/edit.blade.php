@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Pensil</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pensil.update', $pensil->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Pensil</label>
            <input type="text" name="nama_pensil" 
                   class="form-control" 
                   value="{{ old('nama_pensil', $pensil->nama_pensil) }}">
        </div>

        <div class="mb-3">
            <label>Merk</label>
            <input type="text" name="merk" 
                   class="form-control" 
                   value="{{ old('merk', $pensil->merk) }}">
        </div>
        
        <div class="mb-3">
            <label>Jenis</label>
            <input type="text" name="jenis" 
                   class="form-control" 
                   value="{{ old('jenis', $pensil->jenis) }}">
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="text" name="jumlah" 
                   class="form-control" 
                   value="{{ old('jumlah', $pensil->jumlah) }}">
        </div>

        <div class="mb-3">
            <label>Gambar Pensil</label>

            @if($pensil->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$pensil->gambar) }}" 
                         width="120" 
                         class="img-thumbnail">
                </div>
            @endif

            <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('pensil.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection