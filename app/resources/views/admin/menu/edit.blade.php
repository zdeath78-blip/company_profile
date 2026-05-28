@extends('admin.layout')

@section('content')

<div class="card p-4">

    <h3 class="mb-4">✏️ Edit Menu</h3>

    <form action="{{ route('menu.update', $menu->id) }}" method="POST">

        @csrf
        @method('PUT')

        <!-- Nama -->
        <div class="mb-3">
            <label class="form-label">Nama Menu</label>
            <input type="text"
                   name="nama_menu"
                   value="{{ $menu->nama_menu }}"
                   class="form-control">
        </div>

        <!-- Kategori -->
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-control">

                @foreach($categories as $cat)

                    <option value="{{ $cat->id }}"
                        {{ $menu->category_id == $cat->id ? 'selected' : '' }}>

                        {{ $cat->nama_kategori }}

                    </option>

                @endforeach

            </select>
        </div>

        <!-- Harga -->
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number"
                   name="harga"
                   value="{{ $menu->harga }}"
                   class="form-control">
        </div>

        <!-- Deskripsi -->
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ $menu->deskripsi }}</textarea>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">

                <option value="tersedia" {{ $menu->status == 'tersedia' ? 'selected' : '' }}>
                    Tersedia
                </option>

                <option value="habis" {{ $menu->status == 'habis' ? 'selected' : '' }}>
                    Habis
                </option>

            </select>
        </div>

        <!-- BUTTON -->
        <button class="btn btn-primary">
            Update Menu
        </button>

        <a href="{{ route('menu.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection