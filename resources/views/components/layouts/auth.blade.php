<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    <!-- Scripts & Styles Tailwind via Vite -->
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

    <div class="relative min-h-screen flex flex-col items-center justify-center px-4 py-10 overflow-hidden">

        {{-- Décoration arrière-plan --}}
        <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-[#009FFF]/10 blur-3xl pointer-events-none"></div>

        <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-[#FF8500]/10 blur-3xl pointer-events-none">
        </div>

        <div class="absolute inset-0 opacity-30 pointer-events-none"
            style="background-image: radial-gradient(#0756B5 0.7px, transparent 0.7px); background-size: 24px 24px;">
        </div>

        {{-- Contenu --}}
        <div class="relative z-10 w-full sm:max-w-md">

            {{-- Logo --}}
            <div class="mb-8 text-center">
                <a href="/" class="inline-flex items-center gap-3 group">

                    <div
                        class="flex items-center justify-center w-12 h-12 rounded-xl bg-[#071A35] text-white shadow-lg shadow-[#071A35]/15 group-hover:bg-[#0756B5] transition-colors duration-300">
                        <span class="text-xl font-black">K</span>
                    </div>

                    <span class="text-2xl font-extrabold tracking-tight text-[#071A35]">
                        KETECH<span class="text-[#009FFF]">.</span>
                    </span>

                </a>

                <p class="mt-3 text-sm text-slate-500">
                    Espace d'administration sécurisé
                </p>
            </div>

            {{-- Carte formulaire --}}
            <div
                class="bg-white/95 backdrop-blur-xl px-6 py-8 sm:px-8 rounded-2xl border border-white shadow-[0_20px_60px_rgba(7,26,53,0.08)]">

                {{-- Accent supérieur --}}
                <div class="w-12 h-1 rounded-full bg-gradient-to-r from-[#009FFF] to-[#FF8500] mb-7"></div>

                {{-- Notification --}}
                @if (session('status'))
                    <div
                        class="mb-5 rounded-xl bg-[#009FFF]/5 p-4 text-sm font-medium text-[#0756B5] border border-[#009FFF]/20">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Formulaire --}}
                {{ $slot }}

            </div>

            {{-- Footer --}}
            <div class="mt-7 text-center">
                <p class="text-xs text-slate-400">
                    © {{ date('Y') }} KETECH. Tous droits réservés.
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Technologie · Innovation · Performance
                </p>
            </div>

        </div>
    </div>

</body>

</html>
