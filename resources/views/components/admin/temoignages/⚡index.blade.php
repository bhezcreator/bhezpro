<?php

use App\Models\Testimonial;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new #[Layout('components.layouts.app')] class extends Component {
    use WithFileUploads, WithPagination;

    public string $search = '';
    public bool $showModal = false;

    #[Locked]
    public ?int $testimonialId = null;

    #[Locked]
    public ?string $currentAvatar = null;

    public string $client_name = '';
    public string $company = '';
    public string $position = '';
    public string $content = '';
    public int $rating = 5;
    public $avatar = null;
    public bool $is_featured = false;
    public bool $is_published = true;
    public int $sort_order = 0;

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    public function mount(): void
    {
        $this->authorizePermission('voir_temoignages');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->authorizePermission('creer_temoignages');
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizePermission('modifier_temoignages');
        $testimonial = Testimonial::findOrFail($id);

        $this->resetForm();
        $this->testimonialId = $testimonial->id;
        $this->currentAvatar = $testimonial->avatar;
        $this->client_name = $testimonial->client_name;
        $this->company = $testimonial->company ?? '';
        $this->position = $testimonial->position ?? '';
        $this->content = $testimonial->content;
        $this->rating = (int) ($testimonial->rating ?? 5);
        $this->is_featured = (bool) $testimonial->is_featured;
        $this->is_published = (bool) $testimonial->is_published;
        $this->sort_order = (int) $testimonial->sort_order;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorizePermission($this->testimonialId ? 'modifier_temoignages' : 'creer_temoignages');

        $data = $this->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $data['company'] = $data['company'] ?: null;
        $data['position'] = $data['position'] ?: null;
        unset($data['avatar']);

        $testimonial = $this->testimonialId ? Testimonial::findOrFail($this->testimonialId) : new Testimonial();
        $oldAvatar = $testimonial->avatar;

        if ($this->avatar) {
            $data['avatar'] = $this->avatar->store('testimonials', 'public');
        }

        $testimonial->fill($data)->save();

        if ($this->avatar && $oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        session()->flash('status', $this->testimonialId ? 'Témoignage modifié avec succès.' : 'Témoignage ajouté avec succès.');

        if (!$this->testimonialId) {
            $this->resetPage();
        }

        $this->closeModal();
    }

    public function delete(int $id): void
    {
        $this->authorizePermission('supprimer_temoignages');
        $testimonial = Testimonial::findOrFail($id);
        $avatar = $testimonial->avatar;
        $testimonial->delete();

        // Si le modèle utilise SoftDeletes, conservez le fichier : retirez ces lignes.
        if ($avatar) {
            Storage::disk('public')->delete($avatar);
        }

        session()->flash('status', 'Témoignage supprimé avec succès.');
        $this->resetPage();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['testimonialId', 'currentAvatar', 'client_name', 'company', 'position', 'content', 'rating', 'avatar', 'is_featured', 'is_published', 'sort_order']);
        $this->resetValidation();
    }

    #[Computed]
    public function testimonials()
    {
        $this->authorizePermission('voir_temoignages');
        $search = trim($this->search);

        return Testimonial::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('client_name', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);
    }
};
?>

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#071A35]">Témoignages</h2>
            <p class="mt-1 text-sm text-slate-500">Gérez les avis de vos clients.</p>
        </div>

        @can('creer_temoignages')
            <button type="button" wire:click="openCreate"
                class="cursor-pointer bg-[#009FFF] px-4 py-3 text-sm font-semibold text-white hover:bg-[#0756B5]">
                <i class="fa-solid fa-plus"></i> Témoignage
            </button>
        @endcan
    </div>

    <div class="border border-[#071A35]/5 bg-white p-4 shadow-sm">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher..."
            aria-label="Rechercher un témoignage" class="w-full border border-slate-200 px-4 py-3 text-sm sm:max-w-sm">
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
                        <th class="px-6 py-4 font-semibold">Client</th>
                        <th class="px-6 py-4 font-semibold">Témoignage</th>
                        <th class="px-6 py-4 font-semibold">Note</th>
                        <th class="px-6 py-4 font-semibold">Statut</th>
                        <th class="px-6 py-4 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->testimonials as $testimonial)
                        <tr wire:key="testimonial-{{ $testimonial->id }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($testimonial->avatar)
                                        <img src="{{ Storage::disk('public')->url($testimonial->avatar) }}"
                                            alt="" class="h-10 w-10 rounded-full object-cover">
                                    @endif
                                    <div>
                                        <p class="font-semibold text-[#071A35]">{{ $testimonial->client_name }}</p>
                                        <p class="text-xs text-slate-400">
                                            {{ collect([$testimonial->position, $testimonial->company])->filter()->implode(', ') }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ Str::limit($testimonial->content, 70) }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-amber-500"
                                aria-label="{{ $testimonial->rating }} sur 5">
                                {{ str_repeat('★', (int) $testimonial->rating) }}
                            </td>
                            <td class="px-6 py-4 text-xs">
                                {{ $testimonial->is_published ? 'Publié' : 'Brouillon' }}
                                @if ($testimonial->is_featured)
                                    · À la une
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold">
                                @can('modifier_temoignages')
                                    <button type="button" wire:click="openEdit({{ $testimonial->id }})"
                                        class="px-2 py-2 text-[#0756B5]">Modifier</button>
                                @endcan
                                @can('supprimer_temoignages')
                                    <button type="button" wire:click="delete({{ $testimonial->id }})"
                                        wire:confirm="Voulez-vous vraiment supprimer ce témoignage ?"
                                        class="px-2 py-2 text-red-600">Supprimer</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">Aucun témoignage trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $this->testimonials->links() }}</div>
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4" wire:key="testimonial-modal">
            <div class="absolute inset-0 bg-[#071A35]/60" wire:click="closeModal">
                <i class="fa-solid fa-times"></i>
            </div>
            <form wire:submit="save" role="dialog" aria-modal="true"
                class="relative mt-[110px] max-h-[90vh] w-full max-w-xl space-y-4 overflow-y-auto bg-white p-6 shadow-2xl">

                <h3 class="text-lg font-bold">{{ $testimonialId ? 'Modifier le témoignage' : 'Ajouter un témoignage' }}
                </h3>

                @foreach (['client_name' => 'Nom du client *', 'company' => 'Entreprise', 'position' => 'Fonction'] as $field => $label)
                    <div wire:key="field-{{ $field }}">
                        <label for="testimonial-{{ $field }}"
                            class="mb-1 block text-sm font-semibold">{{ $label }}</label>
                        <input id="testimonial-{{ $field }}" type="text" wire:model="{{ $field }}"
                            class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @error($field)
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div>
                    <label for="testimonial-content" class="mb-1 block text-sm font-semibold">Témoignage *</label>
                    <textarea id="testimonial-content" rows="4" wire:model="content"
                        class="w-full border border-slate-200 px-4 py-2 text-sm"></textarea>
                    @error('content')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="testimonial-rating" class="mb-1 block text-sm font-semibold">Note</label>
                        <select id="testimonial-rating" wire:model="rating"
                            class="w-full border border-slate-200 px-4 py-2 text-sm">
                            @foreach ([5, 4, 3, 2, 1] as $note)
                                <option value="{{ $note }}">{{ $note }} / 5</option>
                            @endforeach
                        </select>
                        @error('rating')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="testimonial-order" class="mb-1 block text-sm font-semibold">Ordre</label>
                        <input id="testimonial-order" type="number" min="0" wire:model="sort_order"
                            class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @error('sort_order')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="testimonial-avatar" class="mb-1 block text-sm font-semibold">Photo (2 Mo max)</label>
                    <input id="testimonial-avatar" type="file" wire:model="avatar"
                        accept="image/jpeg,image/png,image/webp" class="w-full text-sm">
                    <p wire:loading wire:target="avatar" class="mt-1 text-xs text-slate-500">Envoi en cours...</p>
                    @error('avatar')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    @if ($avatar && $avatar->isPreviewable())
                        <img src="{{ $avatar->temporaryUrl() }}" alt="Aperçu"
                            class="mt-2 h-20 w-20 rounded-full object-cover">
                    @elseif ($currentAvatar)
                        <img src="{{ Storage::disk('public')->url($currentAvatar) }}" alt="Photo actuelle"
                            class="mt-2 h-20 w-20 rounded-full object-cover">
                    @endif
                </div>

                <div class="flex gap-6 text-sm">
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="is_featured"> À la
                        une</label>
                    <label class="flex items-center gap-2"><input type="checkbox" wire:model="is_published">
                        Publié</label>
                </div>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <button type="button" wire:click="closeModal"
                        class="cursor-pointer border border-slate-200 px-5 py-2 text-sm font-semibold">Annuler</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save,avatar"
                        class="cursor-pointer bg-[#009FFF] px-6 py-2 text-sm font-semibold text-white disabled:opacity-50">Enregistrer</button>
                </div>
            </form>
        </div>
    @endif

</div>
