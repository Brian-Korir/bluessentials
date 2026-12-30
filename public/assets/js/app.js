/* Blue Essentials Ltd - storefront & admin interactions (vanilla JS) */
(function () {
    'use strict';

    function $(selector, scope) { return (scope || document).querySelector(selector); }
    function $$(selector, scope) {
        return Array.prototype.slice.call((scope || document).querySelectorAll(selector));
    }
    function on(el, type, handler, options) {
        if (el) { el.addEventListener(type, handler, options || false); }
    }
    function reducedMotion() {
        return !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    }

    /* ------------------------------------------------------------------
     * Body scroll lock (shared by all drawers)
     * ------------------------------------------------------------------ */
    var scrollLocks = {};
    function setScrollLock(name, locked) {
        if (locked) { scrollLocks[name] = true; } else { delete scrollLocks[name]; }
        document.body.classList.toggle('no-scroll', Object.keys(scrollLocks).length > 0);
    }

    /* ------------------------------------------------------------------
     * Toasts (storefront)
     * ------------------------------------------------------------------ */
    function dismissToast(toast) {
        if (!toast || toast.classList.contains('is-leaving')) { return; }
        toast.classList.add('is-leaving');
        var removed = false;
        function remove() {
            if (removed) { return; }
            removed = true;
            if (toast.parentNode) { toast.parentNode.removeChild(toast); }
        }
        on(toast, 'transitionend', remove, { once: true });
        window.setTimeout(remove, 400);
    }
    $$('[data-toast]').forEach(function (toast) {
        var timeout = parseInt(toast.getAttribute('data-toast-timeout') || '6500', 10);
        if (isNaN(timeout) || timeout < 1000) { timeout = 6500; }
        var timer = null;
        function stopTimer() {
            if (timer !== null) {
                window.clearTimeout(timer);
                timer = null;
            }
        }
        function startTimer() {
            stopTimer();
            if (toast.classList.contains('is-leaving')) { return; }
            timer = window.setTimeout(function () { dismissToast(toast); }, timeout);
        }
        $$('[data-toast-close]', toast).forEach(function (btn) {
            on(btn, 'click', function () {
                stopTimer();
                dismissToast(toast);
            });
        });
        // Give people time to read and use toast actions; pause while hovered or focused.
        on(toast, 'mouseenter', stopTimer);
        on(toast, 'mouseleave', startTimer);
        on(toast, 'focusin', stopTimer);
        on(toast, 'focusout', startTimer);
        startTimer();
    });

    /* ------------------------------------------------------------------
     * Lightweight inline cues (small-step confirmations)
     * ------------------------------------------------------------------ */
    $$('[data-inline-cue]').forEach(function (cue) {
        var raw = cue.getAttribute('data-inline-cue');
        var delay = parseInt(raw || '4500', 10);
        if (isNaN(delay) || delay < 1500) { delay = 4500; }
        window.setTimeout(function () {
            cue.classList.add('is-leaving');
            window.setTimeout(function () {
                if (cue.parentNode) { cue.parentNode.removeChild(cue); }
            }, 320);
        }, delay);
    });

    /* ------------------------------------------------------------------
     * Header state on scroll
     * ------------------------------------------------------------------ */
    var siteHeader = document.getElementById('siteHeader');
    if (siteHeader) {
        var syncHeader = function () {
            siteHeader.classList.toggle('is-scrolled', (window.pageYOffset || window.scrollY || 0) > 8);
        };
        on(window, 'scroll', syncHeader, { passive: true });
        syncHeader();
    }

    /* ------------------------------------------------------------------
     * Search drawer
     * ------------------------------------------------------------------ */
    var searchDrawer = document.getElementById('searchDrawer');
    var searchToggles = $$('[data-search-toggle]');

    function openSearch() {
        if (!searchDrawer) { return; }
        searchDrawer.hidden = false;
        searchToggles.forEach(function (btn) { btn.setAttribute('aria-expanded', 'true'); });
        var input = $('[data-search-input]', searchDrawer);
        if (input) { window.setTimeout(function () { input.focus(); }, 30); }
    }
    function closeSearch() {
        if (!searchDrawer || searchDrawer.hidden) { return; }
        searchDrawer.hidden = true;
        searchToggles.forEach(function (btn) { btn.setAttribute('aria-expanded', 'false'); });
    }
    searchToggles.forEach(function (btn) {
        on(btn, 'click', function () {
            if (!searchDrawer) { return; }
            if (searchDrawer.hidden) { openSearch(); } else { closeSearch(); }
        });
    });
    $$('[data-search-close]').forEach(function (btn) { on(btn, 'click', closeSearch); });
    on(document, 'click', function (event) {
        if (!searchDrawer || searchDrawer.hidden) { return; }
        var target = event.target;
        if (searchDrawer.contains(target)) { return; }
        for (var i = 0; i < searchToggles.length; i++) {
            if (searchToggles[i].contains(target)) { return; }
        }
        closeSearch();
    });

    /* ------------------------------------------------------------------
     * Mobile navigation drawer
     * ------------------------------------------------------------------ */
    var mobileNav = document.getElementById('mobileNav');
    var navBackdrop = $('.nav-backdrop');
    var navToggles = $$('[data-nav-toggle]');
    var navCloseTimer = null;

    function openNav() {
        if (!mobileNav) { return; }
        window.clearTimeout(navCloseTimer);
        closeSearch();
        mobileNav.hidden = false;
        if (navBackdrop) { navBackdrop.hidden = false; }
        window.requestAnimationFrame(function () {
            window.requestAnimationFrame(function () {
                mobileNav.classList.add('is-open');
                if (navBackdrop) { navBackdrop.classList.add('is-open'); }
            });
        });
        navToggles.forEach(function (btn) { btn.setAttribute('aria-expanded', 'true'); });
        setScrollLock('nav', true);
    }
    function closeNav(restoreFocus) {
        if (!mobileNav || mobileNav.hidden) { return; }
        mobileNav.classList.remove('is-open');
        if (navBackdrop) { navBackdrop.classList.remove('is-open'); }
        navToggles.forEach(function (btn) { btn.setAttribute('aria-expanded', 'false'); });
        setScrollLock('nav', false);
        if (restoreFocus !== false) {
            var toggle = $('[data-nav-toggle]');
            if (toggle) { toggle.focus(); }
        }
        window.clearTimeout(navCloseTimer);
        navCloseTimer = window.setTimeout(function () {
            if (mobileNav.classList.contains('is-open')) { return; }
            mobileNav.hidden = true;
            if (navBackdrop) { navBackdrop.hidden = true; }
        }, 380);
    }
    navToggles.forEach(function (btn) {
        on(btn, 'click', function () {
            if (!mobileNav) { return; }
            if (mobileNav.hidden) { openNav(); } else { closeNav(); }
        });
    });
    $$('[data-nav-close]').forEach(function (el) {
        on(el, 'click', function () { closeNav(el === navBackdrop); });
    });
    if (mobileNav) {
        $$('a', mobileNav).forEach(function (link) {
            on(link, 'click', function () { closeNav(false); });
        });
    }

    /* ------------------------------------------------------------------
     * Shop filter drawer
     * ------------------------------------------------------------------ */
    var shopLayout = $('.shop-layout');
    var filtersToggle = $('[data-filters-toggle]');
    var filtersCloseTimer = null;

    function openFilters() {
        if (!shopLayout) { return; }
        window.clearTimeout(filtersCloseTimer);
        var backdrop = $('.filters-backdrop', shopLayout);
        shopLayout.classList.add('filters-open');
        if (backdrop) { backdrop.hidden = false; }
        setScrollLock('filters', true);
        if (filtersToggle) { filtersToggle.setAttribute('aria-expanded', 'true'); }
        var closeBtn = $('.filter-close', shopLayout);
        if (closeBtn) { window.setTimeout(function () { closeBtn.focus(); }, 60); }
    }
    function closeFilters(restoreFocus) {
        if (!shopLayout || !shopLayout.classList.contains('filters-open')) { return; }
        shopLayout.classList.remove('filters-open');
        setScrollLock('filters', false);
        if (filtersToggle) {
            filtersToggle.setAttribute('aria-expanded', 'false');
            if (restoreFocus !== false) { filtersToggle.focus(); }
        }
        window.clearTimeout(filtersCloseTimer);
        filtersCloseTimer = window.setTimeout(function () {
            if (shopLayout.classList.contains('filters-open')) { return; }
            var backdrop = $('.filters-backdrop', shopLayout);
            if (backdrop) { backdrop.hidden = true; }
        }, 340);
    }
    on(filtersToggle, 'click', openFilters);
    if (shopLayout) {
        $$('[data-filters-close]', shopLayout).forEach(function (el) {
            on(el, 'click', function () { closeFilters(el !== $('.filters-backdrop', shopLayout)); });
        });
    }

    /* ------------------------------------------------------------------
     * Admin sidebar drawer
     * ------------------------------------------------------------------ */
    var adminSidebar = document.getElementById('adminSidebar');
    var adminOverlay = $('[data-admin-overlay]');
    var adminMenuBtn = $('[data-admin-menu]');
    var adminCloseTimer = null;

    function openAdmin() {
        if (!adminSidebar) { return; }
        window.clearTimeout(adminCloseTimer);
        adminSidebar.classList.add('is-open');
        if (adminOverlay) {
            adminOverlay.hidden = false;
            adminOverlay.classList.add('is-open');
        }
        if (adminMenuBtn) { adminMenuBtn.setAttribute('aria-expanded', 'true'); }
        setScrollLock('admin', true);
        var firstLink = $('a, button', adminSidebar);
        if (firstLink) { window.setTimeout(function () { firstLink.focus(); }, 60); }
    }
    function closeAdmin(restoreFocus) {
        if (!adminSidebar || !adminSidebar.classList.contains('is-open')) { return; }
        adminSidebar.classList.remove('is-open');
        if (adminOverlay) { adminOverlay.classList.remove('is-open'); }
        if (adminMenuBtn) {
            adminMenuBtn.setAttribute('aria-expanded', 'false');
            if (restoreFocus !== false) { adminMenuBtn.focus(); }
        }
        setScrollLock('admin', false);
        window.clearTimeout(adminCloseTimer);
        adminCloseTimer = window.setTimeout(function () {
            if (adminSidebar.classList.contains('is-open')) { return; }
            if (adminOverlay) { adminOverlay.hidden = true; }
        }, 340);
    }
    on(adminMenuBtn, 'click', function () {
        if (!adminSidebar) { return; }
        if (adminSidebar.classList.contains('is-open')) { closeAdmin(); } else { openAdmin(); }
    });
    on(adminOverlay, 'click', function () { closeAdmin(); });

    /* Escape closes whichever layer is open (topmost first) */
    on(document, 'keydown', function (event) {
        if (event.key !== 'Escape' && event.key !== 'Esc') { return; }
        if (mobileNav && mobileNav.classList.contains('is-open')) { closeNav(); return; }
        if (adminSidebar && adminSidebar.classList.contains('is-open')) { closeAdmin(); return; }
        if (shopLayout && shopLayout.classList.contains('filters-open')) { closeFilters(); return; }
        if (searchDrawer && !searchDrawer.hidden) { closeSearch(); }
    });

    /* Reset drawers if the viewport grows to desktop */
    on(window, 'resize', function () {
        if (window.innerWidth > 1024) {
            closeFilters(false);
            if (mobileNav && !mobileNav.hidden) { closeNav(false); }
        }
        if (window.innerWidth > 900) {
            closeAdmin(false);
        }
    });

    /* ------------------------------------------------------------------
     * Password visibility toggles
     * ------------------------------------------------------------------ */
    $$('[data-toggle-password]').forEach(function (btn) {
        on(btn, 'click', function () {
            var target = $(btn.getAttribute('data-toggle-password'));
            if (!target) { return; }
            var show = target.type === 'password';
            target.type = show ? 'text' : 'password';
            btn.classList.toggle('is-active', show);
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    /* ------------------------------------------------------------------
     * Quantity steppers
     * ------------------------------------------------------------------ */
    $$('[data-qty]').forEach(function (stepper) {
        var input = $('[data-qty-input]', stepper);
        var minus = $('[data-qty-minus]', stepper);
        var plus = $('[data-qty-plus]', stepper);
        if (!input) { return; }

        var min = parseInt(input.getAttribute('min'), 10);
        if (isNaN(min) || min < 1) { min = 1; }
        var maxAttr = parseInt(input.getAttribute('max'), 10);
        var max = isNaN(maxAttr) ? Infinity : Math.max(min, maxAttr);
        var step = parseInt(input.getAttribute('step'), 10);
        if (isNaN(step) || step < 1) { step = 1; }

        function readValue() {
            var value = parseInt(input.value, 10);
            return isNaN(value) ? min : value;
        }
        function clampValue(value) {
            return Math.min(max, Math.max(min, value));
        }
        function syncButtons(value) {
            if (minus) { minus.disabled = value <= min; }
            if (plus) { plus.disabled = value >= max; }
        }
        function applyValue(value) {
            input.value = String(value);
            syncButtons(value);
        }
        on(minus, 'click', function () { applyValue(clampValue(readValue() - step)); });
        on(plus, 'click', function () { applyValue(clampValue(readValue() + step)); });
        on(input, 'input', function () {
            var raw = input.value.trim();
            if (raw === '') { return; }
            var value = parseInt(raw, 10);
            if (!isNaN(value)) { syncButtons(value); }
        });
        on(input, 'blur', function () { applyValue(clampValue(readValue())); });
        on(input, 'change', function () { applyValue(clampValue(readValue())); });
        syncButtons(readValue());
    });

    /* ------------------------------------------------------------------
     * Tabs (product details)
     * ------------------------------------------------------------------ */
    $$('[data-tabs]').forEach(function (tabs) {
        var buttons = $$('[data-tab]', tabs);
        var panels = $$('[data-panel]', tabs);
        if (!buttons.length) { return; }

        function activate(name, focusButton) {
            buttons.forEach(function (btn) {
                var active = btn.getAttribute('data-tab') === name;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                btn.setAttribute('tabindex', active ? '0' : '-1');
                if (active && focusButton) { btn.focus(); }
            });
            panels.forEach(function (panel) {
                var active = panel.getAttribute('data-panel') === name;
                panel.classList.toggle('is-active', active);
                panel.hidden = !active;
            });
        }
        buttons.forEach(function (btn, index) {
            on(btn, 'click', function () { activate(btn.getAttribute('data-tab'), false); });
            on(btn, 'keydown', function (event) {
                var key = event.key;
                var dir = 0;
                var last = buttons.length - 1;
                if (key === 'ArrowRight' || key === 'ArrowDown') { dir = 1; }
                else if (key === 'ArrowLeft' || key === 'ArrowUp') { dir = -1; }
                else if (key === 'Home') {
                    event.preventDefault();
                    activate(buttons[0].getAttribute('data-tab'), true);
                    return;
                } else if (key === 'End') {
                    event.preventDefault();
                    activate(buttons[last].getAttribute('data-tab'), true);
                    return;
                }
                if (dir === 0) { return; }
                event.preventDefault();
                var next = (index + dir + buttons.length) % buttons.length;
                activate(buttons[next].getAttribute('data-tab'), true);
            });
        });
    });

    /* ------------------------------------------------------------------
     * Payment option highlight
     * ------------------------------------------------------------------ */
    function syncPayOptions() {
        $$('.pay-option').forEach(function (label) {
            var radio = $('input[type="radio"]', label);
            label.classList.toggle('is-selected', !!(radio && radio.checked));
        });
    }
    $$('[data-pay-option]').forEach(function (radio) { on(radio, 'change', syncPayOptions); });
    syncPayOptions();
    on(document, 'change', function (event) {
        if (event.target && event.target.matches && event.target.matches('[data-pay-option]')) { syncPayOptions(); }
    });

    /* ------------------------------------------------------------------
     * Admin: alert dismissal, confirm prompts, auto-submit filters
     * ------------------------------------------------------------------ */
    $$('[data-dismiss-alert]').forEach(function (btn) {
        on(btn, 'click', function () {
            var alert = btn.closest('.admin-alert');
            if (alert && alert.parentNode) { alert.parentNode.removeChild(alert); }
        });
    });

    $$('form[data-confirm]').forEach(function (form) {
        on(form, 'submit', function (event) {
            var message = form.getAttribute('data-confirm') || 'Are you sure you want to continue?';
            if (!window.confirm(message)) {
                event.preventDefault();
                event.stopPropagation();
            }
        });
    });

    $$('[data-autosubmit]').forEach(function (control) {
        on(control, 'change', function () {
            var form = control.form || control.closest('form');
            if (!form) { return; }
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        });
    });

    /* ------------------------------------------------------------------
     * Admin: product image preview
     * ------------------------------------------------------------------ */
    $$('[data-image-input]').forEach(function (input) {
        var scope = input.closest('form') || input.closest('.panel') || document;
        var preview = $('[data-image-preview]', scope) || $('[data-image-preview]', input.closest('.panel') || document);
        if (!preview) { return; }
        var img = $('[data-image-preview-img]', preview);
        var placeholder = $('[data-image-preview-placeholder]', preview);
        if (!img) { return; }

        var originalSrc = img.getAttribute('src') || '';
        var objectUrl = null;

        function showOriginal() {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
            if (originalSrc) {
                img.src = originalSrc;
                img.hidden = false;
                preview.classList.remove('is-empty');
                if (placeholder) { placeholder.hidden = true; }
            } else {
                img.removeAttribute('src');
                img.hidden = true;
                preview.classList.add('is-empty');
                if (placeholder) { placeholder.hidden = false; }
            }
        }

        on(input, 'change', function () {
            var file = input.files && input.files[0];
            if (!file) {
                showOriginal();
                return;
            }
            if (file.type && file.type.indexOf('image/') !== 0) { return; }
            if (objectUrl) { URL.revokeObjectURL(objectUrl); }
            objectUrl = URL.createObjectURL(file);
            img.src = objectUrl;
            img.hidden = false;
            preview.classList.remove('is-empty');
            if (placeholder) { placeholder.hidden = true; }
        });
    });

    /* ------------------------------------------------------------------
     * Back to top
     * ------------------------------------------------------------------ */
    $$('[data-back-to-top]').forEach(function (link) {
        on(link, 'click', function (event) {
            event.preventDefault();
            if (reducedMotion()) {
                window.scrollTo(0, 0);
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });
})();
