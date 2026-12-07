<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Wikrama Hotel')</title>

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
    </style>
    @yield('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col flex-shrink-0">
            <!-- Brand -->
            <div class="h-20 px-6 flex items-center gap-3 border-b border-slate-800">
                <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-md">
                    <i class="fa-solid fa-hotel text-lg"></i>
                </div>
                <div>
                    <span class="block text-base font-bold text-white leading-none">Wikrama Hotel</span>
                    <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-semibold bg-brand-500/20 text-brand-300 rounded uppercase tracking-wider">Admin Panel</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-gauge-high w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>

                <div class="pt-4 pb-2 px-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    Manajemen Hotel
                </div>

                <!-- CRUD Kategori Kamar -->
                <a href="{{ route('admin.room-types.index') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.room-types*') ? 'bg-brand-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-layer-group w-5 text-center"></i>
                        <span>Kategori Kamar</span>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ request()->routeIs('admin.room-types*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400' }}">
                        {{ \App\Models\RoomType::count() }}
                    </span>
                </a>

                <!-- CRUD Kamar -->
                <a href="{{ route('admin.rooms.index') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.rooms*') ? 'bg-brand-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-door-closed w-5 text-center"></i>
                        <span>Data Kamar</span>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ request()->routeIs('admin.rooms*') ? 'bg-white/20 text-white' : 'bg-slate-800 text-slate-400' }}">
                        {{ \App\Models\Room::count() }}
                    </span>
                </a>

                <div class="pt-4 pb-2 px-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    Transaksi & Akun
                </div>

                <!-- Data Booking -->
                <a href="{{ route('admin.bookings.index') }}" 
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.bookings*') ? 'bg-brand-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-calendar-check w-5 text-center"></i>
                        <span>Data Booking</span>
                    </div>
                    @php $pendingCount = \App\Models\Booking::where('status', 'Pending')->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-amber-500 text-white font-bold">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <!-- Data Pengguna -->
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.users*') ? 'bg-brand-600 text-white shadow-sm' : 'hover:bg-slate-800 text-slate-400 hover:text-slate-200' }}">
                    <i class="fa-solid fa-users w-5 text-center"></i>
                    <span>Data Pengguna</span>
                </a>

                <div class="pt-4 pb-2 px-3 text-[11px] font-bold tracking-wider text-slate-400 uppercase">
                    Sistem
                </div>

                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-800 text-slate-400 hover:text-slate-200 transition">
                    <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center"></i>
                    <span>Lihat Website</span>
                </a>
            </nav>

            <!-- User Info / Logout -->
            <div class="p-4 border-t border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-brand-400 flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email ?? '' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 text-slate-400 hover:text-rose-400 hover:bg-slate-800 rounded-lg transition" title="Logout">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-20 bg-white border-b border-slate-200 px-8 flex items-center justify-between shadow-sm sticky top-0 z-40">
                <div>
                    <h1 class="text-xl font-bold text-slate-900">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-500 mt-0.5">@yield('page-subtitle', 'Panel kendali administrasi Wikrama Hotel')</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-xs px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Admin Aktif
                    </span>
                    <a href="{{ route('home') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-800 bg-brand-50 px-3.5 py-2 rounded-lg border border-brand-200 transition flex items-center gap-2">
                        <i class="fa-solid fa-eye"></i> Tinjau Publik
                    </a>
                </div>
            </header>

            <!-- Alerts -->
            <div class="px-8 pt-6">
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                            <span class="text-sm font-medium">{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm mb-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-rose-600 text-lg"></i>
                            <span class="text-sm font-medium">{{ session('error') }}</span>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="flex-1 px-8 pb-12 pt-2">
                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
