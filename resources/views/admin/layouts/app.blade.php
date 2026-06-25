<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel - PT Alto Sentosa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
        }

        .sidebar{
            width:260px;
            min-height:100vh;
            background:#0F1F35;
        }

        .sidebar-title{
            color:white;
            font-size:22px;
            font-weight:bold;
            padding:25px;
            border-bottom:1px solid rgba(255,255,255,.1);
        }

        .sidebar a{
            display:block;
            padding:15px 25px;
            color:white;
            text-decoration:none;
            transition:.3s;
        }

        .sidebar a:hover{
            background:#1C3356;
        }

        .content{
            flex:1;
        }

        .topbar{
            background:white;
            padding:20px 30px;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
        }

        .logout-btn{
            margin:20px;
        }

    </style>

</head>

<body>

<div class="d-flex">

<div class="sidebar">

    <div class="sidebar-title">
        PT Alto Sentosa
    </div>

    <a href="/admin/dashboard">
        Dashboard
    </a>

    <a href="/admin/articles">
        Artikel
    </a>

    <a href="/admin/articles/pdf">
        Export PDF
    </a>

    <form action="/logout"
          method="POST"
          class="logout-btn">

        @csrf

        <button class="btn btn-danger w-100">
            Logout
        </button>

    </form>

</div>

<div class="content">

    <div class="container-fluid py-4 px-4">
        @yield('content')
    </div>

</div>

</div>

</body>

</html>
