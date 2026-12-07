@extends('layouts.app')

@section('title', 'Kontak & Lokasi - Wikrama Hotel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center max-w-2xl mx-auto mb-16">
        <span class="text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Hubungi Kami</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3">Kontak & Lokasi Hotel</h1>
        <p class="text-sm text-slate-500 mt-2">Tim resepsionis dan customer service kami siap membantu Anda 24 jam sehari.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Contact Information Cards -->
        <div class="space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1">Alamat Hotel</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Jl. Raya Wangun No. 21, Sindangsari, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16146
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-phone"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1">Telepon & WhatsApp</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Resepsionis: (0251) 8600-600<br>
                        WhatsApp: +62 812-3456-7890
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-700 flex items-center justify-center text-xl flex-shrink-0">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1">Email Resmi</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        hotel@wikrama.sch.id<br>
                        reservasi@wikrama.sch.id
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-8 sm:p-10 border border-gray-100 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900 mb-6">Kirim Pesan / Pertanyaan</h3>
            <form onsubmit="event.preventDefault(); alert('Terima kasih! Pesan Anda telah terkirim ke customer care Wikrama Hotel.');" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Anda</label>
                        <input type="text" required placeholder="Budi Santoso" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Email Anda</label>
                        <input type="email" required placeholder="budi@gmail.com" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Subjek</label>
                    <input type="text" required placeholder="Pertanyaan tentang reservasi grup / acara" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Pesan Anda</label>
                    <textarea rows="4" required placeholder="Tuliskan pesan atau pertanyaan Anda di sini..." class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 text-sm"></textarea>
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm transition shadow">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
