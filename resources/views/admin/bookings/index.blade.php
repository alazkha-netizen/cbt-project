@extends('layouts.admin')

@section('title', 'Data Pemesanan - Admin Wikrama Hotel')
@section('page-title', 'Data Pemesanan Kamar')
@section('page-subtitle', 'Pantau seluruh transaksi reservasi tamu, validasi status, dan kelola booking')

@section('content')
<div class="space-y-6">

    <!-- Top Action & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Search & Filter Form -->
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-full sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode/nama tamu..."
                       class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-xs">
            </div>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand-600">
                <option value="">Semua Status</option>
                <option value="Pending" {{ $status == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Confirmed" {{ $status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="Completed" {{ $status == 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ $status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            @if($search || $status)
                <a href="{{ route('admin.bookings.index') }}" class="text-xs text-rose-600 font-bold hover:underline">
                    Reset
                </a>
            @endif
        </form>

        <span class="text-xs font-semibold text-slate-500">
            Total {{ $bookings->total() }} reservasi terdata
        </span>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3.5 px-4">Kode Booking</th>
                        <th class="py-3.5 px-4">Nama Tamu & HP</th>
                        <th class="py-3.5 px-4">Kamar</th>
                        <th class="py-3.5 px-4">Jadwal Menginap</th>
                        <th class="py-3.5 px-4">Total Bayar</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Ubah Status Cepat</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $bk)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-sm text-brand-800">
                                <a href="{{ route('admin.bookings.show', $bk->id) }}" class="hover:underline">
                                    {{ $bk->booking_code }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $bk->guest_name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $bk->guest_phone }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $bk->room->name }}</div>
                                <div class="text-[10px] text-slate-400">Kamar {{ $bk->room->room_number }} ({{ $bk->room->roomType->name }})</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <div>{{ \Carbon\Carbon::parse($bk->check_in)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($bk->check_out)->format('d/m/Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $bk->nights }} malam • {{ $bk->guest_count }} tamu</div>
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900">
                                Rp {{ number_format($bk->total_payment, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold
                                    @if($bk->status === 'Confirmed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($bk->status === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                    @elseif($bk->status === 'Cancelled') bg-rose-50 text-rose-700 border border-rose-200
                                    @else bg-slate-100 text-slate-700
                                    @endif">
                                    {{ $bk->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <form method="POST" action="{{ route('admin.bookings.update-status', $bk->id) }}" class="inline-flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="px-2 py-1 rounded-lg border border-gray-200 text-[11px] font-bold focus:outline-none focus:ring-1 focus:ring-brand-600">
                                        <option value="Pending" {{ $bk->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Confirmed" {{ $bk->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="Completed" {{ $bk->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Cancelled" {{ $bk->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.bookings.show', $bk->id) }}" class="p-1.5 text-slate-400 hover:text-brand-700 rounded transition" title="Detail Booking">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.bookings.destroy', $bk->id) }}" onsubmit="return confirm('Hapus transaksi booking {{ $bk->booking_code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 rounded transition" title="Hapus Booking">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                Tidak ada data pemesanan kamar yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $bookings->links() }}
        </div>
    </div>

</div>
@endsection
