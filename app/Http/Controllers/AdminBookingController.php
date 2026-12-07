<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Booking::with(['room.roomType', 'user']);

        if ($status && $status !== 'Semua') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                  ->orWhere('guest_name', 'like', "%{$search}%")
                  ->orWhere('guest_phone', 'like', "%{$search}%");
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.bookings.index', compact('bookings', 'status', 'search'));
    }

    public function show($id)
    {
        $booking = Booking::with(['room.roomType', 'user'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:Pending,Confirmed,Cancelled,Completed'],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', 'Status booking ' . $booking->booking_code . ' berhasil diubah menjadi ' . $validated['status'] . '.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $code = $booking->booking_code;
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Data booking ' . $code . ' berhasil dihapus.');
    }
}
