<?php

use App\Models\Realization;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public'), Title('Réalisations — BHEZPRO')] class extends Component {
    #[Computed]
    public function projects()
    {
        return Realization::query()->with('images')->where('is_published', true)->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id')->get();
    }

    /**
     * Filtres construits à partir des catégories réellement publiées.
     */
    #[Computed]
    public function categories()
    {
        return $this->projects->pluck('category')->filter()->mapWithKeys(fn($name) => [Str::slug($name) => $name]);
    }
};
?>

<div>

    <!-- HERO -->
    <section class="portfolio-hero">
        <div class="container portfolio-hero-content reveal">
            <span class="eyebrow">
                <span class="status-dot"></span>
                NOS RÉALISATIONS
            </span>

            <h1>
                Des idées transformées
                en <span>expériences digitales.</span>
            </h1>

            <p>
                Découvrez notre univers créatif et technique à travers
                des projets conçus pour répondre à des besoins concrets.
            </p>

            <div class="portfolio-breadcrumb">

                <a href="{{ url('/') }}" wire:navigate>Accueil</a>

                <span>/</span>

                <span>Réalisations</span>

            </div>

        </div>

        <div class="portfolio-decoration"></div>

    </section>


    <!-- INTRODUCTION -->
    <section class="portfolio-intro section-padding">

        <div class="container portfolio-intro-grid">

            <div class="reveal">

                <span class="section-tag">
                    NOTRE TRAVAIL
                </span>

                <h2>
                    Chaque projet est une
                    nouvelle <span>opportunité.</span>
                </h2>

            </div>

            <div class="portfolio-intro-description reveal">

                <p>
                    Nous concevons des solutions numériques en tenant
                    compte des besoins, des objectifs et de l'identité
                    de chaque organisation.
                </p>

                <p>
                    Notre approche combine réflexion, créativité,
                    développement et attention aux détails.
                </p>

            </div>

        </div>

    </section>


    <!-- PROJECTS -->
    <section class="portfolio-projects section-padding">

        <div class="container">

            <!-- SECTION HEADING -->
            <div class="portfolio-projects-heading reveal">

                <div>

                    <span class="section-tag">
                        SÉLECTION DE PROJETS
                    </span>

                    <h2>
                        Nos projets <span>en vedette.</span>
                    </h2>

                </div>

                <p>
                    Une sélection de concepts et de réalisations
                    illustrant différentes possibilités numériques.
                </p>

            </div>


            <div x-data="{ filter: 'all' }">

                <!-- FILTERS -->
                @if ($this->categories->count() > 1)
                    <div class="portfolio-filters reveal" aria-label="Filtrer les projets">
                        <button type="button" class="portfolio-filter active" x-on:click="filter = 'all'"
                            x-bind:class="{ active: filter === 'all' }"
                            x-bind:aria-pressed="filter === 'all'">
                            Tous les projets
                        </button>

                        @foreach ($this->categories as $key => $label)
                            <button type="button" class="portfolio-filter" wire:key="filter-{{ $key }}"
                                x-on:click="filter = @js($key)"
                                x-bind:class="{ active: filter === @js($key) }"
                                x-bind:aria-pressed="filter === @js($key)">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                @endif

                <!-- PROJECT GRID -->
                <div class="portfolio-grid" id="portfolioGrid">

                    @forelse ($this->projects as $project)
                        @php
                            $key = Str::slug($project->category);
                            $cover = $project->images->first();
                            $external = Str::startsWith((string) $project->project_url, ['https://', 'http://']);
                        @endphp

                        <article class="portfolio-item reveal" wire:key="project-{{ $project->id }}"
                            x-bind:class="{ 'is-hidden': filter !== 'all' && filter !== @js($key) }">

                            <div class="portfolio-image">
                                @if ($cover)
                                    <img src="{{ Storage::disk('public')->url($cover->image) }}"
                                        alt="{{ $cover->alt_text ?: $project->title }}" loading="lazy">
                                @endif

                                <div class="portfolio-overlay">
                                    @if ($external)
                                        <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer"
                                            aria-label="Visiter {{ $project->title }}">↗</a>
                                    @else
                                        <a href="{{ url('/contact') }}" wire:navigate
                                            aria-label="Discuter d'un projet similaire">↗</a>
                                    @endif
                                </div>

                                <span class="portfolio-category">{{ $project->category }}</span>
                            </div>

                            <div class="portfolio-info">
                                <div>
                                    <span
                                        class="portfolio-type">{{ Str::upper($project->client ?: $project->category) }}</span>
                                    <h3>{{ $project->title }}</h3>
                                </div>
                                <span class="portfolio-arrow"> <i
                                        class="fa-solid fa-arrow-up-right-from-square"></i></span>
                            </div>

                            <p>{{ Str::limit($project->description, 150) }}</p>
                        </article>
                    @empty
                        <p>Nos réalisations seront bientôt présentées ici.</p>
                    @endforelse

                </div>
            </div>

        </div>

    </section>

    <!-- PROCESS -->
    <section class="process section-padding">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <span class="section-label">05 / NOTRE MÉTHODE</span>
                    <h2>De l'idée à la <span>réalisation.</span></h2>
                </div>
            </div>

            <div class="process-grid">
                <article class="process-item reveal">
                    <span>01</span>
                    <h3>Comprendre</h3>
                    <p>Comprendre vos besoins et vos objectifs.</p>
                </article>

                <article class="process-item reveal">
                    <span>02</span>
                    <h3>Conception</h3>
                    <p>Définir l'expérience et l'architecture.</p>
                </article>

                <article class="process-item reveal">
                    <span>03</span>
                    <h3>Développement</h3>
                    <p>Construire une solution performante.</p>
                </article>

                <article class="process-item reveal">
                    <span>04</span>
                    <h3>Livraison</h3>
                    <p>Tester, déployer et accompagner.</p>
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
                    Présenter mon projet <span> <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                </a>

            </div>

        </div>

    </section>
</div>
