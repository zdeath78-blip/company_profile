@extends('admin.layout')

@section('content')

<h3>Data Order</h3>

<table class="table table-bordered">

    <tr>
        <th>No</th>
        <th>User</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($orders as $order)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $order->user->name }}</td>

        <td>Rp {{ number_format($order->total_harga) }}</td>

        <td>

            <span class="badge bg-
                @if($order->status == 'pending') warning
                @elseif($order->status == 'diproses') primary
                @else success
                @endif
            ">
                {{ $order->status }}
            </span>

        </td>

        <td>

            <a href="{{ route('order.show', $order->id) }}"
               class="btn btn-info btn-sm">

               Detail

            </a>

        </td>

    </tr>

    @endforeach

</table>

@endsection