@extends('user.layout')

@section('content')

<div class="page-title">🧾 Riwayat Pesanan</div>
<div class="page-sub">Semua pesanan kamu tercatat di sini</div>

<div class="card-box">

<table class="table-modern">

    <thead>
        <tr>
            <th>No</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    @foreach($orders as $order)
    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>

        <td>
            <span class="badge {{ $order->status }}">
                {{ $order->status }}
            </span>
        </td>

        <td style="display:flex; gap:8px;">

            <a href="{{ route('user.order.show', $order->id) }}" class="btn btn-info">
                Detail
            </a>

            @if($order->status == 'pending')

                <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-danger"
                            onclick="return confirm('Yakin ingin cancel order?')">
                        Cancel
                    </button>
                </form>

            @endif

        </td>

    </tr>
    @endforeach

    </tbody>

</table>

</div>

@endsection