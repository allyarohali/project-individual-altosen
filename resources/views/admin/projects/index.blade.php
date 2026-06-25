@extends('admin.layouts.app')

@section('content')

<br>

<div class="d-flex justify-content-between mb-4">

    <h3>Layanan</h3>

    <a href="{{ route('projects.create') }}"
    class="btn btn-primary">

        Tambah Produk

    </a>

</div>

<table class="table table-bordered bg-white">

    <thead>

        <tr>

            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Aksi</th>

        </tr>

    </thead>

    <tbody>

        @foreach($projects as $project)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td width="150">

                <img
                    src="{{ asset('storage/'.$project->image) }}"
                    width="120">

            </td>

            <td>{{ $project->title }}</td>

            <td>

                <a
                    href="{{ route('projects.edit',$project->id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form
                    action="{{ route('projects.destroy',$project->id) }}"
                    method="POST"
                    style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection
