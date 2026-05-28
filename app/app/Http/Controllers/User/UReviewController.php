<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Review;
use App\Models\Order;

class UReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::where('user_id', Auth::id())
            ->with('menu')
            ->latest()
            ->get();

        return view('user.review.index', compact('reviews'));
    }

    public function create()
    {
        // hanya order yang sudah selesai bisa direview
        $orders = Order::where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->with('items.menu')
            ->get();

        return view('user.review.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required'
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'menu_id' => $request->menu_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);

        return redirect()->route('user.review.index')
            ->with('success', 'Review berhasil dikirim');
    }
}