<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            height:100vh;
            overflow:hidden;
            display:flex;
            justify-content:center;
            align-items:center;
            background:
                radial-gradient(circle at top left, #ff7b00 0%, transparent 25%),
                radial-gradient(circle at bottom right, #ff9500 0%, transparent 25%),
                #111;

            position:relative;
        }

        /* BACKGROUND PARTICLES */

        .particles span{
            position:absolute;
            display:block;
            border-radius:50%;
            animation: animate 20s linear infinite;
            bottom:-150px;
        }

        .particles span:nth-child(1){
            left:10%;
            width:20px;
            height:20px;
            background:#ff7b00;
            animation-duration:15s;
        }

        .particles span:nth-child(2){
            left:20%;
            width:12px;
            height:12px;
            background:#ff9500;
            animation-duration:12s;
            animation-delay:2s;
        }

        .particles span:nth-child(3){
            left:35%;
            width:25px;
            height:25px;
            background:#ffb347;
            animation-duration:18s;
        }

        .particles span:nth-child(4){
            left:50%;
            width:15px;
            height:15px;
            background:#ff7b00;
            animation-duration:10s;
            animation-delay:1s;
        }

        .particles span:nth-child(5){
            left:65%;
            width:30px;
            height:30px;
            background:#ff9500;
            animation-duration:20s;
        }

        .particles span:nth-child(6){
            left:75%;
            width:18px;
            height:18px;
            background:#ffb347;
            animation-duration:13s;
            animation-delay:3s;
        }

        .particles span:nth-child(7){
            left:85%;
            width:22px;
            height:22px;
            background:#ff7b00;
            animation-duration:16s;
        }

        .particles span:nth-child(8){
            left:95%;
            width:14px;
            height:14px;
            background:#ff9500;
            animation-duration:11s;
            animation-delay:2s;
        }

        @keyframes animate{

            0%{
                transform:
                    translateY(0)
                    rotate(0deg);

                opacity:0;
                border-radius:30%;
            }

            10%{
                opacity:1;
            }

            100%{
                transform:
                    translateY(-110vh)
                    rotate(720deg);

                opacity:0;
                border-radius:50%;
            }

        }

        /* GLOW CIRCLE */

        .glow{
            position:absolute;
            width:400px;
            height:400px;
            background:#ff7b00;
            filter:blur(140px);
            opacity:0.2;
            border-radius:50%;
            animation: glowMove 8s ease-in-out infinite alternate;
        }

        @keyframes glowMove{
            from{
                transform:translate(-100px,-50px);
            }

            to{
                transform:translate(100px,50px);
            }
        }

        /* CARD */

        .card-box{
            width:400px;
            padding:40px;
            border-radius:24px;

            background:rgba(255,255,255,0.07);

            backdrop-filter:blur(12px);

            border:1px solid rgba(255,255,255,0.08);

            box-shadow:
                0 8px 32px rgba(0,0,0,0.4);

            text-align:center;

            z-index:10;

            color:white;

            transition:0.3s ease;
        }

        .card-box:hover{
            transform:translateY(-5px);
        }

        .icon-box{
            width:85px;
            height:85px;

            margin:0 auto 20px;

            border-radius:22px;

            background:
                linear-gradient(
                    135deg,
                    #ff7b00,
                    #ffb347
                );

            display:flex;
            align-items:center;
            justify-content:center;

            font-size:38px;

            box-shadow:
                0 5px 20px rgba(255,123,0,0.5);
        }

        .title{
            font-size:34px;
            font-weight:700;
            margin-bottom:10px;
        }

        .subtitle{
            color:rgba(255,255,255,0.7);
            font-size:15px;
            margin-bottom:28px;
        }

        .btn-custom{
            width:100%;
            padding:13px;
            border-radius:12px;
            font-weight:600;
            transition:0.3s ease;
            margin-top:12px;
        }

        .btn-login{
            border:none;
            color:white;

            background:
                linear-gradient(
                    135deg,
                    #ff7b00,
                    #ff9500
                );
        }

        .btn-login:hover{
            transform:scale(1.03);
        }

        .btn-register{
            border:1px solid rgba(255,255,255,0.15);
            color:white;
            background:transparent;
        }

        .btn-register:hover{
            background:rgba(255,255,255,0.08);
            transform:scale(1.03);
        }

        @media(max-width:500px){

            .card-box{
                width:90%;
                padding:30px 22px;
            }

            .title{
                font-size:28px;
            }

        }

    </style>
</head>
<body>

    <!-- Glow -->
    <div class="glow"></div>

    <!-- Particles -->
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

    <!-- Card -->
    <div class="card-box">

        <div class="icon-box">
            📚
        </div>

        <h1 class="title">
            Selamat Datang
        </h1>

        <p class="subtitle">
            Silakan login atau daftar untuk masuk ke sistem.
        </p>

        <a href="{{ route('login') }}"
           class="btn btn-login btn-custom">
            Login
        </a>

        <a href="{{ route('register') }}"
           class="btn btn-register btn-custom">
            Register
        </a>

    </div>

</body>
</html>