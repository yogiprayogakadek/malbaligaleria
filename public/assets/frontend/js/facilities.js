document.addEventListener("DOMContentLoaded", () => {
    const loader = document.getElementById("pageLoader");
    const menuButton = document.getElementById("menuBtn");
    const sidebar = document.getElementById("sidebar");
    const closeButton = document.getElementById("sidebarClose");
    const darkModeButton = document.getElementById("darkModeToggle");

    const hideLoader = () => {
        if (!loader) return;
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
        if (open) closeButton?.focus();
        else menuButton.focus();
    };

    menuButton?.addEventListener("click", () => setMenu(true));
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
});
