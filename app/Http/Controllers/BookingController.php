<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $rooms = Room::with('roomType')->where('status', 'Tersedia')->get();
        $selectedRoomId = $request->query('room_id');
        $selectedRoom = $selectedRoomId ? Room::with(['roomType', 'images'])->find($selectedRoomId) : null;

        $initialCheckIn = $request->query('check_in', now()->format('Y-m-d'));
        $initialCheckOut = $request->query('check_out', now()->addDay()->format('Y-m-d'));
        $initialGuestCount = $request->query('guest_count', 2);

        $currentUser = Auth::user();

        return view('frontend.booking-form', compact(
            'rooms',
            'selectedRoom',
            'initialCheckIn',
            'initialCheckOut',
            'initialGuestCount',
            'currentUser'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_phone' => ['required', 'string', 'max:20'],
            'guest_count' => ['required', 'integer', 'min:1'],
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'guest_name.required' => 'Nama tamu wajib diisi.',
            'guest_phone.required' => 'Nomor HP tamu wajib diisi.',
            'guest_count.required' => 'Jumlah tamu wajib dipilih.',
            'room_id.required' => 'Silakan pilih kamar yang ingin dipesan.',
            'room_id.exists' => 'Kamar yang dipilih tidak valid.',
            'check_in.required' => 'Tanggal check-in wajib diisi.',
            'check_in.after_or_equal' => 'Tanggal check-in minimal hari ini.',
            'check_out.required' => 'Tanggal check-out wajib diisi.',
            'check_out.after' => 'Tanggal check-out harus setelah tanggal check-in.',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $nights = $checkIn->diffInDays($checkOut);
        if ($nights < 1) {
            $nights = 1;
        }

        $subtotal = $room->price_per_night * $nights;
        $taxService = $subtotal * 0.10;
        $totalPayment = $subtotal + $taxService;

        // Generate booking code: WH-YYYY-NNNN
        $year = date('Y');
        $randomNum = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $bookingCode = "WH-{$year}-{$randomNum}";

        // Ensure uniqueness
        while (Booking::where('booking_code', $bookingCode)->exists()) {
            $randomNum = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            $bookingCode = "WH-{$year}-{$randomNum}";
        }

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => Auth::id(),
            'room_id' => $room->id,
            'guest_name' => $validated['guest_name'],
            'guest_phone' => $validated['guest_phone'],
            'guest_count' => $validated['guest_count'],
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'nights' => $nights,
            'subtotal' => $subtotal,
            'tax_service' => $taxService,
            'total_payment' => $totalPayment,
            'notes' => $validated['notes'] ?? null,
            'status' => 'Pending',
        ]);

        return redirect()->route('booking.success', $booking->booking_code)
            ->with('success', 'Pemesanan kamar berhasil dibuat!');
    }

    public function success($bookingCode)
    {
        $booking = Booking::with(['room.roomType', 'user'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return view('frontend.booking-success', compact('booking'));
    }
}
