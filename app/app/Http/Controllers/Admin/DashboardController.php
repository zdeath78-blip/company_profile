<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Booking;
use App\Models\Review;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUser = User::where('role', 'user')->count();
        $totalMenu = Menu::count();
        $totalOrder = Order::count();
        $totalBooking = Booking::count();
        $totalReview = Review::count();

        $pendapatan = Order::where('status', 'selesai')->sum('total_harga');

        return view('admin.dashboard', compact(
            'totalUser',
            'totalMenu',
            'totalOrder',
            'totalBooking',
            'totalReview',
            'pendapatan'
        ));
    }
}