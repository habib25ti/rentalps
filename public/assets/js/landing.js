/* =====================================================================
   Ronda Game House — Landing Page interactions
   ===================================================================== */
(function () {
    "use strict";

    var header = document.querySelector("[data-rgh-header]");
    var toggle = document.querySelector("[data-rgh-menu-toggle]");
    var panel = document.querySelector("[data-rgh-nav-panel]");
    var navLinks = document.querySelectorAll(".rgh-nav-link");

    /* Sticky header state ------------------------------------------------ */
    function updateHeader() {
        if (!header) {
            return;
        }
        header.classList.toggle("is-scrolled", window.scrollY > 16);
    }

    updateHeader();
    window.addEventListener("scroll", updateHeader, { passive: true });

    /* Mobile menu -------------------------------------------------------- */
    function closeMenu() {
        if (!toggle || !panel) {
            return;
        }
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Buka navigasi");
        panel.classList.remove("is-open");
        document.body.classList.remove("rgh-menu-open");
    }

    function openMenu() {
        if (!toggle || !panel) {
            return;
        }
        toggle.setAttribute("aria-expanded", "true");
        toggle.setAttribute("aria-label", "Tutup navigasi");
        panel.classList.add("is-open");
        document.body.classList.add("rgh-menu-open");
    }

    if (toggle && panel) {
        toggle.addEventListener("click", function () {
            var isOpen = toggle.getAttribute("aria-expanded") === "true";
            if (isOpen) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        panel.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", closeMenu);
        });

        document.addEventListener("click", function (event) {
            if (!panel.classList.contains("is-open")) {
                return;
            }
            if (!panel.contains(event.target) && !toggle.contains(event.target)) {
                closeMenu();
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeMenu();
            }
        });

        window.addEventListener("resize", function () {
            if (window.innerWidth > 900) {
                closeMenu();
            }
        });
    }

    /* Reveal on scroll --------------------------------------------------- */
    var revealItems = document.querySelectorAll(".rgh-reveal");

    if ("IntersectionObserver" in window && revealItems.length) {
        var revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: "0px 0px -8% 0px",
            threshold: 0.08
        });

        revealItems.forEach(function (item, index) {
            item.style.transitionDelay = Math.min(index % 4, 3) * 55 + "ms";
            revealObserver.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add("is-visible");
        });
    }

    /* Active navigation -------------------------------------------------- */
    var sections = Array.prototype.slice.call(
        document.querySelectorAll("#home, #keunggulan, #paket, #cara-rental, #kontak")
    );

    if ("IntersectionObserver" in window && sections.length) {
        var navObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }
                var id = "#" + entry.target.id;
                navLinks.forEach(function (link) {
                    link.classList.toggle("is-active", link.getAttribute("href") === id);
                });
            });
        }, {
            rootMargin: "-30% 0px -55% 0px",
            threshold: 0
        });

        sections.forEach(function (section) {
            navObserver.observe(section);
        });
    }
})();
