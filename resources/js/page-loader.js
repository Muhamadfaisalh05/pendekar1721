/**
 * ============================================================
 * PENDEKAR1721 — Page Loader / Page Transition Manager
 * ============================================================
 *
 * Fungsi utama:
 *   PageLoader.show(label?)  → Tampilkan animasi loading
 *   PageLoader.hide()        → Sembunyikan animasi loading
 *   PageLoader.start(label?) → Alias show()
 *
 * Trigger otomatis:
 *   - Setiap klik link <a> yang mengarah ke halaman lain
 *   - Navigasi browser (popstate / back-forward)
 *   - Livewire page navigation (opsional)
 *   - Form submit (opsional)
 *
 * ============================================================
 */

const PageLoader = (() => {
    // ── State ────────────────────────────────────────────────
    let loaderEl    = null;
    let progressEl  = null;
    let labelEl     = null;
    let hideTimer   = null;
    let isVisible   = false;

    // ── Konfigurasi ──────────────────────────────────────────
    const CONFIG = {
        /** Delay (ms) sebelum loader benar-benar tampil — cegah flicker pada halaman cepat */
        showDelay: 80,

        /** Durasi fade-out setelah halaman dimuat (ms) */
        hideDelay: 420,

        /** Label default */
        defaultLabel: 'Memuat halaman…',

        /** Label saat submit form */
        formLabel: 'Menyimpan data…',

        /** Daftar origin yang dianggap "sama situs" */
        sameOrigins: [window.location.origin],

        /** Selector link yang di-SKIP (hash only, download, external, dsb.) */
        skipSelectors: [
            '[data-no-loader]',
            '[download]',
            '[target="_blank"]',
            '[href^="#"]',
            '[href^="mailto:"]',
            '[href^="tel:"]',
            '[href^="javascript:"]',
        ],

        /** Selector form yang otomatis trigger loader */
        formSelectors: 'form[method]:not([data-no-loader]):not([data-livewire-id])',
    };

    // ── Init ─────────────────────────────────────────────────

    function init() {
        // Pastikan DOM siap
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', _setup);
        } else {
            _setup();
        }
    }

    function _setup() {
        loaderEl   = document.getElementById('page-loader');
        progressEl = document.getElementById('loader-progress-bar');
        labelEl    = document.getElementById('loader-label');

        if (!loaderEl) {
            console.warn('[PageLoader] Elemen #page-loader tidak ditemukan. Pastikan @include("components.page-loader") ada di layout.');
            return;
        }

        _bindLinks();
        _bindForms();
        _bindPopstate();
        _bindLivewire();

        // Sembunyikan loader saat halaman sudah fully-loaded
        // (untuk kasus refresh/hard-reload yang lambat)
        if (document.readyState !== 'complete') {
            window.addEventListener('load', () => hide());
        }
    }

    // ── Binding: Link clicks ─────────────────────────────────

    function _bindLinks() {
        // Gunakan event delegation agar link yang di-inject Livewire
        // atau Alpine.js juga ter-cover.
        document.addEventListener('click', _handleLinkClick, true);
    }

    function _handleLinkClick(e) {
        // Hanya handle klik kiri tanpa modifier
        if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        const anchor = e.target.closest('a[href]');
        if (!anchor) return;

        const href = anchor.getAttribute('href');
        if (!href || !href.trim()) return;

        // Skip selector
        const shouldSkip = CONFIG.skipSelectors.some(sel => anchor.matches(sel));
        if (shouldSkip) return;

        // Hanya untuk URL yang menuju halaman yang berbeda
        try {
            const url = new URL(href, window.location.href);

            // Harus same-origin
            const isSameOrigin = CONFIG.sameOrigins.includes(url.origin);
            if (!isSameOrigin) return;

            // Jika URL sama persis (hanya hash yang beda) → skip
            if (url.pathname === window.location.pathname &&
                url.search === window.location.search) return;

            // Trigger loader!
            const label = anchor.dataset.loaderLabel || CONFIG.defaultLabel;
            show(label);

        } catch (_) {
            // URL tidak valid — abaikan
        }
    }

    // ── Binding: Form submit ─────────────────────────────────

    function _bindForms() {
        document.addEventListener('submit', _handleFormSubmit, true);
    }

    function _handleFormSubmit(e) {
        const form = e.target;
        if (!form || form.dataset.noLoader !== undefined) return;
        if (form.hasAttribute('data-livewire-id')) return; // Livewire form → skip
        if (form.closest('[wire\\:id]')) return;

        const label = form.dataset.loaderLabel || CONFIG.formLabel;
        show(label);
    }

    // ── Binding: Popstate (back/forward) ─────────────────────

    function _bindPopstate() {
        window.addEventListener('popstate', () => {
            show(CONFIG.defaultLabel);
        });
    }

    // ── Binding: Livewire ────────────────────────────────────

    function _bindLivewire() {
        // Livewire v3
        document.addEventListener('livewire:navigate', () => {
            show(CONFIG.defaultLabel);
        });

        document.addEventListener('livewire:navigated', () => {
            hide();
        });

        // Livewire v2 / general
        document.addEventListener('livewire:request', () => {
            // Hanya tampilkan untuk navigasi penuh, bukan AJAX biasa
            // (tidak perlu show di sini, biarkan link handler yang trigger)
        });
    }

    // ── Public API ───────────────────────────────────────────

    /**
     * Tampilkan loading overlay.
     * @param {string} [label] - Teks label (opsional)
     */
    function show(label) {
        if (!loaderEl) return;

        // Batalkan timer hide yang sedang berjalan
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }

        // Update label
        if (labelEl && label) {
            labelEl.textContent = label;
        }

        // Tambahkan class
        loaderEl.classList.remove('is-done');
        loaderEl.classList.add('is-loading');
        isVisible = true;

        // Accessibilty
        loaderEl.removeAttribute('aria-hidden');
        loaderEl.setAttribute('aria-live', 'polite');
    }

    /**
     * Sembunyikan loading overlay dengan animasi keluar.
     */
    function hide() {
        if (!loaderEl || !isVisible) return;

        loaderEl.classList.remove('is-loading');
        loaderEl.classList.add('is-done');

        hideTimer = setTimeout(() => {
            loaderEl.classList.remove('is-done');
            loaderEl.setAttribute('aria-hidden', 'true');
            loaderEl.removeAttribute('aria-live');
            isVisible = false;
        }, CONFIG.hideDelay);
    }

    /**
     * Sembunyikan secara langsung tanpa animasi (force).
     */
    function forceHide() {
        if (!loaderEl) return;
        if (hideTimer) clearTimeout(hideTimer);
        loaderEl.classList.remove('is-loading', 'is-done');
        loaderEl.setAttribute('aria-hidden', 'true');
        isVisible = false;
    }

    // ── Boot ─────────────────────────────────────────────────
    init();

    // ── Return public interface ───────────────────────────────
    return { show, hide, start: show, forceHide };

})();

// Expose global agar bisa dipanggil dari mana saja:
//   window.PageLoader.show('Memuat…')
//   window.PageLoader.hide()
window.PageLoader = PageLoader;

export default PageLoader;
