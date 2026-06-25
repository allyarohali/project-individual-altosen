@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow border-0">

        @if($project->thumbnail)

        <img
            src="{{ asset('storage/' . $project->thumbnail) }}"
            class="w-100"
            style="height:450px; object-fit:cover;">

        @endif

        <div class="card-body p-5">

            <h1 class="fw-bold mb-4">
                {{ $project->title }}
            </h1>

            <div class="text-muted mb-4">
                Dipublikasikan:
                {{ $project->created_at->format('d M Y') }}
            </div>

            <div style="line-height:1.9">

                {!! nl2br(e($project->content)) !!}

            </div>

            <a href="/projects"
               class="btn btn-dark mt-4">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection
