@extends('layouts.app')

@section('content')

<div class="text-center mb-5">

    <h1 class="fw-bold">
        Artikel PT Alto Sentosa
    </h1>

    <p class="text-muted">
        Informasi kegiatan, pameran, dan perkembangan perusahaan
    </p>

</div>

<div class="row g-4">

    @forelse($articles as $article)

    <div class="col-md-4">

        <div class="card shadow h-100">

            @if($article->thumbnail)

            <img
                src="{{ asset('storage/'.$article->thumbnail) }}"
                class="card-img-top"
                style="height:230px;object-fit:cover;">

            @endif

            <div class="card-body">

                <h5 class="fw-bold">
                    {{ $article->title }}
                </h5>

                <p class="text-muted">
                    {{ \Illuminate\Support\Str::limit(strip_tags($article->content),120) }}
                </p>

                <a href="{{ route('articles.show',$article->slug) }}"
                class="btn btn-dark">

                    Baca Selengkapnya

                </a>

            </div>

        </div>

    </div>

    @empty

    <div class="col-12">

        <div class="alert alert-info text-center">
            Belum ada artikel.
        </div>

    </div>

    @endforelse

</div>

@endsection
