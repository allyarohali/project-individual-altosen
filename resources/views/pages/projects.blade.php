@extends('layouts.app')

@section('content')

<style>

.project-header{
    background: linear-gradient(rgba(0,0,0,0.7),
    rgba(0,0,0,0.7)),
    url('{{ asset("images/banner-ups.png") }}');

    background-size: cover;
    background-position: center;

    padding: 100px 20px;
    border-radius: 18px;
}

.project-card,
.activity-card{
    border-radius: 18px;
    overflow: hidden;
    transition: 0.3s;
}

.project-card:hover,
.activity-card:hover{
    transform: translateY(-6px);
}

.project-img,
.activity-img{
    width: 100%;
    height: 250px;
    object-fit: cover;
    display: block;
}

.badge{
    font-size: 12px;
    padding: 8px 12px;
}

.latest-activity{
    background: #1f2d3d;
    border-radius: 18px;
    overflow: hidden;
}

.latest-img{
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.section-title{
    font-weight: bold;
}

</style>


<!-- 🔹 HEADER -->
<div class="project-header text-center text-white mb-5">

    <h1 class="fw-bold">
        Project PT Alto Sentosa
    </h1>

    <p class="lead">
        Solusi Industrial Automation, Power,
        Preventive Maintenance, dan Repair Industri
    </p>

</div>


<!-- 🔹 LATEST ACTIVITY -->
<div class="latest-activity shadow mb-5">

    <div class="row g-0 align-items-center">

        <div class="col-md-6">

            <img src="{{ asset('images/prepare-replace-ups.jpeg') }}"
                 class="latest-img">

        </div>

        <div class="col-md-6 text-white p-5">

            <span class="badge bg-info mb-3">
                Aktivitas Terbaru
            </span>

            <h2 class="fw-bold mb-3">
                Maintenance & Repair UPS Industri
            </h2>

            <p>
                PT Alto Sentosa baru saja menyelesaikan proses
                preventive maintenance dan repair UPS industri
                untuk memastikan sistem backup power tetap optimal
                dan aman digunakan pada area produksi.
            </p>

            <p class="mb-4">
                Dengan teknisi berpengalaman dan workshop mandiri,
                kami memberikan pelayanan cepat, profesional,
                dan berkualitas.
            </p>

            <a href="/contact"
               class="btn btn-info">

                Konsultasi Sekarang

            </a>

        </div>

    </div>

</div>


<!-- 🔹 PROJECT LIST -->
<div class="mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="section-title">
            Project Kami
        </h2>

        <span class="text-muted">
            PT Alto Sentosa Portfolio
        </span>

    </div>

    <div class="row g-4">

        <!-- 🔹 PM UPS -->
        <div class="col-md-4">

            <div class="card project-card shadow border-0 h-100">

                <img src="{{ asset('images/workshop4.jpeg') }}"
                     class="project-img"
                     alt="PM UPS">

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        Preventive Maintenance
                    </span>

                    <h5 class="card-title">
                        PM UPS
                    </h5>

                    <p class="card-text">
                        Preventive maintenance UPS untuk menjaga stabilitas
                        dan performa sistem power industri.
                    </p>

                    <a href="#"
                       class="btn btn-dark btn-sm">

                        Detail Project

                    </a>

                </div>

            </div>

        </div>


        <!-- 🔹 Rotary -->
        <div class="col-md-4">

            <div class="card project-card shadow border-0 h-100">

                <img src="{{ asset('images/rotary-cutting.jpg') }}"
                     class="project-img"
                     alt="Rotary">

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        Industrial Automation
                    </span>

                    <h5 class="card-title">
                        Project Rotary Cutting
                    </h5>

                    <p class="card-text">
                        Maintenance dan repair rotary cutting
                        untuk meningkatkan efisiensi produksi.
                    </p>

                    <a href="#"
                       class="btn btn-dark btn-sm">

                        Detail Project

                    </a>

                </div>

            </div>

        </div>


        <!-- 🔹 Panel -->
        <div class="col-md-4">

            <div class="card project-card shadow border-0 h-100">

                <img src="{{ asset('images/panel-project.jpg') }}"
                     class="project-img"
                     alt="Panel">

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        Electrical System
                    </span>

                    <h5 class="card-title">
                        Project Panel
                    </h5>

                    <p class="card-text">
                        Pembuatan dan maintenance panel industri
                        dengan standar keamanan terbaik.
                    </p>

                    <a href="#"
                       class="btn btn-dark btn-sm">

                        Detail Project

                    </a>

                </div>

            </div>

        </div>


        <!-- 🔹 Battery -->
        <div class="col-md-6">

            <div class="card project-card shadow border-0 h-100">

                <img src="{{ asset('images/battery.jpeg') }}"
                     class="project-img"
                     alt="Battery">

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        UPS Replacement
                    </span>

                    <h5 class="card-title">
                        Pergantian Battery UPS 120kVA Riello
                    </h5>

                    <p class="card-text">
                        Penggantian battery UPS Riello untuk menjaga
                        kestabilan sistem backup power industri.
                    </p>

                    <a href="#"
                       class="btn btn-dark btn-sm">

                        Detail Project

                    </a>

                </div>

            </div>

        </div>


        <!-- 🔹 INVT -->
        <div class="col-md-6">

            <div class="card project-card shadow border-0 h-100">

                <img src="{{ asset('images/ups-instal.jpg') }}"
                     class="project-img"
                     alt="INVT">

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        UPS Installation
                    </span>

                    <h5 class="card-title">
                        Replacement UPS INVT 59 Unit
                    </h5>

                    <p class="card-text">
                        Replacement dan instalasi UPS INVT
                        sebanyak 59 unit untuk kebutuhan industri.
                    </p>

                    <a href="#"
                       class="btn btn-dark btn-sm">

                        Detail Project

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- 🔹 COMPANY ACTIVITY -->
<div class="mt-5">

    <div class="text-center mb-5">

        <h2 class="section-title">
            Kegiatan PT Alto Sentosa
        </h2>

        <p class="text-muted">
            Aktivitas dan partisipasi perusahaan dalam dunia industri
        </p>

    </div>

    <div class="row g-4">

        <!-- 🔹 Nidec -->
        <div class="col-md-6">

            <div class="card activity-card shadow border-0 h-100">

                <img src="{{ asset('images/JIExpo2023-1.jpeg') }}"
                     class="activity-img"
                     alt="Expo">

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        Expo Industri
                    </span>

                    <h5 class="card-title">
                        Partisipasi Expo Nidec
                    </h5>

                    <p class="card-text">
                        PT Alto Sentosa berpartisipasi dalam Nidec 
                        Expo 2023 sebagai bentuk dukungan terhadap 
                        perkembangan teknologi industri dan inovasi 
                        manufaktur modern. Acara yang diselenggarakan 
                        oleh Nidec Corporation ini menampilkan berbagai 
                        teknologi terbaru di bidang otomasi, motor listrik, 
                        sistem kontrol, dan solusi industri berbasis 
                        Industry 4.0.
                    </p>

                    <a href="#"
                       class="btn btn-dark btn-sm">

                        Detail Artikel

                    </a>

                </div>

            </div>

        </div>


        <!-- 🔹 JIExpo -->
        <div class="col-md-6">

            <div class="card activity-card shadow border-0 h-100">

                <img src="{{ asset('images/JIExpo2026-1.jpeg') }}"
                     class="activity-img"
                     alt="JIExpo">

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        Pameran Industri
                    </span>

                    <h5 class="card-title">
                        JIExpo Kemayoran 2026
                    </h5>

                    <p class="card-text">
                        PT Alto Sentosa hadir dalam pameran industri
                        untuk mengikuti perkembangan teknologi modern.
                    </p>

                    <a href="#"
                       class="btn btn-dark btn-sm">

                        Detail Artikel

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- 🔹 CTA -->
<div class="card border-0 shadow p-5 mt-5 text-center bg-dark text-white">

    <h2 class="fw-bold mb-3">
        Percayakan Project Industri Anda Kepada Kami
    </h2>

    <p class="mb-4">
        PT Alto Sentosa siap memberikan solusi terbaik
        untuk kebutuhan repair, maintenance,
        automation, dan industrial power system.
    </p>

    <div>

        <a href="/contact"
           class="btn btn-info px-4 py-2">

            Hubungi Kami

        </a>

    </div>

</div>

@endsection