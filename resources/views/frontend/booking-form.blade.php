@extends('layouts.app')

@section('title', 'Form Pemesanan Kamar - Wikrama Hotel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    <!-- Header Section (Matching Screenshot) -->
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Form Pemesanan Kamar</h1>
        <p class="text-sm text-slate-500 mt-2">Lengkapi data di bawah untuk menyelesaikan pemesanan Anda</p>
    </div>

    <!-- Stepper (Matching Screenshot) -->
    <div class="flex items-center justify-center max-w-lg mx-auto mb-12 text-xs sm:text-sm font-bold">
        <div class="flex items-center text-brand-800">
            <span class="w-6 h-6 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs mr-2">✓</span>
            <span>Data Tamu</span>
        </div>
        <div class="w-12 sm:w-16 h-0.5 bg-brand-800 mx-3"></div>
        <div class="flex items-center text-brand-800">
            <span class="w-6 h-6 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs mr-2">2</span>
            <span>Detail Booking</span>
        </div>
        <div class="w-12 sm:w-16 h-0.5 bg-gray-200 mx-3"></div>
        <div class="flex items-center text-slate-400">
            <span class="w-6 h-6 rounded-full bg-gray-200 text-slate-500 flex items-center justify-center text-xs mr-2">3</span>
            <span>Konfirmasi</span>
        </div>
    </div>

    <form method="POST" action="{{ route('booking.store') }}" id="mainBookingForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Left 2 Cols: Form Steps -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Step 1: Data Tamu (Matching Screenshot) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-7 h-7 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs font-bold">1</span>
                        <h2 class="text-lg font-bold text-slate-900">Data Tamu</h2>
                    </div>

                    @if(!auth()->check())
                        <div class="mb-5 p-3.5 bg-blue-50 border border-blue-200 rounded-2xl flex items-center justify-between text-xs text-blue-900">
                            <span>Sudah punya akun? Login untuk mengisi data tamu otomatis.</span>
                            <a href="{{ route('login') }}" class="font-bold underline text-brand-700">Login Disini</a>
                        </div>
                    @endif

                    <div class="space-y-4">
                        <div>
                            <label for="guest_name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nama Tamu <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="guest_name" id="guest_name" required
                                   value="{{ old('guest_name', $currentUser->name ?? '') }}"
                                   placeholder="Budi Santoso"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm @error('guest_name') border-rose-400 bg-rose-50/20 @enderror">
                            @error('guest_name')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="guest_phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Nomor HP <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" name="guest_phone" id="guest_phone" required
                                       value="{{ old('guest_phone', $currentUser->phone ?? '') }}"
                                       placeholder="08123456789"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm @error('guest_phone') border-rose-400 bg-rose-50/20 @enderror">
                                @error('guest_phone')
                                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="guest_count" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Jumlah Tamu <span class="text-rose-500">*</span>
                                </label>
                                <select name="guest_count" id="guest_count" required
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                                    <option value="1" {{ old('guest_count', $initialGuestCount) == 1 ? 'selected' : '' }}>1 Tamu</option>
                                    <option value="2" {{ old('guest_count', $initialGuestCount) == 2 ? 'selected' : '' }}>2 Tamu</option>
                                    <option value="3" {{ old('guest_count', $initialGuestCount) == 3 ? 'selected' : '' }}>3 Tamu</option>
                                    <option value="4" {{ old('guest_count', $initialGuestCount) == 4 ? 'selected' : '' }}>4 Tamu</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Detail Booking (Matching Screenshot) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                    <div class="flex items-center gap-2 mb-6">
                        <span class="w-7 h-7 rounded-full bg-brand-800 text-white flex items-center justify-center text-xs font-bold">2</span>
                        <h2 class="text-lg font-bold text-slate-900">Detail Booking</h2>
                    </div>

                    <div class="space-y-4">
                        <!-- Pilihan Kamar -->
                        <div>
                            <label for="room_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Pilihan Kamar <span class="text-rose-500">*</span>
                            </label>
                            <select name="room_id" id="room_id" required
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm @error('room_id') border-rose-400 bg-rose-50/20 @enderror">
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}"
                                            data-name="{{ $r->name }} - Kamar {{ ltrim($r->room_number, '#') }}"
                                            data-price="{{ $r->price_per_night }}"
                                            {{ (old('room_id', $selectedRoom->id ?? '') == $r->id) ? 'selected' : '' }}>
                                        {{ $r->name }} - Kamar {{ $r->room_number }} (Rp {{ number_format($r->price_per_night, 0, ',', '.') }}/mlm)
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Dates -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="check_in" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Tanggal Check-in <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="check_in" id="check_in" required
                                       value="{{ old('check_in', $initialCheckIn) }}"
                                       min="{{ date('Y-m-d') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                                @error('check_in')
                                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="check_out" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Tanggal Check-out <span class="text-rose-500">*</span>
                                </label>
                                <input type="date" name="check_out" id="check_out" required
                                       value="{{ old('check_out', $initialCheckOut) }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                                @error('check_out')
                                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Catatan Khusus -->
                        <div>
                            <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Catatan Khusus (Opsional)
                            </label>
                            <textarea name="notes" id="notes" rows="3"
                                      placeholder="Contoh: Tolong siapkan kamar di lantai atas, non-smoking, atau permintaan khusus lainnya..."
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Ringkasan Pemesanan (Matching Screenshot) -->
            <div>
                <div class="sticky top-28 bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-gray-100">
                    <h3 class="text-lg font-bold text-slate-900 mb-4 pb-3 border-b border-gray-100">
                        Ringkasan Pemesanan
                    </h3>

                    <!-- Room Summary Box -->
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-slate-900" id="summaryRoomName">
                            {{ $selectedRoom ? $selectedRoom->name . ' - Kamar ' . ltrim($selectedRoom->room_number, '#') : 'Pilih Kamar' }}
                        </h4>
                        <p class="text-xs text-slate-500 mt-1" id="summaryDates">
                            {{ $initialCheckIn }} → {{ $initialCheckOut }} • <span id="summaryNights">1</span> malam
                        </p>
                        <p class="text-xs text-slate-400 mt-0.5" id="summaryGuests">
                            • <span id="summaryGuestCount">2</span> tamu
                        </p>
                    </div>

                    <!-- Breakdown Calculations -->
                    <div class="space-y-3 py-4 border-y border-gray-100 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span id="summaryRate">Rp 0 × 1 malam</span>
                            <span class="font-semibold text-slate-900" id="summarySubtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Pajak & Layanan (10%)</span>
                            <span class="font-semibold text-slate-900" id="summaryTax">Rp 0</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="pt-4 mb-6">
                        <div class="flex items-baseline justify-between">
                            <span class="text-sm font-bold text-slate-900">Total Pembayaran</span>
                            <span class="text-xl font-extrabold text-brand-800" id="summaryTotal">Rp 0</span>
                        </div>
                    </div>

                    <!-- Submit Button (Matching Screenshot) -->
                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                        <span>Konfirmasi Booking</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>

                    <!-- Back Link (Matching Screenshot) -->
                    <div class="mt-4 text-center">
                        <a href="{{ route('rooms') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition">
                            ← Kembali ke Daftar Kamar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const roomSelect = document.getElementById('room_id');
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const guestSelect = document.getElementById('guest_count');

    const summaryRoomName = document.getElementById('summaryRoomName');
    const summaryDates = document.getElementById('summaryDates');
    const summaryGuests = document.getElementById('summaryGuests');
    const summaryRate = document.getElementById('summaryRate');
    const summarySubtotal = document.getElementById('summarySubtotal');
    const summaryTax = document.getElementById('summaryTax');
    const summaryTotal = document.getElementById('summaryTotal');

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function updateSummary() {
        const selectedOption = roomSelect.options[roomSelect.selectedIndex];
        if (!selectedOption) return;

        const roomName = selectedOption.getAttribute('data-name');
        const price = parseFloat(selectedOption.getAttribute('data-price')) || 0;

        const d1 = new Date(checkInInput.value);
        const d2 = new Date(checkOutInput.value);

        if (d2 <= d1) {
            const nextDay = new Date(d1);
            nextDay.setDate(nextDay.getDate() + 1);
            checkOutInput.value = nextDay.toISOString().split('T')[0];
        }

        const date1 = new Date(checkInInput.value);
        const date2 = new Date(checkOutInput.value);
        const diffTime = Math.abs(date2 - date1);
        let nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        if (nights < 1) nights = 1;

        const guests = guestSelect.value;

        const subtotal = price * nights;
        const tax = subtotal * 0.10;
        const total = subtotal + tax;

        summaryRoomName.textContent = roomName;
        summaryDates.innerHTML = `${checkInInput.value} → ${checkOutInput.value} • ${nights} malam`;
        summaryGuests.innerHTML = `• ${guests} tamu`;
        summaryRate.textContent = `${formatRupiah(price)} × ${nights} malam`;
        summarySubtotal.textContent = formatRupiah(subtotal);
        summaryTax.textContent = formatRupiah(tax);
        summaryTotal.textContent = formatRupiah(total);
    }

    roomSelect.addEventListener('change', updateSummary);
    checkInInput.addEventListener('change', updateSummary);
    checkOutInput.addEventListener('change', updateSummary);
    guestSelect.addEventListener('change', updateSummary);

    updateSummary();
</script>
@endsection
