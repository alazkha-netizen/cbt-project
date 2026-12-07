@extends('layouts.admin')

@section('title', 'Ubah Data Kamar - Admin Wikrama Hotel')
@section('page-title', 'Ubah Data Kamar')
@section('page-subtitle', 'Perbarui detail kamar: ' . $room->name . ' (' . $room->room_number . ')')

@section('content')
<div class="max-w-4xl">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-8">
        <form method="POST" action="{{ route('admin.rooms.update', $room->id) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Kategori & No Kamar -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="room_type_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kategori Kamar <span class="text-rose-500">*</span>
                    </label>
                    <select name="room_type_id" id="room_type_id" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm font-semibold">
                        @foreach($roomTypes as $tp)
                            <option value="{{ $tp->id }}" {{ old('room_type_id', $room->room_type_id) == $tp->id ? 'selected' : '' }}>
                                {{ $tp->name }} (Rp {{ number_format($tp->price_per_night, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="room_number" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Nomor Kamar <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="room_number" id="room_number" value="{{ old('room_number', $room->room_number) }}" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm font-semibold">
                </div>
            </div>

            <!-- Nama Kamar -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Nama Kamar <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $room->name) }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm font-semibold">
            </div>

            <!-- Specs Grid (Lantai, Kapasitas, Luas, Harga, Status) -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                <div>
                    <label for="floor" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Lantai <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="floor" id="floor" min="1" max="50" value="{{ old('floor', $room->floor) }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                </div>

                <div>
                    <label for="capacity" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kapasitas <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="capacity" id="capacity" min="1" max="10" value="{{ old('capacity', $room->capacity) }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                </div>

                <div>
                    <label for="size_m2" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Luas (m²) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="size_m2" id="size_m2" min="1" step="0.5" value="{{ old('size_m2', $room->size_m2) }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                </div>

                <div>
                    <label for="price_per_night" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Harga / Mlm <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="price_per_night" id="price_per_night" min="0" step="50000" value="{{ old('price_per_night', $room->price_per_night) }}" required
                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Status <span class="text-rose-500">*</span>
                    </label>
                    <select name="status" id="status" required
                            class="w-full px-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm font-semibold">
                        <option value="Tersedia" {{ old('status', $room->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Terisi" {{ old('status', $room->status) == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                    </select>
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Deskripsi Kamar
                </label>
                <textarea name="description" id="description" rows="3"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">{{ old('description', $room->description) }}</textarea>
            </div>

            <!-- Fasilitas Kamar Checkboxes -->
            @php $currentFacilityIds = $room->facilities->pluck('id')->toArray(); @endphp
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Fasilitas Kamar
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    @foreach($facilities as $fac)
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                            <input type="checkbox" name="facilities[]" value="{{ $fac->id }}"
                                   {{ (is_array(old('facilities')) ? in_array($fac->id, old('facilities')) : in_array($fac->id, $currentFacilityIds)) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-brand-700 focus:ring-brand-600 border-gray-300">
                            <span><i class="fa-solid {{ $fac->icon ?? 'fa-check' }} text-slate-400 mr-1"></i> {{ $fac->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Foto Kamar -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div>
                    <label for="image_url" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        URL Foto Baru
                    </label>
                    <input type="url" name="image_url" id="image_url" value="{{ old('image_url') }}"
                           placeholder="Biarkan kosong jika tidak ingin mengubah foto"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-xs">
                </div>

                <div>
                    <label for="image_file" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Atau Upload Foto Baru
                    </label>
                    <input type="file" name="image_file" id="image_file" accept="image/*"
                           class="w-full px-4 py-2 rounded-xl border border-gray-200 text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>
            </div>

            <!-- Current Image Preview -->
            <div>
                <span class="block text-xs font-bold text-slate-500 mb-2">Foto Saat Ini:</span>
                <img src="{{ $room->primary_image_url }}" alt="{{ $room->name }}" class="w-36 h-24 rounded-xl object-cover shadow-xs border border-gray-200">
            </div>

            <!-- Submit -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.rooms.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-slate-600 font-bold text-xs hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs transition shadow-sm hover:shadow flex items-center gap-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Perbarui Kamar</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
