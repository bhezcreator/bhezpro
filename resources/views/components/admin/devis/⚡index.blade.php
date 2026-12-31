<?php

use App\Models\Quote;
use App\Models\Service;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.app')] class extends Component {
    use WithPagination;

    // Adaptez ces valeurs à la colonne "status" de votre table.
    public const STATUSES = [
        'nouveau' => 'Nouveau',
        'en_cours' => 'En cours',
        'envoye' => 'Envoyé',
        'accepte' => 'Accepté',
        'refuse' => 'Refusé',
    ];

    public string $search = '';
    public string $filter = '';

    public bool $showModal = false;

    #[Locked]
    public ?int $quoteId = null;

    #[Locked]
    public ?int $viewingId = null;

    public string $name = '';
    public string $company = '';
    public string $email = '';
    public string $phone = '';
    public ?string $service_id = '';
    public string $budget = '';
    public string $timeline = '';
    public string $description = '';
    public string $status = 'nouveau';

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    public function mount(): void
    {
        $this->authorizePermission('voir_devis');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorizePermission('creer_devis');
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizePermission('modifier_devis');
        $quote = Quote::findOrFail($id);

        $this->resetForm();
        $this->viewingId = null;
        $this->quoteId = $quote->id;
        $this->name = $quote->name;
        $this->company = $quote->company ?? '';
        $this->email = $quote->email;
        $this->phone = $quote->phone ?? '';
        $this->service_id = (string) $quote->service_id;
        $this->budget = (string) $quote->budget;
        $this->timeline = $quote->timeline ?? '';
        $this->description = $quote->description;
        $this->status = $quote->status ?? 'nouveau';
        $this->showModal = true;
    }

    public function show(int $id): void
    {
        $this->authorizePermission('voir_devis');
        $this->viewingId = Quote::findOrFail($id)->id;
    }

    public function closeView(): void
    {
        $this->viewingId = null;
    }

    public function save(): void
    {
        $this->authorizePermission($this->quoteId ? 'modifier_devis' : 'creer_devis');

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'budget' => ['nullable', 'string', 'max:100'],
            'timeline' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
        ]);

        foreach (['company', 'phone', 'service_id', 'budget', 'timeline'] as $field) {
            $data[$field] = $data[$field] ?: null;
        }

        if ($this->quoteId) {
            Quote::findOrFail($this->quoteId)->update($data);
            session()->flash('status', 'Demande modifiée avec succès.');
        } else {
            Quote::create($data);
            session()->flash('status', 'Demande ajoutée avec succès.');
            $this->resetPage();
        }

        $this->closeModal();
    }

    public function delete(int $id): void
    {
        $this->authorizePermission('supprimer_devis');
        Quote::findOrFail($id)->delete();
        session()->flash('status', 'Demande supprimée avec succès.');
        $this->resetPage();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['quoteId', 'name', 'company', 'email', 'phone', 'service_id', 'budget', 'timeline', 'description', 'status']);
        $this->resetValidation();
    }

    #[Computed]
    public function quotes()
    {
        $this->authorizePermission('voir_devis');
        $search = trim($this->search);

        return Quote::query()
            ->with('service')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($this->filter !== '', fn($query) => $query->where('status', $this->filter))
            ->latest()
            ->paginate(10);
    }

    #[Computed]
    public function viewing()
    {
        if (!$this->viewingId) {
            return null;
        }

        $this->authorizePermission('voir_devis');

        return Quote::with('service')->find($this->viewingId);
    }

    #[Computed]
    public function services()
    {
        return Service::orderBy('title')->get(['id', 'title']);
    }
};
?>

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#071A35]">Demandes de devis</h2>
            <p class="mt-1 text-sm text-slate-500">Consultez et traitez les demandes de devis reçues.</p>
        </div>

        @can('creer_devis')
            <button type="button" wire:click="openCreate"
                class="cursor-pointer bg-[#009FFF] px-4 py-3 text-sm font-semibold text-white hover:bg-[#0756B5]">
                <i class="fa-solid fa-plus"></i> Demande
            </button>
        @endcan
    </div>

    <div class="flex flex-col gap-3 border border-[#071A35]/5 bg-white p-4 shadow-sm sm:flex-row">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher..."
            aria-label="Rechercher une demande" class="w-full border border-slate-200 px-4 py-3 text-sm sm:max-w-sm">

        <select wire:model.live="filter" aria-label="Filtrer par statut"
            class="border border-slate-200 px-4 py-3 text-sm">
            <option value="">Tous les statuts</option>
            @foreach ($this::STATUSES as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    @if (session('status'))
        <div role="status" class="border border-[#009FFF]/20 bg-[#009FFF]/5 px-4 py-3 text-sm text-[#0756B5]">
            {{ session('status') }}
        </div>
    @endif

    <div class="overflow-hidden border border-[#071A35]/5 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F3F6FA] text-[#071A35]">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Expéditeur</th>
                        <th class="px-6 py-4 font-semibold">Service</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Statut</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->quotes as $quote)
                        <tr wire:key="quote-{{ $quote->id }}"
                            class="{{ $quote->status === 'nouveau' ? 'bg-[#009FFF]/5' : '' }}">
                            <td class="px-6 py-4">
                                <p class="text-[#071A35]">{{ $quote->name }}</p>
                                <p class="text-xs text-slate-400">{{ $quote->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $quote->service?->title ?? 'Non précisé' }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $quote->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-[#009FFF]/10 px-3 py-1 text-xs text-[#0756B5]">
                                    {{ $this::STATUSES[$quote->status] ?? $quote->status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold">
                                <button type="button" wire:click="show({{ $quote->id }})"
                                    class="px-2 py-2 text-slate-600">Voir</button>
                                @can('modifier_devis')
                                    <button type="button" wire:click="openEdit({{ $quote->id }})"
                                        class="px-2 py-2 text-[#0756B5]">Modifier</button>
                                @endcan
                                @can('supprimer_devis')
                                    <button type="button" wire:click="delete({{ $quote->id }})"
                                        wire:confirm="Voulez-vous vraiment supprimer cette demande ?"
                                        class="px-2 py-2 text-red-600">Supprimer</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">Aucune demande trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $this->quotes->links() }}</div>
    </div>

    {{-- MODALE DE LECTURE --}}
    @if ($this->viewing)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4" wire:key="quote-view">
            <div class="absolute inset-0 bg-[#071A35]/60" wire:click="closeView"></div>
            <div role="dialog" aria-modal="true"
                class="relative max-h-[90vh] w-full max-w-xl space-y-4 overflow-y-auto bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-bold">{{ $this->viewing->service?->title ?? 'Service non précisé' }}</h3>
                <p class="text-sm text-slate-500">
                    {{ $this->viewing->name }} ·
                    <a href="mailto:{{ $this->viewing->email }}"
                        class="text-[#0756B5]">{{ $this->viewing->email }}</a>
                    @if ($this->viewing->phone)
                        · {{ $this->viewing->phone }}
                    @endif
                </p>
                <p class="text-sm text-slate-500">
                    Entreprise : {{ $this->viewing->company ?: 'Non renseignée' }}<br>
                    Budget : {{ $this->viewing->budget ?: 'Non précisé' }}<br>
                    Délai : {{ $this->viewing->timeline ?: 'Non précisé' }}
                </p>
                <p class="whitespace-pre-line text-sm text-[#071A35]">{{ $this->viewing->description }}</p>
                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button type="button" wire:click="closeView"
                        class="border border-slate-200 px-5 py-2 text-sm font-semibold">Fermer</button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODALE AJOUT / MODIFICATION --}}
    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4" wire:key="quote-form">
            <div class="absolute inset-0 bg-[#071A35]/60" wire:click="closeModal"></div>
            <form wire:submit="save" role="dialog" aria-modal="true"
                class="relative mt-[110px] max-h-[90vh] w-full max-w-xl space-y-4 overflow-y-auto bg-white p-6 shadow-2xl">

                <h3 class="text-lg font-bold">{{ $quoteId ? 'Modifier la demande' : 'Ajouter une demande' }}</h3>

                @foreach (['name' => ['Nom *', 'text'], 'company' => ['Entreprise', 'text'], 'email' => ['Email *', 'email'], 'phone' => ['Téléphone', 'tel'], 'budget' => ['Budget', 'text'], 'timeline' => ['Délai souhaité', 'text']] as $field => [$label, $type])
                    <div wire:key="field-{{ $field }}">
                        <label for="quote-{{ $field }}"
                            class="mb-1 block text-sm font-semibold">{{ $label }}</label>
                        <input id="quote-{{ $field }}" type="{{ $type }}"
                            wire:model="{{ $field }}" class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @error($field)
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div>
                    <label for="quote-service" class="mb-1 block text-sm font-semibold">Service</label>
                    <select id="quote-service" wire:model="service_id"
                        class="w-full border border-slate-200 px-4 py-2 text-sm">
                        <option value="">Non précisé</option>
                        @foreach ($this->services as $service)
                            <option value="{{ $service->id }}">{{ $service->title }}</option>
                        @endforeach
                    </select>
                    @error('service_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quote-description" class="mb-1 block text-sm font-semibold">Description du projet
                        *</label>
                    <textarea id="quote-description" rows="5" wire:model="description"
                        class="w-full border border-slate-200 px-4 py-2 text-sm"></textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="quote-status" class="mb-1 block text-sm font-semibold">Statut</label>
                    <select id="quote-status" wire:model="status"
                        class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @foreach ($this::STATUSES as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <button type="button" wire:click="closeModal"
                        class="cursor-pointer border border-slate-200 px-5 py-2 text-sm font-semibold">Annuler</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="cursor-pointer bg-[#009FFF] px-6 py-2 text-sm font-semibold text-white disabled:opacity-50">Enregistrer</button>
                </div>
            </form>
        </div>
    @endif

</div>
