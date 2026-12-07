@extends('layouts.app')

@section('title', 'Tentang Kami - Wikrama Hotel')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center max-w-2xl mx-auto mb-16">
        <span class="text-xs font-bold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">Tentang Kami</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-3">Wikrama Hotel Bogor</h1>
        <p class="text-sm text-slate-500 mt-2">Mendedikasikan kenyamanan penginapan bintang dengan keramahtamahan khas Bogor.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-20">
        <div class="h-96 rounded-3xl overflow-hidden shadow-lg">
            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80" alt="Hotel View" class="w-full h-full object-cover">
        </div>
        <div class="space-y-6">
            <h2 class="text-2xl font-extrabold text-slate-900">Hospitality & Edukasi Berkualitas</h2>
            <p class="text-sm text-slate-600 leading-relaxed">
                Wikrama Hotel merupakan bagian dari unit fasilitas unggulan SMK Wikrama Bogor yang memadukan standar industri perhotelan profesional dengan pembinaan talenta muda di bidang hospitality dan teknologi informasi.
            </p>
            <p class="text-sm text-slate-600 leading-relaxed">
                Terletak strategis di kawasan Bogor Timur, dekat dengan akses tol Jagorawi dan berbagai destinasi wisata Puncak serta Kota Bogor, Wikrama Hotel menjadi pilihan tepat untuk perjalanan dinas, transit, maupun liburan keluarga.
            </p>
            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-100 text-center">
                <div>
                    <div class="text-2xl font-extrabold text-brand-700">5+</div>
                    <div class="text-xs text-slate-400 mt-1">Tahun Pengalaman</div>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-brand-700">50+</div>
                    <div class="text-xs text-slate-400 mt-1">Kamar Pilihan</div>
                </div>
                <div>
                    <div class="text-2xl font-extrabold text-brand-700">100%</div>
                    <div class="text-xs text-slate-400 mt-1">Kepuasan Tamu</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
