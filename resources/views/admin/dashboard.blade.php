@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Header -->
    <div class="mb-5">

        <h2 class="fw-bold text-dark mb-2">
            Dashboard Administrator
        </h2>

        <p class="text-muted mb-0">
            Selamat datang kembali,
            <strong>{{ session('user_name') }}</strong>
        </p>

    </div>


    <!-- Statistik -->
    <div class="row mb-4">

        <div class="col-lg-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <div class="row align-items-center">

                        <div class="col-md-2 text-center">

                            <div
                                class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto"
                                style="width:90px;height:90px;font-size:38px;">

                                📄

                            </div>

                        </div>

                        <div class="col-md-10">

                            <h6 class="text-muted mb-2">
                                Total Artikel
                            </h6>

                            <h1 class="fw-bold text-primary mb-2">
                                {{ $articleCount }}
                            </h1>

                            <p class="text-muted mb-0">
                                Jumlah artikel yang telah dipublikasikan pada website PT Alto Sentosa.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Informasi Sistem -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                Informasi Sistem
            </h5>

            <table class="table table-borderless align-middle mb-0">

                <tr>
                    <td width="220">
                        Nama Website
                    </td>
                    <td>
                        : PT Alto Sentosa
                    </td>
                </tr>

                <tr>
                    <td>
                        Jenis Sistem
                    </td>
                    <td>
                        : Company Profile Website
                    </td>
                </tr>

                <tr>
                    <td>
                        Modul Utama
                    </td>
                    <td>
                        : Manajemen Artikel
                    </td>
                </tr>

                <tr>
                    <td>
                        Administrator
                    </td>
                    <td>
                        : {{ session('user_name') }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Tahun
                    </td>
                    <td>
                        : {{ date('Y') }}
                    </td>
                </tr>

            </table>

        </div>

    </div>


    <!-- Menu Pengelolaan -->
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                Menu Pengelolaan
            </h5>

            <div class="row g-3">

                <div class="col-md-6">

                    <a href="/admin/articles"
                       class="btn btn-primary w-100 py-3">

                        📄 Kelola Artikel

                    </a>

                </div>

                <div class="col-md-6">

                    <a href="/admin/articles/pdf"
                       class="btn btn-dark w-100 py-3">

                        📑 Export PDF Artikel

                    </a>

                </div>

            </div>

        </div>

    </div>


    <!-- Footer Dashboard -->
    <div class="text-center mt-4">

        <small class="text-muted">
            PT Alto Sentosa Content Management System © {{ date('Y') }}
        </small>

    </div>

</div>

@endsection
