<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Wikrama Hotel - Hotel Terbaik di Bogor')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#0f4c81',
                            800: '#134e70',
                            900: '#0b2e42',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .hero-pattern {
            background: linear-gradient(180deg, rgba(11, 46, 66, 0.75) 0%, rgba(15, 76, 129, 0.85) 100%);
        }
    </style>
    @yield('styles')
</head>
<body class="bg-gray-50 text-slate-800 flex flex-col min-h-screen">

    <x-navbar />

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600 text-lg"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white mt-20 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Col 1 -->
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow">
                            <i class="fa-solid fa-hotel text-lg"></i>
                        </div>
                        <div>
                            <span class="block text-lg font-bold text-white leading-none">Wikrama</span>
                            <span class="block text-xs font-semibold text-brand-400 uppercase mt-0.5">Hotel Bogor</span>
                        </div>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed mb-4">
                        Pengalaman menginap berkelas di jantung kota Bogor. Kenyamanan istimewa dengan fasilitas modern dan pelayanan sepenuh hati.
                    </p>
                    <div class="flex items-center gap-3 text-slate-400">
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-brand-600 hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-brand-600 hover:text-white transition"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center hover:bg-brand-600 hover:text-white transition"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Col 2 -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-slate-200 mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('rooms') }}" class="hover:text-white transition">Daftar Kamar</a></li>
                        <li><a href="{{ route('booking.create') }}" class="hover:text-white transition">Form Pemesanan</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Kontak & Lokasi</a></li>
                    </ul>
                </div>

                <!-- Col 3 -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-slate-200 mb-4">Tipe Kamar</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('rooms', ['type' => 'Standard']) }}" class="hover:text-white transition">Standard Room</a></li>
                        <li><a href="{{ route('rooms', ['type' => 'Deluxe']) }}" class="hover:text-white transition">Deluxe Room</a></li>
                        <li><a href="{{ route('rooms', ['type' => 'Family']) }}" class="hover:text-white transition">Family Room</a></li>
                        <li><a href="{{ route('rooms', ['type' => 'Suite']) }}" class="hover:text-white transition">Executive Suite</a></li>
                    </ul>
                </div>

                <!-- Col 4 -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-slate-200 mb-4">Kontak Hotel</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <i class="fa-solid fa-location-dot text-brand-400 mt-1"></i>
                            <span>Jl. Raya Wangun No. 21, Sindangsari, Bogor Timur, Kota Bogor, Jawa Barat 16146</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-phone text-brand-400"></i>
                            <span>(0251) 8600-600 / 0812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-envelope text-brand-400"></i>
                            <span>hotel@wikrama.sch.id</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-slate-800 text-center text-xs text-slate-400">
                <p>© {{ date('Y') }} Wikrama Hotel — SMK Wikrama Bogor. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
