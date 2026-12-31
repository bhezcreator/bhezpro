<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

new class extends Component {
    use WithPagination;

    private const SUPER = 'Super Administrateur';

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    private function isSuperAdmin(): bool
    {
        return (bool) auth()->user()?->hasRole(self::SUPER);
    }

    /**
     * On ne peut accorder ou gérer que des permissions que l'on possède soi-même.
     */
    private function holdsAll(iterable $permissions): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        foreach ($permissions as $permission) {
            if (!auth()->user()->can($permission)) {
                return false;
            }
        }

        return true;
    }

    public string $search = '';
    public bool $showModal = false;

    #[Locked]
    public ?int $roleId = null;

    public string $name = '';
    public array $selectedPermissions = [];

    public function mount(): void
    {
        $this->authorizePermission('voir_roles');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function openCreate(): void
    {
        $this->authorizePermission('creer_roles');
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizePermission('modifier_roles');
        $role = $this->manageableRole($id);

        $this->resetForm();
        $this->roleId = $role->id;
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->all();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorizePermission($this->roleId ? 'modifier_roles' : 'creer_roles');
        $role = $this->roleId ? $this->manageableRole($this->roleId) : null;

        // Le nom du rôle principal ne change jamais.
        if ($role?->name === self::SUPER) {
            $this->name = self::SUPER;
        }

        $this->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles', 'name')->where('guard_name', 'web')->ignore($this->roleId)],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['string', Rule::exists('permissions', 'name')->where('guard_name', 'web')],
        ]);

        abort_unless($this->holdsAll($this->selectedPermissions), 403);

        DB::transaction(function () use ($role) {
            $role ??= Role::create(['name' => $this->name, 'guard_name' => 'web']);
            $role->update(['name' => $this->name]);
            $role->syncPermissions($this->selectedPermissions);
        });

        session()->flash('success', 'Rôle enregistré avec succès.');
        $this->closeModal();
    }

    public function delete(int $id): void
    {
        $this->authorizePermission('supprimer_roles');
        $role = $this->manageableRole($id);

        if ($role->name === self::SUPER || $role->users()->exists()) {
            session()->flash('error', 'Ce rôle est protégé ou encore attribué à des utilisateurs.');

            return;
        }

        $role->delete();
        session()->flash('success', 'Rôle supprimé.');
        $this->resetPage();
    }

    public function toggleGroup(string $group): void
    {
        $names = $this->permissionGroups->get($group)?->pluck('name')->filter(fn($name) => $this->holdsAll([$name]))->all() ?? [];

        $this->selectedPermissions = array_diff($names, $this->selectedPermissions) === [] ? array_values(array_diff($this->selectedPermissions, $names)) : array_values(array_unique([...$this->selectedPermissions, ...$names]));
    }

    private function manageableRole(int $id): Role
    {
        $role = Role::where('guard_name', 'web')->findOrFail($id);

        if (!$this->isSuperAdmin()) {
            // Ni le rôle principal, ni son propre rôle, ni un rôle plus puissant que soi.
            abort_if($role->name === self::SUPER || auth()->user()->hasRole($role->name), 403);
            abort_unless($this->holdsAll($role->permissions->pluck('name')), 403);
        }

        return $role;
    }

    private function resetForm(): void
    {
        $this->reset('roleId', 'name', 'selectedPermissions');
        $this->resetValidation();
    }

    #[Computed]
    public function roles()
    {
        $this->authorizePermission('voir_roles');
        $search = trim($this->search);

        return Role::query()
            ->where('guard_name', 'web')
            ->when($search !== '', fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->paginate(10);
    }

    /**
     * "voir_realisations" est rangé dans le groupe "realisations".
     */
    #[Computed]
    public function permissionGroups()
    {
        return Permission::where('guard_name', 'web')->orderBy('name')->get()->groupBy(fn($permission) => Str::after($permission->name, '_'));
    }
};
?>

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-[#071A35]">Rôles et permissions</h2>
            <p class="mt-1 text-sm text-gray-500">Définissez ce que chaque rôle peut faire.</p>
        </div>

        @can('creer_roles')
            <button type="button" wire:click="openCreate"
                class="inline-flex cursor-pointer items-center justify-center gap-2 bg-[#071A35] px-5 py-3 text-sm font-semibold text-white hover:bg-[#102b50]">
                <i class="fa-solid fa-plus text-lg"></i> Rôle
            </button>
        @endcan
    </div>

    @if (session('success'))
        <div class="border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div role="alert" class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}
        </div>
    @endif

    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher..." aria-label="Rechercher"
        class="w-full border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#071A35] sm:max-w-md">

    <div class="overflow-hidden border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Rôle</th>
                        <th class="px-5 py-4">Permissions</th>
                        <th class="px-5 py-4">Utilisateurs</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($this->roles as $role)
                        <tr wire:key="role-{{ $role->id }}" class="hover:bg-gray-50">
                            <td class="px-5 py-4 font-medium text-[#071A35]">{{ $role->name }}</td>
                            <td class="px-5 py-4">{{ $role->permissions_count }}</td>
                            <td class="px-5 py-4">{{ $role->users_count }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                @can('modifier_roles')
                                    <button type="button" wire:click="openEdit({{ $role->id }})" title="Modifier"
                                        aria-label="Modifier" class="cursor-pointer p-2 text-blue-600 hover:bg-blue-50"><i
                                            class="fa-solid fa-edit text-lg"></i></button>
                                @endcan
                                @can('supprimer_roles')
                                    <button type="button" wire:click="delete({{ $role->id }})" title="Supprimer"
                                        aria-label="Supprimer" wire:confirm="Confirmer la suppression ?"
                                        class="cursor-pointer p-2 text-red-600 hover:bg-red-50"><i
                                            class="fa-solid fa-trash text-lg"></i></button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-gray-500">Aucun rôle trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-100 px-5 py-4">{{ $this->roles->links() }}</div>
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center bg-black/50 p-4" wire:key="modal"
            wire:keydown.escape.window="closeModal">
            <form wire:submit="save" role="dialog" aria-modal="true"
                class="max-h-[80vh] mt-[90px] w-full max-w-2xl space-y-5 overflow-y-auto bg-white p-6 shadow-2xl">

                <h3 class="text-lg font-bold text-[#071A35]">{{ $roleId ? 'Modifier le rôle' : 'Nouveau rôle' }}</h3>

                <div>
                    <label for="role-name" class="mb-2 block text-sm font-medium text-gray-700">Nom du rôle <span
                            class="text-red-500">*</span></label>
                    <input id="role-name" type="text" wire:model="name" @readonly($name === 'Super Administrateur' && $roleId)
                        class="w-full border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#071A35]">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($this->permissionGroups as $group => $permissions)
                        <fieldset wire:key="group-{{ $group }}" class="border border-gray-200 p-3">
                            <div class="mb-2 flex items-center justify-between gap-2">
                                <span class="text-sm font-semibold text-[#071A35]">{{ Str::headline($group) }}</span>
                                <button type="button" wire:click="toggleGroup('{{ $group }}')"
                                    class="cursor-pointer text-xs text-blue-600">Tout / rien</button>
                            </div>
                            @foreach ($permissions as $permission)
                                <label wire:key="permission-{{ $permission->id }}"
                                    class="flex items-center gap-2 py-1 text-sm">
                                    <input type="checkbox" wire:model="selectedPermissions"
                                        value="{{ $permission->name }}">
                                    {{ Str::headline(Str::before($permission->name, '_')) }}
                                </label>
                            @endforeach
                        </fieldset>
                    @endforeach
                </div>
                @error('selectedPermissions.*')
                    <p class="text-xs text-red-500">{{ $message }}</p>
                @enderror

                <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">
                    <button type="button" wire:click="closeModal"
                        class="cursor-pointer border border-gray-200 px-5 py-3 text-sm">Annuler</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="cursor-pointer bg-[#071A35] px-6 py-3 text-sm font-semibold text-white disabled:opacity-50">Enregistrer</button>
                </div>
            </form>
        </div>
    @endif
</div>
