<?php

use App\Models\Setting;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.app')] class extends Component {
    use WithPagination;

    public string $search = '';

    public bool $showModal = false;

    #[Locked]
    public ?int $settingId = null;

    public string $group = '';
    public string $key = '';
    public string $value = '';
    public string $type = 'string';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('voir_parametres'), 403);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('voir_parametres'), 403);

        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        abort_unless(auth()->user()?->can('modifier_parametres'), 403);

        $setting = Setting::findOrFail($id);

        $this->settingId = $setting->id;
        $this->group = $setting->group;
        $this->key = $setting->key;
        $this->value = (string) $setting->value;
        $this->type = $setting->type;

        $this->showModal = true;
    }

    public function save(): void
    {
        if ($this->settingId) {
            abort_unless(auth()->user()?->can('modifier_parametres'), 403);
        } else {
            abort_unless(auth()->user()?->can('voir_parametres'), 403);
        }

        $this->validate(
            [
                'group' => ['required', 'string', 'max:100'],
                'key' => ['required', 'string', 'max:150', Rule::unique('settings', 'key')->where(fn($query) => $query->where('group', $this->group))->ignore($this->settingId)],
                'value' => ['nullable', 'string'],
                'type' => ['required', Rule::in(['string', 'text', 'number', 'boolean', 'json'])],
            ],
            [
                'group.required' => 'Le groupe est obligatoire.',
                'key.required' => 'La clé du paramètre est obligatoire.',
                'key.unique' => 'Cette clé existe déjà dans ce groupe.',
                'type.required' => 'Le type est obligatoire.',
                'type.in' => 'Le type sélectionné est invalide.',
            ],
        );

        if ($this->type === 'json' && filled($this->value)) {
            json_decode($this->value);

            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->addError('value', 'Le contenu JSON est invalide.');
                return;
            }
        }

        Setting::updateOrCreate(
            ['id' => $this->settingId],
            [
                'group' => $this->group,
                'key' => $this->key,
                'value' => $this->value,
                'type' => $this->type,
            ],
        );

        $this->showModal = false;
        $this->resetForm();

        unset($this->settings);

        session()->flash('success', 'Paramètre enregistré avec succès.');
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()?->can('supprimer_parametres'), 403);

        Setting::findOrFail($id)->delete();

        unset($this->settings);

        session()->flash('success', 'Paramètre supprimé avec succès.');
    }

    private function resetForm(): void
    {
        $this->reset(['settingId', 'group', 'key', 'value']);

        $this->type = 'string';

        $this->resetValidation();
    }

    #[Computed]
    public function settings()
    {
        return Setting::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('group', 'like', '%' . $this->search . '%')
                        ->orWhere('key', 'like', '%' . $this->search . '%')
                        ->orWhere('value', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('group')
            ->orderBy('key')
            ->paginate(10);
    }
};
?>

