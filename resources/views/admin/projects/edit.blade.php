@extends('admin.layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-warning text-dark">

        <h4 class="mb-0">
            Edit Produk / Layanan
        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('projects.update', $project->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">
                    Judul
                </label>

                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $project->title) }}"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Gambar Saat Ini
                </label>

                <br>

                <img src="{{ asset('storage/'.$project->image) }}"
                     width="250"
                     class="mb-3">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Ganti Gambar
                </label>

                <input type="file"
                       name="image"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Deskripsi Singkat
                </label>

                <textarea name="description"
                          rows="3"
                          class="form-control"
                          required>{{ old('description', $project->description) }}</textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Konten
                </label>

                <textarea name="content"
                          rows="8"
                          class="form-control"
                          required>{{ old('content', $project->content) }}</textarea>

            </div>

            <button type="submit"
                    class="btn btn-warning">

                Update Data

            </button>

            <a href="/admin/projects"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection
