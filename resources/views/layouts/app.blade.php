<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PT Alto Sentosa</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
    body {
        font-family: 'Comic Sans MS', 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .navbar {
        background-color: #1f2d3d;
    }

    .navbar-brand img {
        height: 45px;
        margin-right: 10px;
    }

    .nav-link {
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        transition: 0.3s;
    }

    .nav-link:hover {
        color: #00bcd4 !important;
        transform: translateY(-2px);
    }

    .hero {
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        padding: 90px 20px;
        text-align: center;
        border-radius: 10px;
    }

    .section-title {
        font-weight: bold;
        margin-bottom: 20px;
    }

    .card {
        border: none;
        border-radius: 10px;
        transition: 0.3s;
    }

    .card:hover {
        transform: scale(1.05);
    }

    footer {
        background: #1f2d3d;
        color: white;
        font-size: 14px;
    }

    .card {
    border-radius: 12px;
    transition: 0.3s;
    font-family: 'Poppins', sans-serif;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .about-img {
    width: 100%;
    height: 300px;
    object-fit: contain; /* TIDAK KE POTONG */
    background-color: #0d1b2a; /* biar sisi kosong tetap bagus */
    border-radius: 12px;
    }

    .contact-form {
    font-family: 'Poppins', sans-serif;
    }

    .card {
    border-radius: 12px;
    transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .btn-primary {
        background-color: #1f2d3d;
        border: none;
    }

    .btn-primary:hover {
        background-color: #00bcd4;
    }

    .hero {
        position: relative;
        border-radius: 15px;
    }

    .hero-img {
        width: 100%;
        height: 420px;
        object-fit: cover;
    }

    .hero-overlay {
        position: absolute;
        bottom: 0;
        width: 100%;
        padding: 40px 20px;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    }

    .section-title {
        font-weight: bold;
    }

    .card {
        border-radius: 14px;
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .service-card:hover {
        background-color: #f8f9fa;
    }

    .btn-info {
        background-color: #00bcd4;
        border: none;
        color: white;
    }

    .btn-info:hover {
        background-color: #0097a7;
    }

    .about-img {
        width: 100%;
        height: 420px;
        object-fit: cover;
    }

    .hero-overlay {
        position: absolute;
        bottom: 0;
        width: 100%;
        padding: 40px 20px;
        background: linear-gradient(to top, rgba(0,0,0,0.85), transparent);
    }

    .company-img {
        height: 350px;
        object-fit: cover;
    }

    .section-title {
        font-weight: bold;
    }

    .card {
        border-radius: 14px;
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .value-card:hover {
        background-color: #f8f9fa;
    }

    .brand-logo {
        height: 80px;
        object-fit: contain;
    }

    .gallery-img {
        height: 250px;
        width: 100%;
        object-fit: cover;
        transition: 0.3s;
    }

    .gallery-img:hover {
        transform: scale(1.03);
    }

    .text-info {
        color: #00bcd4 important;
    }

    .project-header {
    background: linear-gradient(rgba(0,0,0,0.75),
    rgba(0,0,0,0.75)),
    url('{{ asset("images/project-banner.jpg") }}');

    background-size: cover;
    background-position: center;

    padding: 100px 20px;
    border-radius: 15px;
    }

    .project-card,
    .activity-card {
        border-radius: 14px;
        transition: 0.3s;
        overflow: hidden;
    }

    .project-card:hover,
    .activity-card:hover {
        transform: translateY(-5px);
    }

    .project-img,
    .activity-img {
        height: 230px;
        object-fit: cover;
    }

    .badge {
        font-size: 12px;
    }

    .btn-info {
        background-color: #00bcd4;
        border: none;
        color: white;
    }

    .btn-info:hover {
        background-color: #0097a7;
    }

    </style>
</head>
<body>

<!-- 🔹 Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center"
           href="/">

            <img src="{{ asset('images/long-logo.png') }}"
                 alt="logo"
                 width="250">

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarMain">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a href="/"
                       class="nav-link text-white">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/about"
                       class="nav-link text-white">
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/articles"
                       class="nav-link text-white">
                        Artikel
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/contact"
                       class="nav-link text-white">
                        Contact
                    </a>
                </li>

                <li class="nav-item ms-3">

                    <a href="/login"
                       class="btn btn-info px-4">

                        Admin

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- 🔹 Content -->
<div class="container mt-4">
    @yield('content')
</div>

<!-- 🔹 Footer -->
<footer class="text-center p-3 mt-5">
    © 2026 PT Alto Sentosa | Industrial Automation, Power, and Repair
</footer>

</body>
</html>
