<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\Facility;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->get();
        $featuredRooms = Room::with(['roomType', 'images', 'facilities'])
            ->where('status', 'Tersedia')
            ->take(4)
            ->get();
        $facilities = Facility::where('is_active', true)->take(6)->get();

        return view('frontend.home', compact('roomTypes', 'featuredRooms', 'facilities'));
    }

    public function rooms(Request $request)
    {
        $search = $request->query('search');
        $type = $request->query('type');
        $status = $request->query('status');

        $query = Room::with(['roomType', 'images', 'facilities']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('room_number', 'like', "%{$search}%");
            });
        }

        if (!empty($type) && $type !== 'Semua') {
            $query->whereHas('roomType', function ($q) use ($type) {
                $q->where('name', $type);
            });
        }

        if (!empty($status) && $status !== 'Semua') {
            $query->where('status', $status);
        }

        $rooms = $query->orderBy('room_number')->get();
        $roomTypes = RoomType::all();

        return view('frontend.rooms', compact('rooms', 'roomTypes', 'search', 'type', 'status'));
    }

    public function roomDetail($id)
    {
        $room = Room::with(['roomType', 'images', 'facilities'])->findOrFail($id);
        $relatedRooms = Room::with(['roomType', 'images'])
            ->where('room_type_id', $room->room_type_id)
            ->where('id', '!=', $room->id)
            ->take(3)
            ->get();

        return view('frontend.room-detail', compact('room', 'relatedRooms'));
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function contact()
    {
        return view('frontend.contact');
    }
}
