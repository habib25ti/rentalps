/* =====================================================================
   Ronda Game House — Auth interactions
   - slide between login and register without a page reload
   - show/hide password
   - inline validation states (server validation remains authoritative)
   - submit loading state
   ===================================================================== */
(function () {
    'use strict';

    function setClientError(field, message) {
        var error = field ? field.querySelector('[data-client-error]') : null;
        if (!error) return;
        if (!message) {
            error.hidden = true;
            error.textContent = '';
            return;
        }
        error.hidden = false;
        error.innerHTML = '<i class="fa fa-exclamation-circle" aria-hidden="true"></i><span></span>';
        error.querySelector('span').textContent = message;
    }

    function validateField(input) {
        var field = input.closest('.auth-field');
        var value = input.value.trim();
        var valid = input.checkValidity();

        if (!value) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            setClientError(field, input.type === 'email' ? 'Email wajib diisi.' : 'Kolom ini wajib diisi.');
            return false;
        }

        if (!valid) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            setClientError(field, input.type === 'email' ? 'Format email belum benar.' : 'Nilai belum valid.');
            return false;
        }

        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        setClientError(field, '');
        return true;
    }

    function clearInvalid(input) {
        var field = input.closest('.auth-field');
        input.classList.remove('is-invalid');
        if (field) {
            var serverError = field.querySelector('.auth-error:not([data-client-error]):not([hidden])');
            if (serverError) serverError.setAttribute('hidden', '');
        }
        setClientError(field, '');
    }

    // Password visibility
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-password-toggle'));
            if (!input) return;

            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');

            var icon = button.querySelector('i');
            if (icon) icon.className = show ? 'fa fa-eye-slash' : 'fa fa-eye';

            input.focus({ preventScroll: true });
        });
    });

    // Forms
    document.querySelectorAll('[data-auth-form]').forEach(function (form) {
        var submit = form.querySelector('[data-auth-submit]');
        var label = submit ? submit.querySelector('.auth-btn-label') : null;
        var defaultLabel = label ? label.textContent : '';
        var loadingLabel = submit ? (submit.getAttribute('data-loading-text') || 'Memproses...') : '';

        form.querySelectorAll('.auth-input').forEach(function (input) {
            var shouldRevalidate = false;

            input.addEventListener('input', function () {
                clearInvalid(input);
                if (shouldRevalidate) validateField(input);
            });

            input.addEventListener('blur', function () {
                if (input.value.trim() !== '') {
                    shouldRevalidate = true;
                    validateField(input);
                }
            });
        });

        form.addEventListener('submit', function (event) {
            var inputs = Array.prototype.slice.call(form.querySelectorAll('.auth-input'));
            var firstInvalid = null;

            inputs.forEach(function (input) {
                var ok = validateField(input);
                if (!ok && !firstInvalid) firstInvalid = input;
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
                return;
            }

            if (submit) {
                submit.disabled = true;
                submit.classList.add('is-loading');
                submit.setAttribute('aria-busy', 'true');
                if (label) label.textContent = loadingLabel;
            }
        });

        // Restore button if the browser restores the page from bfcache.
        window.addEventListener('pageshow', function () {
            if (!submit) return;
            submit.disabled = false;
            submit.classList.remove('is-loading');
            submit.removeAttribute('aria-busy');
            if (label) label.textContent = defaultLabel;
        });
    });

    // -----------------------------------------------------------------
    // Login / register slide (no page reload)
    // -----------------------------------------------------------------
    var shell = document.getElementById('authShell');

    if (shell) {
        var panels = Array.prototype.slice.call(shell.querySelectorAll('[data-auth-panel]'));
        var asideContents = Array.prototype.slice.call(shell.querySelectorAll('[data-auth-content]'));
        var compactTag = shell.querySelector('[data-auth-compact]');
        var currentMode = shell.getAttribute('data-auth-mode') === 'register' ? 'register' : 'login';
        var canAnimate = !window.matchMedia('(max-width: 820px)').matches;

        function modeFromUrl() {
            return /\/register\/?$/.test(window.location.pathname) ? 'register' : 'login';
        }

        function syncPanels(mode) {
            panels.forEach(function (panel) {
                var isActive = panel.getAttribute('data-auth-panel') === mode;
                panel.setAttribute('aria-hidden', isActive ? 'false' : 'true');
                panel.inert = !isActive;
            });

            asideContents.forEach(function (content) {
                var isActive = content.getAttribute('data-auth-content') === mode;
                content.setAttribute('aria-hidden', isActive ? 'false' : 'true');
                content.inert = !isActive;
            });

            if (compactTag) {
                compactTag.textContent = mode === 'register' ? 'Daftar akun' : 'Masuk akun';
            }
        }

        function focusActiveField() {
            var panel = shell.querySelector('[data-auth-panel="' + currentMode + '"]');
            if (!panel) return;
            var input = panel.querySelector('.auth-input');
            if (input) input.focus({ preventScroll: true });
        }

        function setMode(mode, options) {
            options = options || {};
            if (mode !== 'login' && mode !== 'register') return;
            if (mode === currentMode && !options.force) return;

            currentMode = mode;
            shell.setAttribute('data-auth-mode', mode);
            shell.classList.toggle('is-register', mode === 'register');
            syncPanels(mode);

            var title = shell.getAttribute(mode === 'register' ? 'data-title-register' : 'data-title-login');
            if (title) document.title = title;

            if (options.push && window.history && window.history.pushState) {
                var url = shell.getAttribute(mode === 'register' ? 'data-register-url' : 'data-login-url');
                if (url) {
                    window.history.pushState({ authMode: mode }, '', url);
                }
            }

            if (options.focus) {
                window.setTimeout(focusActiveField, canAnimate ? 360 : 0);
            }
        }

        // Make the initial server-rendered state consistent.
        syncPanels(currentMode);

        shell.addEventListener('click', function (event) {
            var trigger = event.target.closest ? event.target.closest('[data-auth-switch]') : null;
            if (!trigger) return;
            event.preventDefault();
            setMode(trigger.getAttribute('data-auth-switch'), { push: true, focus: true });
        });

        window.addEventListener('popstate', function () {
            canAnimate = !window.matchMedia('(max-width: 820px)').matches;
            setMode(modeFromUrl(), { push: false, focus: false });
        });
    }
})();
