@extends('admin.layout')

@section('content')

<h3>Data Review</h3>

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>User</th>
        <th>Menu</th>
        <th>Rating</th>
        <th>Komentar</th>
        <th>Balasan</th>
        <th>Aksi</th>
    </tr>

    @foreach($reviews as $review)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $review->user->name }}</td>

        <td>{{ $review->menu->nama_menu }}</td>

        <td>{{ $review->rating }}/5</td>

        <td>{{ $review->komentar }}</td>

        <td>
            {{ $review->reply ?? '-' }}
        </td>

        <td>

            <form action="{{ route('review.reply', $review->id) }}"
                  method="POST">

                @csrf

                <input type="text"
                       name="reply"
                       class="form-control mb-2"
                       placeholder="Balas review">

                <button class="btn btn-primary btn-sm">
                    Kirim
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection