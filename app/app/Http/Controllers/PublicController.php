<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function index()
    {
        // Get best seller menus (top 6)
        $bestSellers = Menu::select('menus.*', DB::raw('COUNT(order_items.id) as order_count'))
            ->leftJoin('order_items', 'menus.id', '=', 'order_items.menu_id')
            ->where('menus.status', 'tersedia')
            ->groupBy('menus.id')
            ->orderByDesc('order_count')
            ->take(6)
            ->get();

        return view('public.index', compact('bestSellers'));
    }
}
