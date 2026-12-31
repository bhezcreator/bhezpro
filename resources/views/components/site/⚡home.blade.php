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
                    STUDIO DIGITAL & TECHNOLOGIQUE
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
                        Démarrer un projet <span>↗</span>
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
                        <strong>Development</strong>
                        <small>Clean & Modern Code</small>
                    </div>
                </div>

                <div class="floating-card card-design">
                    <span class="design-icon">✦</span>
                    <div>
                        <strong>Creative Design</strong>
                        <small>Beautiful Experiences</small>
                    </div>
                </div>

                <span class="visual-label">IDEAS INTO REALITY</span>
            </div>
        </div>

        <div class="hero-bottom container">
            <span>SCROLL TO EXPLORE</span>
            <span class="scroll-line"></span>
            <span>01 — 06</span>
        </div>
    </section>

    <div class="container">
        <div class="ticker">
            <div class="ticker-track"><span>BHEZPRO DIGITAL STUDIO</span> · WEB DEVELOPMENT · <span>CREATIVE
                    TECHNOLOGY</span> · UI / UX DESIGN · <span>BHEZPRO DIGITAL STUDIO</span> · WEB DEVELOPMENT ·
                <span>CREATIVE TECHNOLOGY</span> · UI / UX DESIGN ·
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
                    En savoir plus sur BHEZPRO <span>↗</span>
                </a>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section class="services section-padding">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <span class="section-label">02 / NOS SERVICES</span>
                    <h2>Des solutions pensées<br>pour <span>évoluer.</span></h2>
                </div>

                <a href="{{ url('/services') }}" wire:navigate class="text-link">
                    Tous nos services ↗
                </a>
            </div>

            <div class="services-grid">

                <article class="service-card reveal">
                    <span class="service-number">01</span>
                    <div class="service-icon">⌘</div>
                    <h3>Développement web</h3>
                    <p>
                        Des sites web professionnels, modernes,
                        rapides et adaptés à tous les écrans.
                    </p>
                    <a href="{{ url('/services') }}" wire:navigate>En savoir plus ↗</a>
                </article>

                <article class="service-card featured reveal">
                    <span class="service-number">02</span>
                    <div class="service-icon">▣</div>
                    <h3>Applications métiers</h3>
                    <p>
                        Des applications sur mesure pour automatiser
                        et optimiser vos activités professionnelles.
                    </p>
                    <a href="{{ url('/services') }}" wire:navigate>En savoir plus ↗</a>
                </article>

                <article class="service-card reveal">
                    <span class="service-number">03</span>
                    <div class="service-icon">✳</div>
                    <h3>UI/UX Design</h3>
                    <p>
                        Des interfaces intuitives qui associent
                        esthétique, simplicité et efficacité.
                    </p>
                    <a href="{{ url('/services') }}" wire:navigate>En savoir plus ↗</a>
                </article>

            </div>
        </div>
    </section>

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
                    Découvrir notre expertise ↗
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
    <section class="portfolio section-padding">
        <div class="container">
            <div class="section-heading reveal">
                <div>
                    <span class="section-label">04 / NOS RÉALISATIONS</span>
                    <h2>Le digital en <span>action.</span></h2>
                </div>

                <a href="{{ url('/realisations') }}" wire:navigate class="text-link">
                    Voir tous les projets ↗
                </a>
            </div>

            <div class="portfolio-grid">
                <article class="project-card reveal">
                    <div class="project-image project-one">
                        <span class="project-placeholder">WEB PROJECT</span>
                    </div>
                    <div class="project-info">
                        <div>
                            <h3>Projet Digital 01</h3>
                            <p>Site web professionnel</p>
                        </div>
                        <span>↗</span>
                    </div>
                </article>

                <article class="project-card reveal">
                    <div class="project-image project-two">
                        <span class="project-placeholder">APP PROJECT</span>
                    </div>
                    <div class="project-info">
                        <div>
                            <h3>Projet Digital 02</h3>
                            <p>Application de gestion</p>
                        </div>
                        <span>↗</span>
                    </div>
                </article>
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
                    <span>→</span></a>
            </div>

            <div class="why-kedev-cards">
                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true">✦</span>
                    <h3>Des solutions sur mesure</h3>
                    <p>Chaque solution part de vos objectifs, de vos contraintes et de votre budget.</p>
                </article>

                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true">⚙</span>
                    <h3>Des technologies adaptées</h3>
                    <p>Nous choisissons les outils selon le besoin du projet, pas selon la mode.</p>
                </article>

                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true">◈</span>
                    <h3>Un design soigné</h3>
                    <p>Des interfaces claires, responsives et agréables à utiliser.</p>
                </article>

                <article class="why-card reveal">
                    <span class="why-icon" aria-hidden="true">◎</span>
                    <h3>Un accompagnement clair</h3>
                    <p>Un échange suivi, de l'analyse du besoin jusqu'à la livraison.</p>
                </article>
            </div>

        </div>
    </section>
</div>
