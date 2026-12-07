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

const grid = document.querySelector("#project-grid");
const projets = window.PROJETS || [];
const chemin = (p, fichier) => `${p.dossier}/${fichier}`;

function el(tag, attrs = {}, text) {
    const node = document.createElement(tag);
    Object.entries(attrs).forEach(([k, v]) => node.setAttribute(k, v));
    if (text !== undefined) node.textContent = text;
    return node;
}

if (!projets.length) {
    grid.append(
        el("p", { class: "empty" }, "Ajoute tes projets dans projets.js."),
    );
}

projets.forEach((p, i) => {
    const card = el("button", {
        class: "project-card",
        type: "button",
        "aria-label": `Ouvrir le projet ${p.titre}`,
    });
    const media = el("div", { class: "project-media" });
    const img = el("img", {
        src: chemin(p, p.couverture),
        alt: `Aperçu de ${p.titre}`,
        loading: "lazy",
    });
    media.append(
        el("span", { class: "project-num" }, String(i + 1).padStart(2, "0")),
        img,
    );
    const meta = el("div", { class: "project-meta" });
    const txt = el("div");
    txt.append(
        el("h3", {}, p.titre),
        el("p", {}, `${p.categorie} — ${p.annee}`),
    );
    meta.append(
        txt,
        el("span", { class: "project-arrow", "aria-hidden": "true" }, "↗"),
    );
    card.append(media, meta);
    card.addEventListener("click", () => openProject(p));
    grid.append(card);
});

const modal = document.querySelector("#modal");
const modalImages = document.querySelector("#modal-images");
let lastFocus = null;

function openProject(p) {
    lastFocus = document.activeElement;
    document.querySelector("#modal-title").textContent = p.titre;
    document.querySelector("#modal-meta").textContent =
        `${p.categorie} — ${p.annee}`;
    document.querySelector("#modal-desc").textContent = p.description || "";
    const link = document.querySelector("#modal-link");
    if (p.lien) {
        link.href = p.lien;
        link.hidden = false;
    } else {
        link.hidden = true;
    }
    modalImages.replaceChildren(
        ...(p.images || []).map((f) =>
            el("img", {
                src: chemin(p, f),
                alt: `${p.titre} — ${f}`,
                loading: "lazy",
            }),
        ),
    );
    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    modal.scrollTop = 0;
    document.body.style.overflow = "hidden";
    modal.querySelector(".modal-close").focus();
}

function closeProject() {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
    if (lastFocus) lastFocus.focus();
}

modal.querySelector(".modal-close").addEventListener("click", closeProject);
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal.classList.contains("is-open"))
        closeProject();
});

const cursor = document.querySelector(".cursor");
window.addEventListener("pointermove", (e) => {
    cursor.style.opacity = "1";
    cursor.style.left = e.clientX + "px";
    cursor.style.top = e.clientY + "px";
});
document.addEventListener("pointerover", (e) => {
    cursor.classList.toggle("is-big", !!e.target.closest(".project-card"));
});

document.querySelector("#contact-form").addEventListener("submit", (event) => {
    event.preventDefault();
    const sender = document.querySelector("#email").value.trim();
    const note = document.querySelector("#form-note");
    if (contactEmail === "votre-adresse@exemple.fr") {
        note.textContent =
            "Remplace d’abord l’adresse de contact dans script.js par la tienne.";
        return;
    }
    const subject = encodeURIComponent("Contact depuis ton portfolio");
    const body = encodeURIComponent(
        `Bonjour,\n\nTu peux me répondre à l’adresse : ${sender}\n\n`,
    );
    window.location.href = `mailto:${contactEmail}?subject=${subject}&body=${body}`;
});

document.querySelector("#year").textContent = new Date().getFullYear();
const reduceMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
).matches;
document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener("click", (e) => {
        const target = document.querySelector(link.getAttribute("href"));
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
        history.pushState(null, "", link.getAttribute("href"));
    });
});
