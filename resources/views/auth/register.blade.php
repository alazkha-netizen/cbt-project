<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Baru - Wikrama Hotel</title>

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
        <div class="absolute inset-0 bg-cover bg-center opacity-30 mix-blend-overlay" style="background-image: url('https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1400&q=80')"></div>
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
        <div class="relative z-10 max-w-md my-auto py-8">
            <h1 class="text-4xl font-extrabold text-white leading-tight mb-4">
                Bergabung dengan kami
            </h1>
            <p class="text-brand-100 text-sm leading-relaxed mb-8">
                Buat akun gratis dan nikmati kemudahan booking kamar hotel kapan saja dan di mana saja.
            </p>

            <div class="space-y-4">
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-amber-300">
                        ⚡
                    </span>
                    <span>Booking cepat & mudah</span>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-emerald-300">
                        📱
                    </span>
                    <span>Konfirmasi instan via email</span>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-sky-300">
                        💳
                    </span>
                    <span>Berbagai pilihan pembayaran</span>
                </div>
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur px-4 py-3 rounded-xl border border-white/10 text-sm">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-purple-300">
                        📊
                    </span>
                    <span>Pantau status booking real-time</span>
                </div>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="relative z-10 text-xs text-brand-200">
            © {{ date('Y') }} Wikrama Hotel — SMK Wikrama Bogor
        </div>
    </div>

    <!-- Right Form Column -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 overflow-y-auto">
        <div class="w-full max-w-md bg-white rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100 my-auto">

            <div class="mb-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Buat Akun Baru</h2>
                <p class="text-sm text-slate-500 mt-1">Isi data diri Anda untuk mendaftar</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           placeholder="Masukkan nama lengkap"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition @error('name') border-rose-400 bg-rose-50/30 @enderror">
                    @error('name')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           placeholder="contoh@email.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition @error('email') border-rose-400 bg-rose-50/30 @enderror">
                    @error('email')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor HP -->
                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nomor HP <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                           placeholder="+62 812-3456-7890"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition @error('phone') border-rose-400 bg-rose-50/30 @enderror">
                    @error('phone')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Password <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required
                               placeholder="Minimal 8 karakter"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition pr-11 @error('password') border-rose-400 bg-rose-50/30 @enderror">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Konfirmasi Password <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           placeholder="Ulangi password Anda"
                           class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition">
                </div>

                <!-- Terms and Conditions -->
                <div class="pt-1">
                    <label class="flex items-start gap-2.5 cursor-pointer text-xs text-slate-600 leading-normal">
                        <input type="checkbox" name="terms" value="1" required class="w-4 h-4 mt-0.5 rounded text-brand-700 focus:ring-brand-600 border-gray-300">
                        <span>Saya menyetujui <span class="font-bold text-slate-800">Syarat & Ketentuan</span> serta <span class="font-bold text-slate-800">Kebijakan Privasi</span> Wikrama Hotel</span>
                    </label>
                    @error('terms')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 mt-4">
                    <span>Daftar Sekarang</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center">
                <p class="text-sm text-slate-500">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:text-brand-900 transition">
                        Masuk disini
                    </a>
                </p>
            </div>

            <div class="mt-3 text-center">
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
