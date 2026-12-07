@extends('layouts.app')

@section('title', 'Wikrama Hotel - Pesan Kamar Hotel dengan Mudah di Bogor')

@section('content')
<!-- Hero Section -->
<section class="relative bg-slate-900 text-white min-h-[580px] lg:min-h-[640px] flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1920&q=80')"></div>
    <!-- Deep Blue Overlay matching screenshot -->
    <div class="absolute inset-0 bg-gradient-to-r from-brand-900/90 via-brand-800/80 to-brand-900/85"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center lg:text-left flex flex-col lg:flex-row items-center justify-between gap-12 w-full">
        <div class="max-w-2xl">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-xs font-semibold text-amber-300 mb-6">
                <span>★ Hotel Terbaik di Bogor</span>
            </div>

            <!-- Title -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight mb-6">
                Pesan Kamar Hotel<br class="hidden sm:block"> dengan Mudah
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg text-slate-200 leading-relaxed mb-10 max-w-xl">
                Wikrama Hotel menghadirkan pengalaman menginap yang nyaman dan berkesan. Nikmati fasilitas lengkap dengan pelayanan ramah di kota Bogor.
            </p>

            <!-- Buttons matching screenshot -->
            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4">
                <a href="{{ route('booking.create') }}" class="px-6 py-3.5 rounded-xl bg-white text-slate-900 font-bold text-sm hover:bg-slate-100 shadow-lg hover:shadow-xl transition flex items-center gap-2.5">
                    <span>🛎️</span>
                    <span>Booking Sekarang</span>
                </a>
                <a href="{{ route('rooms') }}" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm border border-white/25 backdrop-blur transition flex items-center gap-2">
                    <span>Lihat Kamar</span>
                </a>
            </div>
        </div>

        <!-- Quick Booking Widget Card -->
        <div class="w-full lg:w-96 bg-white rounded-3xl p-6 sm:p-8 shadow-2xl text-slate-800 border border-white/20">
            <h3 class="text-xl font-bold text-slate-900 mb-2">Cek Ketersediaan</h3>
            <p class="text-xs text-slate-500 mb-6">Temukan kamar ideal Anda sekarang</p>

            <form action="{{ route('rooms') }}" method="GET" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Tipe Kamar</label>
                    <select name="type" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600">
                        <option value="Semua">Semua Kategori</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->name }}">{{ $type->name }} (Rp {{ number_format($type->price_per_night, 0, ',', '.') }}/mlm)</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1.5">Status Ketersediaan</label>
                    <select name="status" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600">
                        <option value="Semua">Semua Status</option>
                        <option value="Tersedia" selected>Tersedia Saja</option>
                        <option value="Terisi">Terisi</option>
                    </select>
                </div>

                <button type="submit" class="w-full mt-2 py-3 px-4 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-md">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Cari Kamar</span>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Stats Bar Floating Container (matching screenshot) -->
<section class="relative z-20 max-w-6xl mx-auto px-4 -mt-10 sm:-mt-12">
    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl border border-gray-100 p-6 sm:p-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-gray-100">
        <div class="pt-4 md:pt-0">
            <div class="text-3xl sm:text-4xl font-extrabold text-brand-700">50+</div>
            <div class="text-xs sm:text-sm font-semibold text-slate-500 mt-1">Tipe Kamar</div>
        </div>
        <div class="pt-4 md:pt-0">
            <div class="text-3xl sm:text-4xl font-extrabold text-brand-700">10K+</div>
            <div class="text-xs sm:text-sm font-semibold text-slate-500 mt-1">Tamu Puas</div>
        </div>
        <div class="pt-4 md:pt-0">
            <div class="text-3xl sm:text-4xl font-extrabold text-brand-700">4.9★</div>
            <div class="text-xs sm:text-sm font-semibold text-slate-500 mt-1">Rating</div>
        </div>
        <div class="pt-4 md:pt-0">
            <div class="text-3xl sm:text-4xl font-extrabold text-brand-700">5th</div>
            <div class="text-xs sm:text-sm font-semibold text-slate-500 mt-1">Tahun Berdiri</div>
        </div>
    </div>
</section>

<!-- Kategori & Tipe Kamar Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center max-w-2xl mx-auto mb-14">
        <span class="text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Kategori Kamar</span>
        <h2 class="text-3xl font-extrabold text-slate-900 mt-3">Pilihan Tipe Kamar Nyaman</h2>
        <p class="text-sm text-slate-500 mt-2">Didesain khusus untuk memenuhi kebutuhan perjalanan bisnis, liburan keluarga, maupun staycation.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($roomTypes as $type)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-brand-50 text-brand-700">{{ $type->name }}</span>
                        <span class="text-xs text-slate-400 font-medium">{{ $type->rooms_count }} Kamar</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">{{ $type->name }} Room</h3>
                    <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed mb-4">{{ $type->description }}</p>
                </div>
                <div class="pt-4 border-t border-gray-50 flex items-center justify-between">
                    <div>
                        <div class="text-[11px] text-slate-400">Mulai dari</div>
                        <div class="text-sm font-extrabold text-brand-700">Rp {{ number_format($type->price_per_night, 0, ',', '.') }}<span class="text-[10px] text-slate-400 font-normal">/mlm</span></div>
                    </div>
                    <a href="{{ route('rooms', ['type' => $type->name]) }}" class="w-8 h-8 rounded-lg bg-slate-50 hover:bg-brand-600 hover:text-white flex items-center justify-center text-slate-600 transition">
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Featured Rooms Section -->
<section class="bg-slate-100/60 py-20 border-y border-gray-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Kamar Pilihan</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-2">Kamar Tersedia untuk Anda</h2>
            </div>
            <a href="{{ route('rooms') }}" class="text-sm font-bold text-brand-700 hover:text-brand-900 flex items-center gap-1.5 transition">
                <span>Lihat Semua Kamar</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredRooms as $room)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col border border-gray-100 group">
                    <!-- Image with Badges -->
                    <div class="relative h-48 overflow-hidden">
                        <img src="{{ $room->primary_image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3 left-3 bg-black/60 backdrop-blur text-white text-xs font-bold px-2.5 py-1 rounded-lg">
                            {{ $room->room_number }}
                        </span>
                        <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-lg {{ $room->status === 'Tersedia' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                            {{ $room->status }}
                        </span>
                    </div>

                    <!-- Room Details -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-100">{{ $room->roomType->name }}</span>
                            </div>
                            <h4 class="text-base font-bold text-slate-900 mb-2 group-hover:text-brand-700 transition">{{ $room->name }}</h4>
                            
                            <div class="flex items-center gap-4 text-xs text-slate-500 mb-3">
                                <span><i class="fa-solid fa-users text-slate-400 mr-1"></i> {{ $room->capacity }} tamu</span>
                                <span><i class="fa-solid fa-ruler-combined text-slate-400 mr-1"></i> {{ $room->size_m2 }} m²</span>
                            </div>

                            <!-- Facilities badges -->
                            <div class="flex flex-wrap gap-1.5 mb-4">
                                @foreach($room->facilities->take(3) as $fac)
                                    <span class="text-[10px] font-medium px-2 py-0.5 bg-gray-100 text-slate-600 rounded">{{ $fac->name }}</span>
                                @endforeach
                                @if($room->facilities->count() > 3)
                                    <span class="text-[10px] font-medium px-1.5 py-0.5 bg-gray-100 text-slate-500 rounded">+{{ $room->facilities->count() - 3 }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Price & Action -->
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="text-base font-extrabold text-brand-700">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-400 font-normal">/mlm</span>
                            </div>
                            <a href="{{ route('rooms.detail', $room->id) }}" class="px-3.5 py-1.5 rounded-lg bg-brand-50 hover:bg-brand-600 text-brand-700 hover:text-white text-xs font-bold transition">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Facilities Highlights -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center max-w-2xl mx-auto mb-14">
        <span class="text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Fasilitas Hotel</span>
        <h2 class="text-3xl font-extrabold text-slate-900 mt-3">Kenyamanan Maksimal untuk Anda</h2>
        <p class="text-sm text-slate-500 mt-2">Setiap kamar dan area hotel dilengkapi dengan fasilitas standar bintang untuk menjamin kenyamanan Anda.</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($facilities as $facility)
            <div class="bg-white p-6 rounded-2xl border border-gray-100 text-center hover:shadow-md transition">
                <div class="w-12 h-12 mx-auto rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid {{ $facility->icon ?? 'fa-check' }}"></i>
                </div>
                <h4 class="text-sm font-bold text-slate-900 mb-1">{{ $facility->name }}</h4>
                <p class="text-xs text-slate-400 leading-relaxed">{{ $facility->description }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Call to Action Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="bg-gradient-to-r from-brand-900 to-brand-800 rounded-3xl p-8 sm:p-14 text-white relative overflow-hidden shadow-xl">
        <div class="relative z-10 max-w-2xl">
            <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Siap Menikmati Liburan di Bogor?</h2>
            <p class="text-brand-100 text-sm sm:text-base leading-relaxed mb-8">
                Dapatkan harga kamar terbaik dengan melakukan reservasi online sekarang. Pembatalan gratis s.d. 24 jam sebelum check-in.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('rooms') }}" class="px-6 py-3 rounded-xl bg-white text-slate-900 font-bold text-sm hover:bg-slate-100 shadow transition">
                    Pesan Kamar Sekarang
                </a>
                <a href="{{ route('contact') }}" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-sm border border-white/20 transition">
                    Hubungi Resepsionis
                </a>
            </div>
        </div>
        <div class="hidden lg:block absolute right-12 -bottom-10 opacity-15 text-[240px] text-white">
            <i class="fa-solid fa-hotel"></i>
        </div>
    </div>
</section>
@endsection
