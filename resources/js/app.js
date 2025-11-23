import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

    document.addEventListener("DOMContentLoaded", () => {
        const body = document.body;
        const toggleBtn = document.querySelector(".sidebar-toggle-btn-internal");

        if (toggleBtn) {
            toggleBtn.addEventListener("click", () => {
                body.classList.toggle("sidebar-collapsed");
                const isCollapsed = body.classList.contains("sidebar-collapsed");
                localStorage.setItem("sidebar-collapsed", isCollapsed);
            });
        }

        // Restaurar estado al recargar
        if (localStorage.getItem("sidebar-collapsed") === "true") {
            body.classList.add("sidebar-collapsed");
        }
    });
