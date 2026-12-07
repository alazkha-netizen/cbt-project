<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Wikrama Hotel</title>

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-slate-800 min-h-screen flex">

    <!-- Left Brand Column -->
    <div class="hidden lg:flex lg:w-1/2 relative bg-brand-900 overflow-hidden flex-col justify-between p-12 text-white">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 bg-cover bg-center opacity-30 mix-blend-overlay" style="background-image: url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&q=80')"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-900/80 to-brand-800/90"></div>

        <!-- Top Logo -->
        <div class="relative z-10 flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-white text-xl font-bold">
                    W
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white leading-none">Wikrama Hotel</h2>
                    <p class="text-xs text-brand-200 mt-0.5">Sistem Reservasi Online</p>
                </div>
            </a>
        </div>

        <!-- Center Content -->
        <div class="relative z-10 max-w-md my-auto py-12">
            <h1 class="text-4xl font-extrabold text-white leading-tight mb-4">
                Selamat datang kembali!
            </h1>
            <p class="text-brand-100 text-sm leading-relaxed mb-8">
                Masuk ke akun Anda untuk mengelola pemesanan kamar dan menikmati layanan eksklusif Wikrama Hotel.
            </p>

            <div class="space-y-4">
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-amber-300">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <span>Keamanan data terjamin</span>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-emerald-300">
                        <i class="fa-solid fa-list-check"></i>
                    </span>
                    <span>Kelola booking dengan mudah</span>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-sky-300">
                        <i class="fa-solid fa-gift"></i>
                    </span>
                    <span>Dapatkan penawaran eksklusif</span>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="relative z-10 text-xs text-brand-200">
            © {{ date('Y') }} Wikrama Hotel — SMK Wikrama Bogor
        </div>
    </div>

    <!-- Right Form Column -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-md bg-white rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100">

            <div class="mb-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Masuk Akun</h2>
                <p class="text-sm text-slate-500 mt-1">Masukkan kredensial Anda untuk melanjutkan</p>
            </div>


            @if(session('success'))
                <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           placeholder="contoh@email.com"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition @error('email') border-rose-400 bg-rose-50/30 @enderror">
                    @error('email')
                        <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Password <span class="text-rose-500">*</span>
                        </label>
                        <a href="#" onclick="alert('Untuk demo, silakan gunakan password: password123')" class="text-xs font-semibold text-brand-600 hover:text-brand-800 transition">
                            Lupa password?
                        </a>
                    </div>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               placeholder="Masukkan password"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition pr-11 @error('password') border-rose-400 bg-rose-50/30 @enderror">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-500 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-brand-700 focus:ring-brand-600 border-gray-300">
                        <span>Ingat saya selama 30 hari</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2">
                    <span>Masuk</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-slate-500">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-brand-700 hover:text-brand-900 transition">
                        Daftar sekarang
                    </a>
                </p>
            </div>

            <div class="mt-4 text-center">
                <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-slate-600 transition flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
