<?php

use App\Models\Service;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.app', ['header' => 'Services'])] class extends Component {
    use WithPagination;

    // Recherche
    public string $search = '';

    // Modale
    public bool $showModal = false;

    // Identifiant protégé
    #[Locked]
    public ?int $serviceId = null;

    // Champs du formulaire
    public string $title = '';
    public string $slug = '';
    public string $excerpt = '';
    public string $description = '';
    public string $icon = '';
    public string $image = '';

    public int $sort_order = 0;
    public bool $is_active = true;

    /**
     * Vérification des permissions.
     */
    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    /**
     * Vérification de l'accès à la page.
     */
    public function mount(): void
    {
        $this->authorizePermission('voir_services');
    }

    /**
     * Réinitialisation de la pagination.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Ouvrir la modale de création.
     */
    public function openCreate(): void
    {
        $this->authorizePermission('creer_services');

        $this->resetForm();

        $this->showModal = true;
    }

    /**
     * Ouvrir la modale de modification.
     */
    public function openEdit(int $id): void
    {
        $this->authorizePermission('modifier_services');

        $service = Service::findOrFail($id);

        $this->serviceId = $service->id;
        $this->title = $service->title;
        $this->slug = $service->slug;
        $this->excerpt = $service->excerpt ?? '';
        $this->description = $service->description ?? '';
        $this->icon = $service->icon ?? '';
        $this->image = $service->image ?? '';
        $this->sort_order = $service->sort_order;
        $this->is_active = (bool) $service->is_active;

        $this->resetValidation();

        $this->showModal = true;
    }

    /**
     * Enregistrer ou modifier un service.
     */
    public function save(): void
    {
        $this->authorizePermission($this->serviceId ? 'modifier_services' : 'creer_services');

        // Génération automatique du slug si nécessaire.
        $this->slug = Str::slug($this->slug ?: $this->title);

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => ['required', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($this->serviceId)],

            'excerpt' => ['nullable', 'string', 'max:500'],

            'description' => ['nullable', 'string'],

            'icon' => ['nullable', 'string', 'max:255'],

            'image' => ['nullable', 'string', 'max:255'],

            'sort_order' => ['required', 'integer', 'min:0'],

            'is_active' => ['required', 'boolean'],
        ]);

        if ($this->serviceId) {
            $service = Service::findOrFail($this->serviceId);

            $service->update($validated);

            session()->flash('status', 'Service modifié avec succès.');
        } else {
            Service::create($validated);

            session()->flash('status', 'Service ajouté avec succès.');
        }

        $this->resetPage();

        $this->closeModal();
    }

    /**
     * Supprimer un service.
     */
    public function delete(int $id): void
    {
        $this->authorizePermission('supprimer_services');

        $service = Service::findOrFail($id);

        $service->delete();

        session()->flash('status', 'Service supprimé avec succès.');

        $this->resetPage();
    }

    /**
     * Fermer la modale.
     */
    public function closeModal(): void
    {
        $this->showModal = false;

        $this->resetForm();
    }

    /**
     * Réinitialiser le formulaire.
     */
    private function resetForm(): void
    {
        $this->reset(['serviceId', 'title', 'slug', 'excerpt', 'description', 'icon', 'image', 'sort_order']);

        $this->is_active = true;

        $this->resetValidation();
    }

    /**
     * Liste des services.
     */
    #[Computed]
    public function services()
    {
        $search = trim($this->search);

        return Service::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);
    }
};
?>

