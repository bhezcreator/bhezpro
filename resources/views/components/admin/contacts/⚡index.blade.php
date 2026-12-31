<?php

use App\Models\Contact;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.app', ['header' => 'Contacts'])] class extends Component {
    use WithPagination;

    // Adaptez ces valeurs à la colonne "status" de votre table.
    public const STATUSES = [
        'nouveau' => 'Nouveau',
        'lu' => 'Lu',
        'traite' => 'Traité',
        'archive' => 'Archivé',
    ];

    public string $search = '';
    public string $filter = '';

    public bool $showModal = false;

    #[Locked]
    public ?int $contactId = null;

    #[Locked]
    public ?int $viewingId = null;

    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';
    public string $status = 'nouveau';

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    public function mount(): void
    {
        $this->authorizePermission('voir_messages');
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
        $this->authorizePermission('repondre_messages');
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizePermission('modifier_messages');
        $contact = Contact::findOrFail($id);

        $this->resetForm();
        $this->viewingId = null;
        $this->contactId = $contact->id;
        $this->name = $contact->name;
        $this->email = $contact->email;
        $this->phone = $contact->phone ?? '';
        $this->subject = $contact->subject ?? '';
        $this->message = $contact->message;
        $this->status = $contact->status ?? 'nouveau';
        $this->showModal = true;
    }

    public function show(int $id): void
    {
        $this->authorizePermission('voir_messages');
        $contact = Contact::findOrFail($id);

        if (!$contact->read_at) {
            $contact->update([
                'read_at' => now(),
                'status' => $contact->status === 'nouveau' ? 'lu' : $contact->status,
            ]);
        }

        $this->viewingId = $contact->id;
    }

    public function closeView(): void
    {
        $this->viewingId = null;
    }

    public function save(): void
    {
        $this->authorizePermission($this->contactId ? 'modifier_messages' : 'repondre_messages');

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
        ]);

        $data['phone'] = $data['phone'] ?: null;
        $data['subject'] = $data['subject'] ?: null;

        if ($this->contactId) {
            Contact::findOrFail($this->contactId)->update($data);
            session()->flash('status', 'Demande modifiée avec succès.');
        } else {
            Contact::create($data);
            session()->flash('status', 'Demande ajoutée avec succès.');
            $this->resetPage();
        }

        $this->closeModal();
    }

    public function delete(int $id): void
    {
        $this->authorizePermission('supprimer_messages');
        Contact::findOrFail($id)->delete();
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
        $this->reset(['contactId', 'name', 'email', 'phone', 'subject', 'message', 'status']);
        $this->resetValidation();
    }

    #[Computed]
    public function contacts()
    {
        $this->authorizePermission('voir_messages');
        $search = trim($this->search);

        return Contact::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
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

        $this->authorizePermission('voir_messages');

        return Contact::find($this->viewingId);
    }
};
?>

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#071A35]">Demandes de contact</h2>
            <p class="mt-1 text-sm text-slate-500">Consultez et traitez les messages reçus.</p>
        </div>

        @can('repondre_messages')
            <button type="button" wire:click="openCreate"
                class="cursor-pointer bg-[#009FFF] px-4 py-3 text-sm font-semibold text-white hover:bg-[#0756B5]">
                <i class="fa-solid fa-plus"></i>Demande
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
                        <th class="px-6 py-4 font-semibold">N°</th>
                        <th class="px-6 py-4 font-semibold">Expéditeur</th>
                        <th class="px-6 py-4 font-semibold">Sujet</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 font-semibold">Statut</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->contacts as $contact)
                        <tr wire:key="contact-{{ $contact->id }}"
                            class="{{ $contact->read_at ? '' : 'bg-[#009FFF]/5 font-semibold' }}">
                            <td class="px-6 py-4 text-slate-500">
                                {{ ($this->contacts->firstItem() ?? 0) + $loop->index }}
                            </td>

                            <td class="px-6 py-4">
                                <p class="text-[#071A35]">{{ $contact->name }}</p>
                                <p class="text-xs text-slate-400">{{ $contact->email }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $contact->subject ?: 'Sans sujet' }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $contact->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-[#009FFF]/10 px-3 py-1 text-xs text-[#0756B5]">
                                    {{ $this::STATUSES[$contact->status] ?? $contact->status }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold">
                                <button type="button" wire:click="show({{ $contact->id }})"
                                    class="px-2 py-2 text-slate-600">Voir</button>
                                @can('modifier_messages')
                                    <button type="button" wire:click="openEdit({{ $contact->id }})"
                                        class="px-2 py-2 text-[#0756B5]">Modifier</button>
                                @endcan
                                @can('supprimer_messages')
                                    <button type="button" wire:click="delete({{ $contact->id }})"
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
        <div class="border-t border-slate-100 px-6 py-4">{{ $this->contacts->links() }}</div>
    </div>

    {{-- MODALE DE LECTURE --}}
    @if ($this->viewing)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4" wire:key="contact-view">
            <div class="absolute inset-0 bg-[#071A35]/60" wire:click="closeView"></div>
            <div role="dialog" aria-modal="true"
                class="relative mt-[100px] max-h-[90vh] w-full max-w-xl space-y-4 overflow-y-auto bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-bold">{{ $this->viewing->subject ?: 'Sans sujet' }}</h3>
                <p class="text-sm text-slate-500">
                    {{ $this->viewing->name }} ·
                    <a href="mailto:{{ $this->viewing->email }}"
                        class="text-[#0756B5]">{{ $this->viewing->email }}</a>
                    @if ($this->viewing->phone)
                        · {{ $this->viewing->phone }}
                    @endif
                </p>
                <p class="whitespace-pre-line text-sm text-[#071A35]">{{ $this->viewing->message }}</p>
                <div class="flex justify-end border-t border-slate-100 pt-4">
                    <button type="button" wire:click="closeView"
                        class="cursor-pointer border border-slate-200 px-5 py-2 text-sm font-semibold">Fermer</button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODALE AJOUT / MODIFICATION --}}
    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4" wire:key="contact-form">
            <div class="absolute inset-0 bg-[#071A35]/60" wire:click="closeModal">
                <i class="fa-solid fa-times"></i>
            </div>

            <form wire:submit="save" role="dialog" aria-modal="true"
                class="relative mt-[110px] max-h-[90vh] w-full max-w-xl space-y-4 overflow-y-auto bg-white p-6 shadow-2xl">

                <h3 class="text-lg font-bold">{{ $contactId ? 'Modifier la demande' : 'Ajouter une demande' }}</h3>

                @foreach (['name' => ['Nom *', 'text'], 'email' => ['Email *', 'email'], 'phone' => ['Téléphone', 'tel'], 'subject' => ['Sujet', 'text']] as $field => [$label, $type])
                    <div wire:key="field-{{ $field }}">
                        <label for="contact-{{ $field }}"
                            class="mb-1 block text-sm font-semibold">{{ $label }}</label>
                        <input id="contact-{{ $field }}" type="{{ $type }}"
                            wire:model="{{ $field }}" class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @error($field)
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div>
                    <label for="contact-message" class="mb-1 block text-sm font-semibold">Message *</label>
                    <textarea id="contact-message" rows="5" wire:model="message"
                        class="w-full border border-slate-200 px-4 py-2 text-sm"></textarea>
                    @error('message')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact-status" class="mb-1 block text-sm font-semibold">Statut</label>
                    <select id="contact-status" wire:model="status"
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
                        class="border border-slate-200 px-5 py-2 text-sm font-semibold">Annuler</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="cursor-pointer bg-[#009FFF] px-6 py-2 text-sm font-semibold text-white disabled:opacity-50">Enregistrer</button>
                </div>
            </form>
        </div>
    @endif

</div>
