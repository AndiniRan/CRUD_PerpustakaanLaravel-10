@extends('layouts.app')

@section('content')

<style>

    .custom-card{
        background: rgba(20,20,20,0.55);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 24px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.35);
    }

    .custom-table{
        background: transparent !important;
        color: white;
    }

    .custom-table thead{
        background: rgba(255,140,50,0.08);
    }

    .custom-table th{
        border: none !important;
        background: rgba(255,140,50,0.12) !important;
        color: #ffb067 !important;
        padding: 18px;
        font-weight: 700;
    }

    .custom-table td{
        border-color: rgba(255,255,255,0.05);
        background: rgba(255,255,255,0.03);
        padding: 18px;
        vertical-align: middle;
        color: rgba(255,255,255,0.88) !important;
    }

    .custom-table tr:hover td{
        background: rgba(255,255,255,0.05);
    }

    .preview-img{
        width: 75px;
        height: 95px;
        object-fit: cover;
        border-radius: 14px;
        border: 2px solid rgba(255,255,255,0.06);
    }

    .btn-orange{
        background: linear-gradient(135deg,#ff8c32,#ffb067);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 10px 18px;
        font-weight: 600;
    }

    .btn-orange:hover{
        color: white;
        transform: translateY(-2px);
    }

    .btn-show{
        background: #3ba9d8;
        color: white;
        border: none;
        border-radius: 10px;
    }

    .btn-edit{
        background: #f0b24a;
        color: #222;
        border: none;
        border-radius: 10px;
    }

    .btn-delete{
        background: #e25573;
        color: white;
        border: none;
        border-radius: 10px;
    }

    .btn-show:hover,
    .btn-edit:hover,
    .btn-delete:hover{
        transform: scale(1.03);
    }

</style>

<div class="container py-4">

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Card --}}
    <div class="custom-card p-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1 text-white">
                    Data Buku
                </h2>

                <p class="mb-0 text-light opacity-75">
                    Daftar seluruh buku yang tersedia
                </p>
            </div>

            @auth
                @if(auth()->user()->role == 'admin' || auth()->user()->role == 'petugas')
                    <a href="{{ route('buku.create') }}"
                       class="btn btn-orange">
                        Tambah Buku
                    </a>
                @endif
            @endauth

        </div>

        {{-- Table --}}
        <div class="table-responsive rounded-4 overflow-hidden">

            <table class="table align-middle custom-table mb-0">

                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penerbit</th>
                        <th>Pengarang</th>
                        <th>Tahun</th>
                        <th>Sampul</th>
                        <th width="230">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($bukus as $buku)

                    <tr>

                        <td class="fw-semibold">
                            {{ $buku->judul }}
                        </td>

                        <td>
                            {{ $buku->penerbit }}
                        </td>

                        <td>
                            {{ $buku->pengarang }}
                        </td>

                        <td>
                            {{ $buku->tahun_terbit }}
                        </td>

                        <td>
                            @if($buku->sampul)
                                <img src="{{ asset('storage/'.$buku->sampul) }}"
                                     class="preview-img">
                            @endif
                        </td>

                        <td>

                            <a href="{{ route('buku.show',$buku->id) }}"
                               class="btn btn-show btn-sm me-1">
                                Show
                            </a>

                            @auth
                            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'petugas')

                                <a href="{{ route('buku.edit',$buku->id) }}"
                                   class="btn btn-edit btn-sm me-1">
                                    Edit
                                </a>

                                <form action="{{ route('buku.destroy',$buku->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-delete btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            @endif
                            @endauth

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6"
                            class="text-center py-5 text-light opacity-75">
                            Belum ada data buku
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection