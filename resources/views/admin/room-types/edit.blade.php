@extends('layouts.admin')

@section('title', 'Ubah Kategori Kamar - Admin Wikrama Hotel')
@section('page-title', 'Ubah Kategori Kamar')
@section('page-subtitle', 'Perbarui informasi kategori: ' . $roomType->name)

@section('content')
<div class="max-w-3xl">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-8">
        <form method="POST" action="{{ route('admin.room-types.update', $roomType->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Nama Kategori Kamar <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $roomType->name) }}" required
                       placeholder="Contoh: Deluxe, Suite, Family"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm @error('name') border-rose-400 bg-rose-50/20 @enderror">
                @error('name')
                    <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                    Deskripsi Kategori
                </label>
                <textarea name="description" id="description" rows="4"
                          placeholder="Jelaskan spesifikasi umum, kenyamanan, atau keunggulan dari tipe kamar ini..."
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm @error('description') border-rose-400 bg-rose-50/20 @enderror">{{ old('description', $roomType->description) }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga Dasar & Kapasitas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="price_per_night" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Harga Dasar / Malam (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                        <input type="number" name="price_per_night" id="price_per_night" min="0" step="50000"
                               value="{{ old('price_per_night', $roomType->price_per_night) }}" required
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm font-semibold @error('price_per_night') border-rose-400 bg-rose-50/20 @enderror">
                    </div>
                    @error('price_per_night')
                        <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="capacity" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Kapasitas Tamu Maksimal <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="capacity" id="capacity" min="1" max="10"
                               value="{{ old('capacity', $roomType->capacity) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm font-semibold @error('capacity') border-rose-400 bg-rose-50/20 @enderror">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400 font-semibold">Orang</span>
                    </div>
                    @error('capacity')
                        <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-400">
                    Memiliki {{ $roomType->rooms->count() }} kamar terkait dengan kategori ini.
                </span>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.room-types.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-slate-600 font-bold text-xs hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs transition shadow-sm hover:shadow flex items-center gap-2">
                        <i class="fa-solid fa-check"></i>
                        <span>Perbarui Kategori</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

</div>
@endsection
