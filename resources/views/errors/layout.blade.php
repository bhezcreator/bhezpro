<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | KETECH</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F3F6FA] text-[#071A35] antialiased font-sans">

    <main class="relative min-h-screen flex items-center justify-center px-5 py-12 overflow-hidden">

        {{-- Background decorations --}}
        <div
            class="absolute -top-40 -left-40 w-[450px] h-[450px] bg-[#009FFF]/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <div
            class="absolute -bottom-40 -right-40 w-[450px] h-[450px] bg-[#FF8500]/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <div class="absolute inset-0 opacity-30 pointer-events-none"
            style="background-image: radial-gradient(#0756B5 0.7px, transparent 0.7px); background-size: 24px 24px;">
        </div>

        {{-- Main content --}}
        <div class="relative z-10 w-full max-w-2xl text-center">

            {{-- Logo --}}
            <a href="/" class="inline-flex items-center gap-3 mb-10 group">

                <div
                    class="w-12 h-12 flex items-center justify-center rounded-xl bg-[#071A35] text-white shadow-lg group-hover:bg-[#0756B5] transition-colors duration-300">
                    <span class="text-xl font-black">K</span>
                </div>

                <span class="text-2xl font-extrabold tracking-tight text-[#071A35]">
                    KETECH<span class="text-[#009FFF]">.</span>
                </span>

            </a>

            {{-- Content card --}}
            <div
                class="bg-white/95 backdrop-blur-xl rounded-3xl px-6 py-12 sm:px-12 sm:py-16 border border-white shadow-[0_20px_60px_rgba(7,26,53,0.08)]">

                {{-- Accent --}}
                <div class="w-14 h-1 rounded-full bg-gradient-to-r from-[#009FFF] to-[#FF8500] mx-auto mb-8"></div>

                {{-- Message --}}
                <div class="text-xl sm:text-3xl font-bold tracking-tight leading-relaxed text-[#071A35]">
                    @yield('message')
                </div>

                {{-- Back home --}}
                <a href="/"
                    class="inline-flex items-center justify-center gap-2 mt-10 px-6 py-3 rounded-xl bg-[#0756B5] hover:bg-[#009FFF] text-white text-sm font-semibold shadow-lg shadow-[#0756B5]/15 transition-all duration-300">

                    Retour à l'accueil

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">

                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                    </svg>

                </a>

            </div>

            {{-- Footer --}}
            <footer class="mt-8">
                <p class="text-xs text-slate-400">
                    &copy; {{ date('Y') }} KETECH. Tous droits réservés.
                </p>

                <p class="text-xs text-slate-400 mt-1">
                    Technologie · Innovation · Performance
                </p>
            </footer>

        </div>

    </main>

</body>

</html>
