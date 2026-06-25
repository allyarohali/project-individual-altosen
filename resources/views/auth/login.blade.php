<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PT Alto Sentosa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            min-height:100vh;
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
            font-family:'Segoe UI',sans-serif;
        }

        .login-container{
            width:100%;
            max-width:1100px;
            background:#fff;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 15px 40px rgba(0,0,0,.12);
        }

        .left-panel{
            background:
            linear-gradient(
                rgba(8,22,53,.85),
                rgba(8,22,53,.85)
            ),
            url('https://images.unsplash.com/photo-1517048676732-d65bc937f952?q=80&w=1200');

            background-size:cover;
            background-position:center;

            color:white;
            min-height:650px;

            display:flex;
            flex-direction:column;
            justify-content:center;

            padding:60px;
        }

        .logo{
            font-size:34px;
            font-weight:700;
            letter-spacing:1px;
            margin-bottom:25px;
        }

        .left-panel h1{
            font-size:42px;
            font-weight:700;
            margin-bottom:20px;
            line-height:1.3;
        }

        .left-panel p{
            font-size:17px;
            line-height:1.8;
            opacity:.95;
            margin-bottom:0;
        }

        .right-panel{
            min-height:650px;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:50px;
        }

        .login-box{
            width:100%;
            max-width:420px;
        }

        .login-title{
            font-weight:700;
            color:#16253A;
            margin-bottom:10px;
        }

        .login-subtitle{
            color:#6c757d;
            margin-bottom:35px;
        }

        .form-label{
            font-weight:600;
            color:#16253A;
        }

        .form-control{
            height:55px;
            border-radius:12px;
            border:1px solid #dee2e6;
            padding:12px 15px;
        }

        .form-control:focus{
            box-shadow:none;
            border-color:#16253A;
        }

        .btn-login{
            height:55px;
            border:none;
            border-radius:12px;
            background:#16253A;
            font-weight:600;
            font-size:16px;
        }

        .btn-login:hover{
            background:#24354d;
        }

        .btn-back{
            height:55px;
            border-radius:12px;
            font-weight:600;
            font-size:16px;

            display:flex;
            align-items:center;
            justify-content:center;

            text-decoration:none;
        }

        .btn-back:hover{
            transform:translateY(-1px);
        }

        .footer-note{
            margin-top:18px;
            color:#999;
            font-size:13px;
            text-align:center;
        }

        @media (max-width:991px){

            .left-panel{
                min-height:350px;
                padding:40px;
            }

            .left-panel h1{
                font-size:32px;
            }

            .right-panel{
                min-height:auto;
                padding:40px;
            }

        }

        @media (max-width:768px){

            .left-panel{
                display:none;
            }

            .right-panel{
                padding:35px 25px;
            }

            .login-container{
                border-radius:20px;
            }

            .login-title{
                font-size:28px;
            }

        }

    </style>

</head>
<body>

<div class="login-container">

    <div class="row g-0">

        <!-- LEFT PANEL -->

        <div class="col-lg-6 left-panel">

            <div class="logo">
                PT ALTO SENTOSA
            </div>

            <h1>
                Content Management System
            </h1>

            <p>
                Sistem administrator untuk mengelola artikel
                dan seluruh konten website PT Alto Sentosa
                secara profesional dan terintegrasi.
            </p>

        </div>

        <!-- RIGHT PANEL -->

        <div class="col-lg-6 right-panel">

            <div class="login-box">

                <h2 class="login-title">
                    Login Administrator
                </h2>

                <p class="login-subtitle">
                    Masuk untuk mengakses dashboard admin.
                </p>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="/login" method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary btn-login w-100">

                        Login Administrator

                    </button>

                </form>

                <div class="mt-3">

                    <a href="/"
                       class="btn btn-outline-secondary btn-back w-100">

                        Kembali ke Website

                    </a>

                </div>

                <div class="footer-note">
                    © {{ date('Y') }} PT Alto Sentosa
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
