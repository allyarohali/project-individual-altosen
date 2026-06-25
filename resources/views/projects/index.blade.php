@extends('layouts.app')

@section('content')

<style>

.article-header{
    background:
    linear-gradient(rgba(0,0,0,0.7),
    rgba(0,0,0,0.7)),
    url('{{ asset("images/banner-ups.png") }}');

    background-size: cover;
    background-position: center;
    padding: 80px 20px;
    border-radius: 25px;
}

.article-card{
    border: none;
    border-radius: 18px;
    overflow: hidden;
    transition: .3s;
}

.article-card:hover{
    transform: translateY(-8px);
}

.article-img{
    height: 250px;
    width: 100%;
    object-fit: cover;
}

.section-title{
    font-weight: bold;
}

</style>

<!-- HEADER -->
<div class="article-header text-center text-white mb-5">

    <h1 class="fw-bold">
        Artikel & Aktivitas PT Alto Sentosa
    </h1>

    <p class="lead">
        Informasi, kegiatan perusahaan,
        serta solusi industrial automation,
        maintenance, repair dan power system.
    </p>

</div>

<!-- DAFTAR ARTIKEL -->
<div class="mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="section-title">
            Artikel Terbaru
        </h2>

    </div>

    <div class="row g-4">

        @forelse ($projects as $project)

        <div class="col-md-4">

            <div class="card article-card shadow h-100">

                @if($project->thumbnail)

                    <img
                        src="{{ asset('storage/'.$project->thumbnail) }}"
                        class="article-img">

                @else

                    <img
                        src="{{ asset('images/banner-ups.png') }}"
                        class="article-img">

                @endif

                <div class="card-body">

                    <span class="badge bg-info mb-3">
                        Artikel
                    </span>

                    <h5 class="fw-bold">
                        {{ $project->title }}
                    </h5>

                    <p>

                        {{ \Illuminate\Support\Str::limit(strip_tags($project->content), 120) }}

                    </p>

                    <a
                        href="{{ route('projects.show', $project->slug) }}"
                        class="btn btn-dark btn-sm">

                        Baca Selengkapnya

                    </a>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="alert alert-info">

                Belum ada artikel yang tersedia.

            </div>

        </div>

        @endforelse

    </div>

</div>

<!-- CTA -->
<div class="card border-0 shadow p-5 mt-5 text-center bg-dark text-white">

    <h2 class="fw-bold mb-3">
        PT Alto Sentosa
    </h2>

    <p class="mb-4">
        Menyediakan layanan Industrial Automation,
        Preventive Maintenance, Repair, Panel Maker,
        Inverter, UPS dan solusi industri lainnya.
    </p>

    <a href="/contact"
       class="btn btn-info px-4 py-2">

        Hubungi Kami

    </a>

</div>

@endsection
