<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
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
    public ?int $userId = null;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public array $selectedRoles = [];

    public function mount(): void
    {
        $this->authorizePermission('voir_utilisateurs');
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
        $this->authorizePermission('creer_utilisateurs');
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->authorizePermission('modifier_utilisateurs');
        $user = $this->manageableUser($id);

        $this->resetForm();
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->selectedRoles = $user->getRoleNames()->all();
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->authorizePermission($this->userId ? 'modifier_utilisateurs' : 'creer_utilisateurs');
        $user = $this->userId ? $this->manageableUser($this->userId) : new User();

        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->userId)],
            'password' => [$this->userId ? 'nullable' : 'required', 'confirmed', Password::defaults()],
            'selectedRoles' => ['array'],
            'selectedRoles.*' => ['string', Rule::exists('roles', 'name')->where('guard_name', 'web')],
        ]);

        // Personne ne modifie ses propres rôles.
        $isSelf = $this->userId === auth()->id();

        if (!$isSelf) {
            abort_unless(Role::whereIn('name', $this->selectedRoles)->get()->every(fn($role) => $this->canAssign($role)), 403);
        }

        DB::transaction(function () use ($user, $isSelf) {
            $user->name = $this->name;
            $user->email = $this->email;

            if ($this->password !== '') {
                $user->password = Hash::make($this->password);
            }

            $user->save();

            if (!$isSelf) {
                $before = $user->getRoleNames()->sort()->values()->all();
                $user->syncRoles($this->selectedRoles);
                $after = $user->getRoleNames()->sort()->values()->all();

                // Les rôles sont dans une table pivot : on les journalise à la main.
                if ($before !== $after) {
                    activity('utilisateurs')
                        ->performedOn($user)
                        ->causedBy(auth()->user())
                        ->event('updated')
                        ->withProperties(['old' => ['roles' => $before], 'attributes' => ['roles' => $after]])
                        ->log('Rôles modifiés');
                }
            }
        });

        session()->flash('success', 'Utilisateur enregistré avec succès.');
        $this->closeModal();
    }

    public function delete(int $id): void
    {
        $this->authorizePermission('supprimer_utilisateurs');

        if ($id === auth()->id()) {
            session()->flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');

            return;
        }

        $this->manageableUser($id)->delete();
        session()->flash('success', 'Utilisateur supprimé.');
        $this->resetPage();
    }

    private function manageableUser(int $id): User
    {
        $user = User::findOrFail($id);

        if ($user->id !== auth()->id()) {
            abort_if($user->hasRole(self::SUPER) && !$this->isSuperAdmin(), 403);
            abort_unless($this->holdsAll($user->getAllPermissions()->pluck('name')), 403);
        }

        return $user;
    }

    private function canAssign(Role $role): bool
    {
        if ($role->name === self::SUPER) {
            return $this->isSuperAdmin();
        }

        return $this->holdsAll($role->permissions->pluck('name'));
    }

    private function resetForm(): void
    {
        $this->reset('userId', 'name', 'email', 'password', 'password_confirmation', 'selectedRoles');
        $this->resetValidation();
    }

    #[Computed]
    public function users()
    {
        $this->authorizePermission('voir_utilisateurs');
        $search = trim($this->search);

        return User::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10);
    }

    #[Computed]
    public function roles()
    {
        return Role::with('permissions')->where('guard_name', 'web')->orderBy('name')->get()->filter(fn($role) => $this->canAssign($role));
    }
};
?>

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-[#071A35]">Utilisateurs</h2>
            <p class="mt-1 text-sm text-gray-500">Gérez les comptes et leurs rôles.</p>
        </div>

        @can('creer_utilisateurs')
            <button type="button" wire:click="openCreate"
                class="inline-flex cursor-pointer items-center justify-center gap-2 bg-[#071A35] px-5 py-3 text-sm font-semibold text-white hover:bg-[#102b50]">
                <i class="las la-plus text-lg"></i> Ajouter un utilisateur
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
                        <th class="px-5 py-4">N°</th>
                        <th class="px-5 py-4">Utilisateur</th>
                        <th class="px-5 py-4">Rôles</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($this->users as $user)
                        <tr wire:key="user-{{ $user->id }}" class="hover:bg-gray-50">
                            <td class="px-5 py-4">{{ $this->users->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-[#071A35]">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @forelse ($user->roles as $role)
                                    <span class="bg-blue-50 px-2 py-1 text-xs text-blue-700">{{ $role->name }}</span>
                                @empty
                                    <span class="text-xs text-gray-400">Aucun rôle</span>
                                @endforelse
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                @can('modifier_utilisateurs')
                                    <button type="button" wire:click="openEdit({{ $user->id }})" title="Modifier"
                                        aria-label="Modifier" class="cursor-pointer p-2 text-blue-600 hover:bg-blue-50"><i
                                            class="las la-edit text-lg"></i></button>
                                @endcan
                                @can('supprimer_utilisateurs')
                                    <button type="button" wire:click="delete({{ $user->id }})" title="Supprimer"
                                        aria-label="Supprimer" wire:confirm="Confirmer la suppression ?"
                                        class="cursor-pointer p-2 text-red-600 hover:bg-red-50"><i
                                            class="las la-trash text-lg"></i></button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-gray-500">Aucun utilisateur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-100 px-5 py-4">{{ $this->users->links() }}</div>
    </div>

    @if ($showModal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center bg-black/50 p-4" wire:key="modal"
            wire:keydown.escape.window="closeModal">
            <form wire:submit="save" role="dialog" aria-modal="true"
                class="max-h-[90vh] w-full max-w-2xl space-y-5 overflow-y-auto bg-white p-6 shadow-2xl">

                <h3 class="text-lg font-bold text-[#071A35]">
                    {{ $userId ? 'Modifier l’utilisateur' : 'Nouvel utilisateur' }}</h3>

                @foreach (['name' => ['Nom *', 'text'], 'email' => ['Email *', 'email'], 'password' => ['Mot de passe', 'password'], 'password_confirmation' => ['Confirmation', 'password']] as $field => [$label, $type])
                    <div wire:key="field-{{ $field }}">
                        <label for="user-{{ $field }}"
                            class="mb-2 block text-sm font-medium text-gray-700">{{ $label }}</label>
                        <input id="user-{{ $field }}" type="{{ $type }}"
                            wire:model="{{ $field }}"
                            autocomplete="{{ $type === 'password' ? 'new-password' : 'off' }}"
                            class="w-full border border-gray-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#071A35]">
                        @error($field)
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                @if ($userId)
                    <p class="text-xs text-gray-500">Laissez le mot de passe vide pour le conserver.</p>
                @endif

                @if ($userId !== auth()->id())
                    <fieldset>
                        <legend class="mb-2 text-sm font-medium text-gray-700">Rôles</legend>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach ($this->roles as $role)
                                <label wire:key="role-{{ $role->id }}" class="flex items-center gap-2 text-sm">
                                    <input type="checkbox" wire:model="selectedRoles" value="{{ $role->name }}">
                                    {{ $role->name }}
                                </label>
                            @endforeach
                        </div>
                        @error('selectedRoles.*')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </fieldset>
                @endif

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
