<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>{{ $title ?? 'warungTitiek ' }}</title>

    <meta name="description" content="Sistem Manajemen Warteg Modern & Elegan">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Base Fluidity */
        html,
        body {
            height: auto !important;
            min-height: 100vh;
            overflow-x: hidden !important;
            background-color: #F8FAFC;
        }

        /* Desktop Safe Top Padding (h-20) */
        @media (min-width: 1024px) {
            body {
                padding-top: 80px;
            }
        }

        /* Mobile Safe Viewport Handling */
        @media (max-width: 1023px) {
            body {
                padding-bottom: 140px;
                /* Increased for floating nav */
                padding-top: env(safe-area-inset-top);
            }
        }

        /* Responsive Grid & Card scaling */
        @media (max-width: 640px) {
            .max-w-screen-2xl {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @livewireStyles
</head>

<body class="bg-[#F8FAFC] text-slate-900 font-sans antialiased selection:bg-primary selection:text-white">

    <!-- NAVIGATION (Z-INDEX 500-1000) -->
    <x-navigation />

    <!-- CONTENT -->
    <main class="relative">
        <div class="max-w-screen-2xl mx-auto px-5 sm:px-10 py-10 lg:py-16">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>

</html>