<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public')] #[Title('Expertise technologique — BHEZPRO')] class extends Component {
    public function with(): array
    {
        return [
            'technologies' => [
                [
                    'number' => '01 / BACKEND',
                    'icon' => '&lt;/&gt;',
                    'icon_class' => 'backend-icon',
                    'title' => 'Développement Backend',
                    'description' => 'La logique métier, la sécurité et le traitement des données au cœur de vos applications.',
                    'items' => ['PHP', 'Laravel', 'API REST', 'Livewire'],
                ],
                [
                    'number' => '02 / FRONTEND',
                    'icon' => '✦',
                    'icon_class' => 'frontend-icon',
                    'title' => 'Développement Frontend',
                    'description' => 'Des interfaces modernes, responsives, interactives et agréables à utiliser.',
                    'items' => ['HTML5', 'CSS3', 'JavaScript', 'TypeScript'],
                ],
                [
                    'number' => '03 / DATABASE',
                    'icon' => '▤',
                    'icon_class' => 'database-icon',
                    'title' => 'Bases de données',
                    'description' => 'Une organisation structurée des données pour garantir cohérence et fiabilité.',
                    'items' => ['MySQL', 'PostgreSQL', 'SQL'],
                ],
                [
                    'number' => '04 / DESIGN',
                    'icon' => '◈',
                    'icon_class' => 'design-icon',
                    'title' => 'Design & Expérience utilisateur',
                    'description' => "Une attention particulière à l'ergonomie, à l'identité visuelle et à l'expérience utilisateur.",
                    'items' => ['Figma', 'UI Design', 'UX Design', 'Prototypage'],
                ],
                [
                    'number' => '05 / ENVIRONNEMENT',
                    'icon' => '⚙',
                    'icon_class' => 'tools-icon',
                    'title' => 'Outils de développement',
                    'description' => 'Des outils adaptés pour organiser, développer et maintenir les projets.',
                    'items' => ['Git', 'GitHub', 'Composer', 'VS Code'],
                ],
                [
                    'number' => '06 / INTERACTIONS',
                    'icon' => '◎',
                    'icon_class' => 'animation-icon',
                    'title' => 'Animations & Interactions',
                    'description' => "Des interactions fluides pour renforcer la qualité visuelle et l'expérience digitale.",
                    'items' => ['JavaScript', 'GSAP', 'ScrollTrigger', 'CSS Animation'],
                ],
            ],

            'steps' => [
                [
                    'number' => '01',
                    'title' => 'Analyse des besoins',
                    'description' => 'Comprendre les objectifs et les contraintes.',
                ],
                [
                    'number' => '02',
                    'title' => 'Choix des technologies',
                    'description' => 'Définir une architecture adaptée au projet.',
                ],
                [
                    'number' => '03',
                    'title' => 'Développement',
                    'description' => 'Construire une solution structurée et performante.',
                ],
                [
                    'number' => '04',
                    'title' => 'Tests et optimisation',
                    'description' => 'Vérifier la qualité et améliorer les performances.',
                ],
            ],
        ];
    }
};
?>

