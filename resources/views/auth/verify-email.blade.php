<x-layouts.auth title="Vérification de l'adresse e-mail">
    <h2 class="text-xl font-semibold text-slate-800 mb-2 text-center">
        Vérifiez votre adresse e-mail
    </h2>

    <p class="text-sm text-slate-600 mb-6 text-center">
        Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse e-mail en cliquant sur le
        lien que nous venons de vous envoyer. Si vous n'avez pas reçu l'e-mail, nous vous en enverrons un autre avec
        plaisir.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 rounded-lg bg-emerald-50 p-3 text-sm font-medium text-emerald-700 border border-emerald-200">
            Un nouveau lien de vérification a été envoyé à l'adresse e-mail que vous avez indiquée lors de votre
            inscription.
        </div>
    @endif

    <div class="space-y-4">
        <!-- Renvoyer l'e-mail de vérification -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                class="w-full cursor-pointer rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                Renvoyer l'e-mail de vérification
            </button>
        </form>

        <!-- Se déconnecter -->
        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf

            <button type="submit"
                class="text-sm cursor-pointer font-medium text-slate-600 hover:text-slate-900 underline transition">
                Se déconnecter
            </button>
        </form>
    </div>
</x-layouts.auth>
