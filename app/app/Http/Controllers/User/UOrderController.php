<?php

namespace App\Http\Controllers\User;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UOrderController extends Controller
{

    public function addToCart($id)
    {
        $menu = Menu::findOrFail($id);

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
            ->where('menu_id', $id)
            ->first();

        if ($item) {
            $item->quantity += 1;
            $item->subtotal = $item->quantity * $menu->harga;
            $item->save();
        } else {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $id,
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
    
        return view('user.cart', compact('order'));
    }

    public function removeItem($id)
    {
        $item = OrderItem::with('order')->findOrFail($id);
        $order = $item->order;

        if (!$order || $order->user_id !== Auth::id() || $order->status !== 'pending') {
            abort(404);
        }

        $item->delete();

        if ($order->items()->count() === 0) {
            $order->delete();
        } else {
            $order->update([
                'total_harga' => $order->items()->sum('subtotal')
            ]);
        }

        return back()->with('success', 'Item berhasil dihapus dari cart');
    }

    public function checkout()
    {
        $order = Order::with('items')
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->first();
    
        if (!$order) {
            return back();
        }
    
        $total = 0;
    
        foreach ($order->items as $item) {
            $total += $item->subtotal;
        }
    
        $order->update([
            'total_harga' => $total,
            'status' => 'diproses'
        ]);
    
        return redirect()->route('user.dashboard')
            ->with('success', 'Order berhasil checkout');
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.menu')
            ->latest()
            ->get();

        return view('user.order.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('items.menu')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.order.show', compact('order'));
    }

    public function cancel($id)
{
    $order = Order::where('user_id', Auth::id())
        ->findOrFail($id);

    if ($order->status !== 'pending') {
        return back()->with('error', 'Order tidak bisa dibatalkan');
    }

    $order->update([
        'status' => 'cancelled'
    ]);

    return back()->with('success', 'Order berhasil dibatalkan');
}

}
