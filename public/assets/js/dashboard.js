/* =====================================================================
   Ronda Game House — Dashboard interactions
   Scoped to the authenticated dashboard shell. Loaded after main.js,
   so it only synchronises UI state that the legacy script does not know
   about (mobile backdrop, body scroll lock, aria-expanded).
   ===================================================================== */
(function () {
    'use strict';

    var mqMobile = window.matchMedia('(max-width: 991.98px)');
    var sidebar = document.getElementById('appSidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    var content = document.querySelector('.content');

    function isMobile() {
        return mqMobile.matches;
    }

    function isSidebarOpen() {
        return sidebar && sidebar.classList.contains('open');
    }

    function syncSidebarState() {
        if (!sidebar) return;

        var expanded = isMobile() ? isSidebarOpen() : !isSidebarOpen();
        var showBackdrop = isMobile() && isSidebarOpen();

        if (backdrop) {
            backdrop.classList.toggle('is-visible', showBackdrop);
            backdrop.setAttribute('aria-hidden', showBackdrop ? 'false' : 'true');
        }

        document.body.classList.toggle('app-sidebar-locked', showBackdrop);

        document.querySelectorAll('.sidebar-toggler').forEach(function (button) {
            button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    function closeSidebar() {
        if (!sidebar || !isMobile()) return;
        sidebar.classList.remove('open');
        if (content) content.classList.remove('open');
        syncSidebarState();
    }

    if (sidebar) {
        // main.js toggles the "open" class; mirror it into backdrop/aria state.
        new MutationObserver(syncSidebarState).observe(sidebar, {
            attributes: true,
            attributeFilter: ['class']
        });

        if (backdrop) {
            backdrop.addEventListener('click', closeSidebar);
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeSidebar();
        });

        if (mqMobile.addEventListener) {
            mqMobile.addEventListener('change', syncSidebarState);
        } else if (mqMobile.addListener) {
            mqMobile.addListener(syncSidebarState);
        }

        syncSidebarState();
    }

    // Keep the sidebar toggle button labelled correctly for assistive tech.
    window.addEventListener('resize', syncSidebarState);

    // Success toast (e.g. after a real login redirect)
    var toast = document.getElementById('appToast');
    if (toast) {
        var toastTimer = null;
        var dismissToast = function () {
            if (!toast || toast.classList.contains('is-leaving')) return;
            toast.classList.add('is-leaving');
            window.setTimeout(function () {
                if (toast && toast.parentNode) toast.parentNode.removeChild(toast);
            }, 300);
        };
        var closeButton = toast.querySelector('.app-toast-close');
        if (closeButton) closeButton.addEventListener('click', dismissToast);

        var autohide = parseInt(toast.getAttribute('data-autohide'), 10);
        if (!isNaN(autohide) && autohide > 0) {
            toastTimer = window.setTimeout(dismissToast, autohide);
            toast.addEventListener('mouseenter', function () {
                if (toastTimer) window.clearTimeout(toastTimer);
            });
            toast.addEventListener('focusin', function () {
                if (toastTimer) window.clearTimeout(toastTimer);
            });
        }
    }

    /* -----------------------------------------------------------------
       Livewire progress bar
       ----------------------------------------------------------------- */
    var progress = document.getElementById('appProgress');

    if (progress && window.Livewire && typeof window.Livewire.hook === 'function') {
        try {
            var progressCount = 0;

            var showProgress = function () {
                progressCount++;
                progress.classList.add('is-active');
            };

            var hideProgress = function () {
                progressCount = Math.max(0, progressCount - 1);
                if (progressCount === 0) progress.classList.remove('is-active');
            };

            window.Livewire.hook('commit', function (payload) {
                showProgress();

                var settled = false;
                var finish = function () {
                    if (settled) return;
                    settled = true;
                    hideProgress();
                };

                if (payload && typeof payload.succeed === 'function') payload.succeed(finish);
                if (payload && typeof payload.fail === 'function') payload.fail(finish);

                // Safety net so the bar never stays stuck.
                window.setTimeout(finish, 10000);
            });
        } catch (error) {
            // Never let a Livewire hook failure break the rest of the dashboard UI.
        }
    }

    /* -----------------------------------------------------------------
       Full-page navigation skeleton
       ----------------------------------------------------------------- */
    var navSkeleton = document.getElementById('appNavSkeleton');

    if (navSkeleton) {
        var navTimer = null;

        var hideNavSkeleton = function () {
            if (navTimer) {
                window.clearTimeout(navTimer);
                navTimer = null;
            }
            navSkeleton.classList.remove('is-visible');
        };

        var showNavSkeleton = function (mode) {
            var contentEl = document.querySelector('.content');
            if (contentEl) {
                navSkeleton.style.left = Math.max(0, contentEl.getBoundingClientRect().left) + 'px';
            }
            navSkeleton.classList.toggle('is-list', mode !== 'overview');
            navSkeleton.classList.add('is-visible');
        };

        document.addEventListener('click', function (event) {
            if (event.defaultPrevented || event.button !== 0) return;
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            var link = event.target.closest ? event.target.closest('a[href]') : null;
            if (!link) return;
            if (link.target === '_blank' || link.hasAttribute('download')) return;
            if (link.hasAttribute('wire:click') || link.hasAttribute('data-bs-toggle')) return;
            if (link.closest('.pagination') || link.closest('.app-overlay')) return;

            var href = link.getAttribute('href');
            if (!href || href.charAt(0) === '#') return;

            var url;
            try {
                url = new URL(link.href, window.location.href);
            } catch (error) {
                return;
            }

            if (url.origin !== window.location.origin) return;

            var path = url.pathname.replace(/\/+$/, '') || '/';
            if (path === '/' || path === '/login' || path === '/register') return;
            if (/\.(pdf|zip|rar|jpe?g|png|gif|webp|svg|ico|mp4)$/i.test(url.pathname)) return;
            if (path === (window.location.pathname.replace(/\/+$/, '') || '/') && url.search === window.location.search) return;

            var mode = path === '/dashboard' ? 'overview' : 'list';

            if (navTimer) window.clearTimeout(navTimer);
            navTimer = window.setTimeout(function () {
                showNavSkeleton(mode);
            }, 160);
        }, true);

        window.addEventListener('pageshow', hideNavSkeleton);
        window.addEventListener('load', hideNavSkeleton);
    }

    /* -----------------------------------------------------------------
       Drawers & anchored popovers (Livewire CRUD panels)
       ----------------------------------------------------------------- */
    var overlayFrame = null;
    var OVERLAY_MARGIN = 12;

    function overlayElements() {
        return Array.prototype.slice.call(document.querySelectorAll('[data-app-overlay]'));
    }

    function positionPopover(popover) {
        if (window.matchMedia('(max-width: 767.98px)').matches) {
            // Mobile uses the CSS bottom-sheet presentation.
            popover.style.removeProperty('top');
            popover.style.removeProperty('left');
            return;
        }

        var anchorName = popover.getAttribute('data-anchor');
        if (!anchorName) return;

        var anchor = document.querySelector('[data-anchor-target="' + anchorName + '"]');
        if (!anchor) return;

        var rect = anchor.getBoundingClientRect();
        var width = popover.offsetWidth || 400;
        var height = popover.offsetHeight || 400;
        var vw = document.documentElement.clientWidth;
        var vh = window.innerHeight;

        var spaceLeft = rect.left - OVERLAY_MARGIN;
        var left;

        if (spaceLeft >= width + 10) {
            left = rect.left - width - 10;
        } else if (rect.right + 10 + width + OVERLAY_MARGIN <= vw) {
            left = rect.right + 10;
        } else {
            left = Math.min(Math.max(OVERLAY_MARGIN, rect.right - width), vw - width - OVERLAY_MARGIN);
        }

        var top = rect.top;
        if (top + height > vh - OVERLAY_MARGIN) {
            top = vh - height - OVERLAY_MARGIN;
        }
        if (top < OVERLAY_MARGIN) top = OVERLAY_MARGIN;

        popover.style.left = Math.round(left) + 'px';
        popover.style.top = Math.round(top) + 'px';
    }

    function focusFirstField(popover) {
        if (popover.getAttribute('data-focus-ready') === 'true') return;
        popover.setAttribute('data-focus-ready', 'true');

        var target = popover.querySelector('input:not([type="hidden"]):not([type="file"]), select, textarea');
        if (target && !target.disabled) {
            window.setTimeout(function () {
                target.focus({ preventScroll: true });
            }, 60);
        }
    }

    function refreshOverlays() {
        overlayFrame = null;

        var overlays = overlayElements();
        var hasOverlay = overlays.length > 0;

        document.body.classList.toggle('app-overlay-open', hasOverlay);

        overlays.forEach(function (overlay) {
            if (overlay.hasAttribute('data-app-popover')) {
                positionPopover(overlay);
            }
            focusFirstField(overlay);
        });
    }

    function scheduleOverlayRefresh() {
        if (overlayFrame !== null) return;
        overlayFrame = window.requestAnimationFrame(refreshOverlays);
    }

    function closeTopOverlay() {
        var overlays = overlayElements();
        if (!overlays.length) return false;
        var top = overlays[overlays.length - 1];
        var close = top.querySelector('.app-overlay-close');
        if (close) {
            close.click();
        } else {
            var backdrop = document.querySelector('.app-overlay-backdrop');
            if (backdrop) backdrop.click();
        }
        return true;
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        if (closeTopOverlay()) event.stopPropagation();
    });

    // Keep keyboard focus inside the open drawer/popover.
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Tab') return;

        var overlays = overlayElements();
        if (!overlays.length) return;

        var top = overlays[overlays.length - 1];
        var focusables = Array.prototype.slice.call(top.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        ));

        if (!focusables.length) return;

        var first = focusables[0];
        var last = focusables[focusables.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    window.addEventListener('resize', scheduleOverlayRefresh);
    window.addEventListener('scroll', scheduleOverlayRefresh, true);

    if (window.Livewire && typeof window.Livewire.hook === 'function') {
        try {
            window.Livewire.hook('morph.updated', scheduleOverlayRefresh);
        } catch (error) {
            // MutationObserver below still covers overlay changes.
        }
    }
    document.addEventListener('livewire:navigated', scheduleOverlayRefresh);

    new MutationObserver(scheduleOverlayRefresh).observe(document.body, {
        childList: true,
        subtree: true
    });

    refreshOverlays();
})();
