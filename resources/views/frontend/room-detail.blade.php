@extends('layouts.app')

@section('title', $room->name . ' - Wikrama Hotel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-slate-500 mb-6 font-medium">
        <a href="{{ route('home') }}" class="hover:text-brand-700 transition">Home</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <a href="{{ route('rooms') }}" class="hover:text-brand-700 transition">Kamar</a>
        <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
        <span class="text-slate-800 font-bold">{{ $room->name }}</span>
    </nav>

    <!-- Photo Gallery (Matching Screenshot) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
        <!-- Main Large Photo -->
        <div class="md:col-span-2 h-72 sm:h-96 rounded-2xl overflow-hidden shadow-sm">
            <img src="{{ $room->primary_image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
        </div>

        <!-- Thumbnails Column -->
        <div class="grid grid-rows-2 gap-4 h-72 sm:h-96">
            @php
                $secondaryImages = $room->images->where('is_primary', false)->take(2);
                $img1 = $secondaryImages->first() ? $secondaryImages->first()->image_path : 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80';
                $img2 = $secondaryImages->skip(1)->first() ? $secondaryImages->skip(1)->first()->image_path : 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80';
            @endphp
            <div class="rounded-2xl overflow-hidden shadow-sm h-full">
                <img src="{{ $img1 }}" alt="Room angle" class="w-full h-full object-cover">
            </div>
            <div class="rounded-2xl overflow-hidden shadow-sm h-full">
                <img src="{{ $img2 }}" alt="Room detail" class="w-full h-full object-cover">
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Left: Room Information -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Room Header Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                <!-- Badges -->
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-100">
                            {{ $room->roomType->name }}
                        </span>
                        <span class="text-xs font-semibold text-slate-500">
                            Kamar {{ $room->room_number }} • Lantai {{ $room->floor }}
                        </span>
                    </div>

                    <span class="text-xs font-bold px-3 py-1 rounded-full {{ $room->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $room->status }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-6">
                    {{ $room->name }}
                </h1>

                <!-- Key Specifications Icons -->
                <div class="grid grid-cols-3 gap-4 py-4 border-y border-gray-100 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-brand-700 flex items-center justify-center text-base mb-1.5">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <span class="text-xs text-slate-400">Kapasitas</span>
                        <span class="text-sm font-bold text-slate-800">{{ $room->capacity }} Tamu</span>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-brand-700 flex items-center justify-center text-base mb-1.5">
                            <i class="fa-solid fa-ruler-combined"></i>
                        </div>
                        <span class="text-xs text-slate-400">Luas Kamar</span>
                        <span class="text-sm font-bold text-slate-800">{{ $room->size_m2 }} m²</span>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-brand-700 flex items-center justify-center text-base mb-1.5">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <span class="text-xs text-slate-400">Lokasi</span>
                        <span class="text-sm font-bold text-slate-800">Lantai {{ $room->floor }}</span>
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-6">
                    <h3 class="text-base font-bold text-slate-900 mb-2">Tentang Kamar Ini</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ $room->description ?: 'Kamar modern yang dirancang untuk kenyamanan istirahat maksimal dengan ranjang mewah, pencahayaan alami yang hangat, serta fasilitas lengkap berstandar internasional.' }}
                    </p>
                </div>
            </div>

            <!-- Facilities Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Fasilitas Kamar</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($room->facilities as $fac)
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-gray-100">
                            <div class="w-8 h-8 rounded-lg bg-white text-brand-700 shadow-xs flex items-center justify-center text-sm">
                                <i class="fa-solid {{ $fac->icon ?? 'fa-check' }}"></i>
                            </div>
                            <span class="text-xs font-bold text-slate-700">{{ $fac->name }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Hotel Policies -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-sm">
                <h3 class="text-lg font-bold text-slate-900 mb-4">Kebijakan & Ketentuan Menginap</h3>
                <ul class="space-y-3 text-xs text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-clock text-brand-600 mt-0.5"></i>
                        <span><strong>Check-in:</strong> Mulai pukul 14.00 WIB • <strong>Check-out:</strong> Maksimal pukul 12.00 WIB.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-id-card text-brand-600 mt-0.5"></i>
                        <span>Tamu wajib menunjukkan kartu identitas asli (KTP/SIM/Paspor) saat check-in di resepsionis.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-ban-smoking text-brand-600 mt-0.5"></i>
                        <span>Kamar bebas asap rokok (Non-smoking room). Area merokok tersedia di balkon dan lounge khusus.</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right: Sticky Booking Calculator Panel (Matching Screenshot) -->
        <div>
            <div class="sticky top-28 bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-gray-100">
                <!-- Price Display -->
                <div class="mb-6">
                    <div class="text-2xl sm:text-3xl font-extrabold text-brand-800">
                        Rp {{ number_format($room->price_per_night, 0, ',', '.') }}
                    </div>
                    <span class="text-xs text-slate-400 font-medium">per malam (belum termasuk pajak)</span>
                </div>

                <form id="bookingForm" action="{{ route('booking.create') }}" method="GET" class="space-y-4">
                    <input type="hidden" name="room_id" value="{{ $room->id }}">

                    <!-- Check-in -->
                    <div>
                        <label for="check_in" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Check-in</label>
                        <input type="date" name="check_in" id="check_in"
                               value="{{ date('Y-m-d') }}"
                               min="{{ date('Y-m-d') }}"
                               class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600">
                    </div>

                    <!-- Check-out -->
                    <div>
                        <label for="check_out" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Check-out</label>
                        <input type="date" name="check_out" id="check_out"
                               value="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600">
                    </div>

                    <!-- Jumlah Tamu -->
                    <div>
                        <label for="guest_count" class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Jumlah Tamu</label>
                        <select name="guest_count" id="guest_count"
                                class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600">
                            @for($i = 1; $i <= $room->capacity; $i++)
                                <option value="{{ $i }}" {{ $i == 2 ? 'selected' : '' }}>{{ $i }} Tamu</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Price Breakdown Box (Matching Screenshot) -->
                    <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span id="rateLabel">Rp {{ number_format($room->price_per_night, 0, ',', '.') }} × <span id="nightsCount">1</span> malam</span>
                            <span class="font-semibold text-slate-900" id="subtotalVal">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Pajak & Layanan (10%)</span>
                            <span class="font-semibold text-slate-900" id="taxVal">Rp {{ number_format($room->price_per_night * 0.10, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex justify-between items-center text-sm font-extrabold text-slate-900">
                            <span>Total</span>
                            <span class="text-brand-800 text-base" id="totalVal">Rp {{ number_format($room->price_per_night * 1.10, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Action Button -->
                    @if($room->status === 'Tersedia')
                        <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm shadow-md hover:shadow-lg transition">
                            Booking Sekarang
                        </button>
                    @else
                        <button type="button" disabled class="w-full py-3.5 px-6 rounded-xl bg-gray-200 text-gray-400 font-bold text-sm cursor-not-allowed">
                            Kamar Penuh
                        </button>
                    @endif
                </form>

                <!-- Help Callout -->
                <div class="mt-6 pt-4 border-t border-gray-100 text-center">
                    <span class="text-xs text-slate-400">Butuh bantuan?</span>
                    <a href="tel:02518600600" class="block text-xs font-bold text-brand-700 hover:text-brand-900 mt-0.5">
                        <i class="fa-solid fa-phone text-xs mr-1"></i> (0251) 8600-600
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    const pricePerNight = {{ $room->price_per_night }};
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const nightsCountEl = document.getElementById('nightsCount');
    const subtotalValEl = document.getElementById('subtotalVal');
    const taxValEl = document.getElementById('taxVal');
    const totalValEl = document.getElementById('totalVal');

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function calculateTotal() {
        const d1 = new Date(checkInInput.value);
        const d2 = new Date(checkOutInput.value);

        if (d2 <= d1) {
            // Auto adjust checkout to next day
            const nextDay = new Date(d1);
            nextDay.setDate(nextDay.getDate() + 1);
            checkOutInput.value = nextDay.toISOString().split('T')[0];
        }

        const date1 = new Date(checkInInput.value);
        const date2 = new Date(checkOutInput.value);
        const diffTime = Math.abs(date2 - date1);
        let nights = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        if (nights < 1) nights = 1;

        const subtotal = pricePerNight * nights;
        const tax = subtotal * 0.10;
        const total = subtotal + tax;

        nightsCountEl.textContent = nights;
        subtotalValEl.textContent = formatRupiah(subtotal);
        taxValEl.textContent = formatRupiah(tax);
        totalValEl.textContent = formatRupiah(total);
    }

    checkInInput.addEventListener('change', calculateTotal);
    checkOutInput.addEventListener('change', calculateTotal);
    calculateTotal();
</script>
@endsection
