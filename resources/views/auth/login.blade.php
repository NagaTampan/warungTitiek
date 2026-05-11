<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - warungTitiek</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
</head>

<body class="bg-white font-sans overflow-x-hidden">

    <div class="flex min-h-screen">
        <!-- Left Side: Illustration (Desktop Only) -->
        <div class="hidden lg:flex w-1/2 relative overflow-hidden bg-emerald-950">
            <img src="/images/login_illustration.png" alt="Botanical Illustration"
                class="absolute inset-0 w-full h-full object-cover opacity-80 scale-105" id="hero-img">
            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/80 via-transparent to-transparent"></div>

            <div class="relative z-10 p-16 flex flex-col justify-end h-full text-white max-w-xl">
                <div
                    class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-8 border border-white/20">
                    <i data-lucide="waves" class="w-10 h-10"></i>
                </div>
                <h1 class="text-6xl font-black tracking-tighter leading-none mb-6">warungTitiek</h1>
                <p class="text-3xl font-black tracking-tight mb-6">Kelola Warung Anda dengan Sentuhan Mewah.</p>
                <p class="text-white/60 text-lg font-medium leading-relaxed mb-12">Sistem manajemen modern yang
                    dirancang khusus untuk kenyamanan pemilik warteg generasi baru.</p>

                <div
                    class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md px-6 py-3 rounded-full border border-white/10 self-start">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                    <span class="text-sm font-bold tracking-widest uppercase">Sistem Aktif & Aman</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 md:p-16">
            <div class="w-full max-w-md" id="login-container">
                <div class="md:hidden flex items-center gap-3 mb-12">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white">
                        <i data-lucide="waves" class="w-6 h-6"></i>
                    </div>
                    <span class="text-xl font-black text-primary uppercase">warungTitiek</span>
                </div>

                <div class="mb-10">
                    <h2 class="text-4xl font-black text-gray-900 tracking-tight mb-3">Selamat Datang, Silakan Masuk</h2>
                    <p class="text-gray-500 font-medium">Akses dashboard Warung Ibu untuk memantau laporan harian.</p>
                </div>

                @if (session('error'))
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl">
                        <p class="font-bold">Error</p>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <!-- Email / WhatsApp -->
                    <div>
                        <label for="email"
                            class="block text-sm font-black text-gray-900 uppercase tracking-widest mb-2">Nomor WhatsApp
                            atau Email</label>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-primary transition-colors">
                                <i data-lucide="at-sign" class="w-5 h-5"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                class="block w-full pl-14 pr-5 py-5 bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-bold text-lg text-gray-900 placeholder:text-gray-300"
                                placeholder="Contoh: 08123456789">
                        </div>
                        @if ($errors->has('email'))
                            <p class="mt-2 text-sm font-bold text-danger">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password"
                                class="block text-sm font-black text-gray-900 uppercase tracking-widest">Kata
                                Sandi</label>
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-black text-primary uppercase tracking-widest hover:underline">Lupa
                                Sandi?</a>
                        </div>
                        <div class="relative group">
                            <div
                                class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-primary transition-colors">
                                <i data-lucide="lock" class="w-5 h-5"></i>
                            </div>
                            <input id="password" type="password" name="password" required
                                class="block w-full pl-14 pr-5 py-5 bg-gray-50 border-gray-100 rounded-2xl focus:bg-white focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-bold text-lg text-gray-900 placeholder:text-gray-300"
                                placeholder="********">
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <input type="checkbox" name="remember" checked
                            class="w-6 h-6 rounded-lg border-gray-200 text-primary focus:ring-primary/20 transition-all">
                        <span class="text-sm font-bold text-gray-500 group-hover:text-gray-900 transition-colors">Tetap
                            Masuk di Perangkat Ini</span>
                    </label>

                    <button type="submit"
                        class="w-full bg-primary text-white py-5 rounded-2xl font-black uppercase tracking-widest text-lg shadow-xl shadow-primary/30 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3 group">
                        Masuk Sekarang
                        <i data-lucide="arrow-right" class="w-6 h-6 group-hover:translate-x-2 transition-transform"></i>
                    </button>
                </form>

                <div class="relative py-10">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-xs font-black uppercase tracking-[0.2em]">
                        <span class="bg-white px-6 text-gray-500">Atau masuk dengan</span>
                    </div>
                </div>

                <div class="mt-2">
                    <a href="{{ route('auth.google') }}"
                        class="w-full flex items-center justify-center gap-4 py-5 bg-gray-50 border-2 border-gray-200 rounded-2xl font-bold text-gray-700 hover:bg-gray-100 transition-all shadow-sm group">
                        <svg class="w-6 h-6" viewBox="0 0 24 24">
                            <path
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                fill="#4285F4" />
                            <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                fill="#34A853" />
                            <path
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                                fill="#FBBC05" />
                            <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                fill="#EA4335" />
                        </svg>
                        <span class="text-lg">Masuk dengan Google</span>
                    </a>
                </div>

                <div class="mt-16 space-y-4">
                    <p class="text-center text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-6">Kesulitan
                        masuk? Hubungi bantuan:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="#"
                            class="flex items-center justify-center gap-3 py-4 bg-gray-50 rounded-2xl text-gray-700 font-bold text-sm hover:bg-gray-100 transition-colors border border-gray-100">
                            <i data-lucide="phone" class="w-4 h-4 text-emerald-500"></i> Admin WhatsApp
                        </a>
                        <a href="#"
                            class="flex items-center justify-center gap-3 py-4 bg-gray-50 rounded-2xl text-gray-700 font-bold text-sm hover:bg-gray-100 transition-colors border border-gray-100">
                            <i data-lucide="mail" class="w-4 h-4 text-blue-500"></i> Email Support
                        </a>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        gsap.from("#login-container > *", {
            y: 40,
            opacity: 0,
            duration: 1,
            stagger: 0.1,
            ease: "power4.out"
        });

        gsap.from("#hero-img", {
            scale: 1.2,
            duration: 2.5,
            ease: "power2.out"
        });
    </script>
</body>

</html>