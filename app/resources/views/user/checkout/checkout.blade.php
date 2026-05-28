@extends('user.layout')

@section('content')

<div class="container fade-in">

    <h2 class="page-title">🧾 Checkout</h2>
    <p class="page-sub">Periksa pesanan kamu sebelum diproses</p>

    @if(!$order || $order->items->count() == 0)
        <div class="card">
            <p>Cart kamu kosong</p>
        </div>
    @else

    <!-- ORDER LIST -->
    <div class="table-card">

        <table>

            <tr>
                <th>Menu</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>

            @foreach($order->items as $item)

            <tr>
                <td>{{ $item->menu->nama_menu }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->menu->harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                <td>
                    <form action="{{ route('cart.item.remove', $item->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>

            @endforeach

        </table>

    </div>

    <!-- TOTAL -->
    <div class="card" style="margin-top:15px;">

        <h3>Total Bayar</h3>

        <h2 style="color:#10b981;">
            Rp {{ number_format($total, 0, ',', '.') }}
        </h2>

    </div>

    <!-- FORM CHECKOUT -->
    <div class="form-card" style="margin-top:15px;">

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf

            <label>Tipe Order</label>
            <select name="tipe_order" class="input">
                <option value="dine_in">Dine In</option>
                <option value="take_away">Take Away</option>
            </select>

            <button class="btn btn-success" style="width:100%;">
                ✔ Confirm Checkout
            </button>

        </form>

    </div>

    @endif

</div>

@endsection