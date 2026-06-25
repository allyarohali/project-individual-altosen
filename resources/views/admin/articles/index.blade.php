@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Manajemen Artikel
        </h2>

        <p class="text-muted mb-0">
            Kelola seluruh artikel website PT Alto Sentosa
        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('articles.pdf') }}"
           class="btn btn-outline-dark">

            Export PDF

        </a>

        <a href="{{ route('articles.create') }}"
           class="btn btn-primary">

            + Tambah Artikel

        </a>

    </div>

</div>

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    {{ session('success') }}

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"></button>

</div>

@endif

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <div class="row mb-4">

            <div class="col-md-8">

                <form method="GET"
                      action="{{ route('articles.index') }}">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Cari judul artikel...">

                        <button
                            type="submit"
                            class="btn btn-dark">

                            Cari

                        </button>

                    </div>

                </form>

            </div>

            <div class="col-md-4 text-end">

                <span class="badge bg-primary fs-6">

                    Total Artikel :
                    {{ $articles->total() }}

                </span>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="100">
                            Thumbnail
                        </th>

                        <th>
                            Judul Artikel
                        </th>

                        <th width="180">
                            Tanggal
                        </th>

                        <th width="220"
                            class="text-center">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($articles as $article)

                    <tr>

                        <td>

                            @if($article->thumbnail)

                            <img
                                src="{{ asset('storage/' . $article->thumbnail) }}"
                                width="80"
                                height="60"
                                style="
                                    object-fit:cover;
                                    border-radius:8px;
                                ">

                            @else

                            <div
                                class="bg-light d-flex align-items-center justify-content-center"
                                style="
                                    width:80px;
                                    height:60px;
                                    border-radius:8px;
                                ">

                                -

                            </div>

                            @endif

                        </td>

                        <td>

                            <div class="fw-semibold">

                                {{ $article->title }}

                            </div>

                            <small class="text-muted">

                                {{ $article->slug }}

                            </small>

                        </td>

                        <td>

                            {{ $article->created_at->format('d M Y') }}

                        </td>

                        <td class="text-center">

                            <a href="{{ route('articles.edit', $article->id) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form
                                action="{{ route('articles.destroy', $article->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus artikel ini?')">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-5 text-muted">

                            Belum ada artikel yang tersedia

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-4 d-flex justify-content-center">

            {{ $articles->links() }}

        </div>

    </div>

</div>

@endsection
