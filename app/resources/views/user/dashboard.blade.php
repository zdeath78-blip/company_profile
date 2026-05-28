@extends('user.layout')

@section('content')

<h2>👋 Halo, {{ auth()->user()->name }}</h2>
<p>Pesan makanan favorit kamu dengan cepat & mudah</p>

<div class="grid">

    <div class="card">
        <small>Total Order</small>
        <h2>{{ $totalOrder }}</h2>
    </div>

    <div class="card">
        <small>Total Booking</small>
        <h2>{{ $totalBooking }}</h2>
    </div>

    <div class="card">
        <small>Total Review</small>
        <h2>{{ $totalReview }}</h2>
    </div>

</div>

<!-- ORDER TERBARU -->
<div style="margin-top:25px;" class="card">

    <h3 style="margin-bottom:15px;">🧾 Order Terbaru</h3>

    <table width="100%">
        <tr>
            <th>ID</th>
            <th>Total</th>
            <th>Status</th>
        </tr>

        @foreach($latestOrders as $order)
        <tr>
            <td>#{{ $order->id }}</td>
            <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
            <td>
                <span class="badge {{ $order->status }}">
                    {{ $order->status }}
                </span>
            </td>
        </tr>
        @endforeach

    </table>

</div>

@endsection