@extends('admin.layout')

@section('content')

<h3>Tambah Kategori</h3>

<form action="{{ route('category.store') }}" method="POST">

    @csrf

    <div class="mb-3">
        <label>Nama Kategori</label>

        <input type="text"
               name="nama_kategori"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

@endsection