<main>

    {{-- HERO --}}
    <section class="expertise-hero">
        <div class="container expertise-hero-content reveal">

            <span class="eyebrow">
                <span class="status-dot"></span>
                NOS COMPÉTENCES
            </span>

            <h1>
                La technologie au service de vos
                <span>ambitions.</span>
            </h1>

            <p>
                Nous mobilisons des technologies modernes et adaptées
                pour développer des solutions numériques fiables,
                performantes et évolutives.
            </p>

            <div class="expertise-breadcrumb">
                <a href="{{ url('/') }}">Accueil</a>
                <span>/</span>
                <span>Expertise technologique</span>
            </div>

        </div>

        <div class="expertise-orb orb-one"></div>
        <div class="expertise-orb orb-two"></div>
    </section>


    {{-- INTRODUCTION --}}
    <section class="expertise-intro section-padding">
        <div class="container expertise-intro-grid">

            <div class="expertise-intro-text reveal">
                <span class="section-tag">NOTRE ENVIRONNEMENT TECHNIQUE</span>

                <h2>
                    Construire avec les
                    <span>bonnes technologies.</span>
                </h2>

                <p>
                    Chaque projet possède ses propres exigences.
                    C'est pourquoi nous privilégions une approche
                    technologique réfléchie, basée sur les objectifs,
                    les performances attendues et les possibilités
                    d'évolution de chaque solution.
                </p>

                <p>
                    Notre objectif est de proposer des architectures
                    solides, faciles à maintenir et capables
                    d'accompagner la croissance de votre activité.
                </p>
            </div>

            <div class="expertise-intro-visual reveal">
                <div class="tech-circle circle-one"></div>
                <div class="tech-circle circle-two"></div>

                <div class="tech-center">
                    <span>&lt;/&gt;</span>
                    <strong>BHEZPRO</strong>
                    <small>TECHNOLOGY</small>
                </div>

                <div class="floating-tech tech-a">PHP</div>
                <div class="floating-tech tech-b">JS</div>
                <div class="floating-tech tech-c">SQL</div>
                <div class="floating-tech tech-d">WEB</div>
            </div>

        </div>
    </section>


    {{-- TECHNOLOGIES --}}
    <section class="technology-section section-padding">
        <div class="container">

            <div class="section-heading reveal">
                <span class="section-tag">NOS TECHNOLOGIES</span>

                <h2>
                    Un écosystème technique
                    <span>adapté à vos projets.</span>
                </h2>

                <p>
                    Les technologies sont sélectionnées selon la nature
                    et les contraintes de chaque solution.
                </p>
            </div>

            <div class="technology-grid">

                @foreach ($technologies as $technology)
                    <article class="technology-card reveal">

                        <div class="technology-icon {{ $technology['icon_class'] }}">
                            {!! $technology['icon'] !!}
                        </div>

                        <span class="technology-number">
                            {{ $technology['number'] }}
                        </span>

                        <h3>{{ $technology['title'] }}</h3>

                        <p>{{ $technology['description'] }}</p>

                        <div class="technology-list">
                            @foreach ($technology['items'] as $item)
                                <span>{{ $item }}</span>
                            @endforeach
                        </div>

                    </article>
                @endforeach

            </div>
        </div>
    </section>


    {{-- APPROCHE --}}
    <section class="technology-approach section-padding">
        <div class="container technology-approach-grid">

            <div class="approach-content reveal">
                <span class="section-tag">NOTRE APPROCHE</span>

                <h2>
                    Le bon choix technologique,
                    <span>pour le bon résultat.</span>
                </h2>

                <p>
                    Nous ne choisissons pas une technologie simplement
                    parce qu'elle est populaire. Nous privilégions
                    celle qui répond efficacement aux besoins du projet.
                </p>

                <a href="{{ route('services') }}" class="btn btn-primary">
                    Découvrir nos services <span>↗</span>
                </a>
            </div>

            <div class="approach-steps">

                @foreach ($steps as $step)
                    <div class="approach-step reveal">
                        <span>{{ $step['number'] }}</span>

                        <div>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['description'] }}</p>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>
    </section>


    {{-- CTA --}}
    <section class="expertise-cta section-padding">
        <div class="container">

            <div class="expertise-cta-content reveal">
                <span class="section-tag">VOTRE PROCHAIN PROJET</span>

                <h2>
                    Transformons vos idées
                    en solutions <span>concrètes.</span>
                </h2>

                <p>
                    Discutons de vos besoins et définissons ensemble
                    la meilleure approche technologique.
                </p>

                <a href="{{ route('quote') }}" class="btn btn-light">
                    Demander un devis <span>↗</span>
                </a>
            </div>

        </div>
    </section>

</main>
