@extends('layouts.app')

@section('content')

<style>

    .profile-card{
        background: rgba(20,20,20,0.55);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 26px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.35);
        overflow: hidden;
    }

    .profile-header{
        background: rgba(255,140,50,0.08);
        border-bottom: 1px solid rgba(255,255,255,0.05);
        padding: 22px 28px;
    }

    .profile-header h5{
        color: #ffb067;
        font-weight: 700;
        margin: 0;
    }

    .profile-img{
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.08);
        box-shadow: 0 8px 24px rgba(0,0,0,0.35);
    }

    .profile-table{
        color: white;
        margin-bottom: 30px;
    }

    .profile-table th{
        color: #ffb067;
        font-weight: 700;
        border-color: rgba(255,255,255,0.06) !important;
        background: rgba(255,255,255,0.02);
        padding: 18px;
    }

    .profile-table td{
        color: rgba(255,255,255,0.88);
        border-color: rgba(255,255,255,0.06) !important;
        background: rgba(255,255,255,0.03);
        padding: 18px;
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

    .btn-profile{
        background: linear-gradient(135deg,#ff8c32,#ffb067);
        border: none;
        color: white;
        border-radius: 12px;
        padding: 11px 18px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .btn-profile:hover{
        transform: translateY(-2px);
        color: white;
    }

</style>

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-md-10 col-lg-7">

            <div class="profile-card">

                {{-- Header --}}
                <div class="profile-header">
                    <h5>Profile</h5>
                </div>

                {{-- Body --}}
                <div class="p-4">

                    {{-- Foto --}}
                    <div class="text-center mb-4">

                        @if(auth()->user()->foto)

                            <img src="{{ asset('storage/'.auth()->user()->foto) }}"
                                 class="profile-img">

                        @else

                            <img src="https://via.placeholder.com/130"
                                 class="profile-img">

                        @endif

                    </div>

                    {{-- Table --}}
                    <table class="table align-middle profile-table">

                        <tbody>

                            <tr>
                                <th width="35%">
                                    Nama
                                </th>

                                <td>
                                    {{ auth()->user()->name }}
                                </td>
                            </tr>

                            <tr>
                                <th>
                                    Email
                                </th>

                                <td>
                                    {{ auth()->user()->email }}
                                </td>
                            </tr>

                            <tr>
                                <th>
                                    Role
                                </th>

                                <td>

                                    @if(auth()->user()->role == 'admin')

                                        <span class="badge-admin">
                                            Admin
                                        </span>

                                    @elseif(auth()->user()->role == 'petugas')

                                        <span class="badge-petugas">
                                            Petugas
                                        </span>

                                    @else

                                        <span class="badge-anggota">
                                            Anggota
                                        </span>

                                    @endif

                                </td>
                            </tr>

                        </tbody>

                    </table>

                    {{-- Button --}}
                    <div>
                        <a href="{{ route('profile.edit') }}"
                           class="btn btn-profile">

                            Edit Profile

                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection