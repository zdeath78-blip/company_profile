@extends('user.layout')

@section('content')

<div class="container mt-4">

    <h3>Beri Review</h3>

    <form action="{{ route('user.review.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Menu</label>

            <select name="menu_id" class="form-control" required>

                <option value="">Pilih Menu</option>

                @foreach($orders as $order)

                    @foreach($order->items as $item)

                        <option value="{{ $item->menu->id }}">
                            {{ $item->menu->nama_menu }}
                        </option>

                    @endforeach

                @endforeach

            </select>

        </div>

        <div class="mb-3">
            <label>Rating (1-5)</label>
            <input type="number" name="rating" class="form-control" min="1" max="5" required>
        </div>

        <div class="mb-3">
            <label>Komentar</label>
            <textarea name="komentar" class="form-control" required></textarea>
        </div>

        <button class="btn btn-success btn-review">
            Kirim Review
        </button>

    </form>

</div>

@endsection