    <!-- HEADER -->
    <header class="header" id="header">
        <nav class="navbar container">
            <a href="{{ url('/') }}" wire:navigate class="logo">
                BHEZ<span>PRO</span><span class="logo-dot">.</span>
            </a>

            <button class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu" aria-expanded="false">
                <span></span><span></span>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="{{ url('/') }}" wire:navigate @class(['active' => request()->is('/')])>Accueil</a></li>
                <li><a href="{{ url('/a-propos') }}" wire:navigate @class(['active' => request()->is('a-propos')])>À propos</a></li>
                <li><a href="{{ url('/services') }}" wire:navigate @class(['active' => request()->is('services')])>Services</a></li>
                <li><a href="{{ url('/realisations') }}" wire:navigate @class(['active' => request()->is('realisations')])>Réalisations</a></li>
                <li><a href="{{ url('/contact') }}" wire:navigate @class(['active' => request()->is('contact')])>Contact</a></li>
                <li><a href="{{ url('/devis') }}" wire:navigate class="nav-cta">Démarrer un projet ↗</a></li>
            </ul>

            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Changer de thème">
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
                </svg>
                <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path
                        d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                </svg>
            </button>
        </nav>
    </header>

