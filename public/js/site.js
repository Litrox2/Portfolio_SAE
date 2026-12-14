// Interactions globales : menu clavier/mobile, choix du thème et impression du CV.
const menuButton = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#main-navigation');

// Le menu reste utilisable au clic, au clavier et après un changement de page.
if (menuButton && navigation) {
    menuButton.addEventListener('click', () => {
        const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', String(!isOpen));
        navigation.classList.toggle('is-open', !isOpen);
    });

    navigation.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menuButton.setAttribute('aria-expanded', 'false');
            navigation.classList.remove('is-open');
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            menuButton.setAttribute('aria-expanded', 'false');
            navigation.classList.remove('is-open');
            menuButton.focus();
        }
    });
}

// Mémorise le thème clair ou sombre dans le navigateur, sans cookie ni compte.
const themeButton = document.querySelector('.theme-toggle');
let savedTheme = 'dark';
try {
    savedTheme = window.localStorage.getItem('portfolio-theme') || 'dark';
} catch {
    // Certains navigateurs privés interdisent le stockage local ; le thème sombre reste utilisable.
}

function setTheme(theme) {
    const isLight = theme === 'light';
    const isEnglish = document.documentElement.lang === 'en';
    document.documentElement.dataset.bsTheme = theme;
    document.documentElement.dataset.theme = theme;
    if (themeButton) {
        themeButton.setAttribute('aria-pressed', String(isLight));
        themeButton.textContent = isEnglish
            ? (isLight ? 'Dark theme' : 'Light theme')
            : (isLight ? 'Thème sombre' : 'Thème clair');
        themeButton.setAttribute('aria-label', isEnglish
            ? (isLight ? 'Switch to dark theme' : 'Switch to light theme')
            : (isLight ? 'Activer le thème sombre' : 'Activer le thème clair'));
    }
}

setTheme(savedTheme);
themeButton?.addEventListener('click', () => {
    const nextTheme = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
    try {
        window.localStorage.setItem('portfolio-theme', nextTheme);
    } catch {
        // Le choix s’applique à cette page même si le navigateur bloque sa mémorisation.
    }
    setTheme(nextTheme);
});

// Le bouton d’impression propose aussi l’enregistrement du CV en PDF depuis le navigateur.
document.querySelector('[data-print-cv]')?.addEventListener('click', () => window.print());
