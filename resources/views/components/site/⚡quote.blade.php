<?php

use App\Models\Quote;
use App\Models\Service;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Services\AdminMailService;

new #[Layout('components.layouts.public')] #[Title('Demander un devis — BHEZPRO')] class extends Component {
    // Informations client
    public string $name = '';
    public string $company = '';
    public string $email = '';
    public string $phone = '';

    // Informations projet
    public $service_id = '';
    public string $description = '';

    // Budget et délais
    public string $budget = '';
    public string $timeline = '';

    // Consentement
    public bool $consent = false;

    // Validation
    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],

            'service_id' => ['required', Rule::exists('services', 'id')],

            'description' => ['required', 'string', 'min:20'],
            'budget' => ['required', 'string', 'max:100'],
            'timeline' => ['required', 'string', 'max:100'],
            'consent' => ['accepted'],
        ];
    }

    // Messages personnalisés
    protected function messages(): array
    {
        return [
            'name.required' => 'Veuillez saisir votre nom complet.',
            'name.min' => 'Votre nom doit contenir au moins 2 caractères.',

            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Veuillez saisir une adresse email valide.',

            'phone.required' => 'Veuillez saisir votre numéro de téléphone.',

            'service_id.required' => 'Veuillez sélectionner une prestation.',
            'service_id.exists' => 'La prestation sélectionnée est invalide.',

            'description.required' => 'Veuillez décrire votre projet.',
            'description.min' => 'Votre description doit contenir au moins 20 caractères.',

            'budget.required' => 'Veuillez sélectionner votre budget.',
            'timeline.required' => 'Veuillez sélectionner un délai.',

            'consent.accepted' => 'Veuillez accepter le traitement de vos informations.',
        ];
    }

    // Enregistrement de la demande
    public function submit(): void
    {
        $validated = $this->validate();

        Quote::create([
            'name' => $validated['name'],
            'company' => $validated['company'] ?: null,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'service_id' => $validated['service_id'],
            'budget' => $validated['budget'],
            'timeline' => $validated['timeline'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        $mailer->send($data['email'], [
            'title' => 'Nouvelle demande de devis',
            'subject' => 'Demande de devis de ' . $data['name'],
            'details' => [
                'Nom' => $data['name'],
                'Téléphone' => $data['phone'],
                'Service' => $data['service'],
                'Budget' => $data['budget'],
                'Description' => $data['description'],
            ],
        ]);

        session()->flash('success', 'Votre demande de devis a été envoyée avec succès. Notre équipe vous contactera prochainement.');

        $this->reset(['name', 'company', 'email', 'phone', 'service_id', 'description', 'budget', 'timeline', 'consent']);
    }

    // Chargement des prestations
    public function with(): array
    {
        return [
            'services' => Service::query()->orderBy('title')->get(),
        ];
    }
};
?>

<main>

    <!-- HERO -->
    <section class="quote-hero">

        <div class="quote-orb quote-orb-one"></div>
        <div class="quote-orb quote-orb-two"></div>

        <div class="container quote-hero-content reveal">

            <span class="eyebrow">
                <span class="status-dot"></span>
                VOTRE PROJET, NOTRE EXPERTISE
            </span>

            <h1>
                Construisons votre projet
                <span>ensemble.</span>
            </h1>

            <p>
                Parlez-nous de votre idée. Nous étudierons vos besoins
                pour vous proposer une solution adaptée à vos objectifs
                et à votre budget.
            </p>

            <div class="quote-breadcrumb">
                <a href="{{ url('/') }}" wire:navigate>Accueil</a>
                <span>/</span>
                <span>Demander un devis</span>
            </div>

        </div>
    </section>


    <!-- QUOTE FORM SECTION -->
    <section class="quote-section section-padding">

        <div class="container quote-layout">

            <!-- INFORMATIONS -->
            <aside class="quote-sidebar reveal">

                <span class="section-tag">
                    VOTRE COLLABORATION
                </span>

                <h2>
                    Une bonne idée mérite
                    <span>une bonne exécution.</span>
                </h2>

                <p>
                    Quelques informations nous permettront de mieux
                    comprendre votre projet et de préparer une proposition
                    adaptée.
                </p>

                <div class="quote-benefits">

                    <div class="quote-benefit">
                        <span class="benefit-icon"><i class="fa-solid fa-check"></i></span>

                        <div>
                            <h3>Étude de votre besoin</h3>
                            <p>Nous analysons vos objectifs et vos attentes.</p>
                        </div>
                    </div>

                    <div class="quote-benefit">
                        <span class="benefit-icon"><i class="fa-solid fa-check"></i></span>

                        <div>
                            <h3>Proposition personnalisée</h3>
                            <p>Une solution adaptée à votre activité.</p>
                        </div>
                    </div>

                    <div class="quote-benefit">
                        <span class="benefit-icon"><i class="fa-solid fa-check"></i></span>

                        <div>
                            <h3>Accompagnement professionnel</h3>
                            <p>Un suivi clair tout au long du projet.</p>
                        </div>
                    </div>

                </div>

                <div class="quote-help">

                    <div class="help-icon">?</div>

                    <div>
                        <h3>Besoin d'informations ?</h3>

                        <p>
                            Notre équipe est disponible pour échanger.
                        </p>

                        <a href="{{ url('/contact') }}" wire:navigate>
                            Nous contacter <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>

                </div>

            </aside>


            <!-- FORMULAIRE -->
            <div class="quote-form-wrapper reveal">

                <div class="quote-form-heading">

                    <span class="section-tag">
                        FORMULAIRE DE DEVIS
                    </span>

                    <h2>Présentez-nous votre projet</h2>

                    <p>
                        Les champs marqués d'un astérisque (<i class="fa-solid fa-asterisk"
                            style="color: #ff0000;"></i>) sont obligatoires.
                    </p>

                </div>


                <form wire:submit="submit" class="quote-form">

                    <!-- ETAPE 1 -->
                    <div class="quote-form-step">

                        <div class="form-step-heading">

                            <span>01</span>

                            <div>
                                <h3>Vos informations</h3>
                                <p>Comment pouvons-nous vous joindre ?</p>
                            </div>

                        </div>


                        <div class="quote-fields-grid">

                            <div class="quote-field">

                                <label for="clientName">
                                    Nom complet <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i>
                                </label>

                                <input type="text" id="clientName" wire:model="name" placeholder="Votre nom complet"
                                    autocomplete="name">

                                @error('name')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>


                            <div class="quote-field">

                                <label for="company">
                                    Entreprise / Organisation
                                </label>

                                <input type="text" id="company" wire:model="company"
                                    placeholder="Nom de votre structure">

                                @error('company')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>


                            <div class="quote-field">

                                <label for="clientEmail">
                                    Adresse email <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i>
                                </label>

                                <input type="email" id="clientEmail" wire:model="email"
                                    placeholder="exemple@email.com" autocomplete="email">

                                @error('email')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>


                            <div class="quote-field">

                                <label for="clientPhone">
                                    Téléphone <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i>
                                </label>

                                <input type="tel" id="clientPhone" wire:model="phone" placeholder="+243 ..."
                                    autocomplete="tel">

                                @error('phone')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>

                        </div>

                    </div>


                    <!-- ETAPE 2 -->
                    <div class="quote-form-step">

                        <div class="form-step-heading">

                            <span>02</span>

                            <div>
                                <h3>Votre projet</h3>
                                <p>Quel type de solution souhaitez-vous ?</p>
                            </div>

                        </div>


                        <div class="quote-fields-grid">

                            <div class="quote-field full-width">

                                <label for="projectType">
                                    Type de projet <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i>
                                </label>

                                <select id="projectType" wire:model="service_id">

                                    <option value="">
                                        Sélectionnez une prestation
                                    </option>

                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" wire:key="service-{{ $service->id }}">
                                            {{ $service->title }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('service_id')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>


                            <div class="quote-field full-width">

                                <label for="description">
                                    Description du projet <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i>
                                </label>

                                <textarea id="description" wire:model="description" rows="5"
                                    placeholder="Décrivez votre projet, vos objectifs, les fonctionnalités souhaitées..."></textarea>

                                @error('description')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>

                        </div>

                    </div>


                    <!-- ETAPE 3 -->
                    <div class="quote-form-step">

                        <div class="form-step-heading">

                            <span>03</span>

                            <div>
                                <h3>Budget et délais</h3>
                                <p>Définissons le cadre de votre projet.</p>
                            </div>

                        </div>


                        <div class="quote-fields-grid">

                            <div class="quote-field">

                                <label for="budget">
                                    Budget estimatif <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i>
                                </label>

                                <select id="budget" wire:model="budget">

                                    <option value="">
                                        Choisissez votre budget
                                    </option>

                                    <option value="Moins de 500 USD">
                                        Moins de 500 USD
                                    </option>

                                    <option value="500 à 1000 USD">
                                        500 à 1 000 USD
                                    </option>

                                    <option value="1000 à 3000 USD">
                                        1 000 à 3 000 USD
                                    </option>

                                    <option value="3000 à 5000 USD">
                                        3 000 à 5 000 USD
                                    </option>

                                    <option value="Plus de 5000 USD">
                                        Plus de 5 000 USD
                                    </option>

                                    <option value="À définir">
                                        À définir ensemble
                                    </option>

                                </select>

                                @error('budget')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>


                            <div class="quote-field">

                                <label for="timeline">
                                    Délai souhaité <i class="fa-solid fa-asterisk" style="color: #ff0000;"></i>
                                </label>

                                <select id="timeline" wire:model="timeline">

                                    <option value="">
                                        Choisissez un délai
                                    </option>

                                    <option value="Urgent">
                                        Urgent
                                    </option>

                                    <option value="Moins d'un mois">
                                        Moins d'un mois
                                    </option>

                                    <option value="1 à 3 mois">
                                        1 à 3 mois
                                    </option>

                                    <option value="3 à 6 mois">
                                        3 à 6 mois
                                    </option>

                                    <option value="Flexible">
                                        Flexible
                                    </option>

                                </select>

                                @error('timeline')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror

                            </div>

                        </div>

                    </div>


                    <!-- CONSENTEMENT -->
                    <div class="quote-consent">

                        <label>

                            <input type="checkbox" wire:model="consent">

                            <span>
                                J'accepte que mes informations soient utilisées
                                pour le traitement de ma demande de devis. <i class="fa-solid fa-asterisk"
                                    style="color: #ff0000;"></i>
                            </span>

                        </label>

                        @error('consent')
                            <span class="text-red-500 text-sm">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <!-- SUBMIT -->
                    <div class="quote-submit-area">

                        <p>
                            En soumettant ce formulaire, vous exprimez
                            votre intérêt pour une collaboration avec BHEZPRO.
                        </p>

                        <button type="submit" class="btn btn-primary quote-submit" wire:loading.attr="disabled"
                            wire:target="submit">

                            <span wire:loading.remove wire:target="submit">
                                Envoyer ma demande
                                <span><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                            </span>

                            <span wire:loading wire:target="submit">
                                Envoi en cours...
                            </span>

                        </button>

                        @if (session()->has('success'))
                            <div class="quote-feedback text-green-600" role="status">
                                {{ session('success') }}
                            </div>
                        @endif

                    </div>

                </form>

            </div>

        </div>

    </section>


    <!-- CTA -->
    <section class="quote-cta">

        <div class="container quote-cta-content reveal">

            <span class="section-tag">
                UNE QUESTION AVANT DE COMMENCER ?
            </span>

            <h2>
                Parlons directement
                <span>de votre idée.</span>
            </h2>

            <p>
                Notre équipe est disponible pour répondre à vos questions
                et vous orienter dans votre projet.
            </p>

            <a href="{{ url('/contact') }}" wire:navigate class="btn btn-light">
                Nous contacter <span><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
            </a>

        </div>

    </section>

</main>
