@extends('layouts.app')

@section('content')

<!-- 🔹 HERO / SLIDER -->
<div class="hero shadow rounded overflow-hidden">

    <div id="aboutCarousel"
         class="carousel slide carousel-fade"
         data-bs-ride="carousel"
         data-bs-interval="3500">

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="{{ asset('images/banner-ups.png') }}"
                     class="d-block w-100 about-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/authorize-service.png') }}"
                     class="d-block w-100 about-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/preventive-maintenance.png') }}"
                     class="d-block w-100 about-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/ups-invt-250kva.png') }}"
                     class="d-block w-100 about-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/nidec.png') }}"
                     class="d-block w-100 about-img">
            </div>

        </div>

        <!-- 🔹 Overlay -->
        <div class="hero-overlay text-center text-white">
            <h1 class="fw-bold">Tentang PT Alto Sentosa</h1>

            <p class="lead">
                Industrial Automation, Power, and Repair Specialist
            </p>
        </div>

        <!-- 🔹 Button -->
        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#aboutCarousel"
                data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next"
                type="button"
                data-bs-target="#aboutCarousel"
                data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

</div>


<!-- 🔹 COMPANY PROFILE -->
<div class="mt-5">

    <div class="row align-items-center g-4">

        <div class="col-md-6">
            <img src="{{ asset('images/logo-altosen.webp') }}"
                 class="img-fluid rounded shadow company-img">
        </div>

        <div class="col-md-6">

            <h2 class="section-title mb-4">
                Profil Perusahaan
            </h2>

            <p>
                PT Alto Sentosa merupakan perusahaan yang bergerak
                di bidang repair dan maintenance mesin industri.
            </p>

            <p>
                Kami melayani perbaikan berbagai perangkat industri
                seperti inverter, PCB, HMI, PSU, dan sistem automation lainnya.
            </p>

            <p>
                Dengan pengalaman lebih dari
                <strong>15 tahun</strong>,
                kami berkomitmen memberikan pelayanan profesional,
                cepat, dan berkualitas.
            </p>

        </div>

    </div>

</div>


<!-- 🔹 VISION & MISSION -->
<div class="mt-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Visi & Misi</h2>
    </div>

    <div class="row g-4">

        <div class="col-md-6">

            <div class="card border-0 shadow p-4 h-100">

                <h4 class="mb-3">Visi</h4>

                <p>
                    Menjadi perusahaan terpercaya dalam bidang
                    repair dan maintenance mesin industri di Indonesia.
                </p>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card border-0 shadow p-4 h-100">

                <h4 class="mb-3">Misi</h4>

                <ul>
                    <li>Memberikan pelayanan profesional dan berkualitas</li>
                    <li>Memberikan solusi repair yang cepat dan efisien</li>
                    <li>Menjaga kepuasan dan kepercayaan pelanggan</li>
                </ul>

            </div>

        </div>

    </div>

</div>


<!-- 🔹 COMPANY VALUES -->
<div class="mt-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Nilai Perusahaan</h2>

        <p class="text-muted">
            Komitmen kami dalam memberikan pelayanan terbaik
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card value-card border-0 shadow p-4 text-center h-100">
                <h5>Profesional</h5>
                <p>
                    Mengutamakan kualitas dan ketepatan dalam setiap pekerjaan.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card value-card border-0 shadow p-4 text-center h-100">
                <h5>Responsif</h5>
                <p>
                    Memberikan pelayanan cepat untuk meminimalisir downtime industri.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card value-card border-0 shadow p-4 text-center h-100">
                <h5>Terpercaya</h5>
                <p>
                    Menjadi partner industri yang dapat diandalkan pelanggan.
                </p>
            </div>
        </div>

    </div>

</div>


<!-- 🔹 BRAND / CLIENT -->
<div class="mt-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Brand Yang Pernah Ditangani</h2>
    </div>

    <div class="row g-4 text-center">

        <div class="col-md-3">
            <div class="card shadow border-0 p-3">
                <img src="{{ asset('images/abb.png') }}"
                     class="img-fluid brand-logo">
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 p-3">
                <img src="{{ asset('images/mitsubishi.png') }}"
                     class="img-fluid brand-logo">
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 p-3">
                <img src="{{ asset('images/siemens.png') }}"
                     class="img-fluid brand-logo">
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 p-3">
                <img src="{{ asset('images/yaskawa.png') }}"
                     class="img-fluid brand-logo">
            </div>
        </div>

    </div>

</div>


<!-- 🔹 GALLERY -->
<div class="mt-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Gallery Workshop</h2>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <img src="{{ asset('images/workshop1.jpeg') }}"
                 class="img-fluid rounded shadow gallery-img">
        </div>

        <div class="col-md-4">
            <img src="{{ asset('images/workshop2.jpeg') }}"
                 class="img-fluid rounded shadow gallery-img">
        </div>

        <div class="col-md-4">
            <img src="{{ asset('images/workshop3.jpeg') }}"
                 class="img-fluid rounded shadow gallery-img">
        </div>

        <div class="col-md-4">
            <img src="{{ asset('images/workshop4.jpeg') }}"
                 class="img-fluid rounded shadow gallery-img">
        </div>

        <div class="col-md-4">
            <img src="{{ asset('images/workshop5.jpeg') }}"
                 class="img-fluid rounded shadow gallery-img">
        </div>

        <div class="col-md-4">
            <img src="{{ asset('images/workshop6.png') }}"
                 class="img-fluid rounded shadow gallery-img">
        </div>

    </div>

</div>


<!-- 🔹 EXPERIENCE -->
<div class="mt-5">

    <div class="card border-0 shadow p-5 bg-dark text-white">

        <div class="row text-center g-4">

            <div class="col-md-3">
                <h2 class="fw-bold text-info">15+</h2>
                <p>Tahun Pengalaman</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-info">1000+</h2>
                <p>Unit Diperbaiki</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-info">500+</h2>
                <p>Client Industri</p>
            </div>

            <div class="col-md-3">
                <h2 class="fw-bold text-info">24/7</h2>
                <p>Customer Support</p>
            </div>

        </div>

    </div>

</div>

@endsection