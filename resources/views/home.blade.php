@extends('layouts.app')

@section('content')

<style>

    .dashboard-card{
        background:
            rgba(255,255,255,0.08);

        backdrop-filter: blur(10px);

        border:
            1px solid rgba(255,255,255,0.08);

        border-radius:20px;

        color:white;

        transition:0.3s ease;
    }

    .dashboard-card:hover{
        transform: translateY(-4px);
    }

    .dashboard-title{
        color:
            rgba(255,255,255,0.7);

        font-size:14px;
    }

    .dashboard-number{
        font-size:34px;
        font-weight:700;
        color:#ffb347;
    }

    .welcome-card{
        background:
            linear-gradient(
                135deg,
                rgba(255,140,50,0.08),
                rgba(255,166,0,0.7)
            );

        border:none;

        border-radius:24px;

        color:white;

        overflow:hidden;
    }

    .custom-badge-admin{
        background:#ff4d4d;
        color:white;
    }

    .custom-badge-petugas{
        background:#ffb347;
        color:#222;
    }

    .custom-badge-anggota{
        background:#6c757d;
        color:white;
    }

    .menu-btn{
        border-radius:12px;

        padding:10px 18px;

        border:
            1px solid rgba(255,255,255,0.1);

        background:
            rgba(255,255,255,0.08);

        color:white;

        transition:0.3s ease;
    }

    .menu-btn:hover{
        background:#ff7b00;
        color:white;
        transform:translateY(-2px);
    }

    .info-text{
        color:
            rgba(255,255,255,0.75);
    }

</style>

<div class="container mt-4">

    {{-- Welcome --}}
    <div class="card welcome-card shadow-lg mb-4">
        <div class="card-body p-4">

            <h3 class="fw-bold mb-2">
                Selamat Datang, {{ auth()->user()->name }} 👋
            </h3>

            <p class="mb-0">
                Anda login sebagai

                @if(auth()->user()->role == 'admin')
                    <span class="badge custom-badge-admin">
                        Admin
                    </span>

                @elseif(auth()->user()->role == 'petugas')
                    <span class="badge custom-badge-petugas">
                        Petugas
                    </span>

                @else
                    <span class="badge custom-badge-anggota">
                        Anggota
                    </span>
                @endif

            </p>

        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-body">

                    <p class="dashboard-title mb-2">
                        Total Buku
                    </p>

                    <h2 class="dashboard-number">
                        {{ $totalBuku }}
                    </h2>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-body">

                    <p class="dashboard-title mb-2">
                        Total Pensil
                    </p>

                    <h2 class="dashboard-number">
                        {{ $totalPensil }}
                    </h2>

                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-body">

                    <p class="dashboard-title mb-2">
                        Total User
                    </p>

                    <h2 class="dashboard-number">
                        {{ $totalUser }}
                    </h2>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-body">

                    <p class="dashboard-title mb-2">
                        Total Admin
                    </p>

                    <h2 class="dashboard-number">
                        {{ $totaladmin }}
                    </h2>

                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dashboard-card shadow-sm h-100">
                <div class="card-body">

                    <p class="dashboard-title mb-2">
                        Total Petugas
                    </p>

                    <h2 class="dashboard-number">
                        {{ $totalPetugas }}
                    </h2>

                </div>
            </div>
        </div>

    </div>

    {{-- Quick Menu --}}
    <div class="card dashboard-card shadow-sm mb-4">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Menu Cepat
            </h5>

            <div class="d-flex flex-wrap gap-3">

                <a href="{{ route('buku.index') }}"
                   class="btn menu-btn">

                    Data Buku

                </a>

                @if(auth()->user()->role == 'admin' || auth()->user()->role == 'petugas')

                    <a href="{{ route('pensil.index') }}"
                       class="btn menu-btn">

                        Data Pensil

                    </a>

                @endif

                <a href="{{ route('profile') }}"
                   class="btn menu-btn">

                    Profile

                </a>

            </div>

        </div>

    </div>

    {{-- Informasi --}}
    <div class="card dashboard-card shadow-sm">

        <div class="card-body">

            <h5 class="fw-bold mb-3">
                Informasi
            </h5>

            <p class="info-text mb-2">
                Selamat datang di sistem CRUD Laravel 10.
            </p>

            <p class="info-text mb-0">
                Gunakan menu navigasi di atas untuk mengelola data buku,
                pensil, dan profile pengguna.
            </p>

        </div>

    </div>

</div>
@endsection