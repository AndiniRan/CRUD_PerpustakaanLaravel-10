@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header">
                    Detail Buku
                </div>

                <div class="card-body">

                    @if($buku->sampul)
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/'.$buku->sampul) }}" 
                                 class="img-fluid rounded" 
                                 style="max-height:250px;">
                        </div>
                    @endif

                    <table class="table">
                        <tr>
                            <th width="30%">Judul</th>
                            <td>{{ $buku->judul }}</td>
                        </tr>
                        <tr>
                            <th>Penerbit</th>
                            <td>{{ $buku->penerbit }}</td>
                        </tr>
                        <tr>
                            <th>Pengarang</th>
                            <td>{{ $buku->pengarang }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Terbit</th>
                            <td>{{ $buku->tahun_terbit }}</td>
                        </tr>
                    </table>

                    <div class="mt-3">
                        <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                            Kembali
                        </a>

                        <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('buku.destroy', $buku->id) }}" 
                              method="POST" 
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin mau hapus buku ini?')">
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