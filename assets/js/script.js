window.addEventListener("DOMContentLoaded", () => {
    const hash = window.location.hash; // ex: #editar-jogo

    if (hash) {
        const el = document.querySelector(hash);
        if (el && el.tagName === "DETAILS") {
            el.setAttribute("open", "true");

            const parent = el.closest(".accordion > details");
            if (parent) parent.setAttribute("open", "true");
        }
    }
});

