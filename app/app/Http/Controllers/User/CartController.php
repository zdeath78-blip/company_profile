<?php

namespace App\Http\Controllers\User;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add($menu_id)
{
    $menu = Menu::findOrFail($menu_id);

    $order = Order::firstOrCreate(
        [
            'user_id' => Auth::id(),
            'status' => 'pending'
        ],
        [
            'total_harga' => 0,
            'tipe_order' => 'dine_in'
        ]
    );

    $item = OrderItem::where('order_id', $order->id)
        ->where('menu_id', $menu_id)
        ->first();

    if ($item) {
        $item->quantity += 1;
        $item->subtotal = $item->quantity * $menu->harga;
        $item->save();
    } else {
        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu_id,
            'quantity' => 1,
            'subtotal' => $menu->harga
        ]);
    }

    $order->update([
        'total_harga' => $order->items()->sum('subtotal')
    ]);

    return back()->with('success', 'Menu ditambahkan ke cart');
}

public function cart()
{
   $order = Order::with('items.menu')
    ->where('user_id', Auth::id())
    ->where('status', 'pending')
    ->first();

if (!$order) {
    return view('user.cart', ['order' => null]);
}
    return view('user.cart', compact('order'));
}


public function checkout(Request $request)
{
    $order = Order::with('items')
        ->where('user_id', Auth::id())
        ->where('status', 'pending')
        ->first();

    if (!$order || $order->items->count() == 0) {
        return back()->with('error', 'Cart kosong');
    }

    $total = 0;

    foreach ($order->items as $item) {
        $total += $item->subtotal;
    }

    $order->update([
        'total_harga' => $total,
        'tipe_order' => $request->input('tipe_order', $order->tipe_order),
        'status' => 'diproses'
    ]);

    return redirect()->route('user.dashboard')
        ->with('success', 'Order berhasil dibuat');
}

public function checkoutPage()
{
    $order = Order::with('items.menu')
        ->where('user_id', Auth::id())
        ->where('status', 'pending')
        ->first();

    if (!$order || $order->items->count() == 0) {
        return redirect()->route('user.dashboard')
            ->with('error', 'Cart kosong');
    }

    $total = 0;

    foreach ($order->items as $item) {
        $total += $item->subtotal;
    }

    return view('user.checkout.checkout', compact('order', 'total'));
}


}
