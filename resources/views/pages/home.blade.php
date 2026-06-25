@extends('layouts.app')

@section('content')

<!-- 🔹 HERO SLIDER -->
<div class="hero p-0 overflow-hidden shadow rounded">

    <div id="heroCarousel" class="carousel slide carousel-fade"
         data-bs-ride="carousel"
         data-bs-interval="3500">

        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="{{ asset('images/banner-ups.png') }}"
                     class="d-block w-100 hero-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/authorize-service.png') }}"
                     class="d-block w-100 hero-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/preventive-maintenance.png') }}"
                     class="d-block w-100 hero-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/ups-invt-250kva.png') }}"
                     class="d-block w-100 hero-img">
            </div>

            <div class="carousel-item">
                <img src="{{ asset('images/nidec.png') }}"
                     class="d-block w-100 hero-img">
            </div>

        </div>

    </div>

    <!-- 🔹 HERO TEXT -->
    <div class="hero-overlay text-center text-white">
        <h1 class="fw-bold">PT Alto Sentosa</h1>

        <p class="lead">
            Industrial Automation, Power, and Repair Solution
        </p>

        <a href="/contact" class="btn btn-info px-4 py-2 mt-2">
            Hubungi Kami
        </a>
    </div>

</div>


<!-- 🔹 COMPANY HIGHLIGHT -->
<div class="row text-center mt-5 g-4">

    <div class="col-md-3">
        <div class="card shadow border-0 p-4 h-100">
            <h2 class="fw-bold text-info">15+</h2>
            <p class="mb-0">Tahun Pengalaman</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 p-4 h-100">
            <h2 class="fw-bold text-info">1000+</h2>
            <p class="mb-0">Unit Diperbaiki</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 p-4 h-100">
            <h2 class="fw-bold text-info">24/7</h2>
            <p class="mb-0">Customer Support</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0 p-4 h-100">
            <h2 class="fw-bold text-info">Fast</h2>
            <p class="mb-0">Response & Service</p>
        </div>
    </div>

</div>


<!-- 🔹 SERVICES -->
<div class="mt-5">

    <div class="text-center mb-5">
        <h2 class="section-title">Layanan Kami</h2>
        <p class="text-muted">
            Solusi profesional untuk kebutuhan industri Anda
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card service-card shadow border-0 p-4 h-100">
                <h5>Repair Inverter</h5>
                <p>
                    Perbaikan inverter industri dengan diagnosa akurat
                    dan pengerjaan cepat.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card shadow border-0 p-4 h-100">
                <h5>PCB & HMI Service</h5>
                <p>
                    Menangani kerusakan PCB dan HMI berbagai brand industri.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card shadow border-0 p-4 h-100">
                <h5>Preventive Maintenance</h5>
                <p>
                    Maintenance rutin untuk menjaga performa mesin tetap optimal.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card shadow border-0 p-4 h-100">
                <h5>UPS & PSU Repair</h5>
                <p>
                    Perbaikan UPS dan PSU dengan standar kualitas terbaik.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card shadow border-0 p-4 h-100">
                <h5>Industrial Automation</h5>
                <p>
                    Solusi otomasi industri modern dan efisien.
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card shadow border-0 p-4 h-100">
                <h5>Technical Support</h5>
                <p>
                    Tim teknisi siap membantu kebutuhan industri Anda kapanpun.
                </p>
            </div>
        </div>

    </div>

</div>


<!-- 🔹 CALL TO ACTION -->
<div class="card border-0 shadow mt-5 p-5 text-center bg-dark text-white">

    <h2 class="fw-bold mb-3">
        Butuh Service Mesin Industri?
    </h2>

    <p class="mb-4">
        PT Alto Sentosa siap memberikan solusi repair dan maintenance
        terbaik untuk kebutuhan industri Anda.
    </p>

    <div>
        <a href="/contact" class="btn btn-info px-4 py-2">
            Contact Us
        </a>
    </div>

</div>

@endsection