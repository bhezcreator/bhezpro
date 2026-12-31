<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'KETECH') }}</title>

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

<body class="min-h-screen bg-[#F3F6FA] text-[#071A35] antialiased font-sans" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">

        {{-- ==========================================
             MOBILE BACKDROP
        =========================================== --}}
        <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-[#071A35]/50 backdrop-blur-sm lg:hidden" style="display: none;">
        </div>


        {{-- ==========================================
             SIDEBAR
        =========================================== --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-72 bg-[#071A35] text-white flex flex-col
                   transform transition-transform duration-300 ease-in-out
                   lg:static lg:translate-x-0 lg:shrink-0">

            {{-- Logo --}}
            <div class="h-20 flex items-center justify-between px-6 border-b border-white/10">

                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3">

                    <div
                        class="w-10 h-10 rounded-xl bg-[#009FFF] flex items-center justify-center shadow-lg shadow-[#009FFF]/20">
                        <span class="text-xl font-black text-white">B</span>
                    </div>

                    <div>
                        <span class="text-xl font-extrabold tracking-tight">
                            BHEZPRO<span class="text-[#009FFF]">.</span>
                        </span>
                        <p class="text-[10px] uppercase tracking-[0.2em] text-slate-400">
                            Administration
                        </p>
                    </div>

                </a>

                <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white transition"
                    aria-label="Fermer le menu">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>

            </div>




            {{-- Navigation --}}
            <nav class="flex-1 px-4 py-2 space-y-2 overflow-y-auto">

                <p class="px-3 pt-6 mb-4 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">
                    Gestion du site
                </p>

                {{-- Dashboard --}}
                <a href="{{ url('/home') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
        {{ request()->is('home') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-gauge-high w-5 text-center text-lg"></i>
                    <span>Tableau de bord</span>
                </a>

                {{-- Services --}}
                <a href="{{ url('/admin/services') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
        {{ request()->is('admin/services') || request()->is('admin/services/*') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-layer-group w-5 text-center text-lg"></i>
                    <span>Services</span>
                </a>

                {{-- Réalisations --}}
                <a href="{{ route('realisations') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
        {{ request()->routeIs('admin.realisations.*') || request()->routeIs('realisations') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-briefcase w-5 text-center text-lg"></i>
                    <span>Réalisations</span>
                </a>

                {{-- Contacts --}}
                <a href="{{ route('contacts') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
        {{ request()->routeIs('contacts') || request()->routeIs('admin.contacts.*') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-envelope w-5 text-center text-lg"></i>
                    <span>Demandes de contact</span>
                </a>

                {{-- Devis --}}
                <a href="{{ route('devis') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
        {{ request()->routeIs('devis') || request()->routeIs('admin.devis.*') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-file-invoice-dollar w-5 text-center text-lg"></i>
                    <span>Demandes de devis</span>
                </a>

                {{-- Témoignages --}}
                <a href="{{ route('temoignages') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
        {{ request()->routeIs('temoignages') || request()->routeIs('admin.temoignages.*') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-star w-5 text-center text-lg"></i>
                    <span>Témoignages</span>
                </a>

                {{-- FAQ --}}
                <a href="{{ route('faqs') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
        {{ request()->routeIs('faqs') || request()->routeIs('admin.faqs.*') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-circle-question w-5 text-center text-lg"></i>
                    <span>FAQ</span>
                </a>

                {{-- Paramètres --}}
                <a href="{{ route('parametres') }}"
                    class="group flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all duration-200
                    {{ request()->routeIs('parametres') || request()->routeIs('admin.parametres.*') ? 'bg-[#009FFF] text-white shadow-lg shadow-[#009FFF]/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">

                    <i class="fa-solid fa-gear w-5 text-center text-lg"></i>
                    <span>Paramètres</span>
                </a>

            </nav>

            {{-- Profil & Déconnexion --}}
            <div class="p-4 border-t border-white/10">

                <div class="flex items-center gap-3 px-2 mb-4">

                    <div
                        class="w-10 h-10 shrink-0 rounded-xl bg-[#009FFF]/20 flex items-center justify-center text-[#009FFF] font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-white truncate">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-xs text-slate-400 truncate">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full flex items-center justify-left gap-2 px-4 py-2.5 cursor-pointer text-sm font-semibold text-slate-300 bg-white/5 hover:bg-[#FF8500]/15 hover:text-[#FF8500] transition-all duration-200">

                        <i class="fa-solid fa-right-from-bracket w-4 h-4 text-center"></i>

                        Se déconnecter

                    </button>
                </form>

            </div>

        </aside>


        {{-- ==========================================
             MAIN CONTENT
        =========================================== --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">

            {{-- Topbar --}}
            <header
                class="sticky top-0 z-30 h-20 bg-white/90 backdrop-blur-xl border-b border-[#071A35]/5 flex items-center justify-between px-4 sm:px-6 lg:px-8">

                <div class="flex items-center gap-4">

                    {{-- Mobile menu --}}
                    <button @click="sidebarOpen = true"
                        class="lg:hidden p-2.5 rounded-xl text-[#071A35] hover:bg-[#009FFF]/10 hover:text-[#009FFF] transition"
                        aria-label="Ouvrir le menu">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                    </button>

                    <div>
                        <h1 class="text-lg sm:text-xl font-bold tracking-tight text-[#071A35]">
                            {{ $header ?? 'Tableau de bord' }}
                        </h1>

                        <p class="hidden sm:block text-xs text-slate-400 mt-0.5">
                            Bienvenue dans votre espace d'administration.
                        </p>
                    </div>

                </div>

                {{-- Right side --}}
                <div class="flex items-center gap-3">

                    <span
                        class="hidden sm:inline-flex items-center gap-2 text-xs font-medium text-slate-500 bg-[#F3F6FA] px-3 py-2 rounded-lg">

                        <span class="w-2 h-2 rounded-full bg-[#009FFF]"></span>

                        {{ Auth::user()->getRoleNames()->join(', ') }}

                    </span>

                </div>

            </header>


            {{-- Page content --}}
            <main class="relative flex-1 p-2 sm:p-4 lg:p-6">

                {{-- Background subtle decoration --}}
                <div class="absolute top-0 right-0 w-72 h-72 bg-[#009FFF]/5 rounded-full blur-3xl pointer-events-none">
                </div>

                <div class="relative z-10">

                    {{-- Session status --}}
                    @if (session('status'))
                        <div
                            class="mb-6 flex items-start gap-3 rounded-xl bg-[#009FFF]/5 p-4 text-sm font-medium text-[#0756B5] border border-[#009FFF]/15">

                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m5 13 4 4L19 7" />
                            </svg>

                            {{ session('status') }}

                        </div>
                    @endif

                    {{ $slot }}

                </div>

            </main>


            {{-- Footer --}}
            <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-[#071A35]/5 bg-white/70">

                <p class="text-xs text-slate-400 text-center sm:text-left">
                    © {{ date('Y') }} BHEZPRO. Tous droits réservés.
                </p>

            </footer>

        </div>

    </div>

</body>

</html>
