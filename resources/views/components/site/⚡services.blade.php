<?php

use App\Models\Service;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public'), Title('Services — BHEZPRO')] class extends Component {
    #[Computed]
    public function services()
    {
        return Service::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }
};
?>

<div>


    <!-- HERO -->
    <section class="services-page-hero">
        <div class="container">
            <div class="services-hero-content reveal">

                <span class="eyebrow">
                    <span class="status-dot"></span>
                    NOS EXPERTISES
                </span>

                <h1>
                    Des services digitaux
                    pour faire avancer
                    vos <span>ambitions.</span>
                </h1>

                <p>
                    De la conception au développement, nous créons
                    des solutions numériques adaptées à vos besoins
                    et à vos objectifs.
                </p>

                <div class="breadcrumb">
                    <a href="{{ url('/') }}" wire:navigate>Accueil</a>
                    <span>/</span>
                    <span>Services</span>
                </div>

            </div>
        </div>
    </section>

    <!-- INTRO -->
    <section class="services-intro section-padding">
        <div class="container services-intro-grid">

            <div class="reveal">
                <span class="section-label">01 / CE QUE NOUS FAISONS</span>
                <h2>
                    La technologie au service de vos
                    <span>projets.</span>
                </h2>
            </div>

            <div class="reveal">
                <p>
                    Chaque organisation possède des besoins particuliers.
                    C'est pourquoi BHEZPRO propose différentes prestations
                    permettant de concevoir, développer et faire évoluer
                    vos outils numériques.
                </p>

                <p>
                    Notre objectif est de transformer vos besoins en
                    solutions fiables, modernes et faciles à utiliser.
                </p>
            </div>

        </div>
    </section>

    <!-- SERVICES GRID -->
    <section class="services-catalog section-padding">
        <div class="container">

            <div class="section-heading reveal">
                <div>
                    <span class="section-label">02 / NOS PRESTATIONS</span>
                    <h2>Nos domaines <span>d'intervention.</span></h2>
                </div>
                <span class="services-count">{{ sprintf('%02d', $this->services->count()) }} SERVICES</span>
            </div>

            <div class="services-catalog-grid">

                @forelse ($this->services as $service)
                    <article class="catalog-card reveal" wire:key="service-{{ $service->id }}">
                        <div class="catalog-card-top">
                            <span class="catalog-icon">
                                @if (str_starts_with((string) $service->icon, 'la'))
                                    <i class="{{ $service->icon }}" aria-hidden="true"></i>
                                @else
                                    {{ $service->icon ?: '✦' }}
                                @endif
                            </span>
                            <span class="catalog-number">{{ sprintf('%02d', $loop->iteration) }}</span>
                        </div>

                        <h3>{{ $service->title }}</h3>

                        <p>{{ $service->excerpt ?: Str::limit($service->description, 160) }}</p>

                        <a href="{{ url('/devis') }}?service={{ $service->slug }}" wire:navigate>
                            Demander un devis <span>↗</span>
                        </a>
                    </article>
                @empty
                    <p>Nos services seront bientôt présentés ici.</p>
                @endforelse

            </div>
        </div>
    </section>

    <!-- ACCOMPAGNEMENT -->
    <section class="service-support section-padding">
        <div class="container service-support-grid">

            <div class="service-support-content reveal">
                <span class="section-label">03 / NOTRE ACCOMPAGNEMENT</span>

                <h2>
                    Plus qu'un prestataire,
                    un partenaire de votre
                    <span>réussite.</span>
                </h2>

                <p>
                    Nous accordons une attention particulière à la
                    compréhension de vos besoins, à la qualité
                    technique et à la pérennité des solutions réalisées.
                </p>

                <a href="{{ url('/contact') }}" wire:navigate class="btn btn-primary">
                    Discuter de votre projet ↗
                </a>
            </div>

            <div class="support-list reveal">

                <div class="support-item">
                    <span>01</span>
                    <div>
                        <h3>Analyse des besoins</h3>
                        <p>Comprendre votre activité et vos attentes.</p>
                    </div>
                </div>

                <div class="support-item">
                    <span>02</span>
                    <div>
                        <h3>Solutions personnalisées</h3>
                        <p>Proposer une approche adaptée à votre projet.</p>
                    </div>
                </div>

                <div class="support-item">
                    <span>03</span>
                    <div>
                        <h3>Qualité de réalisation</h3>
                        <p>Développer et tester chaque fonctionnalité.</p>
                    </div>
                </div>

                <div class="support-item">
                    <span>04</span>
                    <div>
                        <h3>Suivi technique</h3>
                        <p>Assurer l'assistance et les évolutions convenues.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="portfolio-cta section-padding">

        <div class="container">

            <div class="portfolio-cta-content reveal">

                <span class="section-tag">
                    VOTRE PROCHAIN PROJET
                </span>

                <h2>
                    Vous avez un projet ?
                    <span>Construisons-le ensemble.</span>
                </h2>

                <p>
                    Expliquez-nous votre besoin et obtenez une proposition adaptée.
                </p>

                <a href="{{ url('/devis') }}" wire:navigate class="btn btn-light">
                    Demander un devis <span>↗</span>
                </a>

            </div>

        </div>

    </section>
</div>
