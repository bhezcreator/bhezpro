/* ==========================================================
   KEBHEZ - SCRIPT PRINCIPAL
   ========================================================== */

document.addEventListener("DOMContentLoaded", () => {
    initThemeToggle();
    initHeader();
    initMobileMenu();
    initReveal();
    initCurrentYear();
    initContactForm();
    initBackToTop();
});

/* ---------- Mode sombre ---------- */
function initThemeToggle() {
    const STORAGE_KEY = "kedev-theme";
    const root = document.documentElement;
    const button = document.querySelector("#themeToggle");
    const systemDark = window.matchMedia("(prefers-color-scheme: dark)");

    const getSavedTheme = () => {
        try {
            const theme = localStorage.getItem(STORAGE_KEY);
            return theme === "dark" || theme === "light" ? theme : null;
        } catch {
            return null; // stockage bloqué par le navigateur
        }
    };

    const saveTheme = theme => {
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch {
            // le thème reste appliqué sur la page en cours
        }
    };

    const applyTheme = theme => {
        root.dataset.theme = theme;

        if (button) {
            const label = theme === "dark"
                ? "Activer le mode clair"
                : "Activer le mode sombre";

            button.setAttribute("aria-label", label);
            button.title = label;
        }
    };

    // Choix enregistré, sinon préférence du système
    applyTheme(getSavedTheme() ?? (systemDark.matches ? "dark" : "light"));

    button?.addEventListener("click", () => {
        const theme = root.dataset.theme === "dark" ? "light" : "dark";
        applyTheme(theme);
        saveTheme(theme);
    });

    // Suit le système tant que le visiteur n'a rien choisi
    systemDark.addEventListener("change", event => {
        if (!getSavedTheme()) applyTheme(event.matches ? "dark" : "light");
    });

    // Synchronise les autres onglets ouverts
    window.addEventListener("storage", event => {
        if (event.key === STORAGE_KEY && getSavedTheme()) applyTheme(getSavedTheme());
    });
}

/* ---------- Header au scroll ---------- */
function initHeader() {
    const header = document.querySelector("#header");
    if (!header) return;

    const updateHeader = () => {
        header.classList.toggle("scrolled", window.scrollY > 30);
    };

    window.addEventListener("scroll", updateHeader, { passive: true });
    updateHeader();
}

/* ---------- Menu mobile ---------- */
function initMobileMenu() {
    const menuToggle = document.querySelector("#menuToggle");
    const navLinks = document.querySelector("#navLinks");
    if (!menuToggle || !navLinks) return;

    const setMenu = isOpen => {
        navLinks.classList.toggle("open", isOpen);
        menuToggle.setAttribute("aria-expanded", String(isOpen));
        menuToggle.setAttribute("aria-label", isOpen ? "Fermer le menu" : "Ouvrir le menu");
    };

    menuToggle.addEventListener("click", () => {
        setMenu(!navLinks.classList.contains("open"));
    });

    navLinks.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => setMenu(false));
    });

    document.addEventListener("keydown", event => {
        if (event.key === "Escape" && navLinks.classList.contains("open")) {
            setMenu(false);
            menuToggle.focus();
        }
    });
}

/* ---------- Animations au scroll ---------- */
function initReveal() {
    const elements = document.querySelectorAll(".reveal");

    if (!("IntersectionObserver" in window)) {
        elements.forEach(element => element.classList.add("visible"));
        return;
    }

    const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                obs.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    elements.forEach(element => observer.observe(element));
}

/* ---------- Année automatique ---------- */
function initCurrentYear() {
    document.querySelectorAll("#year, #currentYear").forEach(element => {
        element.textContent = new Date().getFullYear();
    });
}

/* ---------- Formulaire de contact ---------- */
function initContactForm() {
    const form = document.querySelector("#contactForm");
    const feedback = document.querySelector("#formFeedback");
    if (!form || !feedback) return;

    const showFeedback = (message, type) => {
        feedback.textContent = message;
        feedback.className = `form-feedback ${type}`;
    };

    form.addEventListener("submit", event => {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        const isMissing = ["name", "email", "subject", "message"]
            .some(field => !String(formData.get(field) ?? "").trim());

        if (isMissing) {
            showFeedback("Veuillez remplir tous les champs obligatoires.", "error");
            return;
        }

        // Pas encore de serveur : Laravel / Livewire prendra en charge l'envoi réel.
        showFeedback(
            "Votre formulaire est valide. La connexion à un service d'envoi sera nécessaire pour transmettre réellement votre message.",
            "success"
        );
    });
}

/* ---------- Retour en haut ---------- */
function initBackToTop() {
    const button = document.querySelector("#backToTop");
    if (!button) return;

    const toggleButton = () => {
        button.classList.toggle("visible", window.scrollY > 400);
    };

    window.addEventListener("scroll", toggleButton, { passive: true });
    toggleButton();

    button.addEventListener("click", () => {
        const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    });
}





