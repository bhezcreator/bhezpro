<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public'), Title('À propos — BHEZPRO')] class extends Component {
    //
};
?>

<div>


    <!-- PAGE HERO -->
    <section class="about-hero">
        <div class="container">
            <div class="about-hero-content reveal">
                <span class="eyebrow">
                    <span class="status-dot"></span>
                    À PROPOS DE BHEZPRO
                </span>

                <h1>
                    Derrière chaque grande idée,
                    il y a une <span>vision.</span>
                </h1>

                <p>
                    Nous sommes convaincus que la technologie peut
                    transformer les idées en opportunités et les
                    défis en solutions concrètes.
                </p>

                <div class="breadcrumb">
                    <a href="{{ url('/') }}" wire:navigate>Accueil</a>
                    <span>/</span>
                    <span>À propos</span>
                </div>
            </div>
        </div>
    </section>

    <!-- PRESENTATION -->
    <section class="about-intro section-padding">
        <div class="container about-intro-grid">

            <div class="about-visual reveal">
                <div class="about-image-main">
                    <div class="about-image-content">
                        <span class="about-symbol">B.</span>
                        <span>PENSER LE NUMÉRIQUE.</span>
                        <strong>CONSTRUIRE L’AVENIR.</strong>
                    </div>
                </div>

                <div class="about-floating-box">
                    <span><i class="fa-solid fa-star"></i></span>
                    <div>
                        <strong>BHEZPRO</strong>
                        <small>Innovation digitale</small>
                    </div>
                </div>
            </div>

            <div class="about-intro-content reveal">
                <span class="section-label">01 / NOTRE IDENTITÉ</span>

                <h2>
                    Nous sommes BHEZPRO,
                    un partenaire de votre
                    <span>transformation digitale.</span>
                </h2>

                <p>
                    BHEZPRO est une marque technologique dédiée à la
                    conception et au développement de solutions
                    numériques modernes.

                    Nous accompagnons les entreprises, les organisations
                    et les entrepreneurs dans la concrétisation de leurs
                    projets grâce à des outils technologiques adaptés
                    à leurs besoins.
                </p>

                <p>
                    Notre approche repose sur l'écoute, la créativité,
                    la qualité technique et la recherche de solutions
                    réellement utiles.
                </p>

                <a href="{{ url('/services') }}" wire:navigate class="text-link">
                    Découvrir nos services <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>

        </div>
    </section>

    <!-- MISSION & VISION -->
    <section class="mission-section section-padding">
        <div class="container">

            <div class="section-heading reveal">
                <div>
                    <span class="section-label">02 / NOTRE DIRECTION</span>
                    <h2>Ce qui guide notre <span>engagement.</span></h2>
                </div>
            </div>

            <div class="mission-grid">

                <article class="mission-card reveal">
                    <div class="mission-icon"><i class="fa-solid fa-circle-dot"></i></div>
                    <span class="mission-number">01 / MISSION</span>

                    <h3>Notre mission</h3>

                    <p>
                        Concevoir et développer des solutions numériques
                        performantes, accessibles et innovantes afin
                        d'aider nos clients à atteindre leurs objectifs
                        et à améliorer leurs activités.
                    </p>
                </article>

                <article class="mission-card vision-card reveal">
                    <div class="mission-icon"><i class="fa-solid fa-circle"></i></div>
                    <span class="mission-number">02 / VISION</span>

                    <h3>Notre vision</h3>

                    <p>
                        Devenir une référence dans la conception de
                        solutions digitales innovantes et contribuer
                        activement à la transformation technologique
                        des entreprises et organisations.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- VALUES -->
    <section class="values-section section-padding">
        <div class="container">

            <div class="values-heading reveal">
                <span class="section-label">03 / NOS VALEURS</span>
                <h2>Nos valeurs définissent notre <span>façon de travailler.</span></h2>
                <p>
                    Chaque projet est une occasion de démontrer
                    notre engagement envers l'excellence.
                </p>
            </div>

            <div class="values-grid">

                <article class="value-card reveal">
                    <span class="value-icon"><i class="fa-solid fa-asterisk"></i></span>
                    <span class="value-number">01</span>
                    <h3>Innovation</h3>
                    <p>
                        Explorer de nouvelles approches et utiliser
                        la technologie pour créer des solutions
                        pertinentes.
                    </p>
                </article>

                <article class="value-card reveal">
                    <span class="value-icon"><i class="fa-solid fa-square"></i></span>
                    <span class="value-number">02</span>
                    <h3>Excellence</h3>
                    <p>
                        Rechercher la qualité dans chaque détail,
                        de la conception jusqu'à la livraison.
                    </p>
                </article>

                <article class="value-card reveal">
                    <span class="value-icon"><i class="fa-solid fa-diamond"></i></span>
                    <span class="value-number">03</span>
                    <h3>Engagement</h3>
                    <p>
                        Être impliqué dans chaque projet et respecter
                        les objectifs définis avec nos clients.
                    </p>
                </article>

                <article class="value-card reveal">
                    <span class="value-icon"><i class="fa-solid fa-circle"></i></span>
                    <span class="value-number">04</span>
                    <h3>Créativité</h3>
                    <p>
                        Imaginer des expériences numériques originales,
                        intuitives et adaptées aux utilisateurs.
                    </p>
                </article>

            </div>
        </div>
    </section>

    <!-- APPROACH -->
    <section class="approach-section section-padding">
        <div class="container approach-grid">

            <div class="approach-content reveal">
                <span class="section-label">04 / NOTRE APPROCHE</span>

                <h2>
                    Comprendre.
                    Concevoir.
                    <span>Construire.</span>
                </h2>

                <p>
                    Nous considérons chaque projet comme une collaboration.
                    Avant de développer, nous prenons le temps de comprendre
                    les besoins, les contraintes et les objectifs.
                </p>

                <p>
                    Cette approche nous permet de proposer des solutions
                    cohérentes, fonctionnelles et évolutives.
                </p>

                <a href="{{ url('/contact') }}" wire:navigate class="btn btn-primary">
                    Travaillons ensemble <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>

            <div class="approach-steps reveal">
                <div class="approach-step">
                    <span>01</span>
                    <div>
                        <h3>Écouter</h3>
                        <p>Comprendre votre besoin et votre environnement.</p>
                    </div>
                </div>

                <div class="approach-step">
                    <span>02</span>
                    <div>
                        <h3>Imaginer</h3>
                        <p>Définir une solution adaptée à vos objectifs.</p>
                    </div>
                </div>

                <div class="approach-step">
                    <span>03</span>
                    <div>
                        <h3>Réaliser</h3>
                        <p>Développer et tester votre solution.</p>
                    </div>
                </div>

                <div class="approach-step">
                    <span>04</span>
                    <div>
                        <h3>Accompagner</h3>
                        <p>Vous assister après la mise en production.</p>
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
                    Présenter mon projet <span><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                </a>

            </div>

        </div>

    </section>
</div>
