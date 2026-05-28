<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class UBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.booking.index', compact('bookings'));
    }

    public function create()
    {
        return view('user.booking.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'jumlah_orang' => 'required|integer|min:1',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'jumlah_orang' => $request->jumlah_orang,
            'status' => 'pending'
        ]);

        return redirect()->route('user.booking.index')
            ->with('success', 'Booking berhasil dibuat');
    }


    public function cancel($id)
{
    $booking = Booking::where('user_id', Auth::id())
        ->findOrFail($id);

    if ($booking->status !== 'pending') {
        return back()->with('error', 'Booking tidak bisa dibatalkan');
    }

    $booking->update([
        'status' => 'cancelled'
    ]);

    return back()->with('success', 'Booking berhasil dibatalkan');
}
}