<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('user', 'menu')
            ->latest()
            ->get();

        return view('admin.review.index', compact('reviews'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required'
        ]);

        $review = Review::findOrFail($id);

        $review->update([
            'reply' => $request->reply
        ]);

        return back()->with('success', 'Balasan berhasil dikirim');
    }
}