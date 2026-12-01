document.addEventListener("DOMContentLoaded", () => {
    const loader = document.getElementById("pageLoader");
    const menuButton = document.getElementById("menuBtn");
    const sidebar = document.getElementById("sidebar");
    const closeButton = document.getElementById("sidebarClose");
    const darkModeButton = document.getElementById("darkModeToggle");

    const hideLoader = () => {
        if (!loader || loader.classList.contains("hidden")) return;
        loader.classList.add("hidden");
        document.body.classList.add("loaded");
        window.setTimeout(() => loader.remove(), 500);
    };

    if (document.readyState === "complete") hideLoader();
    else window.addEventListener("load", hideLoader, { once: true });
    window.setTimeout(hideLoader, 4000);

    const setMenu = (open) => {
        if (!menuButton || !sidebar) return;
        menuButton.classList.toggle("active", open);
        sidebar.classList.toggle("active", open);
        document.body.classList.toggle("menu-open", open);
        menuButton.setAttribute("aria-expanded", String(open));
        menuButton.setAttribute("aria-label", open ? "Close menu" : "Open menu");
        if (open) closeButton?.focus();
        else menuButton.focus();
    };

    menuButton?.addEventListener("click", () => setMenu(!sidebar?.classList.contains("active")));
    closeButton?.addEventListener("click", () => setMenu(false));
    sidebar?.querySelectorAll("a").forEach(link => link.addEventListener("click", () => setMenu(false)));
    document.addEventListener("keydown", event => {
        if (event.key === "Escape" && sidebar?.classList.contains("active")) setMenu(false);
    });

    if (localStorage.getItem("darkMode") === "enabled") document.body.classList.add("dark-mode");
    darkModeButton?.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        localStorage.setItem("darkMode", document.body.classList.contains("dark-mode") ? "enabled" : "disabled");
    });

    document.querySelectorAll(".facility-image").forEach(item => {
        const image = item.querySelector("img");
        if (!image) return;
        if (image.complete) item.classList.add("img-loaded");
        else image.addEventListener("load", () => item.classList.add("img-loaded"), { once: true });
    });

    const reveals = document.querySelectorAll(".reveal");
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches || !("IntersectionObserver" in window)) {
        reveals.forEach(element => element.classList.add("active"));
        return;
    }

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("active");
            observer.unobserve(entry.target);
        });
    }, { rootMargin: "0px 0px -80px" });

    reveals.forEach(element => observer.observe(element));
});
