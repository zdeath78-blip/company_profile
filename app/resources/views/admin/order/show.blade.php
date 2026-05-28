@extends('admin.layout')

@section('content')

<h3>Detail Order</h3>

<div class="card mb-3">
    <div class="card-body">

        <h5>User: {{ $order->user->name }}</h5>

        <h5>Status:
            <span class="badge bg-primary">
                {{ $order->status }}
            </span>
        </h5>

        <h5>Total:
            Rp {{ number_format($order->total_harga) }}
        </h5>

    </div>
</div>

<table class="table table-bordered">

    <tr>
        <th>Menu</th>
        <th>Qty</th>
        <th>Subtotal</th>
    </tr>

    @foreach($order->items as $item)

    <tr>

        <td>{{ $item->menu->nama_menu }}</td>

        <td>{{ $item->quantity }}</td>

        <td>Rp {{ number_format($item->subtotal) }}</td>

    </tr>

    @endforeach

</table>

<hr>

<h5>Update Status</h5>

<form action="{{ route('order.status', $order->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <select name="status" class="form-control mb-3">

        <option value="pending">Pending</option>

        <option value="diproses">Diproses</option>

        <option value="selesai">Selesai</option>

    </select>

    <button class="btn btn-success">
        Update Status
    </button>

</form>

@endsection