@extends('admin.layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-warning text-dark">

        <h4 class="mb-0">
            Edit Artikel
        </h4>

    </div>

    <div class="card-body">

        @if($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form
            action="{{ route('articles.update', $article->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">
                    Judul Artikel
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ $article->title }}"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Thumbnail
                </label>

                <input
                    type="file"
                    name="thumbnail"
                    class="form-control">

            </div>

            @if($article->thumbnail)

                <div class="mb-3">

                    <img
                        src="{{ asset('storage/'.$article->thumbnail) }}"
                        width="200"
                        class="img-thumbnail">

                </div>

            @endif

            <div class="mb-3">

                <label class="form-label">
                    Isi Artikel
                </label>

                <textarea
                    name="content"
                    rows="10"
                    class="form-control"
                    required>{{ $article->content }}</textarea>

            </div>

            <button
                type="submit"
                class="btn btn-warning">

                Update Artikel

            </button>

            <a
                href="{{ route('articles.index') }}"
                class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection
