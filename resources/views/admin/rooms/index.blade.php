@extends('layouts.admin')

@section('title', 'Data Kamar - Admin Wikrama Hotel')
@section('page-title', 'Data Kamar Hotel')
@section('page-subtitle', 'Kelola seluruh unit kamar hotel, nomor kamar, ketersediaan, dan fasilitas')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('admin.rooms.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-full sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nomor/nama kamar..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-xs">
            </div>

            <select name="type_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand-600">
                <option value="">Semua Kategori</option>
                @foreach($roomTypes as $tp)
                    <option value="{{ $tp->id }}" {{ $typeId == $tp->id ? 'selected' : '' }}>{{ $tp->name }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand-600">
                <option value="">Semua Status</option>
                <option value="Tersedia" {{ $status == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Terisi" {{ $status == 'Terisi' ? 'selected' : '' }}>Terisi</option>
            </select>

            @if($search || $typeId || $status)
                <a href="{{ route('admin.rooms.index') }}" class="text-xs text-rose-600 font-bold hover:underline">
                    Reset
                </a>
            @endif
        </form>

        <!-- Add Button -->
        <a href="{{ route('admin.rooms.create') }}" class="px-4 py-2.5 bg-brand-800 hover:bg-brand-900 text-white rounded-xl text-xs font-bold transition shadow-sm hover:shadow flex items-center justify-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kamar Baru</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4 text-center">Foto</th>
                        <th class="py-3.5 px-4">No. Kamar</th>
                        <th class="py-3.5 px-4">Nama Kamar</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Lantai</th>
                        <th class="py-3.5 px-4">Kapasitas & Luas</th>
                        <th class="py-3.5 px-4">Harga / Malam</th>
                        <th class="py-3.5 px-4 text-center">Status (Klik Toggle)</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rooms as $room)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 text-center">
                                <img src="{{ $room->primary_image_url }}" alt="{{ $room->name }}" class="w-12 h-10 rounded-lg object-cover mx-auto shadow-xs">
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-sm text-slate-900">
                                {{ $room->room_number }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-800">
                                {{ $room->name }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">
                                    {{ $room->roomType->name }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                Lantai {{ $room->floor }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <div>{{ $room->capacity }} Tamu</div>
                                <div class="text-[10px] text-slate-400">{{ $room->size_m2 }} m²</div>
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-brand-800">
                                Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <form method="POST" action="{{ route('admin.rooms.toggle', $room->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3 py-1 rounded-full text-xs font-bold transition {{ $room->status === 'Tersedia' ? 'bg-emerald-100 hover:bg-emerald-200 text-emerald-800' : 'bg-rose-100 hover:bg-rose-200 text-rose-800' }}"
                                            title="Klik untuk mengubah status kamar">
                                        {{ $room->status }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('rooms.detail', $room->id) }}" target="_blank" class="p-1.5 text-slate-400 hover:text-brand-700 rounded transition" title="Lihat di Web">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                    <a href="{{ route('admin.rooms.edit', $room->id) }}" class="p-1.5 text-slate-400 hover:text-amber-600 rounded transition" title="Edit Kamar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.rooms.destroy', $room->id) }}" onsubmit="return confirm('Hapus kamar {{ $room->room_number }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded transition" title="Hapus Kamar">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                Tidak ada kamar ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
