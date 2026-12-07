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

    /* Scroll-linked depth ------------------------------------------------ */
    var hero = document.querySelector(".rgh-hero");
    var parallaxItems = document.querySelectorAll("[data-rgh-parallax]");
    var pin = document.querySelector("[data-rgh-pin]");
    var pinSticky = pin ? pin.querySelector(".rgh-pin-sticky") : null;
    var pinTrack = pin ? pin.querySelector("[data-rgh-pin-track]") : null;
    var menuScroll = document.querySelector("[data-rgh-menu-scroll]");
    var frame = window.requestAnimationFrame || function (callback) { callback(); };
    var scheduled = false;

    function reducedMotion() {
        return window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    }

    function clamp(value, min, max) {
        return Math.max(min, Math.min(max, value));
    }

    function measurePin() {
        if (!pin || !pinSticky || reducedMotion() || window.innerWidth <= 900) {
            if (pin) {
                pin.style.minHeight = "";
            }
            return;
        }

        var distance = clamp(pinSticky.offsetHeight * 0.28, 120, 220);
        pin.style.minHeight = Math.round(pinSticky.offsetHeight + distance) + "px";
    }

    function updateScrollEffects() {
        if (reducedMotion()) {
            parallaxItems.forEach(function (item) {
                item.style.removeProperty("--rgh-parallax-y");
            });
            if (pinTrack) {
                pinTrack.style.removeProperty("--rgh-pin-y");
            }
            return;
        }

        if (hero && parallaxItems.length) {
            var heroRect = hero.getBoundingClientRect();
            var heroProgress = clamp(-heroRect.top / Math.max(hero.offsetHeight, 1), 0, 1);

            parallaxItems.forEach(function (item) {
                var speed = parseFloat(item.getAttribute("data-rgh-parallax")) || 0;
                item.style.setProperty("--rgh-parallax-y", (heroProgress * speed).toFixed(1) + "px");
            });
        }

        if (pin && pinSticky && pinTrack && window.innerWidth > 900) {
            var pinTop = pin.getBoundingClientRect().top + window.scrollY;
            var pinTravel = Math.max(pin.offsetHeight - pinSticky.offsetHeight, 1);
            var pinProgress = clamp(
                (window.scrollY + window.innerHeight * 0.3 - pinTop) / pinTravel,
                0,
                1
            );
            pinTrack.style.setProperty("--rgh-pin-y", (-pinProgress * 22).toFixed(1) + "px");
        }

        if (menuScroll && window.innerWidth > 900) {
            var overflow = menuScroll.scrollWidth - menuScroll.clientWidth;
            if (overflow > 0) {
                var menuTop = menuScroll.getBoundingClientRect().top + window.scrollY;
                var menuStart = menuTop - window.innerHeight * 0.65;
                var menuTravel = Math.max(menuScroll.offsetHeight, 1);
                var menuProgress = clamp((window.scrollY - menuStart) / menuTravel, 0, 1);
                menuScroll.scrollLeft = overflow * menuProgress;
            }
        }
    }

    function scheduleScrollEffects() {
        if (scheduled) {
            return;
        }
        scheduled = true;
        frame(function () {
            scheduled = false;
            updateScrollEffects();
        });
    }

    measurePin();
    updateScrollEffects();
    window.addEventListener("scroll", scheduleScrollEffects, { passive: true });
    window.addEventListener("resize", function () {
        measurePin();
        scheduleScrollEffects();
    });
})();
