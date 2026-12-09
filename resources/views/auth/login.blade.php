
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Wikrama Hotel</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#0f4c81',
                            800: '#134e70',
                            900: '#0b2e42',
                            950: '#061d2b',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .login-background {
            background-image:
                linear-gradient(
                    to top,
                    rgba(6, 29, 43, 0.75),
                    rgba(11, 46, 66, 0.60),
                    rgba(19, 78, 112, 0.40)
                ),
                url("{{ asset('hotel.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>

<body class="bg-gray-50 text-slate-800 min-h-screen flex">

    <!-- LEFT BRAND COLUMN -->
    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden flex-col justify-between p-12 text-white login-background">

        <!-- Background Overlay -->
        <div class="absolute inset-0 bg-slate-950/10"></div>

        <!-- LOGO WIKRAMA HOTEL -->
        <div class="relative z-10 flex items-center gap-3">

            <a href="{{ route('home') }}" class="flex items-center gap-3">

                <!-- Logo -->
                <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-white text-2xl font-bold">
                    W
                </div>

                <!-- Brand Name -->
                <div>
                    <h2 class="text-2xl font-bold text-white leading-none">
                        Wikrama Hotel
                    </h2>

                    <p class="text-sm text-brand-200 mt-1">
                        Sistem Reservasi Online
                    </p>
                </div>

            </a>

        </div>

        <!-- EMPTY CENTER -->
        <div class="flex-1"></div>

        <!-- FOOTER -->
        <div class="relative z-10 text-sm text-white/90">
            © {{ date('Y') }} Wikrama Hotel — SMK Wikrama Bogor
        </div>

    </div>


    <!-- RIGHT FORM COLUMN -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12">

        <div class="w-full max-w-md bg-white rounded-3xl p-8 sm:p-10 shadow-xl border border-gray-100">

            <!-- HEADER -->
            <div class="mb-8">

                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Masuk Akun
                </h2>

                <p class="text-sm text-slate-500 mt-2">
                    Masukkan kredensial Anda untuk melanjutkan
                </p>

            </div>


            <!-- SUCCESS NOTIFICATION -->
            @if(session('success'))
                <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl">
                    {{ session('success') }}
                </div>
            @endif


            <!-- ERROR NOTIFICATION -->
            @if(session('error'))
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl">
                    {{ session('error') }}
                </div>
            @endif


            <!-- LOGIN FORM -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">

                @csrf

                <!-- EMAIL -->
                <div>

                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                        Email <span class="text-rose-500">*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="contoh@email.com"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition @error('email') border-rose-400 bg-rose-50/30 @enderror"
                    >

                    @error('email')
                        <p class="text-xs text-rose-500 mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- PASSWORD -->
                <div>

                    <div class="flex items-center justify-between mb-2">

                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Password <span class="text-rose-500">*</span>
                        </label>

                        <a
                            href="#"
                            onclick="alert('Untuk demo, silakan gunakan password: password123')"
                            class="text-xs font-semibold text-brand-600 hover:text-brand-800 transition"
                        >
                            Lupa password?
                        </a>

                    </div>

                    <div class="relative">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            placeholder="Masukkan password"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:border-transparent text-sm transition pr-11 @error('password') border-rose-400 bg-rose-50/30 @enderror"
                        >

                        <button
                            type="button"
                            onclick="togglePasswordVisibility('password', this)"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>

                    </div>

                    @error('password')
                        <p class="text-xs text-rose-500 mt-1.5">
                            {{ $message }}
                        </p>
                    @enderror

                </div>


                <!-- REMEMBER ME -->
                <div class="flex items-center">

                    <label class="flex items-center gap-2 cursor-pointer text-sm text-slate-600">

                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded text-brand-700 focus:ring-brand-600 border-gray-300"
                        >

                        <span>Ingat saya selama 30 hari</span>

                    </label>

                </div>


                <!-- SUBMIT BUTTON -->
                <button
                    type="submit"
                    class="w-full py-3.5 px-6 rounded-xl bg-brand-800 hover:bg-brand-900 text-white font-bold text-sm shadow-md hover:shadow-lg transition flex items-center justify-center gap-2"
                >

                    <span>Masuk</span>

                    <i class="fa-solid fa-arrow-right"></i>

                </button>

            </form>


            <!-- REGISTER LINK -->
            <div class="mt-8 pt-6 border-t border-gray-100 text-center">

                <p class="text-sm text-slate-500">

                    Belum punya akun?

                    <a
                        href="{{ route('register') }}"
                        class="font-bold text-brand-700 hover:text-brand-900 transition"
                    >
                        Daftar sekarang
                    </a>

                </p>

            </div>


            <!-- BACK TO HOME -->
            <div class="mt-4 text-center">

                <a
                    href="{{ route('home') }}"
                    class="text-xs text-slate-400 hover:text-slate-600 transition flex items-center justify-center gap-1.5"
                >

                    <i class="fa-solid fa-arrow-left"></i>

                    Kembali ke Beranda

                </a>

            </div>

        </div>

    </div>


    <!-- PASSWORD VISIBILITY -->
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
