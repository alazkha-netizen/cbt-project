@extends('layouts.admin')

@section('title', 'Admin Dashboard - Wikrama Hotel')
@section('page-title', 'Dashboard Administrasi')
@section('page-subtitle', 'Ringkasan performa pemesanan kamar dan statistik hotel Wikrama')

@section('content')
<div class="space-y-8">

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- Total Kamar -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Kamar</span>
                <i class="fa-solid fa-door-closed text-sm"></i>
            </div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $totalRooms }}</div>
            <span class="text-[11px] text-slate-400">Unit terdaftar</span>
        </div>

        <!-- Kamar Tersedia -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between text-emerald-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Tersedia</span>
                <i class="fa-solid fa-circle-check text-sm"></i>
            </div>
            <div class="text-2xl font-extrabold text-emerald-600">{{ $availableRooms }}</div>
            <span class="text-[11px] text-emerald-500 font-medium">Siap dipesan</span>
        </div>

        <!-- Kamar Terisi -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between text-rose-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Terisi</span>
                <i class="fa-solid fa-ban text-sm"></i>
            </div>
            <div class="text-2xl font-extrabold text-rose-600">{{ $occupiedRooms }}</div>
            <span class="text-[11px] text-rose-400">Sedang dihuni</span>
        </div>

        <!-- Kategori Kamar -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between text-brand-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Kategori</span>
                <i class="fa-solid fa-layer-group text-sm"></i>
            </div>
            <div class="text-2xl font-extrabold text-brand-700">{{ $totalRoomTypes }}</div>
            <a href="{{ route('admin.room-types.index') }}" class="text-[11px] text-brand-600 hover:underline">Kelola Kategori →</a>
        </div>

        <!-- Total Booking -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between text-amber-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Booking</span>
                <i class="fa-solid fa-calendar-check text-sm"></i>
            </div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $totalBookings }}</div>
            <span class="text-[11px] text-amber-600 font-medium">{{ $pendingBookings }} pending</span>
        </div>

        <!-- Pendapatan -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between text-slate-400 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Pendapatan</span>
                <i class="fa-solid fa-rupiah-sign text-sm"></i>
            </div>
            <div class="text-base font-extrabold text-brand-800 truncate" title="Rp {{ number_format($totalRevenue, 0, ',', '.') }}">
                Rp {{ number_format($totalRevenue / 1000000, 1) }}M
            </div>
            <span class="text-[11px] text-slate-400">Terkonfirmasi</span>
        </div>
    </div>

    <!-- Quick Navigation Banner -->
    <div class="bg-gradient-to-r from-brand-900 to-brand-800 rounded-2xl p-6 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
        <div>
            <h3 class="text-base font-bold">Kelola Kategori & Data Kamar Hotel</h3>
            <p class="text-xs text-brand-200 mt-1">Tambahkan tipe kamar baru (Standard, Deluxe, Suite, dll) atau kelola kamar hotel dengan mudah.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.room-types.index') }}" class="px-4 py-2 rounded-xl bg-white text-slate-900 text-xs font-bold hover:bg-slate-100 transition shadow">
                <i class="fa-solid fa-layer-group mr-1.5"></i> CRUD Kategori Kamar
            </a>
            <a href="{{ route('admin.rooms.create') }}" class="px-4 py-2 rounded-xl bg-brand-700 hover:bg-brand-600 text-white text-xs font-bold transition border border-white/20">
                <i class="fa-solid fa-plus mr-1.5"></i> Tambah Kamar
            </a>
        </div>
    </div>

    <!-- Main Content: Recent Bookings & Room Occupancy -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left: Recent Bookings -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Pemesanan Terbaru</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Daftar reservasi masuk yang perlu dipantau</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-brand-700 hover:text-brand-900">
                    Lihat Semua →
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3 px-4">Kode Booking</th>
                            <th class="py-3 px-4">Nama Tamu</th>
                            <th class="py-3 px-4">Kamar</th>
                            <th class="py-3 px-4">Check-in</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentBookings as $bk)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-brand-800">
                                    {{ $bk->booking_code }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $bk->guest_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $bk->guest_phone }}</div>
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-700">
                                    {{ $bk->room->name }} ({{ $bk->room->room_number }})
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ \Carbon\Carbon::parse($bk->check_in)->format('d/m/Y') }}
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    Rp {{ number_format($bk->total_payment, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                        @if($bk->status === 'Confirmed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                        @elseif($bk->status === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                        @elseif($bk->status === 'Cancelled') bg-rose-50 text-rose-700 border border-rose-200
                                        @else bg-slate-100 text-slate-700
                                        @endif">
                                        {{ $bk->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <a href="{{ route('admin.bookings.show', $bk->id) }}" class="p-1.5 text-slate-400 hover:text-brand-700 rounded transition" title="Lihat Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Belum ada transaksi booking masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Status Kamar Hotel -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Status Kamar Hotel</h3>
                <a href="{{ route('admin.rooms.index') }}" class="text-xs font-bold text-brand-700 hover:text-brand-900">Semua Kamar →</a>
            </div>

            <div class="space-y-3">
                @foreach($rooms as $r)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center font-bold text-xs text-slate-700">
                                {{ $r->room_number }}
                            </span>
                            <div>
                                <h4 class="text-xs font-bold text-slate-800">{{ $r->name }}</h4>
                                <span class="text-[10px] text-slate-400">{{ $r->roomType->name }} • Lt. {{ $r->floor }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('admin.rooms.toggle', $r->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold transition {{ $r->status === 'Tersedia' ? 'bg-emerald-100 hover:bg-emerald-200 text-emerald-800' : 'bg-rose-100 hover:bg-rose-200 text-rose-800' }}" title="Klik untuk mengubah status">
                                {{ $r->status }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection
