@extends('layouts.admin')

@section('title', 'Kategori Kamar - Admin Wikrama Hotel')
@section('page-title', 'Kategori Kamar')
@section('page-subtitle', 'Kelola data kategori / tipe kamar hotel (Standard, Deluxe, Family, Suite, dll)')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Kategori Kamar</h2>
            <p class="text-xs text-slate-500 mt-0.5">Total terdapat {{ $roomTypes->count() }} kategori kamar terdaftar dalam sistem</p>
        </div>
        <a href="{{ route('admin.room-types.create') }}" class="px-4 py-2.5 bg-brand-800 hover:bg-brand-900 text-white rounded-xl text-xs font-bold transition shadow-sm hover:shadow flex items-center justify-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kategori Baru</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-6">ID</th>
                        <th class="py-3.5 px-6">Nama Kategori</th>
                        <th class="py-3.5 px-6">Deskripsi</th>
                        <th class="py-3.5 px-6">Harga Dasar / Malam</th>
                        <th class="py-3.5 px-6 text-center">Kapasitas Tamu</th>
                        <th class="py-3.5 px-6 text-center">Jumlah Kamar</th>
                        <th class="py-3.5 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($roomTypes as $type)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-6 text-slate-400 font-mono">
                                #{{ $type->id }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-sm text-slate-900 block">{{ $type->name }}</span>
                                <span class="text-[10px] text-slate-400">Tipe Ruangan</span>
                            </td>
                            <td class="py-4 px-6 text-slate-600 max-w-xs">
                                <p class="line-clamp-2">{{ $type->description ?: '-' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-extrabold text-brand-800 text-sm">
                                    Rp {{ number_format($type->price_per_night, 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-slate-400 block">per malam</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-[11px]">
                                    <i class="fa-solid fa-users text-slate-400"></i>
                                    {{ $type->capacity }} Tamu
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-bold {{ $type->rooms_count > 0 ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $type->rooms_count }} Kamar
                                </span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.room-types.edit', $type->id) }}"
                                       class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold transition flex items-center gap-1"
                                       title="Ubah Kategori">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                        <span>Edit</span>
                                    </a>

                                    <!-- Delete Button -->
                                    <form method="POST" action="{{ route('admin.room-types.destroy', $type->id) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori kamar \'{{ $type->name }}\'?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold transition flex items-center gap-1"
                                                title="Hapus Kategori">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-layer-group text-3xl mb-2 text-slate-300 block"></i>
                                Belum ada kategori kamar terdaftar. Silakan tambahkan kategori baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
