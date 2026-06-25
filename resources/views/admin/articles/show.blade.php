@extends('layouts.app')

@section('content')

<div class="container my-5">

    <div class="card border-0 shadow-lg overflow-hidden">

        <!-- Cover Image -->
        <img src="{{ asset('images/' . $article['image']) }}"
             class="w-100"
             style="height:450px; object-fit:cover;">

        <div class="card-body p-5">

            <!-- Badge -->
            <span class="badge bg-primary mb-3 px-3 py-2">
                Artikel PT Alto Sentosa
            </span>

            <!-- Title -->
            <h1 class="fw-bold mb-4">
                {{ $article['title'] }}
            </h1>

            <!-- Content -->
            <p class="text-secondary lh-lg fs-6 mb-4">
                {{ $article['content'] }}
            </p>

            <hr class="my-4">

            <!-- Dokumentasi -->
            <h5 class="fw-bold mb-3">
                Dokumentasi Kegiatan
            </h5>

            <p class="text-secondary lh-lg mb-4">
                Berikut dokumentasi kegiatan yang dilakukan oleh PT Alto Sentosa
                dalam mendukung pengembangan industri dan teknologi modern.
            </p>

            <!-- Gallery (DINAMIS 3 GAMBAR) -->
            <div class="row g-4">

                @foreach (['image1','image2','image3'] as $img)
                    @if(!empty($article[$img]))
                        <div class="col-md-4">
                            <img src="{{ asset('images/' . $article[$img]) }}"
                                 class="img-fluid rounded shadow-sm"
                                 style="height:220px; width:100%; object-fit:cover;">
                        </div>
                    @endif
                @endforeach

            </div>

            <!-- Back Button -->
            <div class="mt-5">
                <a href="{{ route('projects') }}"
                   class="btn btn-dark px-4">
                    ← Kembali
                </a>
            </div>

        </div>
    </div>

</div>

@endsection