<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Font -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;

            background:
                linear-gradient(
                    135deg,
                    #612f00,
                    #ff8b1f,
                    #612f00

                );

            background-attachment: fixed;

            overflow-x:hidden;

            color:white;
        }

        /* NAVBAR */

        .custom-navbar{
            background:
                rgba(18,18,18,0.72);

            backdrop-filter: blur(12px);

            border-bottom:
                1px solid rgba(255,255,255,0.08);

            z-index:1000;
        }

        .navbar-brand{
            color:white !important;
            font-weight:700;
            letter-spacing:0.5px;
            font-size:24px;
        }

        .nav-link{
            color:
                rgba(255,255,255,0.78) !important;

            transition:0.3s ease;

            font-weight:500;
        }

        .nav-link:hover{
            color:white !important;
        }

        .dropdown-menu{
            background:
                rgba(25,25,25,0.96);

            backdrop-filter: blur(10px);

            border:
                1px solid rgba(255,255,255,0.08);

            border-radius:16px;

            overflow:hidden;
        }

        .dropdown-item{
            color:white;
            transition:0.2s;
        }

        .dropdown-item:hover{
            background:
                rgba(255,123,0,0.15);

            color:white;
        }

        .dropdown-divider{
            border-color:
                rgba(255,255,255,0.08);
        }

        /* GLOBAL CARD */

        .card{
            background:
                rgba(20,20,20,0.60) !important;

            backdrop-filter: blur(14px);

            -webkit-backdrop-filter: blur(14px);

            border:
                1px solid rgba(255,255,255,0.06) !important;

            border-radius:22px !important;

            box-shadow:
                0 10px 35px rgba(0,0,0,0.28);

            overflow:hidden;

            color:white;
        }

        .card-header{
            background:
                rgba(255,255,255,0.03) !important;

            border-bottom:
                1px solid rgba(255,255,255,0.05) !important;

            color:white !important;

            font-weight:600;
        }

        .card-body{
            color:white;
        }

        /* TABLE */

        .table{
            color:white !important;
        }

        .table th{
            background:
                rgba(255,255,255,0.04) !important;

            color:#ffe0c2 !important;

            border-color:
                rgba(255,255,255,0.05) !important;
        }

        .table td{
            background:
                rgba(255,255,255,0.02);

            border-color:
                rgba(255,255,255,0.05) !important;

            color:white;
        }

        /* INPUT */

        .form-control,
        .form-select{
            background:
                rgba(255,255,255,0.06) !important;

            border:
                1px solid rgba(255,255,255,0.08) !important;

            color:white !important;

            border-radius:14px;
        }

        .form-control:focus,
        .form-select:focus{
            background:
                rgba(255,255,255,0.08) !important;

            color:white !important;

            box-shadow:none !important;

            border-color:#ffb347 !important;
        }

        .form-control::placeholder{
            color:
                rgba(255,255,255,0.5);
        }

        /* BUTTON */

        .btn-primary{
            background:
                linear-gradient(
                    135deg,
                    #ff8c32,
                    #ffb347
                ) !important;

            border:none !important;

            border-radius:12px;

            font-weight:600;
        }

        .btn-primary:hover{
            transform:translateY(-2px);
        }

        /* CONTENT */

        main{
            position:relative;
            z-index:10;
        }

    </style>

</head>
<body>

    <div id="app">

        <nav class="navbar navbar-expand-md custom-navbar shadow-sm">

            <div class="container">

                <!-- LOGO -->
                <a class="navbar-brand" href="{{ route('home') }}">
                    {{ config('app.name', 'Perpustakaan') }}
                </a>

                <button class="navbar-toggler"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent">

                    <span class="navbar-toggler-icon"></span>

                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <!-- LEFT -->
                    <ul class="navbar-nav me-auto">

                        @auth

                            <li class="nav-item">
                                <a href="{{ route('buku.index') }}" class="nav-link">
                                    Data Buku
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('pensil.index') }}" class="nav-link">
                                    Data Pensil
                                </a>
                            </li>

                            @if(auth()->user()->role == 'admin')

                                <li class="nav-item">
                                    <a href="{{ route('user.index') }}" class="nav-link">
                                        Data User
                                    </a>
                                </li>

                            @endif

                        @endauth

                    </ul>

                    <!-- RIGHT -->
                    <ul class="navbar-nav ms-auto">

                        @guest

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">
                                    Login
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">
                                    Register
                                </a>
                            </li>

                        @else

                            <li class="nav-item dropdown">

                                <a id="navbarDropdown"
                                   class="nav-link dropdown-toggle d-flex align-items-center gap-2"
                                   href="#"
                                   role="button"
                                   data-bs-toggle="dropdown">

                                    <span>{{ Auth::user()->name }}</span>

                                    @if(Auth::user()->foto)

                                        <img src="{{ asset('storage/' . Auth::user()->foto) }}"
                                             width="34"
                                             height="34"
                                             class="rounded-circle"
                                             style="object-fit:cover; border:2px solid rgba(255,255,255,0.15);">

                                    @else

                                        <img src="https://via.placeholder.com/34"
                                             width="34"
                                             height="34"
                                             class="rounded-circle">

                                    @endif

                                </a>

                                <div class="dropdown-menu dropdown-menu-end">

                                    <a class="dropdown-item"
                                       href="{{ route('profile') }}">

                                        Edit Profile

                                    </a>

                                    <div class="dropdown-divider"></div>

                                    <a class="dropdown-item"
                                       href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">

                                        Logout

                                    </a>

                                    <form id="logout-form"
                                          action="{{ route('logout') }}"
                                          method="POST"
                                          class="d-none">

                                        @csrf

                                    </form>

                                </div>

                            </li>

                        @endguest

                    </ul>

                </div>

            </div>

        </nav>

        <main class="py-4">
            @yield('content')
        </main>

    </div>

</body>
</html>