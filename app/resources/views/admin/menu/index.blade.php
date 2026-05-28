@extends('admin.layout')

@section('content')

<h3>Data Menu</h3>

<a href="/admin/menu/create" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    @foreach($menus as $menu)
    <tr>
        <td>{{ $menu->nama_menu }}</td>
        <td>{{ $menu->harga }}</td>
        <td>
            <a href="/admin/menu/{{ $menu->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

            <form action="/admin/menu/{{ $menu->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus menu ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection