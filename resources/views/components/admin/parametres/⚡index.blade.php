<?php

use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Layout('components.layouts.app', ['header' => 'Paramètres'])] class extends Component {
    #[Url(as: 'onglet')]
    public string $tab = 'profil';

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    #[Computed]
    public function tabs(): array
    {
        $user = auth()->user();

        return array_filter(
            [
                'profil' => ['label' => 'Mon profil', 'icon' => 'la-user', 'visible' => true],
                'roles' => ['label' => 'Rôles et permissions', 'icon' => 'la-user-shield', 'visible' => $user->can('voir_roles')],
                'general' => ['label' => 'Paramètres du site', 'icon' => 'la-cog', 'visible' => $user->can('voir_parametres')],
                'utilisateurs' => ['label' => 'Utilisateurs', 'icon' => 'la-users', 'visible' => $user->can('voir_utilisateurs')],
                'activites' => ['label' => 'Activités', 'icon' => 'la-history', 'visible' => $user->can('voir_activites')],
            ],
            fn($item) => $item['visible'],
        );
    }

    #[Computed]
    public function activeTab(): string
    {
        // Une valeur inconnue ou interdite dans l'URL retombe sur le profil.
        return array_key_exists($this->tab, $this->tabs) ? $this->tab : 'profil';
    }
};
?>

<div class="space-y-6">

    <div class="flex gap-6 overflow-x-auto border-b border-gray-200" role="tablist">
        @foreach ($this->tabs as $key => $item)
            <button type="button" role="tab" wire:key="tab-{{ $key }}"
                wire:click="setTab('{{ $key }}')"
                aria-selected="{{ $this->activeTab === $key ? 'true' : 'false' }}"
                class="-mb-px flex cursor-pointer items-center gap-2 whitespace-nowrap border-b-2 py-3 text-sm font-semibold transition
                    {{ $this->activeTab === $key ? 'border-[#009FFF] text-[#009FFF]' : 'border-transparent text-gray-500 hover:text-[#071A35]' }}">
                <i class="las {{ $item['icon'] }} text-lg"></i>
                {{ $item['label'] }}
            </button>
        @endforeach
    </div>

    <div role="tabpanel">
        @if ($this->activeTab === 'general')
            <livewire:admin.settings.index wire:key="panel-general" />
        @elseif ($this->activeTab === 'roles')
            <livewire:admin.parametres.roles wire:key="panel-roles" />
        @elseif ($this->activeTab === 'profil')
            <livewire:admin.parametres.profil wire:key="panel-profil" />
        @elseif ($this->activeTab === 'utilisateurs')
            <livewire:admin.parametres.users wire:key="panel-utilisateurs" />
        @elseif ($this->activeTab === 'activites')
            <livewire:admin.parametres.activites wire:key="panel-activites" />
        @endif
    </div>

</div>
