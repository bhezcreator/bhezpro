<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.public'), Title('BHEZPRO — Créons le digital de demain')] class extends Component {
    //
};
?>

<div>


    <!-- HERO -->
    <section class="hero">
        <div class="hero-grid"></div>

        <div class="container hero-content">
            <div class="hero-text reveal">
                <span class="eyebrow">
                    <span class="status-dot"></span>
                    STUDIO DIGITAL ET TECHNOLOGIQUE
                </span>

                <h1>
                    Transformons vos
                    <span>idées</span> en
                    expériences
                    <span class="outline-text">digitales.</span>
                </h1>

                <p>
                    BHEZPRO conçoit et développe des solutions numériques
                    modernes, performantes et adaptées aux ambitions
                    de votre entreprise.
                </p>

                <div class="hero-actions">
                    <a href="{{ url('/devis') }}" wire:navigate class="btn btn-primary">
                        Démarrer un projet <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                    <a href="{{ url('/realisations') }}" wire:navigate class="btn btn-outline">
                        Découvrir nos projets
                    </a>
                </div>

                <div class="hero-note">
                    <div class="avatar-stack">
                        <span>B</span>
                        <span>P</span>
                        <span>+</span>
                    </div>
                    <span>Innovation · Créativité · Technologie</span>
                </div>
            </div>

            <div class="hero-visual reveal">
                <div class="visual-orbit orbit-one"></div>
                <div class="visual-orbit orbit-two"></div>

                <div class="visual-glow"></div>

                <div class="hero-sphere">
                    <div class="sphere-shine"></div>
                    <div class="sphere-ring"></div>
                </div>

                <div class="floating-card card-code">
                    <span class="card-icon">&lt;/&gt;</span>
                    <div>
                        <strong>Développement</strong>
                        <small>Un code propre et moderne</small>
                    </div>
                </div>

                <div class="floating-card card-design">
                    <span class="design-icon">
                        <i class="fa-solid fa-pen-ruler"></i>
                    </span>
                    <div>
                        <strong>Design créatif</strong>
                        <small>Des expériences exceptionnelles</small>
                    </div>
                </div>

                <span class="visual-label">DES IDÉES À LA RÉALITÉ</span>
            </div>
        </div>

        <div class="hero-bottom container">
            <span>DÉFILER POUR EXPLORER</span>
            <span class="scroll-line"></span>
            <span>01 — 06</span>
        </div>
    </section>

    <div class="container">
        <div class="ticker">
            <div class="ticker-track">

                <span>BHEZPRO STUDIO DIGITAL</span>
                · DÉVELOPPEMENT WEB
                · <span>INNOVATION TECHNOLOGIQUE</span>
                · DESIGN UI / UX
                · SOLUTIONS E-COMMERCE
                · APPLICATIONS MÉTIERS
                · <span>TRANSFORMATION DIGITALE</span>
                · MAINTENANCE & SUPPORT
                · <span>BHEZPRO STUDIO DIGITAL</span>
                · DÉVELOPPEMENT WEB
                · <span>INNOVATION TECHNOLOGIQUE</span>
                · DESIGN UI / UX
                · SOLUTIONS E-COMMERCE
                · APPLICATIONS MÉTIERS
                · <span>TRANSFORMATION DIGITALE</span>
                · MAINTENANCE & SUPPORT
            </div>
        </div>
    </div>

    <!-- INTRODUCTION -->
    <section class="intro section-padding">
        <div class="container intro-grid">
            <div class="section-label reveal">
                <span>01 / QUI SOMMES-NOUS</span>
                <div class="about-art reveal">
                    <div class="about-orbit"></div>
                    <div class="about-disc"><strong>BHEZ<span>PRO</span></strong></div>
                </div>
            </div>

            <div class="intro-content reveal">
                <h2>
                    Nous donnons vie aux idées grâce à la
                    <span>technologie.</span>
                </h2>

                <p>
                    BHEZPRO est une marque technologique orientée vers
                    la conception et le développement de solutions
                    digitales. Notre objectif est de transformer
                    les besoins réels en produits numériques utiles,
                    intuitifs et évolutifs.
                </p>

                <a href="{{ url('/a-propos') }}" wire:navigate class="text-link">
                    En savoir plus sur BHEZPRO <span> <i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <livewire:frontend.featured-services />

    <!-- EXPERTISE -->
    <section class="expertise section-padding">
        <div class="container expertise-grid">
            <div class="expertise-content reveal">
                <span class="section-label">03 / EXPERTISE TECHNOLOGIQUE</span>
                <h2>La bonne technologie pour chaque <span>ambition.</span></h2>
                <p>
                    Nous sélectionnons des technologies modernes
                    et adaptées aux exigences de chaque projet.
                </p>

                <a href="{{ url('/expertise') }}" wire:navigate class="text-link">
                    Découvrir notre expertise <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>

            <div class="tech-list reveal">
                <div class="tech-item"><span>PHP</span><strong>Laravel</strong></div>
                <div class="tech-item"><span>JS</span><strong>JavaScript</strong></div>
                <div class="tech-item"><span>TS</span><strong>TypeScript</strong></div>
                <div class="tech-item"><span>UI</span><strong>HTML / CSS</strong></div>
                <div class="tech-item"><span>DB</span><strong>MySQL</strong></div>
                <div class="tech-item"><span>JS</span><strong>Node.js</strong></div>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO -->
    <livewire:frontend.featured-realisations />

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
                    <h3>Découverte</h3>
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

    <!-- POURQUOI BHEZPRO -->
    <section class="why-kedev section-padding" id="why-kedev">
        <div class="container why-kedev-grid">

            <div class="why-kedev-intro reveal">
                <span class="section-tag">06 / POURQUOI BHEZPRO ?</span>
                <h2>Un partenaire pour <span>concrétiser vos idées.</span></h2>
                <p>Nous associons développement et design pour créer des solutions utiles à votre activité.</p>
                <a href="{{ url('/devis') }}" wire:navigate class="btn btn-primary">Demander un devis
                    <span><i class="fa-solid fa-arrow-up-right-from-square"></i></span></a>
            </div>

            <div class="why-kedev-cards">
                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true"><i class="fa-solid fa-star"></i></span>
                    <h3>Des solutions sur mesure</h3>
                    <p>Chaque solution part de vos objectifs, de vos contraintes et de votre budget.</p>
                </article>

                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true"><i class="fa-solid fa-gear"></i></span>
                    <h3>Des technologies adaptées</h3>
                    <p>Nous choisissons les outils selon le besoin du projet, pas selon la mode.</p>
                </article>

                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true"><i class="fa-solid fa-paint-brush"></i></span>
                    <h3>Un design soigné</h3>
                    <p>Des interfaces claires, responsives et agréables à utiliser.</p>
                </article>

                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true"><i class="fa-solid fa-hand-holding-heart"></i></span>
                    <h3>Un accompagnement clair</h3>
                    <p>Un échange suivi, de l'analyse du besoin jusqu'à la livraison.</p>
                </article>
            </div>

        </div>
    </section>
</div>