<div class="space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#071A35]">
                Paramètres
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Gérez les paramètres de configuration de votre application.
            </p>
        </div>

        @can('voir_parametres')
            <button wire:click="openCreate"
                class="cursor-pointer bg-[#009FFF] px-4 py-3 text-sm font-semibold text-white hover:bg-[#0756B5]">
                <i class="fa-solid fa-plus text-lg"></i>
                Paramètre
            </button>
        @endcan
    </div>

    {{-- Message --}}
    @if (session()->has('success'))
        <div class="border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Recherche --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="relative w-full sm:max-w-md">
            <i class="las la-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>

            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Rechercher un paramètre..."
                class="w-full border border-slate-200 px-4 py-3 text-sm sm:max-w-sm" />
        </div>
    </div>

    {{-- Tableau --}}
    <div class="overflow-hidden border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Groupe</th>
                        <th class="px-5 py-4">Clé</th>
                        <th class="px-5 py-4">Valeur</th>
                        <th class="px-5 py-4">Type</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($this->settings as $setting)
                        <tr wire:key="setting-{{ $setting->id }}" class="hover:bg-gray-50">

                            <td class="px-5 py-4">
                                <span class="bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                    {{ $setting->group }}
                                </span>
                            </td>

                            <td class="px-5 py-4 font-medium text-[#071A35]">
                                {{ $setting->key }}
                            </td>

                            <td class="max-w-xs truncate px-5 py-4 text-gray-600">
                                {{ $setting->value ?: '—' }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="text-xs text-gray-500">
                                    {{ ucfirst($setting->type) }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    @can('modifier_parametres')
                                        <button wire:click="openEdit({{ $setting->id }})"
                                            class="p-2 text-blue-600 transition hover:bg-blue-50" title="Modifier">
                                            <i class="las la-edit text-lg"></i>
                                        </button>
                                    @endcan

                                    @can('supprimer_parametres')
                                        <button wire:click="delete({{ $setting->id }})"
                                            wire:confirm="Voulez-vous vraiment supprimer ce paramètre ?"
                                            class="p-2 text-red-600 transition hover:bg-red-50" title="Supprimer">
                                            <i class="las la-trash text-lg"></i>
                                        </button>
                                    @endcan

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-gray-500">
                                <i class="las la-cog mb-2 text-3xl"></i>
                                <p>Aucun paramètre trouvé.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4">
            {{ $this->settings->links() }}
        </div>
    </div>

    {{-- Modal --}}
    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center bg-black/50 p-4">

            <div class="relative mt-[20px] max-h-[calc(100vh-200px)] w-full max-w-xl overflow-y-auto bg-white shadow-2xl"
                wire:click.stop>

                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-100 bg-white px-6 py-5">
                    <div>
                        <h2 class="text-lg font-bold text-[#071A35]">
                            {{ $settingId ? 'Modifier le paramètre' : 'Nouveau paramètre' }}
                        </h2>

                        <p class="mt-1 text-xs text-gray-500">
                            Renseignez les informations du paramètre.
                        </p>
                    </div>

                    <button wire:click="$set('showModal', false)" class="text-gray-400 transition hover:text-red-500">
                        <i class="las la-times text-2xl"></i>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-5 p-6">

                    {{-- Groupe --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Groupe <span class="text-red-500">*</span>
                        </label>

                        <input type="text" wire:model="group" placeholder="Ex : general, contact, social"
                            class="w-full border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#071A35]" />

                        @error('group')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Clé --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Clé <span class="text-red-500">*</span>
                        </label>

                        <input type="text" wire:model="key" placeholder="Ex : site_name, email, phone"
                            class="w-full border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#071A35]" />

                        @error('key')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Type <span class="text-red-500">*</span>
                        </label>

                        <select wire:model="type"
                            class="w-full border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#071A35]">
                            <option value="string">Texte simple</option>
                            <option value="text">Texte long</option>
                            <option value="number">Nombre</option>
                            <option value="boolean">Booléen</option>
                            <option value="json">JSON</option>
                        </select>

                        @error('type')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Valeur --}}
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">
                            Valeur
                        </label>

                        @if ($type === 'text' || $type === 'json')
                            <textarea wire:model="value" rows="5" placeholder="Saisissez la valeur..."
                                class="w-full border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#071A35]"></textarea>
                        @elseif ($type === 'boolean')
                            <select wire:model="value"
                                class="w-full border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#071A35]">
                                <option value="">Sélectionner</option>
                                <option value="1">Activé</option>
                                <option value="0">Désactivé</option>
                            </select>
                        @elseif ($type === 'number')
                            <input type="number" wire:model="value" placeholder="Saisissez un nombre"
                                class="w-full border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#071A35]" />
                        @else
                            <input type="text" wire:model="value" placeholder="Saisissez la valeur..."
                                class="w-full border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#071A35]" />
                        @endif

                        @error('value')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="border border-gray-200 px-5 py-3 text-sm font-medium text-gray-600 hover:bg-gray-50">
                            Annuler
                        </button>

                        <button type="submit" wire:loading.attr="disabled"
                            class="bg-[#071A35] px-6 py-3 text-sm font-semibold text-white hover:bg-[#102b50] disabled:opacity-50">
                            <span wire:loading.remove wire:target="save">
                                {{ $settingId ? 'Enregistrer les modifications' : 'Enregistrer' }}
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
