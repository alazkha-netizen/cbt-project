@extends('layouts.app')

@section('title', 'Booking Berhasil - Wikrama Hotel')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

    <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-xl border border-gray-100 text-center">

        <!-- Green Checkmark Icon (Matching Screenshot) -->
        <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl mx-auto mb-6 shadow-sm ring-8 ring-emerald-50">
            <i class="fa-solid fa-check"></i>
        </div>

        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-2">
            Booking Berhasil!
        </h1>
        <p class="text-sm text-slate-500 max-w-md mx-auto mb-8">
            Pemesanan Anda telah diterima. Kami akan mengirimkan konfirmasi melalui email dalam 1×24 jam.
        </p>

        <!-- Highlight Booking Code Card (Matching Screenshot) -->
        <div class="bg-blue-50/70 border border-blue-200/80 rounded-2xl p-6 mb-10 max-w-lg mx-auto">
            <span class="block text-xs font-bold uppercase tracking-wider text-blue-700 mb-1">Nomor Booking</span>
            <div class="text-3xl font-extrabold text-brand-900 tracking-wider font-mono">
                {{ $booking->booking_code }}
            </div>
            <p class="text-[11px] text-blue-600/80 mt-1.5">
                Simpan nomor ini untuk keperluan check-in di resepsionis
            </p>
        </div>

        <!-- Summary Details List (Matching Screenshot) -->
        <div class="max-w-lg mx-auto text-left divide-y divide-gray-100 text-sm mb-10">
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Nama Tamu</span>
                <span class="font-bold text-slate-800">{{ $booking->guest_name }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Nomor HP</span>
                <span class="font-bold text-slate-800">{{ $booking->guest_phone }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Kamar</span>
                <span class="font-bold text-slate-800">{{ $booking->room->name }} ({{ $booking->room->room_number }})</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Tipe Kamar</span>
                <span class="font-bold text-slate-800">{{ $booking->room->roomType->name }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Check-in</span>
                <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($booking->check_in)->isoFormat('D MMMM Y') }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Check-out</span>
                <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($booking->check_out)->isoFormat('D MMMM Y') }}</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Durasi</span>
                <span class="font-bold text-slate-800">{{ $booking->nights }} malam • {{ $booking->guest_count }} tamu</span>
            </div>
            <div class="py-3 flex justify-between">
                <span class="text-slate-500">Status Pemesanan</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    {{ $booking->status }}
                </span>
            </div>
            <div class="py-4 flex justify-between items-baseline text-base font-extrabold text-slate-900 border-t-2 border-gray-100">
                <span>Total Pembayaran</span>
                <span class="text-xl text-brand-800">Rp {{ number_format($booking->total_payment, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center justify-center gap-4">
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 text-slate-700 font-bold text-xs transition flex items-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Bukti</span>
            </button>

            @auth
                <a href="{{ route('dashboard') }}" class="px-6 py-2.5 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs transition shadow">
                    Lihat Riwayat Booking
                </a>
            @else
                <a href="{{ route('home') }}" class="px-6 py-2.5 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs transition shadow">
                    Kembali ke Beranda
                </a>
            @endauth
        </div>

    </div>

</div>
@endsection
