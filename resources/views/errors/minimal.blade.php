<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | KETECH</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F3F6FA] text-[#071A35] antialiased font-sans">

    <main class="relative min-h-screen flex items-center justify-center px-5 py-12 overflow-hidden" role="main">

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
        <div class="relative z-10 w-full max-w-2xl">

            {{-- Logo --}}
            <div class="flex justify-center mb-10">
                <a href="/" class="inline-flex items-center gap-3 group">

                    <div
                        class="w-12 h-12 flex items-center justify-center rounded-xl bg-[#071A35] text-white shadow-lg group-hover:bg-[#0756B5] transition-colors duration-300">
                        <span class="text-xl font-black">K</span>
                    </div>

                    <span class="text-2xl font-extrabold tracking-tight text-[#071A35]">
                        KETECH<span class="text-[#009FFF]">.</span>
                    </span>

                </a>
            </div>

            {{-- Error card --}}
            <div
                class="bg-white/95 backdrop-blur-xl rounded-3xl px-6 py-10 sm:px-10 sm:py-12 border border-white shadow-[0_20px_60px_rgba(7,26,53,0.08)]">

                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">

                    {{-- HTTP Code --}}
                    <div class="shrink-0">

                        <div class="w-24 h-24 rounded-2xl bg-[#009FFF]/10 flex items-center justify-center">

                            <span class="text-3xl font-black tracking-tight text-[#0756B5]">
                                @yield('code')
                            </span>

                        </div>

                    </div>

                    {{-- Error message --}}
                    <div class="flex-1 text-center sm:text-left">

                        <div
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#FF8500]/10 text-[#FF8500] text-xs font-bold uppercase tracking-wider mb-4">

                            <span class="w-1.5 h-1.5 rounded-full bg-[#FF8500]"></span>

                            Message système

                        </div>

                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#071A35] leading-snug">
                            @yield('message')
                        </h1>

                        <p class="mt-3 text-sm text-slate-500 leading-relaxed">
                            La page demandée n'est pas disponible ou une erreur empêche son affichage.
                            Veuillez réessayer ou retourner à l'accueil.
                        </p>

                    </div>

                </div>

                {{-- Divider --}}
                <div class="border-t border-slate-100 my-8"></div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

                    <p class="text-xs text-slate-400">
                        Code HTTP : @yield('code')
                    </p>

                    <a href="/"
                        class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-6 py-3 rounded-xl bg-[#0756B5] hover:bg-[#009FFF] text-white text-sm font-semibold shadow-lg shadow-[#0756B5]/15 transition-all duration-300">

                        Retour à l'accueil

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />

                        </svg>

                    </a>

                </div>

            </div>

            {{-- Footer --}}
            <footer class="mt-8 text-center">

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
