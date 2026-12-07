<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Room;
use App\Models\RoomImage;
use App\Models\RoomType;
use Illuminate\Http\Request;

class AdminRoomController extends Controller
{
    public function index(Request $request)
    {
        $typeId = $request->query('type_id');
        $status = $request->query('status');
        $search = $request->query('search');

        $query = Room::with(['roomType', 'images', 'facilities']);

        if ($typeId) {
            $query->where('room_type_id', $typeId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('room_number', 'like', "%{$search}%");
            });
        }

        $rooms = $query->orderBy('room_number')->get();
        $roomTypes = RoomType::all();

        return view('admin.rooms.index', compact('rooms', 'roomTypes', 'typeId', 'status', 'search'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        $facilities = Facility::where('is_active', true)->get();
        return view('admin.rooms.create', compact('roomTypes', 'facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_number' => ['required', 'string', 'max:20', 'unique:rooms,room_number'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'floor' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'integer', 'min:1'],
            'size_m2' => ['required', 'numeric', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Tersedia,Terisi'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
            'image_url' => ['nullable', 'url'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ], [
            'room_number.required' => 'Nomor kamar wajib diisi.',
            'room_number.unique' => 'Nomor kamar ini sudah terdaftar.',
            'name.required' => 'Nama kamar wajib diisi.',
            'room_type_id.required' => 'Silakan pilih kategori kamar.',
            'price_per_night.required' => 'Harga per malam wajib diisi.',
        ]);

        $room = Room::create([
            'room_type_id' => $validated['room_type_id'],
            'room_number' => $validated['room_number'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'floor' => $validated['floor'],
            'capacity' => $validated['capacity'],
            'size_m2' => $validated['size_m2'],
            'price_per_night' => $validated['price_per_night'],
            'status' => $validated['status'],
        ]);

        if (!empty($validated['facilities'])) {
            $room->facilities()->sync($validated['facilities']);
        }

        // Handle Image
        $imagePath = null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('rooms', 'public');
        } elseif (!empty($validated['image_url'])) {
            $imagePath = $validated['image_url'];
        } else {
            $imagePath = 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80';
        }

        RoomImage::create([
            'room_id' => $room->id,
            'image_path' => $imagePath,
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar ' . $room->room_number . ' (' . $room->name . ') berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $room = Room::with(['images', 'facilities'])->findOrFail($id);
        $roomTypes = RoomType::all();
        $facilities = Facility::where('is_active', true)->get();

        return view('admin.rooms.edit', compact('room', 'roomTypes', 'facilities'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $validated = $request->validate([
            'room_type_id' => ['required', 'exists:room_types,id'],
            'room_number' => ['required', 'string', 'max:20', 'unique:rooms,room_number,' . $room->id],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'floor' => ['required', 'integer', 'min:1'],
            'capacity' => ['required', 'integer', 'min:1'],
            'size_m2' => ['required', 'numeric', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:Tersedia,Terisi'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
            'image_url' => ['nullable', 'url'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $room->update([
            'room_type_id' => $validated['room_type_id'],
            'room_number' => $validated['room_number'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'floor' => $validated['floor'],
            'capacity' => $validated['capacity'],
            'size_m2' => $validated['size_m2'],
            'price_per_night' => $validated['price_per_night'],
            'status' => $validated['status'],
        ]);

        if (isset($validated['facilities'])) {
            $room->facilities()->sync($validated['facilities']);
        } else {
            $room->facilities()->detach();
        }

        // If new image supplied
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('rooms', 'public');
            $primaryImage = $room->primaryImage;
            if ($primaryImage) {
                $primaryImage->update(['image_path' => $path]);
            } else {
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $path,
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        } elseif (!empty($validated['image_url'])) {
            $primaryImage = $room->primaryImage;
            if ($primaryImage) {
                $primaryImage->update(['image_path' => $validated['image_url']]);
            } else {
                RoomImage::create([
                    'room_id' => $room->id,
                    'image_path' => $validated['image_url'],
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data kamar ' . $room->room_number . ' berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $num = $room->room_number;
        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Kamar ' . $num . ' berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $room = Room::findOrFail($id);
        $newStatus = ($room->status === 'Tersedia') ? 'Terisi' : 'Tersedia';
        $room->update(['status' => $newStatus]);

        return back()->with('success', 'Status kamar ' . $room->room_number . ' diubah menjadi ' . $newStatus . '.');
    }
}
