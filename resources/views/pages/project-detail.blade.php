@extends('layouts.app')
@section('title','Projects')
@section('content')
<style>
    .card-img-top {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        object-position: center;
    }
</style>
<div class="container">
    <div class="row mt-5 justify-content-center">
        <div class="col-lg-8 max-auto">
            <div class="card shadow-sm">
                <img class="card-img-top" src="{{ asset('bootstrap-5.3.8-dist/images/' . $projects->image) }}" alt="">
                <div class="card-body">
                    <h5 class="card-title">{{ $projects->title }}</h5>
                    <div class="mb-4">
                        <h5>Deskripsi Project</h5>
                        <p class="card-text lead">{{$projects->description}}</p>
                    </div>
                    <div class="row">
                        <div class="col-mb-6">
                            <h5>Teknologi yang digunakan</h5>
                            <p class="card-text">{{$projects->teknologi}}</p>
                        </div>
                        <div class="col-mb-6">
                            <h5>Status Project</h5>
                            <p class="card-text">{{$projects->status}}</p>
                        </div>
                    </div>
                    <a href="{{ route('projects') }}" class="btn btn-primary w-100">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection