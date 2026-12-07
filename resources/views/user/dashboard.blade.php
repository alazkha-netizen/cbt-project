
@extends('layouts.app')

@section('title', 'Dashboard Saya - Wikrama Hotel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Dashboard Tamu</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola profil dan pantau riwayat reservasi Anda di Wikrama Hotel</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('rooms') }}" class="px-5 py-2.5 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs transition shadow flex items-center gap-2">
                <i class="fa-solid fa-plus"></i>
                <span>+ Booking Baru</span>
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Booking</div>
            <div class="text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</div>
            <span class="text-[11px] text-slate-400">Semua reservasi Anda</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs font-bold text-amber-600 uppercase tracking-wider mb-1">Menunggu Konfirmasi</div>
            <div class="text-2xl font-extrabold text-amber-600">{{ $stats['pending'] }}</div>
            <span class="text-[11px] text-slate-400">Status Pending</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-1">Terkonfirmasi</div>
            <div class="text-2xl font-extrabold text-emerald-600">{{ $stats['confirmed'] }}</div>
            <span class="text-[11px] text-slate-400">Siap untuk check-in</span>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-sm">
            <div class="text-xs font-bold text-sky-600 uppercase tracking-wider mb-1">Selesai</div>
            <div class="text-2xl font-extrabold text-sky-600">{{ $stats['completed'] }}</div>
            <span class="text-[11px] text-slate-400">Masa inap tuntas</span>
        </div>
    </div>

    <!-- Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left: Profile Info Card -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">

                <div class="flex flex-col items-center text-center mb-6">

                    @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}"
                             id="profilePreview"
                             class="w-24 h-24 rounded-full object-cover border-4 border-brand-50 shadow-md mb-3">
                    @else
                        <div id="profileInitial"
                             class="w-24 h-24 rounded-full bg-brand-800 text-white flex items-center justify-center text-3xl font-bold shadow-md mb-3">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <img id="profilePreview"
                             class="w-24 h-24 rounded-full object-cover border-4 border-brand-50 shadow-md mb-3 hidden">
                    @endif

                    <h3 class="text-base font-bold text-slate-900">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-400 mt-1">{{ $user->email }}</p>

                    <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-100 uppercase">
                        Tamu Terdaftar
                    </span>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-3 rounded-xl bg-green-50 text-green-700 text-xs font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Upload Foto Profil -->
                <form method="POST"
                      action="{{ route('profile.update') }}"
                      enctype="multipart/form-data"
                      class="space-y-3 pb-5 border-b border-gray-100">

                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-2">
                            Foto Profil
                        </label>

                        <input type="file"
                               name="profile_photo"
                               id="profileInput"
                               accept="image/jpeg,image/png,image/webp"
                               required
                               class="w-full px-3 py-2 text-xs rounded-xl border border-gray-200">

                        @error('profile_photo')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror

                        <p class="text-[10px] text-slate-400 mt-1">
                            Format JPG, PNG, WEBP. Maksimal 2 MB.
                        </p>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-xs transition shadow-sm">
                        <i class="fa-solid fa-camera mr-1"></i>
                        Simpan Foto Profil
                    </button>
                </form>

                <!-- Edit Data Profil -->
                <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-4 pt-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nomor HP</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full px-3.5 py-2 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600">
                    </div>

                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition shadow-sm">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Riwayat Booking -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-slate-900">Riwayat Pemesanan Kamar</h2>
                    <span class="text-xs text-slate-400">{{ $bookings->count() }} transaksi tercatat</span>
                </div>

                @if($bookings->count() > 0)
                    <div class="space-y-4">
                        @foreach($bookings as $booking)
                            <div class="p-5 rounded-2xl border border-gray-200/80 hover:border-brand-300 transition bg-white flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="space-y-1.5 flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-extrabold text-brand-800 bg-brand-50 px-2 py-0.5 rounded border border-brand-100">
                                            {{ $booking->booking_code }}
                                        </span>
                                        <span class="text-xs px-2.5 py-0.5 rounded-full font-bold
                                            @if($booking->status === 'Confirmed') bg-emerald-50 text-emerald-700 border border-emerald-200
                                            @elseif($booking->status === 'Pending') bg-amber-50 text-amber-700 border border-amber-200
                                            @elseif($booking->status === 'Cancelled') bg-rose-50 text-rose-700 border border-rose-200
                                            @else bg-slate-100 text-slate-700
                                            @endif">
                                            {{ $booking->status }}
                                        </span>
                                    </div>

                                    <h4 class="text-base font-bold text-slate-900">
                                        {{ $booking->room->name }} ({{ $booking->room->room_number }})
                                    </h4>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                        <span><i class="fa-regular fa-calendar mr-1"></i> {{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }} — {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</span>
                                        <span>• {{ $booking->nights }} malam</span>
                                        <span>• {{ $booking->guest_count }} tamu</span>
                                    </div>
                                </div>

                                <div class="text-right sm:text-right flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto pt-3 sm:pt-0 border-t sm:border-t-0 border-gray-100">
                                    <div class="text-sm sm:text-base font-extrabold text-brand-800">
                                        Rp {{ number_format($booking->total_payment, 0, ',', '.') }}
                                    </div>

                                    <div class="flex items-center gap-2 mt-2">
                                        <a href="{{ route('booking.success', $booking->booking_code) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition">
                                            Bukti
                                        </a>

                                        @if($booking->status === 'Pending')
                                            <form method="POST" action="{{ route('user.booking.cancel', $booking->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pemesanan {{ $booking->booking_code }}?')">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-lg">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700 mb-1">Belum Ada Riwayat Pemesanan</h4>
                        <p class="text-xs text-slate-400 mb-4">Pesan kamar hotel sekarang untuk perjalanan Anda berikutnya di Bogor.</p>
                        <a href="{{ route('rooms') }}" class="px-4 py-2 rounded-xl bg-brand-800 text-white font-bold text-xs hover:bg-brand-900 transition">
                            Cari Kamar
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

<script>
document.getElementById('profileInput').addEventListener('change', function(event) {
    const file = event.target.files[0];

    if (file) {
        const preview = document.getElementById('profilePreview');
        const initial = document.getElementById('profileInitial');

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');

        if (initial) {
            initial.classList.add('hidden');
        }
    }
});
</script>
@endsection
