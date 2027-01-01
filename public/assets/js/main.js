window.moveServices = function (button, direction) {
    const carousel = button.closest('.services-carousel')?.querySelector('.services-grid');
    const card = carousel?.querySelector('.service-card');

    if (!card) return;

    const gap = parseFloat(getComputedStyle(carousel).columnGap) || 0;
    const max = carousel.scrollWidth - carousel.clientWidth;
    let left = carousel.scrollLeft + direction * (card.offsetWidth + gap);

    if (direction > 0 && carousel.scrollLeft >= max - 5) left = 0;
    if (direction < 0 && carousel.scrollLeft <= 5) left = max;

    carousel.scrollTo({ left, behavior: 'smooth' });
};

/* ==========================================================
   BHEZPRO - SCRIPT PRINCIPAL (compatible wire:navigate)
   Chargé une seule fois : les clics sont délégués à document,
   les éléments de page sont réinitialisés à chaque navigation.
   ========================================================== */

const STORAGE_KEY = "kedev-theme";
const systemDark = window.matchMedia("(prefers-color-scheme: dark)");
let revealObserver = null;

/* ---------- Mode sombre ---------- */
function getSavedTheme() {
    try {
        const theme = localStorage.getItem(STORAGE_KEY);
        return theme === "dark" || theme === "light" ? theme : null;
    } catch {
        return null; // stockage bloqué par le navigateur
    }
}

function saveTheme(theme) {
    try {
        localStorage.setItem(STORAGE_KEY, theme);
    } catch {
        // le thème reste appliqué sur la page en cours
    }
}

function applyTheme(theme) {
    document.documentElement.dataset.theme = theme;

    const button = document.querySelector("#themeToggle");
    if (!button) return;

    const label = theme === "dark" ? "Activer le mode clair" : "Activer le mode sombre";
    button.setAttribute("aria-label", label);
    button.title = label;
}

function currentTheme() {
    return getSavedTheme() ?? (systemDark.matches ? "dark" : "light");
}

/* ---------- Menu mobile ---------- */
function setMenu(isOpen) {
    const toggle = document.querySelector("#menuToggle");
    const links = document.querySelector("#navLinks");
    if (!toggle || !links) return;

    links.classList.toggle("open", isOpen);
    toggle.setAttribute("aria-expanded", String(isOpen));
    toggle.setAttribute("aria-label", isOpen ? "Fermer le menu" : "Ouvrir le menu");
}

function isMenuOpen() {
    return document.querySelector("#navLinks")?.classList.contains("open") ?? false;
}

/* ---------- Header et retour en haut ---------- */
function updateOnScroll() {
    document.querySelector("#header")?.classList.toggle("scrolled", window.scrollY > 30);
    document.querySelector("#backToTop")?.classList.toggle("visible", window.scrollY > 400);
}

/* ---------- Animations au scroll ---------- */
function initReveal() {
    revealObserver?.disconnect(); // oublie les éléments de la page précédente

    const elements = document.querySelectorAll(".reveal");

    if (!("IntersectionObserver" in window)) {
        elements.forEach(element => element.classList.add("visible"));
        return;
    }

    revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    elements.forEach(element => revealObserver.observe(element));
}

/* ---------- Écouteurs globaux (branchés une seule fois) ---------- */
document.addEventListener("click", event => {
    const target = event.target;

    if (target.closest("#themeToggle")) {
        const theme = document.documentElement.dataset.theme === "dark" ? "light" : "dark";
        applyTheme(theme);
        saveTheme(theme);
        return;
    }

    if (target.closest("#menuToggle")) {
        setMenu(!isMenuOpen());
        return;
    }

    if (target.closest("#navLinks a")) {
        setMenu(false);
        return;
    }

    if (target.closest("#backToTop")) {
        const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    }
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape" && isMenuOpen()) {
        setMenu(false);
        document.querySelector("#menuToggle")?.focus();
    }
});

/* Formulaire de contact : sera remplacé par Livewire à l'étape 4 */
document.addEventListener("submit", event => {
    const form = event.target.closest("#contactForm");
    const feedback = document.querySelector("#formFeedback");
    if (!form || !feedback) return;

    event.preventDefault();

    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const formData = new FormData(form);
    const isMissing = ["name", "email", "subject", "message"]
        .some(field => !String(formData.get(field) ?? "").trim());

    feedback.textContent = isMissing
        ? "Veuillez remplir tous les champs obligatoires."
        : "Votre formulaire est valide. La connexion à un service d'envoi sera nécessaire pour transmettre réellement votre message.";
    feedback.className = `form-feedback ${isMissing ? "error" : "success"}`;
});

window.addEventListener("scroll", updateOnScroll, { passive: true });

// Suit le système tant que le visiteur n'a rien choisi
systemDark.addEventListener("change", () => applyTheme(currentTheme()));

// Synchronise les autres onglets ouverts
window.addEventListener("storage", event => {
    if (event.key === STORAGE_KEY) applyTheme(currentTheme());
});

/* ---------- À chaque page (premier chargement compris) ---------- */
document.addEventListener("livewire:navigated", () => {
    applyTheme(currentTheme());
    updateOnScroll();
    initReveal();
});



