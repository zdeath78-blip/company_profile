@extends('user.layout')

@section('content')

<div class="page-title">📦 Detail Order</div>
<div class="page-sub">Informasi lengkap pesanan kamu</div>

<!-- SUMMARY -->
<div class="order-summary">

    <div class="summary-card">
        <div class="summary-title">Status Order</div>
        <div class="summary-value">{{ $order->status }}</div>
    </div>

    <div class="summary-card">
        <div class="summary-title">Total Pembayaran</div>
        <div class="summary-value">
            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
        </div>
    </div>

</div>

<!-- DETAIL TABLE -->
<div class="card-box">

<table class="table-modern">

    <thead>
        <tr>
            <th>Menu</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>

    @foreach($order->items as $item)
    <tr>
        <td>{{ $item->menu->nama_menu }}</td>
        <td>{{ $item->quantity }}</td>
        <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
    </tr>
    @endforeach

    </tbody>

</table>

</div>

@endsection