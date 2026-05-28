@extends('admin.layout')

@section('content')

<h3>Data Kategori</h3>

<a href="{{ route('category.create') }}" class="btn btn-primary mb-3">
    Tambah Kategori
</a>

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach($categories as $category)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $category->nama_kategori }}</td>
        <td>

            <a href="{{ route('category.edit', $category->id) }}"
                class="btn btn-warning btn-sm">
                Edit
            </a>

            <form action="{{ route('category.destroy', $category->id) }}"
                method="POST"
                class="d-inline">

                @csrf
                @method('DELETE')

                <button class="btn btn-danger btn-sm">
                    Hapus
                </button>

            </form>

        </td>
    </tr>
    @endforeach

</table>

@endsection