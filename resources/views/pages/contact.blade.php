@extends('layouts.app')

@section('content')

<style>

.contact-banner{
    background:
    linear-gradient(rgba(0,0,0,0.7),
    rgba(0,0,0,0.7)),
    url('{{ asset("images/preventive-maintenance.png") }}');

    background-size: cover;
    background-position: center;
    border-radius: 25px;

    padding: 90px 20px;
}

.contact-card{
    border: none;
    border-radius: 20px;
    transition: 0.3s;
}

.contact-card:hover{
    transform: translateY(-5px);
}

.icon-box{
    width: 55px;
    height: 55px;
    border-radius: 15px;
    background: #0dcaf0;

    display: flex;
    align-items: center;
    justify-content: center;

    color: white;
    font-size: 22px;
}

.form-control{
    border-radius: 12px;
    padding: 12px;
    border: 1px solid #ddd;
}

textarea{
    resize: none;
}

.map-frame{
    border-radius: 20px;
    overflow: hidden;
}

.section-title{
    font-weight: bold;
}

</style>



<div class="container mt-4">

    <!-- 🔹 HEADER -->
    <div class="contact-banner text-center text-white mb-5">

        <h1 class="fw-bold">
            Contact PT Alto Sentosa
        </h1>

        <p class="lead">
            Industrial Automation, Power,
            Maintenance & Repair Solutions
        </p>

    </div>



    <!-- 🔹 CONTACT SECTION -->
    <div class="row g-4">

        <!-- 🔹 INFO -->
        <div class="col-lg-5">

            <div class="card contact-card shadow h-100 p-4">

                <h3 class="fw-bold mb-4">
                    Hubungi Kami
                </h3>

                <!-- alamat -->
                <div class="d-flex mb-4">

                    <div class="icon-box me-3">
                        📍
                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Alamat
                        </h5>

                        <p class="text-muted mb-0">
                            PT Alto Sentosa
                            <br>
                            Alam Sutera, Serpong, Jl. Jalur Sutera Tim. 
                            Blok 7A No.3, RT.001/RW.015, Lengkong Karya, 
                            Banten 15144
                        </p>

                    </div>

                </div>


                <!-- email -->
                <div class="d-flex mb-4">

                    <div class="icon-box me-3">
                        ✉️
                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Email
                        </h5>

                        <p class="text-muted mb-0">
                            info@altosentosa.com
                        </p>

                    </div>

                </div>


                <!-- phone -->
                <div class="d-flex mb-4">

                    <div class="icon-box me-3">
                        ☎️
                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Telepon
                        </h5>

                        <p class="text-muted mb-0">
                            0812-3456-7890
                        </p>

                    </div>

                </div>


                <!-- jam -->
                <div class="d-flex">

                    <div class="icon-box me-3">
                        🕒
                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Jam Operasional
                        </h5>

                        <p class="text-muted mb-0">
                            Senin - Jumat
                            <br>
                            08:00 - 17:00 WIB
                        </p>

                    </div>

                </div>

            </div>

        </div>



        <!-- 🔹 FORM -->
        <div class="col-lg-7">

            <div class="card contact-card shadow p-4">

                <h3 class="fw-bold mb-4">
                    Kirim Pesan
                </h3>

                <form>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   class="form-control"
                                   placeholder="Masukkan nama lengkap">

                        </div>


                        <div class="col-md-6 mb-3">

                            <label class="mb-2">
                                Email
                            </label>

                            <input type="email"
                                   class="form-control"
                                   placeholder="Masukkan email">

                        </div>

                    </div>


                    <div class="mb-3">

                        <label class="mb-2">
                            Subject
                        </label>

                        <input type="text"
                               class="form-control"
                               placeholder="Subject pesan">

                    </div>


                    <div class="mb-4">

                        <label class="mb-2">
                            Pesan
                        </label>

                        <textarea class="form-control"
                                  rows="5"
                                  placeholder="Tulis pesan Anda..."></textarea>

                    </div>


                    <button class="btn btn-info text-white px-4 py-2">

                        Kirim Pesan

                    </button>

                </form>

            </div>

        </div>

    </div>



    <!-- 🔹 MAP -->
    <div class="mt-5">

        <div class="text-center mb-4">

            <h2 class="fw-bold">
                Lokasi Kami
            </h2>

            <p class="text-muted">
                Temukan workshop dan kantor PT Alto Sentosa
            </p>

        </div>

        <div class="map-frame shadow">

            <iframe
                src="https://www.google.com/maps?q=PT+Alto+Sentosa&output=embed"
                width="100%"
                height="420"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        </div>

    </div>



    <!-- 🔹 CTA -->
    <div class="card border-0 shadow p-5 mt-5 text-center bg-dark text-white">

        <h2 class="fw-bold mb-3">
            Siap Membantu Kebutuhan Industri Anda
        </h2>

        <p class="mb-4">
            PT Alto Sentosa siap memberikan solusi terbaik
            untuk repair, maintenance,
            automation, UPS system,
            dan electrical industry.
        </p>

        <div>

            <a href="https://wa.me/6281234567890"
               target="_blank"
               class="btn btn-info px-4 py-2">

                Hubungi via WhatsApp

            </a>

        </div>

    </div>

</div>

@endsection