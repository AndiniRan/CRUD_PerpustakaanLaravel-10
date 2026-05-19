@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header">
                    Detail pensil
                </div>

                <div class="card-body">

                    @if($pensil->gambar)
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/'.$pensil->gambar) }}" 
                                 class="img-fluid rounded" 
                                 style="max-height:250px;">
                        </div>
                    @endif

                    <table class="table">
                        <tr>
                            <th width="30%">Nama Pensil</th>
                            <td>{{ $pensil->nama_pensil }}</td>
                        </tr>
                        <tr>
                            <th>Merk</th>
                            <td>{{ $pensil->merk }}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>{{ $pensil->jenis }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td>{{ $pensil->jumlah }}</td>
                        </tr>
                    </table>

                    <div class="mt-3">
                        <a href="{{ route('pensil.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <a href="{{ route('pensil.edit', $pensil->id) }}" class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('pensil.destroy', $pensil->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin mau hapus pensil ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection