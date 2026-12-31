<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $code ?? 'Erreur' }} - {{ $title ?? config('app.name', 'Laravel') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/12_favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ========================================
        SCROLLBAR PERSONNALISÉE - BHEZPRO
        ======================================== */

        /* Chrome, Edge, Safari */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        /* Fond de la scrollbar */
        ::-webkit-scrollbar-track {
            background: #F3F6FA;
            border-radius: 10px;
        }

        /* Curseur */
        ::-webkit-scrollbar-thumb {
            background: #009FFF;
            border-radius: 10px;
            border: 2px solid #F3F6FA;
        }

        /* Survol du curseur */
        ::-webkit-scrollbar-thumb:hover {
            background: #0756B5;
        }

        /* Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: #009FFF #F3F6FA;
        }

        /* Scrollbar horizontale */
        ::-webkit-scrollbar:horizontal {
            height: 8px;
        }
    </style>
</head>

<body class="min-h-screen bg-[#F3F6FA] text-[#071A35] antialiased font-sans">

    <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-12 overflow-hidden">

        {{-- Décorations d'arrière-plan --}}
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-[#009FFF]/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-[#FF8500]/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <div class="absolute inset-0 opacity-30 pointer-events-none"
            style="background-image: radial-gradient(#0756B5 0.7px, transparent 0.7px); background-size: 24px 24px;">
        </div>

        {{-- Contenu principal --}}
        <div class="relative z-10 w-full max-w-lg">

            {{-- Logo --}}
            <div class="flex justify-center mb-8">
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

            {{-- Carte d'erreur --}}
            <div
                class="bg-white/95 backdrop-blur-xl px-6 py-10 sm:px-10 rounded-2xl border border-white shadow-[0_20px_60px_rgba(7,26,53,0.08)] text-center">

                {{-- Illustration / Code HTTP --}}
                <div class="relative flex justify-center mb-7">

                    <div class="w-24 h-24 rounded-3xl bg-[#009FFF]/10 flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-[#009FFF]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">

                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m0 3h.008v.008H12v-.008ZM10.29 3.86 1.82 18.15A1.875 1.875 0 0 0 3.43 21h17.14a1.875 1.875 0 0 0 1.61-2.85L13.71 3.86a1.875 1.875 0 0 0-3.42 0Z" />

                        </svg>

                    </div>

                </div>

                {{-- Badge HTTP --}}
                <span
                    class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase bg-[#009FFF]/10 text-[#0756B5] border border-[#009FFF]/15 mb-5">
                    Erreur {{ $code ?? 'HTTP' }}
                </span>

                {{-- Titre --}}
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#071A35] mb-4">
                    {{ $title ?? 'Une erreur est survenue' }}
                </h1>

                {{-- Description --}}
                <p class="text-sm sm:text-base text-slate-500 leading-relaxed mb-9 max-w-sm mx-auto">
                    {{ $message ?? 'Désolé, nous ne parvenons pas à traiter votre demande pour le moment.' }}
                </p>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row gap-3 justify-center">

                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : url('/') }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 text-sm font-semibold text-[#071A35] bg-[#F3F6FA] hover:bg-slate-200 rounded-xl transition-all duration-300">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18" />

                        </svg>

                        Page précédente
                    </a>

                    <a href="{{ auth()->check() ? url('/dashboard') : url('/') }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 text-sm font-semibold text-white bg-[#0756B5] hover:bg-[#009FFF] rounded-xl shadow-lg shadow-[#0756B5]/15 transition-all duration-300">

                        Retour à l'accueil

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />

                        </svg>

                    </a>

                </div>

            </div>

            {{-- Footer --}}
            <div class="mt-8 text-center">
                <p class="text-xs text-slate-400">
                    &copy; {{ date('Y') }} KETECH. Tous droits réservés.
                </p>

                <p class="text-xs text-slate-400 mt-1">
                    Technologie · Innovation · Performance
                </p>
            </div>

        </div>
    </div>

</body>


</html>
