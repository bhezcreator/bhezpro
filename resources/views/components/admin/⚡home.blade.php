<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('components.layouts.app')] class extends Component {
    //
};

?>

<div class="space-y-6">

    {{-- Message de bienvenue --}}
    <div class="relative overflow-hidden bg-white border border-[#071A35]/5 shadow-sm p-6 sm:p-8">

        <div class="relative z-10 max-w-2xl">

            <span
                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#009FFF]/10 text-[#0756B5] text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-[#009FFF]"></span>
                Espace d'administration
            </span>

            <h2 class="mt-5 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#071A35]">
                Bienvenue,
                <span class="text-[#009FFF]">{{ auth()->user()->name }}</span> !
            </h2>

            <p class="mt-3 text-sm sm:text-base leading-relaxed text-slate-500">
                Heureux de vous retrouver dans votre espace d'administration
                KETECH. Vous pouvez désormais gérer votre site et suivre
                vos différentes activités depuis cette interface.
            </p>

        </div>

        {{-- Décoration --}}
        <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full bg-[#009FFF]/5 blur-3xl pointer-events-none"></div>
        <div class="absolute -right-5 -bottom-20 w-48 h-48 rounded-full bg-[#FF8500]/5 blur-3xl pointer-events-none">
        </div>

    </div>

</div>
