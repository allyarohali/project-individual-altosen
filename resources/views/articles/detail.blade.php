@extends('layouts.app')

@section('content')

<div class="card shadow border-0">

    @if($article->thumbnail)

    <img
        src="{{ asset('storage/'.$article->thumbnail) }}"
        style="height:450px;object-fit:cover;"
        class="w-100">

    @endif

    <div class="card-body p-5">

        <h1 class="fw-bold mb-4">
            {{ $article->title }}
        </h1>

        <div>
            {!! nl2br(e($article->content)) !!}
        </div>

        <a href="{{ route('articles') }}"
        class="btn btn-dark mt-4">

            Kembali ke Artikel

        </a>

    </div>

</div>

@endsection
