<?php

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

new class extends Component {
    public string $name = '';
    public string $email = '';

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(): void
    {
        $this->name = auth()->user()->name;
        $this->email = auth()->user()->email;
    }

    public function updateProfile(): void
    {
        $user = auth()->user();

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->forceFill($data);
        $emailChanged = $user->isDirty('email');

        // Un nouvel email doit être vérifié à nouveau.
        if ($emailChanged && $user instanceof MustVerifyEmail) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged && $user instanceof MustVerifyEmail) {
            $user->sendEmailVerificationNotification();
        }

        session()->flash('profile', 'Profil mis à jour.');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        auth()
            ->user()
            ->forceFill(['password' => Hash::make($this->password)])
            ->save();

        $this->reset('current_password', 'password', 'password_confirmation');

        session()->flash('password', 'Mot de passe modifié.');
    }
};
?>

<div class="grid gap-6 lg:grid-cols-2">

    {{-- INFORMATIONS --}}
    <form wire:submit="updateProfile" class="space-y-5 border border-gray-200 bg-white p-6 shadow-sm">
        <div>
            <h2 class="text-lg font-bold text-[#071A35]">Informations personnelles</h2>
            <p class="mt-1 text-sm text-gray-500">
                {{ auth()->user()->getRoleNames()->implode(', ') ?: 'Aucun rôle' }}
            </p>
        </div>

        @if (session('profile'))
            <div role="status" class="border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('profile') }}
            </div>
        @endif

        @foreach (['name' => ['Nom', 'text', 'name'], 'email' => ['Email', 'email', 'email']] as $field => [$label, $type, $autocomplete])
            <div wire:key="field-{{ $field }}">
                <label for="profil-{{ $field }}"
                    class="mb-2 block text-sm font-medium text-gray-700">{{ $label }}</label>
                <input id="profil-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}"
                    autocomplete="{{ $autocomplete }}"
                    class="w-full border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#071A35]">
                @error($field)
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <button type="submit" wire:loading.attr="disabled" wire:target="updateProfile"
            class="cursor-pointer bg-[#071A35] px-6 py-3 text-sm font-semibold text-white hover:bg-[#102b50] disabled:opacity-50">
            Enregistrer
        </button>
    </form>

    {{-- MOT DE PASSE --}}
    <form wire:submit="updatePassword" class="space-y-5 border border-gray-200 bg-white p-6 shadow-sm">
        <div>
            <h2 class="text-lg font-bold text-[#071A35]">Mot de passe</h2>
            <p class="mt-1 text-sm text-gray-500">Utilisez un mot de passe long et unique.</p>
        </div>

        @if (session('password'))
            <div role="status" class="border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('password') }}
            </div>
        @endif

        @foreach (['current_password' => ['Mot de passe actuel', 'current-password'], 'password' => ['Nouveau mot de passe', 'new-password'], 'password_confirmation' => ['Confirmation', 'new-password']] as $field => [$label, $autocomplete])
            <div wire:key="field-{{ $field }}">
                <label for="profil-{{ $field }}"
                    class="mb-2 block text-sm font-medium text-gray-700">{{ $label }}</label>
                <input id="profil-{{ $field }}" type="password" wire:model="{{ $field }}"
                    autocomplete="{{ $autocomplete }}"
                    class="w-full border border-gray-200 px-4 py-3 text-sm outline-none focus:border-[#071A35]">
                @error($field)
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <button type="submit" wire:loading.attr="disabled" wire:target="updatePassword"
            class="cursor-pointer bg-[#071A35] px-6 py-3 text-sm font-semibold text-white hover:bg-[#102b50] disabled:opacity-50">
            Modifier le mot de passe
        </button>
    </form>

</div>