<div class="space-y-6">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#071A35]">
                Gestion des services
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Gérez les services proposés par BHEZPRO.
            </p>
        </div>

        @can('creer_services')
            <button type="button" wire:click="openCreate"
                class="inline-flex items-center justify-center cursor-pointer gap-2 bg-[#009FFF] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#0756B5]">
                <i class="fa-solid fa-plus text-lg"></i>
                Ajouter un service
            </button>
        @endcan
    </div>

    {{-- RECHERCHE --}}
    <div class="border border-[#071A35]/5 bg-white p-4 shadow-sm">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher un service..."
            aria-label="Rechercher un service"
            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20 sm:max-w-sm">
    </div>

    {{-- MESSAGE --}}
    @if (session('status'))
        <div role="status" class="border border-[#009FFF]/20 bg-[#009FFF]/5 px-4 py-3 text-sm text-[#0756B5]">
            {{ session('status') }}
        </div>
    @endif

    {{-- TABLEAU --}}
    <div class="overflow-hidden border border-[#071A35]/5 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-[#F3F6FA] text-[#071A35]">
                    <tr>
                        <th class="px-6 py-4 font-semibold">N°</th>
                        <th class="px-6 py-4 font-semibold">Service</th>
                        <th class="px-6 py-4 font-semibold">Slug</th>
                        <th class="px-6 py-4 font-semibold">Ordre</th>
                        <th class="px-6 py-4 font-semibold">Statut</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($this->services as $service)
                        <tr wire:key="service-{{ $service->id }}" class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4 text-slate-500">
                                {{ ($this->services->firstItem() ?? 0) + $loop->index }}
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-[#071A35]">
                                    {{ $service->title }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ Str::limit($service->excerpt, 65) }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $service->slug }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $service->sort_order }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($service->is_active)
                                    <span
                                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Actif
                                    </span>
                                @else
                                    <span
                                        class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                        Inactif
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    @can('modifier_services')
                                        <button type="button" wire:click="openEdit({{ $service->id }})"
                                            class="px-3 py-2 text-xs font-semibold text-[#0756B5] hover:bg-[#009FFF]/10">
                                            <i class="fa-solid fa-pencil"></i>
                                        </button>
                                    @endcan

                                    @can('supprimer_services')
                                        <button type="button" wire:click="delete({{ $service->id }})"
                                            wire:confirm="Voulez-vous vraiment supprimer ce service ?"
                                            wire:loading.attr="disabled" wire:target="delete({{ $service->id }})"
                                            class="px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 disabled:opacity-50">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endcan

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                @if ($search)
                                    Aucun service ne correspond à votre recherche.
                                @else
                                    Aucun service enregistré pour le moment.
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-slate-100 px-6 py-4">
            {{ $this->services->links() }}
        </div>

    </div>

    {{-- MODALE AJOUT / MODIFICATION --}}
    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4" wire:key="service-modal">

            {{-- ARRIÈRE-PLAN --}}
            <div class="absolute inset-0 bg-[#071A35]/60 backdrop-blur-sm" wire:click="closeModal"></div>

            {{-- CONTENU --}}
            <div class="relative mt-[20px] max-h-[calc(100vh-200px)] w-full max-w-xl overflow-y-auto bg-white shadow-2xl"
                role="dialog" aria-modal="true" aria-labelledby="service-modal-title">

                {{-- EN-TÊTE MODALE --}}
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-5">

                    <div>
                        <h3 id="service-modal-title" class="text-lg font-bold text-[#071A35]">
                            {{ $serviceId ? 'Modifier le service' : 'Ajouter un service' }}
                        </h3>

                        <p class="mt-1 text-xs text-slate-400">
                            Renseignez les informations du service.
                        </p>
                    </div>

                    <button type="button" wire:click="closeModal" aria-label="Fermer la fenêtre"
                        class="rounded-lg p-2 cursor-pointer text-slate-400 transition hover:bg-slate-100 hover:text-[#071A35]">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                </div>

                {{-- FORMULAIRE --}}
                <form wire:submit="save" class="space-y-5 p-6">

                    {{-- TITRE --}}
                    <div>
                        <label for="service-title" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Titre du service <span class="text-red-500">*</span>
                        </label>

                        <input id="service-title" type="text" wire:model="title" placeholder="Ex : Développement web"
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                        @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SLUG --}}
                    <div>
                        <label for="service-slug" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Slug <span class="text-red-500">*</span>
                        </label>

                        <input id="service-slug" type="text" wire:model="slug" placeholder="developpement-web"
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                        @error('slug')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- RÉSUMÉ --}}
                    <div>
                        <label for="service-excerpt" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Résumé
                        </label>

                        <textarea id="service-excerpt" wire:model="excerpt" rows="2" placeholder="Une courte présentation du service..."
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20"></textarea>

                        @error('excerpt')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- DESCRIPTION --}}
                    <div>
                        <label for="service-description" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Description détaillée
                        </label>

                        <textarea id="service-description" wire:model="description" rows="4" placeholder="Décrivez le service..."
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20"></textarea>

                        @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ICÔNE ET IMAGE --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label for="service-icon" class="mb-2 block text-sm font-semibold text-[#071A35]">
                                Icône
                            </label>

                            <input id="service-icon" type="text" wire:model="icon" placeholder="Ex : code"
                                class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                            @error('icon')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="service-image" class="mb-2 block text-sm font-semibold text-[#071A35]">
                                Chemin de l'image
                            </label>

                            <input id="service-image" type="text" wire:model="image"
                                placeholder="services/image.jpg"
                                class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                            @error('image')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- ORDRE ET STATUT --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label for="service-sort-order" class="mb-2 block text-sm font-semibold text-[#071A35]">
                                Ordre d'affichage
                            </label>

                            <input id="service-sort-order" type="number" min="0" wire:model="sort_order"
                                class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                            @error('sort_order')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center gap-3 pt-7">
                            <input id="service-active" type="checkbox" wire:model="is_active"
                                class="h-4 w-4 border-slate-300 text-[#009FFF] focus:ring-[#009FFF]">

                            <label for="service-active" class="text-sm font-medium text-[#071A35]">
                                Service actif
                            </label>
                        </div>

                    </div>

                    {{-- ACTIONS --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                        <button type="button" wire:click="closeModal"
                            class="cursor-pointer border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Annuler
                        </button>

                        <button type="submit" wire:loading.attr="disabled" wire:target="save"
                            class="bg-[#009FFF] px-6 py-3 text-sm cursor-pointer font-semibold text-white transition hover:bg-[#0756B5] disabled:cursor-not-allowed disabled:opacity-50">

                            <span wire:loading.remove wire:target="save">
                                {{ $serviceId ? 'Enregistrer les modifications' : 'Ajouter le service' }}
                            </span>

                            <span wire:loading wire:target="save">
                                Enregistrement...
                            </span>

                        </button>

                    </div>

                </form>

            </div>
        </div>
    @endif

</div>
