<!-- HEADER -->
<header class="header" id="header">
    <nav class="navbar container">

        <!-- LOGO -->
        <a href="{{ url('/') }}" wire:navigate class="logo">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo BHEZPRO">
        </a>

        <!-- NAVIGATION -->
        <ul class="nav-links" id="navLinks">

            <li>
                <a href="{{ url('/') }}" wire:navigate @class(['active' => request()->is('/')])>
                    Accueil
                </a>
            </li>

            <li>
                <a href="{{ url('/a-propos') }}" wire:navigate @class(['active' => request()->is('a-propos')])>
                    À propos
                </a>
            </li>

            <li>
                <a href="{{ url('/services') }}" wire:navigate @class(['active' => request()->is('services')])>
                    Services
                </a>
            </li>

            <li>
                <a href="{{ url('/realisations') }}" wire:navigate @class(['active' => request()->is('realisations')])>
                    Réalisations
                </a>
            </li>

            <li>
                <a href="{{ url('/contact') }}" wire:navigate @class(['active' => request()->is('contact')])>
                    Contact
                </a>
            </li>

            <li>
                <a href="{{ url('/devis') }}" wire:navigate class="nav-cta">
                    Démarrer un projet
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </li>

        </ul>

        <!-- THEME TOGGLE -->
        <button type="button" class="theme-toggle" id="themeToggle" aria-label="Changer de thème">

            <i class="fa-solid fa-moon icon-moon" aria-hidden="true"></i>
            <i class="fa-solid fa-sun icon-sun" aria-hidden="true"></i>

        </button>

        <!-- MENU MOBILE -->
        <button type="button" class="menu-toggle" id="menuToggle" aria-label="Ouvrir le menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </nav>
</header>
