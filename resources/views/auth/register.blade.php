@extends('layouts.app')

@section('content')
<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }

    body{
        min-height:100vh;
        overflow-y:auto;
        overflow-x:hidden;

        background:
            linear-gradient(
                135deg,
                #111111,
                #2b1608,
                #ff7b00
            );

        background-attachment: fixed;

        position:relative;
    }

    /* PARTICLES */

    .particles span{
        position:absolute;
        bottom:-120px;

        border-radius:50%;

        animation:
            animate 18s linear infinite;
    }

    .particles span:nth-child(1){
        left:10%;
        width:18px;
        height:18px;
        background:#ff7b00;
        animation-duration:14s;
    }

    .particles span:nth-child(2){
        left:20%;
        width:10px;
        height:10px;
        background:#ff9500;
        animation-duration:10s;
        animation-delay:2s;
    }

    .particles span:nth-child(3){
        left:35%;
        width:24px;
        height:24px;
        background:#ffb347;
        animation-duration:18s;
    }

    .particles span:nth-child(4){
        left:50%;
        width:14px;
        height:14px;
        background:#ff7b00;
        animation-duration:12s;
    }

    .particles span:nth-child(5){
        left:65%;
        width:28px;
        height:28px;
        background:#ff9500;
        animation-duration:20s;
    }

    .particles span:nth-child(6){
        left:75%;
        width:16px;
        height:16px;
        background:#ffb347;
        animation-duration:15s;
    }

    .particles span:nth-child(7){
        left:85%;
        width:20px;
        height:20px;
        background:#ff7b00;
        animation-duration:13s;
    }

    .particles span:nth-child(8){
        left:95%;
        width:12px;
        height:12px;
        background:#ff9500;
        animation-duration:11s;
    }

    @keyframes animate{

        0%{
            transform:
                translateY(0)
                rotate(0deg);

            opacity:0;
        }

        10%{
            opacity:1;
        }

        100%{
            transform:
                translateY(-110vh)
                rotate(720deg);

            opacity:0;
        }

    }

    /* GLOW */

    .glow{
        position:absolute;

        width:400px;
        height:400px;

        background:#ff7b00;

        border-radius:50%;

        filter:blur(140px);

        opacity:0.25;

        animation:
            glowMove 8s ease-in-out infinite alternate;
    }

    @keyframes glowMove{

        from{
            transform:
                translate(-120px,-60px);
        }

        to{
            transform:
                translate(120px,60px);
        }

    }

    /* REGISTER */

    .register-wrapper{
        min-height:100vh;

        display:flex;
        justify-content:center;
        align-items:center;

        position:relative;
        z-index:10;
    }

    .register-card{
        width:100%;
        max-width:450px;

        padding:38px;

        border-radius:24px;

        background:
            rgba(255,255,255,0.08);

        backdrop-filter:blur(12px);

        border:
            1px solid rgba(255,255,255,0.1);

        box-shadow:
            0 8px 32px rgba(0,0,0,0.35);

        color:white;

        transition:0.3s ease;
    }

    .register-card:hover{
        transform:translateY(-5px);
    }

    .register-title{
        font-size:34px;
        font-weight:700;
        text-align:center;
        margin-bottom:8px;
    }

    .register-subtitle{
        text-align:center;
        color:rgba(255,255,255,0.7);
        margin-bottom:28px;
        font-size:14px;
    }

    .form-label{
        font-weight:500;
        margin-bottom:8px;
    }

    .form-control{
        height:50px;

        border:none;

        border-radius:14px;

        background:
            rgba(255,255,255,0.12);

        color:white;
    }

    .form-control:focus{
        background:
            rgba(255,255,255,0.15);

        color:white;

        border:1px solid #ff9500;

        box-shadow:none;
    }

    .form-control::placeholder{
        color:rgba(255,255,255,0.5);
    }

    .btn-register{
        width:100%;
        height:50px;

        border:none;

        border-radius:14px;

        background:
            linear-gradient(
                135deg,
                #ff7b00,
                #ff9500
            );

        color:white;

        font-weight:600;

        transition:0.3s ease;
    }

    .btn-register:hover{
        transform:scale(1.02);
    }

    .invalid-feedback{
        display:block;
        color:#ffb3b3;
        margin-top:5px;
    }

</style>

<!-- GLOW -->
<div class="glow"></div>

<!-- PARTICLES -->
<div class="particles">
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
    <span></span>
</div>

<div class="container">

    <div class="register-wrapper">

        <div class="register-card">

            <h1 class="register-title">
                Register
            </h1>

            <p class="register-subtitle">
                Buat akun baru untuk masuk ke sistem
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- NAME -->
                <div class="mb-3">

                    <label class="form-label">
                        Nama
                    </label>

                    <input
                        id="name"
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama"
                        required
                        autofocus
                    >

                    @error('name')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- EMAIL -->
                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        class="form-control @error('email') is-invalid @enderror"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                    >

                    @error('email')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- PASSWORD -->
                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        class="form-control @error('password') is-invalid @enderror"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                    @error('password')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="mb-4">

                    <label class="form-label">
                        Konfirmasi Password
                    </label>

                    <input
                        id="password-confirm"
                        type="password"
                        class="form-control"
                        name="password_confirmation"
                        placeholder="Konfirmasi password"
                        required
                    >

                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-register">
                    Register
                </button>

            </form>

        </div>

    </div>

</div>
@endsection