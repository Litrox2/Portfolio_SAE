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

const cursor = document.querySelector(".cursor");
window.addEventListener("pointermove", (event) => {
    cursor.style.opacity = "1";
    cursor.style.left = `${event.clientX}px`;
    cursor.style.top = `${event.clientY}px`;
});

document.querySelector("#contact-form").addEventListener("submit", (event) => {
    event.preventDefault();
    const sender = document.querySelector("#email").value.trim();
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
    link.addEventListener("click", (event) => {
        const target = document.querySelector(link.getAttribute("href"));
        if (!target) return;
        event.preventDefault();
        target.scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth" });
        history.pushState(null, "", link.getAttribute("href"));
    });
});
