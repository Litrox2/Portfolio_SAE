// Interactions de l'application Symfony : menu, pointeur, formulaire mailto et ancres.
// Les contenus principaux viennent des templates et contrôleurs ; aucun service distant n'est appelé ici.
const contactEmail = "dorianccoupat@gmail.com";

const menuButton = document.querySelector(".menu-toggle");
const navigation = document.querySelector(".navigation");
menuButton.addEventListener("click", () => {
    const isOpen = menuButton.getAttribute("aria-expanded") === "true";
    menuButton.setAttribute("aria-expanded", String(!isOpen));
    navigation.classList.toggle("is-open", !isOpen);
});
navigation.querySelectorAll("a").forEach((link) =>
    link.addEventListener("click", () => {
        menuButton.setAttribute("aria-expanded", "false");
        navigation.classList.remove("is-open");
    }),
);

// Le formulaire ouvre l'application mail du visiteur ; le serveur ne stocke pas le message.
document.querySelector("#contact-form").addEventListener("submit", (event) => {
    event.preventDefault();
    const sender = document.querySelector("#email").value.trim();
    const subject = encodeURIComponent("Contact depuis ton portfolio");
    const body = encodeURIComponent(
        `Bonjour,\n\nTu peux me répondre à l’adresse : ${sender}\n\n`,
    );
    window.location.href = `mailto:${contactEmail}?subject=${subject}&body=${body}`;
});

// Année automatique et défilement doux ; respecte le réglage d'accessibilité du navigateur.
document.querySelector("#year").textContent = new Date().getFullYear();
const reduceMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
).matches;
document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener("click", (event) => {
        const target = document.querySelector(link.getAttribute("href"));
        if (!target) return;
        event.preventDefault();
        target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
        history.pushState(null, "", link.getAttribute("href"));
    });
});
