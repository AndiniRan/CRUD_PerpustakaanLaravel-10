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
        text-align: center;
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

    .profile-img{
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid rgba(255,255,255,0.08);
    }

    .btn-orange{
        background: linear-gradient(135deg,#ff8c32,#ffb067);
        border: none;
        color: white;
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .btn-orange:hover{
        color: white;
        transform: translateY(-2px);
    }

    .btn-delete{
        background: #dc3545;
        border: none;
        color: white;
        border-radius: 10px;
        padding: 8px 16px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .btn-delete:hover{
        background: #bb2d3b;
        color: white;
        transform: translateY(-2px);
    }

    .badge-admin{
        background: #ff5a5a;
        color: white;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 13px;
    }

    .badge-petugas{
        background: #ffb84d;
        color: #222;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 13px;
    }

    .badge-anggota{
        background: rgba(255,255,255,0.12);
        color: white;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: 13px;
    }

</style>

<div class="container py-4">

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="custom-card p-4">

        {{-- Header --}}
        <div class="mb-4">

            <h2 class="fw-bold text-white mb-1">
                Data User
            </h2>

            <p class="text-light opacity-75 mb-0">
                Daftar seluruh pengguna sistem
            </p>

        </div>

        {{-- Table --}}
        <div class="table-responsive rounded-4 overflow-hidden">

            <table class="table align-middle custom-table mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="220">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $i => $user)

                    <tr>

                        <td class="text-center fw-semibold">
                            {{ $i + 1 }}
                        </td>

                        <td class="text-center">

                            @if($user->foto)

                                <img src="{{ asset('storage/'.$user->foto) }}"
                                     class="profile-img">

                            @else

                                <img src="https://via.placeholder.com/45"
                                     class="profile-img">

                            @endif

                        </td>

                        <td class="fw-semibold">
                            {{ $user->name }}
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td class="text-center">

                            @if($user->role == 'admin')

                                <span class="badge-admin">
                                    Admin
                                </span>

                            @elseif($user->role == 'petugas')

                                <span class="badge-petugas">
                                    Petugas
                                </span>

                            @else

                                <span class="badge-anggota">
                                    Anggota
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <div class="d-flex justify-content-center gap-2 flex-wrap">

                                {{-- Edit --}}
                                <a href="{{ route('user.edit', $user->id) }}"
                                   class="btn btn-orange btn-sm">

                                    Edit

                                </a>

                                {{-- Hapus --}}
                                @if($user->id != auth()->id())

                                <form action="{{ route('user.destroy', $user->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-delete btn-sm"
                                            onclick="return confirm('Yakin ingin hapus user ini?')">

                                        Hapus

                                    </button>

                                </form>

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6"
                            class="text-center py-5 text-light opacity-75">

                            Belum ada data user

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection