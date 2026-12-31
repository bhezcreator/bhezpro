<x-layouts.auth title="Authentification à deux facteurs">
    <div x-data="{ recovery: false }">
        <h2 class="text-xl font-semibold text-slate-800 mb-2 text-center">
            Vérification en deux étapes
        </h2>

        <!-- Texte d'explication (Mode Code d'application) -->
        <p class="text-sm text-slate-600 mb-6 text-center" x-show="!recovery">
            Veuillez confirmer l'accès à votre compte en saisissant le code d'authentification fourni par votre
            application mobile.
        </p>

        <!-- Texte d'explication (Mode Code de récupération) -->
        <p class="text-sm text-slate-600 mb-6 text-center" x-show="recovery" style="display: none;">
            Veuillez confirmer l'accès à votre compte en saisissant l'un de vos codes de récupération d'urgence.
        </p>

        <form method="POST" action="{{ route('two-factor.login') }}" class="space-y-4">
            @csrf

            <!-- Champ Code d'application (6 chiffres) -->
            <div x-show="!recovery">
                <label for="code" class="block text-sm font-medium text-slate-700">Code d'authentification</label>
                <input id="code" type="text" inputmode="numeric" name="code" x-ref="code" autofocus
                    autocomplete="one-time-code"
                    class="mt-1 block w-full cursor-pointer border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @error('code')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Champ Code de récupération d'urgence -->
            <div x-show="recovery" style="display: none;">
                <label for="recovery_code" class="block text-sm font-medium text-slate-700">Code de récupération</label>
                <input id="recovery_code" type="text" name="recovery_code" x-ref="recovery_code"
                    autocomplete="one-time-code"
                    class="mt-1 block w-full cursor-pointer border border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @error('recovery_code')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Bouton de soumission -->
            <button type="submit"
                class="w-full cursor-pointer bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                Se connecter
            </button>
        </form>

        <!-- Boutons de bascule entre les deux modes -->
        <div class="mt-6 text-center">
            <button type="button" x-show="!recovery"
                @click="recovery = true; $nextTick(() => { $refs.recovery_code.focus() })"
                class="text-sm font-medium text-indigo-600 hover:text-indigo-500 underline cursor-pointer">
                Utiliser un code de récupération
            </button>

            <button type="button" x-show="recovery" style="display: none;"
                @click="recovery = false; $nextTick(() => { $refs.code.focus() })"
                class="text-sm font-medium text-indigo-600 hover:text-indigo-500 underline cursor-pointer">
                Utiliser un code d'authentification
            </button>
        </div>
    </div>
</x-layouts.auth>
