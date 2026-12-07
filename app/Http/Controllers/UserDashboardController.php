<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bookings = Booking::with(['room.roomType'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total' => $bookings->count(),
            'pending' => $bookings->where('status', 'Pending')->count(),
            'confirmed' => $bookings->where('status', 'Confirmed')->count(),
            'completed' => $bookings->where('status', 'Completed')->count(),
        ];

        return view('user.dashboard', compact('user', 'bookings', 'stats'));
    }

    public function cancelBooking($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($booking->status === 'Pending') {
            $booking->update(['status' => 'Cancelled']);
            return back()->with('success', 'Booking ' . $booking->booking_code . ' berhasil dibatalkan.');
        }

        return back()->with('error', 'Hanya booking berstatus Pending yang dapat dibatalkan secara mandiri.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
