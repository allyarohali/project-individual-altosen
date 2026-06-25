@extends('admin.layouts.app')

@section('content')

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Artikel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Tambah Artikel</h2>

    <a href="/admin/articles"
       class="btn btn-secondary mb-3">
        Kembali
    </a>

    @if($errors->any())

        <div class="alert alert-danger">

            <ul>

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        action="/admin/articles"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="mb-3">

            <label>Judul Artikel</label>

            <input
                type="text"
                name="title"
                class="form-control"
                required>

        </div>

        <div class="mb-3">

            <label>Thumbnail</label>

            <input
                type="file"
                name="thumbnail"
                class="form-control">

        </div>

        <div class="mb-3">

            <label>Isi Artikel</label>

            <textarea
                name="content"
                rows="8"
                class="form-control"
                required></textarea>

        </div>

        <button
            class="btn btn-primary">

            Simpan

        </button>

    </form>

</div>

</body>
</html>

@endsection
