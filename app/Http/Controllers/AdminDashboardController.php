<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $availableRooms = Room::where('status', 'Tersedia')->count();
        $occupiedRooms = Room::where('status', 'Terisi')->count();
        $totalRoomTypes = RoomType::count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'Pending')->count();
        $confirmedBookings = Booking::where('status', 'Confirmed')->count();
        $totalRevenue = Booking::whereIn('status', ['Confirmed', 'Completed'])->sum('total_payment');
        $totalUsers = User::where('role', 'user')->count();

        $recentBookings = Booking::with(['room.roomType', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $rooms = Room::with('roomType')->orderBy('room_number')->take(8)->get();

        return view('admin.dashboard', compact(
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'totalRoomTypes',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'totalRevenue',
            'totalUsers',
            'recentBookings',
            'rooms'
        ));
    }
}
