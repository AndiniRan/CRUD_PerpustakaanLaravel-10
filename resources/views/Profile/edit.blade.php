@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2>Edit Profile</h2>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3 mt-4">
            <label>Nama</label>
            <input type="text" name="name" class="form-control"
                   value="{{ auth()->user()->name }}">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ auth()->user()->email }}">
        </div>

        <div class="mb-3">
            <label>Foto Profile</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <div class="mb-3">
            <label>Password Baru</label>
            <input type="password" name="password" class="form-control"
                   placeholder="Masukkan password baru">
        </div>

        <div class="mb-3">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control"
                   placeholder="Ulangi password baru">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('profile') }}" class="btn btn-secondary">Kembali</a>
    </form>

</div>
@endsection