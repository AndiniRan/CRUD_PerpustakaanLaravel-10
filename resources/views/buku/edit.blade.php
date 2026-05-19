@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Buku</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" 
                   class="form-control" 
                   value="{{ old('judul', $buku->judul) }}">
        </div>

        <div class="mb-3">
            <label>Penerbit</label>
            <input type="text" name="penerbit" 
                   class="form-control" 
                   value="{{ old('penerbit', $buku->penerbit) }}">
        </div>
        
        <div class="mb-3">
            <label>Pengarang</label>
            <input type="text" name="pengarang" 
                   class="form-control" 
                   value="{{ old('pengarang', $buku->pengarang) }}">
        </div>

        <div class="mb-3">
            <label>Tahun_Terbit</label>
            <input type="text" name="tahun_terbit" 
                   class="form-control" 
                   value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
        </div>

        <div class="mb-3">
            <label>Sampul Buku</label>

            @if($buku->sampul)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$buku->sampul) }}" 
                         width="120" 
                         class="img-thumbnail">
                </div>
            @endif

            <input type="file" name="sampul" class="form-control">
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection