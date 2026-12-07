@extends('layouts.app')

@section('title', 'Daftar Kamar - Wikrama Hotel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    <!-- Header Section (Matching Screenshot) -->
    <div class="text-center max-w-2xl mx-auto mb-10">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Daftar Kamar</h1>
        <p class="text-sm sm:text-base text-slate-500 mt-2">Temukan kamar yang sesuai dengan kebutuhan Anda</p>
    </div>

    <!-- Search Input (Matching Screenshot) -->
    <div class="max-w-3xl mx-auto mb-8">
        <form method="GET" action="{{ route('rooms') }}">
            <input type="hidden" name="type" value="{{ $type ?? 'Semua' }}">
            <input type="hidden" name="status" value="{{ $status ?? 'Semua' }}">

            <div class="relative flex items-center shadow-sm">
                <i class="fa-solid fa-magnifying-glass absolute left-5 text-slate-400 text-base"></i>
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari nama kamar atau nomor kamar..."
                       class="w-full pl-12 pr-28 py-3.5 bg-white rounded-2xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition shadow-sm">
                <button type="submit" class="absolute right-2 px-5 py-2 bg-brand-800 hover:bg-brand-900 text-white rounded-xl text-xs font-bold transition shadow">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Filter Pills & Results Count (Matching Screenshot) -->
    <div class="flex flex-col lg:flex-row items-center justify-between gap-4 pb-6 border-b border-gray-200 mb-8">
        <!-- Pills -->
        <div class="flex flex-wrap items-center gap-6 w-full lg:w-auto">
            <!-- Filter Tipe -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider mr-1">Tipe:</span>
                <div class="flex flex-wrap gap-1.5">
                    @php
                        $types = ['Semua', 'Standard', 'Deluxe', 'Family', 'Suite'];
                        $currentType = $type ?? 'Semua';
                    @endphp
                    @foreach($types as $t)
                        <a href="{{ route('rooms', array_merge(request()->query(), ['type' => $t])) }}"
                           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentType === $t ? 'bg-brand-800 text-white shadow-sm' : 'bg-white border border-gray-200 text-slate-600 hover:bg-gray-50' }}">
                            {{ $t }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Filter Status -->
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider mr-1">Status:</span>
                <div class="flex flex-wrap gap-1.5">
                    @php
                        $statuses = ['Semua', 'Tersedia', 'Terisi'];
                        $currentStatus = $status ?? 'Semua';
                    @endphp
                    @foreach($statuses as $st)
                        <a href="{{ route('rooms', array_merge(request()->query(), ['status' => $st])) }}"
                           class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $currentStatus === $st ? 'bg-brand-800 text-white shadow-sm' : 'bg-white border border-gray-200 text-slate-600 hover:bg-gray-50' }}">
                            {{ $st }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Count -->
        <div class="text-xs font-semibold text-slate-500 whitespace-nowrap self-end lg:self-auto">
            <span>{{ $rooms->count() }} kamar ditemukan</span>
        </div>
    </div>

    <!-- Rooms Grid (Matching Screenshot) -->
    @if($rooms->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($rooms as $room)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition duration-200 border border-gray-100 flex flex-col group">
                    <!-- Image with Badges -->
                    <div class="relative h-48 bg-slate-100 overflow-hidden">
                        <img src="{{ $room->primary_image_url }}" alt="{{ $room->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        
                        <!-- Room Number Badge (left top) -->
                        <span class="absolute top-3 left-3 bg-black/60 backdrop-blur-md text-white text-xs font-bold px-2.5 py-1 rounded-lg">
                            {{ $room->room_number }}
                        </span>

                        <!-- Status Badge (right top) -->
                        <span class="absolute top-3 right-3 text-xs font-bold px-3 py-1 rounded-lg {{ $room->status === 'Tersedia' ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                            {{ $room->status }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Room Name -->
                            <h3 class="text-base font-bold text-slate-900 group-hover:text-brand-700 transition mb-1.5">
                                {{ $room->name }}
                            </h3>

                            <!-- Type Tag -->
                            <div class="mb-3">
                                <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                                    {{ $room->roomType->name }}
                                </span>
                            </div>

                            <!-- Capacity & Size -->
                            <div class="flex items-center gap-4 text-xs text-slate-500 mb-3">
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-users text-slate-400"></i>
                                    {{ $room->capacity }} tamu
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-ruler-combined text-slate-400"></i>
                                    {{ $room->size_m2 }} m²
                                </span>
                            </div>

                            <!-- Facilities Chips -->
                            <div class="flex flex-wrap gap-1.5 mb-5">
                                @foreach($room->facilities->take(3) as $fac)
                                    <span class="text-[10px] font-medium px-2 py-0.5 bg-gray-100 text-slate-600 rounded">
                                        {{ $fac->name }}
                                    </span>
                                @endforeach
                                @if($room->facilities->count() > 3)
                                    <span class="text-[10px] font-medium px-1.5 py-0.5 bg-gray-100 text-slate-500 rounded">
                                        +{{ $room->facilities->count() - 3 }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Price & Action Button -->
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                            <div>
                                <span class="text-base font-extrabold text-brand-700">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-400 font-normal">/malam</span>
                            </div>

                            @if($room->status === 'Tersedia')
                                <a href="{{ route('rooms.detail', $room->id) }}"
                                   class="px-4 py-2 rounded-xl bg-brand-800 hover:bg-brand-900 text-white text-xs font-bold transition shadow-sm hover:shadow">
                                    Pesan
                                </a>
                            @else
                                <!-- Non-aktif sesuai flowchart: "Tombol 'Penuh' nonaktif (kamar Terisi)" -->
                                <button disabled
                                        class="px-4 py-2 rounded-xl bg-gray-200 text-gray-400 text-xs font-bold cursor-not-allowed">
                                    Penuh
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16 bg-white rounded-3xl border border-gray-100 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-solid fa-hotel"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800 mb-1">Kamar Tidak Ditemukan</h3>
            <p class="text-xs text-slate-500 mb-6 max-w-sm mx-auto">Tidak ada kamar yang sesuai dengan filter pencarian Anda. Coba ubah kata kunci atau filter.</p>
            <a href="{{ route('rooms') }}" class="px-5 py-2.5 rounded-xl bg-brand-800 text-white text-xs font-bold hover:bg-brand-900 transition shadow">
                Reset Semua Filter
            </a>
        </div>
    @endif

</div>
@endsection
