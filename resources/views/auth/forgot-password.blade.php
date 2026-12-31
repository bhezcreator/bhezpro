<x-layouts.auth title="Mot de passe oublié">
    <h2 class="text-xl font-semibold text-slate-800 mb-2 text-center">
        Mot de passe oublié ?
    </h2>

    <p class="text-sm text-slate-600 mb-6 text-center">
        Indiquez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.
    </p>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Adresse E-mail -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">Adresse e-mail</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username"
                class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Bouton de soumission -->
        <button type="submit"
            class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
            Envoyer le lien de réinitialisation
        </button>
    </form>

    @if (Route::has('login'))
        <p class="mt-6 text-center text-sm text-slate-600">
            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500">
                ← Retour à la connexion
            </a>
        </p>
    @endif
</x-layouts.auth>
