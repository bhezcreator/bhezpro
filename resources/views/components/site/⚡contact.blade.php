<?php

use App\Models\Contact;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public'), Title('Contact — BHEZPRO')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $budget = '';
    public string $message = '';
    public bool $consent = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
            'consent' => ['accepted'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'Veuillez saisir votre nom complet.',
            'name.min' => 'Votre nom doit contenir au moins 2 caractères.',
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'subject.required' => 'Veuillez sélectionner un sujet.',
            'message.required' => 'Veuillez saisir votre message.',
            'message.min' => 'Votre message doit contenir au moins 10 caractères.',
            'consent.accepted' => 'Veuillez accepter l’utilisation de vos informations.',
        ];
    }

    public function submit(): void
    {
        $validated = $this->validate();

        Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        session()->flash('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les meilleurs délais.');

        $this->reset(['name', 'email', 'phone', 'subject', 'budget', 'message', 'consent']);
    }
};
?>

<main>

    <!-- HERO -->
    <section class="about-hero">
        <div class="container">
            <div class="about-hero-content reveal">

                <span class="eyebrow">
                    <span class="status-dot"></span>
                    CONTACTEZ-NOUS
                </span>

                <h1>
                    Donnons vie à vos <span>idées.</span>
                </h1>

                <p>
                    Vous avez un projet, une idée ou une question ?
                    Parlons-en et construisons ensemble votre prochaine
                    solution numérique.
                </p>

                <div class="breadcrumb">
                    <a href="{{ url('/') }}" wire:navigate>Accueil</a>
                    <span>/</span>
                    <span>Contact</span>
                </div>

            </div>
        </div>
    </section>


    <!-- CONTACT INTRO -->
    <section class="contact-intro section-padding">
        <div class="container">

            <div class="contact-intro-grid">

                <!-- INFORMATIONS -->
                <div class="contact-intro-text reveal">

                    <span class="section-tag">
                        RESTONS EN CONTACT
                    </span>

                    <h2 class="section-heading">
                        Chaque grand projet commence par
                        <span>une conversation.</span>
                    </h2>

                    <p>
                        Que vous souhaitiez créer un site web, développer
                        une application ou moderniser votre présence
                        numérique, nous sommes disponibles pour échanger
                        sur vos besoins.
                    </p>

                    <div class="contact-details">

                        <div class="contact-detail">
                            <div class="detail-icon">✉</div>

                            <div>
                                <span>Email</span>
                                <a href="mailto:contact@BHEZPRO.com">
                                    contact@BHEZPRO.com
                                </a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="detail-icon">☎</div>

                            <div>
                                <span>Téléphone</span>
                                <a href="tel:+243000000000">
                                    +243 XXX XXX XXX
                                </a>
                            </div>
                        </div>

                        <div class="contact-detail">
                            <div class="detail-icon">⌖</div>

                            <div>
                                <span>Localisation</span>
                                <p>
                                    Kinshasa, République démocratique du Congo
                                </p>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- FORMULAIRE -->
                <div class="contact-form-wrapper reveal">

                    <div class="form-heading">

                        <span class="section-tag">
                            ÉCRIVEZ-NOUS
                        </span>

                        <h3>Parlons de votre projet</h3>

                        <p>
                            Remplissez le formulaire, nous vous répondrons.
                        </p>

                    </div>

                    <form wire:submit="submit" class="contact-form">

                        <div class="form-row">

                            <div class="form-group">
                                <label for="name">Nom complet *</label>

                                <input type="text" id="name" wire:model="name" placeholder="Votre nom"
                                    autocomplete="name">

                                @error('name')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Adresse email *</label>

                                <input type="email" id="email" wire:model="email" placeholder="exemple@email.com"
                                    autocomplete="email">

                                @error('email')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                        </div>


                        <div class="form-row">

                            <div class="form-group">
                                <label for="phone">Téléphone</label>

                                <input type="tel" id="phone" wire:model="phone" placeholder="+243 ..."
                                    autocomplete="tel">

                                @error('phone')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label for="subject">Sujet *</label>

                                <select id="subject" wire:model="subject">
                                    <option value="">Choisir un sujet</option>
                                    <option value="Création de site web">
                                        Création de site web
                                    </option>
                                    <option value="Application web">
                                        Application web
                                    </option>
                                    <option value="Application mobile">
                                        Application mobile
                                    </option>
                                    <option value="UI/UX Design">
                                        UI/UX Design
                                    </option>
                                    <option value="Maintenance">
                                        Maintenance
                                    </option>
                                    <option value="Autre demande">
                                        Autre demande
                                    </option>
                                </select>

                                @error('subject')
                                    <span class="text-red-500 text-sm">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                        </div>


                        <div class="form-group">

                            <label for="budget">Budget estimatif</label>

                            <select id="budget" wire:model="budget">
                                <option value="">
                                    Sélectionner votre budget
                                </option>
                                <option value="Moins de 500 USD">
                                    Moins de 500 USD
                                </option>
                                <option value="500 - 1 000 USD">
                                    500 - 1 000 USD
                                </option>
                                <option value="1 000 - 3 000 USD">
                                    1 000 - 3 000 USD
                                </option>
                                <option value="Plus de 3 000 USD">
                                    Plus de 3 000 USD
                                </option>
                                <option value="À discuter">
                                    À discuter
                                </option>
                            </select>

                        </div>


                        <div class="form-group">

                            <label for="message">Votre message *</label>

                            <textarea id="message" wire:model="message" rows="5" placeholder="Décrivez-nous votre projet..."></textarea>

                            @error('message')
                                <span class="text-red-500 text-sm">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <label class="form-consent">

                            <input type="checkbox" wire:model="consent">

                            <span>
                                J'accepte que mes informations soient utilisées
                                pour répondre à ma demande.
                            </span>

                        </label>

                        @error('consent')
                            <span class="text-red-500 text-sm">
                                {{ $message }}
                            </span>
                        @enderror


                        <button type="submit" class="btn btn-primary form-submit" wire:loading.attr="disabled"
                            wire:target="submit">

                            <span wire:loading.remove wire:target="submit">
                                Envoyer mon message
                                <span>→</span>
                            </span>

                            <span wire:loading wire:target="submit">
                                Envoi en cours...
                            </span>

                        </button>


                        @if (session()->has('success'))
                            <p class="form-feedback text-green-600" role="status">
                                {{ session('success') }}
                            </p>
                        @endif

                    </form>

                </div>

            </div>

        </div>
    </section>


    <!-- PROCESS -->
    <section class="contact-process section-padding">

        <div class="container">

            <div class="contact-process-heading reveal">

                <span class="section-tag">
                    COMMENT ÇA MARCHE ?
                </span>

                <h2 class="section-heading">
                    Un processus simple,
                    <span>une collaboration efficace.</span>
                </h2>

            </div>


            <div class="contact-process-grid">

                <article class="contact-step reveal">

                    <span class="step-number">01</span>

                    <div class="step-icon">✉</div>

                    <h3>Vous nous contactez</h3>

                    <p>
                        Présentez-nous votre besoin à travers le formulaire
                        ou par email.
                    </p>

                </article>


                <article class="contact-step reveal">

                    <span class="step-number">02</span>

                    <div class="step-icon">⌕</div>

                    <h3>Nous échangeons</h3>

                    <p>
                        Nous analysons votre demande et discutons
                        des objectifs du projet.
                    </p>

                </article>


                <article class="contact-step reveal">

                    <span class="step-number">03</span>

                    <div class="step-icon">↗</div>

                    <h3>Nous avançons</h3>

                    <p>
                        Nous définissons les prochaines étapes pour
                        concrétiser votre idée.
                    </p>

                </article>

            </div>

        </div>

    </section>


    <!-- CTA -->
    <section class="portfolio-cta section-padding">

        <div class="container">

            <div class="portfolio-cta-content reveal">

                <span class="section-tag">
                    ET SI ON TRAVAILLAIT ENSEMBLE ?
                </span>

                <h2>
                    Votre projet pourrait être
                    notre <span>prochaine réalisation.</span>
                </h2>

                <p>
                    Parlons de votre idée et construisons ensemble
                    une solution adaptée à vos ambitions.
                </p>

                <a href="{{ url('/devis') }}" wire:navigate class="btn btn-light">
                    Présenter mon projet <span>↗</span>
                </a>

            </div>

        </div>

    </section>

</main>
