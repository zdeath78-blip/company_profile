<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Booking;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalOrder = Order::where('user_id', $userId)->count();
        $totalBooking = Booking::where('user_id', $userId)->count();
        $totalReview = Review::where('user_id', $userId)->count();

        $latestOrders = Order::where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'totalOrder',
            'totalBooking',
            'totalReview',
            'latestOrders'
        ));
    }
}