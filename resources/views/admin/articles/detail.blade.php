@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow border-0">

        @if($article->thumbnail)

        <img src="{{ asset('storage/'.$article->thumbnail) }}"
             style="height:450px;object-fit:cover;">

        @endif

        <div class="card-body p-5">

            <h1 class="fw-bold mb-4">
                {{ $article->title }}
            </h1>

            <p>
                {!! nl2br(e($article->content)) !!}
            </p>

            <a href="/articles"
               class="btn btn-dark">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection
