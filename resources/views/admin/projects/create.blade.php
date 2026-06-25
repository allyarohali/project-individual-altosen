@extends('admin.layouts.app')

@section('content')

<div class="card shadow border-0">

    <div class="card-header bg-primary text-white">

        <h4 class="mb-0">
            Layanan
        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('projects.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label class="form-label">
                    Judul
                </label>

                <input type="text"
                       name="title"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Gambar
                </label>

                <input type="file"
                       name="image"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Deskripsi Singkat
                </label>

                <textarea name="description"
                          rows="3"
                          class="form-control"
                          required></textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Konten
                </label>

                <textarea name="content"
                          rows="8"
                          class="form-control"
                          required></textarea>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                Simpan

            </button>

            <a href="/admin/projects"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

@endsection
