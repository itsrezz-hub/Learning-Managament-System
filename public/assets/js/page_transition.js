/**
 * Unified Single-Curtain Transition Engine
 * SMK Negeri 1 Takalar - Zero-Stutter Transition Engine
 */
(function() {
    'use strict';

    const NAV_KEY = 'smk_is_navigating';
    let loaderEl = null;
    let progressFill = null;
    let isLeaving = false;
    let isCurtainLifting = false;

    // Detect if arriving from an internal page navigation
    const wasNavigating = sessionStorage.getItem(NAV_KEY) === '1';

    // Build & Inject Overlay DOM
    function injectLoaderDOM() {
        if (document.getElementById('page-fullscreen-loader')) {
            loaderEl = document.getElementById('page-fullscreen-loader');
            progressFill = loaderEl.querySelector('.loader-progress-fill');
            return;
        }

        const overlay = document.createElement('div');
        overlay.id = 'page-fullscreen-loader';

        // If arriving from user navigation, start with curtain covering the screen smoothly
        if (wasNavigating) {
            overlay.className = 'curtain-entering';
        } else {
            overlay.className = '';
        }

        overlay.innerHTML = `
            <div class="loader-content-box">
                <div class="loader-emblem-wrap">
                    <div class="loader-glow-halo"></div>
                    <div class="loader-spinner-outer"></div>
                    <div class="loader-spinner-inner"></div>
                    <img src="assets/img/logo_smkn1takalar.png" alt="Logo" class="loader-logo-img" onerror="this.style.display='none'">
                </div>
                <div class="loader-title-text">SMK NEGERI 1 TAKALAR</div>
                <div class="loader-subtitle-text">
                    <span>Memuat Halaman</span>
                    <span class="loader-dot">.</span>
                    <span class="loader-dot">.</span>
                    <span class="loader-dot">.</span>
                </div>
                <div class="loader-progress-track">
                    <div class="loader-progress-fill"></div>
                </div>
            </div>
        `;

        document.documentElement.appendChild(overlay);
        loaderEl = overlay;
        progressFill = overlay.querySelector('.loader-progress-fill');

        if (wasNavigating && progressFill) {
            progressFill.style.width = '75%';
        }
    }

    // Immediately inject DOM
    injectLoaderDOM();

    // Smoothly lift the curtain when Page B is ready
    function liftCurtain() {
        if (!loaderEl || isCurtainLifting) return;
        isCurtainLifting = true;
        isLeaving = false;
        sessionStorage.removeItem(NAV_KEY);

        if (progressFill) {
            progressFill.style.width = '100%';
        }

        // Give a pleasant 180ms buffer if arriving from navigation so transition is clearly visible and smooth
        const bufferTime = wasNavigating ? 180 : 0;

        setTimeout(() => {
            if (!isLeaving && loaderEl) {
                loaderEl.className = 'curtain-revealing';

                setTimeout(() => {
                    if (!isLeaving && loaderEl) {
                        loaderEl.className = '';
                        if (progressFill) progressFill.style.width = '30%';
                    }
                }, 320);
            }
        }, bufferTime);
    }

    // Trigger curtain lift once DOM is ready (guarded against duplicate calls)
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        liftCurtain();
    } else {
        document.addEventListener('DOMContentLoaded', liftCurtain, { once: true });
        window.addEventListener('load', liftCurtain, { once: true });
    }

    // Only reset on actual bfcache restore (browser back/forward button)
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            sessionStorage.removeItem(NAV_KEY);
            if (loaderEl) {
                loaderEl.className = '';
            }
            isLeaving = false;
            isCurtainLifting = false;
        }
    });

    // Close curtain smoothly when user clicks to leave for another page
    function closeCurtain() {
        if (!loaderEl) injectLoaderDOM();
        if (!loaderEl) return;

        isLeaving = true;
        isCurtainLifting = false;
        sessionStorage.setItem(NAV_KEY, '1');

        if (progressFill) {
            progressFill.style.width = '35%';
        }

        loaderEl.className = 'curtain-closing';

        setTimeout(() => {
            if (isLeaving && progressFill) {
                progressFill.style.width = '80%';
            }
        }, 120);

        // Safety fallback: auto-dismiss after 4.5s if navigation is canceled or takes too long
        setTimeout(() => {
            if (isLeaving) {
                sessionStorage.removeItem(NAV_KEY);
                if (loaderEl) loaderEl.className = 'curtain-revealing';
                isLeaving = false;
            }
        }, 4500);
    }

    // Intercept link clicks
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a');
        if (!anchor) return;

        const href = anchor.getAttribute('href');
        if (!href) return;

        // Skip in-page anchors, javascript triggers, tel, mailto
        if (href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) {
            return;
        }

        // Skip links that open in new tab or have download attribute
        if (anchor.target === '_blank' || anchor.hasAttribute('download')) {
            return;
        }

        // Skip modified clicks (Ctrl, Cmd, Shift, Alt, Middle-click)
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) {
            return;
        }

        // Resolve absolute URL
        let targetUrl;
        try {
            targetUrl = new URL(anchor.href, window.location.origin);
        } catch (err) {
            return;
        }

        // Only handle same origin links
        if (targetUrl.origin !== window.location.origin) {
            return;
        }

        // Skip if exact same URL with same query and hash
        if (targetUrl.href === window.location.href) {
            return;
        }

        // Trigger single curtain close
        closeCurtain();
    }, { capture: true });

    // Intercept form submissions
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form) return;
        if (form.target === '_blank') return;
        if (e.defaultPrevented) return;

        closeCurtain();
    }, { capture: true });

    // Global manual triggers if needed
    window.showPageLoader = closeCurtain;
    window.hidePageLoader = liftCurtain;
})();
