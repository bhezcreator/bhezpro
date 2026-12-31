<x-layouts.auth title="Réinitialiser le mot de passe">
    <h2 class="text-xl font-semibold text-slate-800 mb-6 text-center">
        Nouveau mot de passe
    </h2>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf

        <!-- Jeton de réinitialisation (obligatoire pour Fortify) -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Adresse E-mail -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required
                autofocus autocomplete="username"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nouveau mot de passe -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Nouveau mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirmation du nouveau mot de passe -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirmer le mot de
                passe</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('password_confirmation')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Bouton de soumission -->
        <button type="submit"
            class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
            Réinitialiser le mot de passe
        </button>
    </form>
</x-layouts.auth>
