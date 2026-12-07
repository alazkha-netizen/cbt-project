
<!-- Header / Navbar -->
<header class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">

            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-brand-700 flex items-center justify-center text-white shadow-md group-hover:bg-brand-800 transition">
                    <i class="fa-solid fa-hotel text-xl"></i>
                </div>
                <div>
                    <span class="block text-xl font-bold tracking-tight text-slate-900 group-hover:text-brand-700 transition leading-none">Wikrama</span>
                    <span class="block text-xs font-semibold text-brand-600 tracking-wider uppercase mt-0.5">Hotel Bogor</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand-700 font-bold' : 'hover:text-brand-700' }} transition">Home</a>
                <a href="{{ route('rooms') }}" class="{{ request()->routeIs('rooms*') ? 'text-brand-700 font-bold' : 'hover:text-brand-700' }} transition">Kamar</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-brand-700 font-bold' : 'hover:text-brand-700' }} transition">Tentang Kami</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-brand-700 font-bold' : 'hover:text-brand-700' }} transition">Kontak</a>
            </nav>

            <!-- Auth Buttons -->
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('profile.index') }}"
                       class="flex items-center gap-2 px-3 py-2 rounded-lg transition
                       {{ auth()->user()->isAdmin() ? 'bg-amber-50 hover:bg-amber-100' : 'bg-brand-50 hover:bg-brand-100' }}">

                        @if(auth()->user()->profile_photo)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                 alt="Foto Profil"
                                 class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm">
                        @else
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold
                                {{ auth()->user()->isAdmin() ? 'bg-amber-600' : 'bg-brand-700' }}">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="hidden sm:block text-left">
                            <span class="block text-sm font-semibold
                                {{ auth()->user()->isAdmin() ? 'text-amber-700' : 'text-brand-700' }}">
                                {{ Str::limit(auth()->user()->name, 14) }}
                            </span>

                            <span class="block text-xs text-slate-500">
                                {{ auth()->user()->isAdmin() ? 'Administrator' : 'User' }}
                            </span>
                        </div>
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-4 py-2 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-lg shadow-sm transition flex items-center gap-2">
                            <i class="fa-solid fa-gauge-high"></i> Admin Panel
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="px-4 py-2 text-sm font-semibold text-brand-700 bg-brand-50 hover:bg-brand-100 rounded-lg transition">
                            Dashboard
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition" title="Logout">
                            <i class="fa-solid fa-arrow-right-from-bracket text-base"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-brand-700 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-semibold text-white bg-brand-800 hover:bg-brand-900 rounded-lg shadow-sm hover:shadow transition">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>
