<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class AdminRoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->orderBy('id', 'asc')->get();
        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('admin.room-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:room_types,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Nama kategori kamar wajib diisi.',
            'name.unique' => 'Nama kategori kamar ini sudah ada.',
            'price_per_night.required' => 'Harga dasar per malam wajib diisi.',
            'price_per_night.numeric' => 'Harga harus berupa angka.',
            'capacity.required' => 'Kapasitas tamu wajib diisi.',
        ]);

        RoomType::create($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Kategori kamar "' . $validated['name'] . '" berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $roomType = RoomType::findOrFail($id);
        return view('admin.room-types.edit', compact('roomType'));
    }

    public function update(Request $request, $id)
    {
        $roomType = RoomType::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:room_types,name,' . $roomType->id],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Nama kategori kamar wajib diisi.',
            'name.unique' => 'Nama kategori kamar ini sudah digunakan.',
            'price_per_night.required' => 'Harga dasar per malam wajib diisi.',
            'price_per_night.numeric' => 'Harga harus berupa angka.',
            'capacity.required' => 'Kapasitas tamu wajib diisi.',
        ]);

        $roomType->update($validated);

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Kategori kamar "' . $roomType->name . '" berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $roomType = RoomType::withCount('rooms')->findOrFail($id);

        if ($roomType->rooms_count > 0) {
            return redirect()->route('admin.room-types.index')
                ->with('error', 'Kategori "' . $roomType->name . '" tidak dapat dihapus karena masih memiliki ' . $roomType->rooms_count . ' kamar terdaftar.');
        }

        $typeName = $roomType->name;
        $roomType->delete();

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Kategori kamar "' . $typeName . '" berhasil dihapus!');
    }
}
