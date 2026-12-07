@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->booking_code . ' - Admin Wikrama Hotel')
@section('page-title', 'Detail Reservasi: ' . $booking->booking_code)
@section('page-subtitle', 'Informasi lengkap pemesanan kamar dan data tamu')

@section('content')
<div class="max-w-4xl space-y-6">

    <!-- Action Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Data Booking</span>
        </a>

        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-4 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-slate-700 font-bold text-xs transition flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Nota</span>
            </button>
        </div>
    </div>

    <!-- Booking Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="text-xs text-slate-400 font-semibold">Nomor Referensi Booking:</span>
                <h2 class="text-2xl font-extrabold text-brand-900 font-mono mt-0.5">{{ $booking->booking_code }}</h2>
                <span class="text-xs text-slate-400">Dibuat pada: {{ $booking->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
            </div>

            <!-- Status Form -->
            <form method="POST" action="{{ route('admin.bookings.update-status', $booking->id) }}" class="flex items-center gap-2 bg-slate-50 p-3 rounded-xl border border-slate-200">
                @csrf
                @method('PATCH')
                <label class="text-xs font-bold text-slate-600 uppercase">Status:</label>
                <select name="status" class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-bold focus:outline-none focus:ring-1 focus:ring-brand-600">
                    <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Confirmed" {{ $booking->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="Completed" {{ $booking->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Cancelled" {{ $booking->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="px-3 py-1.5 bg-brand-800 text-white rounded-lg text-xs font-bold hover:bg-brand-900 transition">
                    Simpan
                </button>
            </form>
        </div>

        <!-- Detail Sections -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 py-6 border-b border-slate-100">
            <!-- Data Tamu -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Informasi Tamu</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400">Nama Tamu:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $booking->guest_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Nomor Telepon:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $booking->guest_phone }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Jumlah Tamu:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $booking->guest_count }} Orang</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Akun Terdaftar:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $booking->user ? $booking->user->name . ' (' . $booking->user->email . ')' : 'Guest Checkout' }}</span>
                    </div>
                </div>
            </div>

            <!-- Detail Kamar -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Informasi Kamar</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400">Kamar:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $booking->room->name }} ({{ $booking->room->room_number }})</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Kategori:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $booking->room->roomType->name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Lantai:</span>
                        <span class="font-bold text-slate-800 ml-1">Lantai {{ $booking->room->floor }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Tarif / Malam:</span>
                        <span class="font-bold text-brand-800 ml-1">Rp {{ number_format($booking->room->price_per_night, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Inap & Catatan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 py-6 border-b border-slate-100">
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Jadwal Menginap</h4>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400">Check-in:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ \Carbon\Carbon::parse($booking->check_in)->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Check-out:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ \Carbon\Carbon::parse($booking->check_out)->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400">Durasi:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $booking->nights }} Malam</span>
                    </div>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Catatan Khusus Tamu</h4>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-xs text-slate-600 italic">
                    {{ $booking->notes ?: 'Tidak ada catatan khusus.' }}
                </div>
            </div>
        </div>

        <!-- Rincian Pembayaran -->
        <div class="pt-6">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Rincian Pembayaran</h4>
            <div class="max-w-md ml-auto space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal (Rp {{ number_format($booking->room->price_per_night, 0, ',', '.') }} × {{ $booking->nights }} malam):</span>
                    <span class="font-bold text-slate-900">Rp {{ number_format($booking->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Pajak & Layanan Hotel (10%):</span>
                    <span class="font-bold text-slate-900">Rp {{ number_format($booking->tax_service, 0, ',', '.') }}</span>
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline text-sm font-extrabold text-slate-900">
                    <span>Total Pembayaran:</span>
                    <span class="text-lg text-brand-800">Rp {{ number_format($booking->total_payment, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
