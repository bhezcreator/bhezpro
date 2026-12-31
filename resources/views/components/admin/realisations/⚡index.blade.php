<?php

use App\Models\Realization;
use App\Services\RealizationImageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new #[Layout('components.layouts.app', ['header' => 'Réalisations'])] class extends Component {
    use WithFileUploads, WithPagination;

    private const MAX_IMAGES = 10;

    // Recherche
    public string $search = '';

    // Modale
    public bool $showModal = false;

    // Identifiant protégé
    #[Locked]
    public ?int $realizationId = null;

    // Champs du formulaire
    public string $title = '';
    public string $slug = '';
    public string $client = '';
    public string $category = '';
    public string $description = '';
    public string $content = '';
    public string $technologies = '';
    public string $project_url = '';
    public string $completed_at = '';

    public bool $is_featured = false;
    public bool $is_published = true;

    public int $sort_order = 0;

    // Nouvelles images (fichiers temporaires)
    public array $photos = [];
    public array $photoAlts = [];

    // Images déjà enregistrées, indexées par leur identifiant
    public array $imageAlts = [];
    public array $imageOrders = [];
    public array $removedImages = [];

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
        $this->authorizePermission('voir_realisations');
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
        $this->authorizePermission('creer_realisations');

        $this->resetForm();

        $this->showModal = true;
    }

    /**
     * Ouvrir la modale de modification.
     */
    public function openEdit(int $id): void
    {
        $this->authorizePermission('modifier_realisations');

        $realization = Realization::findOrFail($id);

        $this->realizationId = $realization->id;
        $this->title = $realization->title;
        $this->slug = $realization->slug;
        $this->client = $realization->client ?? '';
        $this->category = $realization->category ?? '';
        $this->description = $realization->description ?? '';
        $this->content = $realization->content ?? '';

        $this->technologies = is_array($realization->technologies) ? implode(', ', $realization->technologies) : $realization->technologies ?? '';

        $this->project_url = $realization->project_url ?? '';

        $this->completed_at = $realization->completed_at ? $realization->completed_at->format('Y-m-d') : '';

        $this->is_featured = (bool) $realization->is_featured;
        $this->is_published = (bool) $realization->is_published;
        $this->sort_order = $realization->sort_order;

        foreach ($realization->images as $image) {
            $this->imageAlts[$image->id] = $image->alt_text ?? '';
            $this->imageOrders[$image->id] = $image->sort_order;
        }

        $this->showModal = true;
    }

    /**
     * Contrôle les images dès la fin de l'envoi.
     */
    public function updatedPhotos(): void
    {
        $this->photoAlts = [];
        $this->validate($this->photoRules(), attributes: ['photos.*' => 'image']);
    }

    public function removePhoto(int $index): void
    {
        unset($this->photos[$index], $this->photoAlts[$index]);

        // Réindexation pour garder chaque texte avec son image.
        $alts = [];
        foreach (array_keys($this->photos) as $new => $old) {
            $alts[$new] = $this->photoAlts[$old] ?? '';
        }

        $this->photos = array_values($this->photos);
        $this->photoAlts = $alts;
        $this->resetValidation('photos.*');
    }

    /**
     * La suppression n'est appliquée qu'à l'enregistrement.
     */
    public function toggleImageRemoval(int $id): void
    {
        $this->authorizePermission('modifier_realisations');

        $this->removedImages = in_array($id, $this->removedImages) ? array_values(array_diff($this->removedImages, [$id])) : [...$this->removedImages, $id];
    }

    private function photoRules(): array
    {
        return [
            'photos' => ['array', 'max:' . self::MAX_IMAGES],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ];
    }

    /**
     * Enregistrer ou modifier une réalisation.
     */
    public function save(RealizationImageService $images): void
    {
        $this->authorizePermission($this->realizationId ? 'modifier_realisations' : 'creer_realisations');

        // Génération automatique du slug.
        $this->slug = Str::slug($this->slug ?: $this->title);

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:255'],

            'slug' => ['required', 'string', 'max:255', Rule::unique('realizations', 'slug')->ignore($this->realizationId)],

            'client' => ['nullable', 'string', 'max:255'],

            'category' => ['required', 'string', 'max:255'],

            'description' => ['required', 'string', 'max:1000'],

            'content' => ['nullable', 'string'],

            'technologies' => ['nullable', 'string', 'max:1000'],

            'project_url' => ['nullable', 'url', 'max:2048'],

            'completed_at' => ['nullable', 'date'],

            'is_featured' => ['required', 'boolean'],

            'is_published' => ['required', 'boolean'],

            'sort_order' => ['required', 'integer', 'min:0'],

            ...$this->photoRules(),
            'photoAlts.*' => ['nullable', 'string', 'max:255'],
            'imageAlts.*' => ['nullable', 'string', 'max:255'],
            'imageOrders.*' => ['required', 'integer', 'min:0'],
        ]);

        unset($validated['photos'], $validated['photoAlts'], $validated['imageAlts'], $validated['imageOrders']);

        $current = $this->realizationId ? Realization::findOrFail($this->realizationId)->images : collect();
        $kept = $current->whereNotIn('id', $this->removedImages);

        if ($kept->count() + count($this->photos) > self::MAX_IMAGES) {
            $this->addError('photos', 'Maximum ' . self::MAX_IMAGES . ' images par réalisation.');

            return;
        }

        // Conversion des technologies en tableau.
        $validated['technologies'] = collect(explode(',', $this->technologies))->map(fn($technology) => trim($technology))->filter()->unique()->values()->all();

        // Conversion des champs facultatifs vides.
        $validated['client'] = $validated['client'] ?: null;
        $validated['content'] = $validated['content'] ?: null;
        $validated['project_url'] = $validated['project_url'] ?: null;
        $validated['completed_at'] = $validated['completed_at'] ?: null;

        $stored = [];
        $obsolete = [];

        try {
            DB::transaction(function () use ($validated, $images, &$stored, &$obsolete) {
                $realization = $this->realizationId ? Realization::findOrFail($this->realizationId) : new Realization();

                $realization->fill($validated)->save();

                // La relation garantit qu'on ne touche que les images de cette réalisation.
                foreach ($realization->images()->get() as $image) {
                    if (in_array($image->id, $this->removedImages)) {
                        $obsolete[] = $image->image;
                        $image->delete();

                        continue;
                    }

                    $image->update([
                        'alt_text' => $this->imageAlts[$image->id] ?? '' ?: null,
                        'sort_order' => (int) ($this->imageOrders[$image->id] ?? $image->sort_order),
                    ]);
                }

                $order = (int) $realization->images()->max('sort_order');

                foreach ($this->photos as $index => $photo) {
                    $path = $images->store($photo->getRealPath(), $realization->id);
                    $stored[] = $path;

                    $realization->images()->create([
                        'image' => $path,
                        'alt_text' => $this->photoAlts[$index] ?? '' ?: $realization->title,
                        'sort_order' => ++$order,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            $images->delete($stored);
            report($e);
            $this->addError('photos', "L'enregistrement a échoué. Réessayez.");

            return;
        }

        // Les anciens fichiers ne sont effacés qu'après la réussite de la transaction.
        $images->delete($obsolete);

        session()->flash('status', $this->realizationId ? 'Réalisation modifiée avec succès.' : 'Réalisation ajoutée avec succès.');

        $this->resetPage();

        $this->closeModal();
    }

    /**
     * Supprimer une réalisation.
     */
    public function delete(int $id, RealizationImageService $images): void
    {
        $this->authorizePermission('supprimer_realisations');

        $realization = Realization::findOrFail($id);

        $paths = $realization->images()->pluck('image')->all();

        DB::transaction(function () use ($realization) {
            $realization->images()->delete();
            $realization->delete();
        });

        $images->delete($paths);

        session()->flash('status', 'Réalisation supprimée avec succès.');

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
        $this->reset(['realizationId', 'title', 'slug', 'client', 'category', 'description', 'content', 'technologies', 'project_url', 'completed_at', 'sort_order', 'photos', 'photoAlts', 'imageAlts', 'imageOrders', 'removedImages']);

        $this->is_featured = false;
        $this->is_published = true;

        $this->resetValidation();
    }

    /**
     * Liste des réalisations.
     */
    #[Computed]
    public function realizations()
    {
        $search = trim($this->search);

        return Realization::query()
            ->with('images')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('client', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);
    }

    /**
     * Images de la réalisation en cours de modification.
     */
    #[Computed]
    public function existingImages()
    {
        return $this->realizationId ? Realization::find($this->realizationId)?->images ?? collect() : collect();
    }
};
?>

<div class="space-y-6">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#071A35]">
                Gestion des réalisations
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Gérez les projets réalisés par BHEZPRO.
            </p>
        </div>

        @can('creer_realisations')
            <button type="button" wire:click="openCreate"
                class="inline-flex cursor-pointer items-center justify-center gap-2 bg-[#009FFF] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#0756B5]">
                <i class="fa-solid fa-plus text-lg"></i>
                Réalisation
            </button>
        @endcan
    </div>

    {{-- RECHERCHE --}}
    <div class="border border-[#071A35]/5 bg-white p-4 shadow-sm">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher une réalisation..."
            aria-label="Rechercher une réalisation"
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
                        <th class="px-6 py-4 font-semibold">Réalisation</th>
                        <th class="px-6 py-4 font-semibold">Client</th>
                        <th class="px-6 py-4 font-semibold">Catégorie</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Statut</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($this->realizations as $realization)
                        <tr wire:key="realization-{{ $realization->id }}" class="transition hover:bg-slate-50/70">

                            {{-- RÉALISATION --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ ($this->realizations->firstItem() ?? 0) + $loop->index }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($cover = $realization->images->first())
                                    <img src="{{ Storage::disk('public')->url($cover->image) }}"
                                        alt="{{ $cover->alt_text }}" class="mb-2 h-14 w-20 object-cover">
                                @endif

                                <p class="font-semibold text-[#071A35]">
                                    {{ $realization->title }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ Str::limit($realization->description, 65) }}
                                </p>

                                @if ($realization->is_featured)
                                    <span
                                        class="mt-2 inline-block rounded-full bg-amber-50 px-2 py-1 text-[10px] font-semibold text-amber-700">
                                        À la une
                                    </span>
                                @endif
                            </td>

                            {{-- CLIENT --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ $realization->client ?: 'Non renseigné' }}
                            </td>

                            {{-- CATÉGORIE --}}
                            <td class="px-6 py-4">
                                <span
                                    class="rounded-full bg-[#009FFF]/10 px-3 py-1 text-xs font-semibold text-[#0756B5]">
                                    {{ $realization->category }}
                                </span>
                            </td>

                            {{-- DATE --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ $realization->completed_at?->format('d/m/Y') ?? 'Non renseignée' }}
                            </td>

                            {{-- STATUT --}}
                            <td class="px-6 py-4">
                                @if ($realization->is_published)
                                    <span
                                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Publié
                                    </span>
                                @else
                                    <span
                                        class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                        Brouillon
                                    </span>
                                @endif
                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    @can('modifier_realisations')
                                        <button type="button" wire:click="openEdit({{ $realization->id }})"
                                            aria-label="Modifier" title="Modifier"
                                            class="px-3 py-2 text-xs font-semibold text-[#0756B5] hover:bg-[#009FFF]/10">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    @endcan

                                    @can('supprimer_realisations')
                                        <button type="button" wire:click="delete({{ $realization->id }})"
                                            wire:confirm="Voulez-vous vraiment supprimer cette réalisation ?"
                                            wire:loading.attr="disabled" wire:target="delete({{ $realization->id }})"
                                            aria-label="Supprimer" title="Supprimer"
                                            class="px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 disabled:opacity-50">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endcan

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                @if ($search)
                                    Aucune réalisation ne correspond à votre recherche.
                                @else
                                    Aucune réalisation enregistrée pour le moment.
                                @endif
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="border-t border-slate-100 px-6 py-4">
            {{ $this->realizations->links() }}
        </div>

    </div>

    {{-- MODALE AJOUT / MODIFICATION --}}
    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4" wire:key="realization-modal">

            {{-- ARRIÈRE-PLAN --}}
            <div class="absolute inset-0 bg-[#071A35]/60 backdrop-blur-sm" wire:click="closeModal"></div>

            {{-- CONTENU --}}
            <div class="relative mt-[110px] max-h-[90vh] w-full max-w-xl overflow-y-auto bg-white shadow-2xl"
                role="dialog" aria-modal="true" aria-labelledby="realization-modal-title">

                {{-- EN-TÊTE --}}
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white px-6 py-5">

                    <div>
                        <h3 id="realization-modal-title" class="text-lg font-bold text-[#071A35]">
                            {{ $realizationId ? 'Modifier la réalisation' : 'Ajouter une réalisation' }}
                        </h3>

                        <p class="mt-1 text-xs text-slate-400">
                            Renseignez les informations du projet réalisé.
                        </p>
                    </div>

                    <button type="button" wire:click="closeModal" aria-label="Fermer la fenêtre"
                        class="cursor-pointer p-2 text-slate-400 transition hover:bg-slate-100 hover:text-[#071A35]">
                        <i class="fa-solid fa-times"></i>
                    </button>

                </div>

                {{-- FORMULAIRE --}}
                <form wire:submit="save" class="space-y-5 p-6">

                    {{-- TITRE --}}
                    <div>
                        <label for="realization-title" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Titre du projet <span class="text-red-500">*</span>
                        </label>

                        <input id="realization-title" type="text" wire:model="title"
                            placeholder="Ex : Plateforme de gestion commerciale"
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                        @error('title')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SLUG --}}
                    <div>
                        <label for="realization-slug" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Slug <span class="font-normal text-slate-400">(automatique si vide)</span>
                        </label>

                        <input id="realization-slug" type="text" wire:model="slug"
                            placeholder="plateforme-gestion-commerciale"
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                        @error('slug')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- CLIENT ET CATÉGORIE --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label for="realization-client" class="mb-2 block text-sm font-semibold text-[#071A35]">
                                Client
                            </label>

                            <input id="realization-client" type="text" wire:model="client"
                                placeholder="Nom du client"
                                class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                            @error('client')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="realization-category" class="mb-2 block text-sm font-semibold text-[#071A35]">
                                Catégorie <span class="text-red-500">*</span>
                            </label>

                            <input id="realization-category" type="text" wire:model="category"
                                placeholder="Ex : Application web"
                                class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                            @error('category')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- DESCRIPTION --}}
                    <div>
                        <label for="realization-description" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Description courte *
                        </label>

                        <textarea id="realization-description" wire:model="description" rows="3"
                            placeholder="Présentez brièvement cette réalisation..."
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20"></textarea>

                        @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- CONTENU --}}
                    <div>
                        <label for="realization-content" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Contenu détaillé
                        </label>

                        <textarea id="realization-content" wire:model="content" rows="5"
                            placeholder="Décrivez le contexte, les objectifs, les fonctionnalités et les résultats du projet..."
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20"></textarea>

                        @error('content')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- TECHNOLOGIES --}}
                    <div>
                        <label for="realization-technologies" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Technologies utilisées
                        </label>

                        <input id="realization-technologies" type="text" wire:model="technologies"
                            placeholder="Laravel, Livewire, MySQL, Tailwind CSS"
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                        <p class="mt-1 text-xs text-slate-400">
                            Séparez les technologies par des virgules.
                        </p>

                        @error('technologies')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- URL ET DATE --}}
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label for="realization-url" class="mb-2 block text-sm font-semibold text-[#071A35]">
                                URL du projet
                            </label>

                            <input id="realization-url" type="url" wire:model="project_url"
                                placeholder="https://exemple.com"
                                class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                            @error('project_url')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="realization-date" class="mb-2 block text-sm font-semibold text-[#071A35]">
                                Date de réalisation
                            </label>

                            <input id="realization-date" type="date" wire:model="completed_at"
                                class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                            @error('completed_at')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- IMAGES --}}
                    <div class="space-y-4 border-t border-slate-100 pt-5">

                        <p class="text-sm font-semibold text-[#071A35]">Images du projet</p>

                        {{-- Images enregistrées --}}
                        @if ($this->existingImages->isNotEmpty())
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($this->existingImages as $image)
                                    @php($removed = in_array($image->id, $removedImages))

                                    <div wire:key="image-{{ $image->id }}"
                                        class="space-y-2 border border-slate-200 p-2">
                                        <img src="{{ Storage::disk('public')->url($image->image) }}"
                                            alt="{{ $image->alt_text }}"
                                            class="h-24 w-full object-cover {{ $removed ? 'opacity-30 grayscale' : '' }}">

                                        <input type="text" wire:model="imageAlts.{{ $image->id }}"
                                            placeholder="Texte alternatif" aria-label="Texte alternatif"
                                            class="w-full border border-slate-200 px-2 py-1 text-xs">

                                        <div class="flex items-center justify-between gap-2">
                                            <input type="number" min="0"
                                                wire:model="imageOrders.{{ $image->id }}" aria-label="Ordre"
                                                class="w-16 border border-slate-200 px-2 py-1 text-xs">

                                            <button type="button"
                                                wire:click="toggleImageRemoval({{ $image->id }})"
                                                class="cursor-pointer text-xs font-semibold {{ $removed ? 'text-[#0756B5]' : 'text-red-600' }}">
                                                {{ $removed ? 'Restaurer' : 'Retirer' }}
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Zone d'envoi avec barre de progression --}}
                        <div x-data="{ uploading: false, progress: 0, failed: false }"
                            x-on:livewire-upload-start="uploading = true; progress = 0; failed = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress"
                            x-on:livewire-upload-finish="uploading = false"
                            x-on:livewire-upload-cancel="uploading = false"
                            x-on:livewire-upload-error="uploading = false; failed = true">

                            <label for="realization-photos"
                                class="flex cursor-pointer flex-col items-center gap-2 border-2 border-dashed border-slate-300 px-4 py-6 text-center transition hover:border-[#009FFF] hover:bg-[#009FFF]/5">
                                <i class="fa-solid fa-cloud-arrow-up text-2xl text-[#009FFF]"></i>
                                <span class="text-sm font-medium text-[#071A35]">Choisir des images</span>
                                <span class="text-xs text-slate-400">JPG, PNG ou WebP, 5 Mo max, 10 images au
                                    total</span>
                            </label>

                            <input id="realization-photos" type="file" multiple wire:model="photos"
                                accept="image/jpeg,image/png,image/webp" class="sr-only">

                            <div x-show="uploading" x-cloak class="mt-3">
                                <div class="mb-1 flex justify-between text-xs text-slate-500">
                                    <span>Envoi en cours...</span>
                                    <span x-text="progress + ' %'"></span>
                                </div>
                                <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100" role="progressbar"
                                    aria-valuemin="0" aria-valuemax="100" x-bind:aria-valuenow="progress">
                                    <div class="h-full bg-[#009FFF] transition-all duration-200"
                                        x-bind:style="`width: ${progress}%`"></div>
                                </div>
                            </div>

                            <p x-show="failed" x-cloak class="mt-2 text-xs text-red-600">
                                L'envoi a échoué. Vérifiez la taille des fichiers.
                            </p>
                        </div>

                        @error('photos')
                            <p class="text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        @foreach ($errors->get('photos.*') as $messages)
                            <p class="text-xs text-red-600">{{ $messages[0] }}</p>
                        @endforeach

                        {{-- Aperçu des nouvelles images --}}
                        @if ($photos)
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($photos as $index => $photo)
                                    <div wire:key="photo-{{ $photo->getFilename() }}"
                                        class="space-y-2 border border-slate-200 p-2">
                                        @if ($photo->isPreviewable())
                                            <img src="{{ $photo->temporaryUrl() }}" alt="Aperçu"
                                                class="h-24 w-full object-cover">
                                        @endif

                                        <input type="text" wire:model="photoAlts.{{ $index }}"
                                            placeholder="Texte alternatif" aria-label="Texte alternatif"
                                            class="w-full border border-slate-200 px-2 py-1 text-xs">

                                        <button type="button" wire:click="removePhoto({{ $index }})"
                                            class="cursor-pointer text-xs font-semibold text-red-600">
                                            Retirer
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- ORDRE --}}
                    <div>
                        <label for="realization-sort-order" class="mb-2 block text-sm font-semibold text-[#071A35]">
                            Ordre d'affichage
                        </label>

                        <input id="realization-sort-order" type="number" min="0" wire:model="sort_order"
                            class="w-full border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#009FFF] focus:ring-2 focus:ring-[#009FFF]/20">

                        @error('sort_order')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- OPTIONS --}}
                    <div class="grid grid-cols-1 gap-5 border-t border-slate-100 pt-5 sm:grid-cols-2">

                        <label class="flex cursor-pointer items-center gap-3">
                            <input type="checkbox" wire:model="is_featured"
                                class="h-4 w-4 border-slate-300 text-[#009FFF] focus:ring-[#009FFF]">

                            <span class="text-sm font-medium text-[#071A35]">
                                Mettre à la une
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-center gap-3">
                            <input type="checkbox" wire:model="is_published"
                                class="h-4 w-4 border-slate-300 text-[#009FFF] focus:ring-[#009FFF]">

                            <span class="text-sm font-medium text-[#071A35]">
                                Publier la réalisation
                            </span>
                        </label>

                    </div>

                    {{-- ACTIONS --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                        <button type="button" wire:click="closeModal"
                            class="cursor-pointer border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Annuler
                        </button>

                        <button type="submit" wire:loading.attr="disabled" wire:target="save,photos"
                            class="bg-[#009FFF] px-6 cursor-pointer py-3 text-sm font-semibold text-white transition hover:bg-[#0756B5] disabled:cursor-not-allowed disabled:opacity-50">

                            <span wire:loading.remove wire:target="save">
                                {{ $realizationId ? 'Enregistrer les modifications' : 'Ajouter la réalisation' }}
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
