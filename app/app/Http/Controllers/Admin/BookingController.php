<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('user')
            ->latest()
            ->get();

        return view('admin.booking.index', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status booking berhasil diupdate');
    }

    public function accept($id)
{
    $booking = Booking::findOrFail($id);

    $booking->update([
        'status' => 'diterima'
    ]);

    return back()->with('success', 'Booking diterima');
}

public function reject($id)
{
    $booking = Booking::findOrFail($id);

    $booking->update([
        'status' => 'ditolak'
    ]);

    return back()->with('success', 'Booking ditolak');
}

public function destroy($id)
{
    $booking = Booking::findOrFail($id);

    $booking->delete();

    return back()->with('success', 'Booking berhasil dihapus');
}
}