@extends('user.layout')

@section('content')

<div class="container mt-4">

    <h3>Keranjang Pesanan</h3>

    @if(!$order || $order->items->count() == 0)

        <div class="alert alert-info mt-3">
            Cart masih kosong
        </div>

    @else

        <table class="table table-bordered mt-3">

            <tr>
                <th>Menu</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>

            @php
                $total = 0;
            @endphp

            @foreach($order->items as $item)

                <tr>
                    <td>{{ $item->menu->nama_menu }}</td>

                    <td>Rp {{ number_format($item->menu->harga) }}</td>

                    <td>{{ $item->quantity }}</td>

                    <td>
                        Rp {{ number_format($item->subtotal) }}
                    </td>

                    <td>
                        <form action="{{ route('cart.item.remove', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

                @php
                    $total += $item->subtotal;
                @endphp

            @endforeach

            <tr>
                <td colspan="3" class="text-end"><b>Total</b></td>
                <td><b>Rp {{ number_format($total) }}</b></td>
            </tr>

        </table>

        <!-- CHECKOUT -->
        <a href="{{ route('checkout.page') }}" class="btn btn-primary mt-3">
            Lihat Checkout
        </a>

    @endif

</div>

@endsection