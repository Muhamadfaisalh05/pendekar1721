{{--
    ============================================================
    PENDEKAR1721 — Page Loader Spinner (v3)
    Fix: skip hash/anchor links, auto-hide safety, hapus logo
    ============================================================
--}}

<style>
/* ── Overlay ─────────────────────────────────────────────── */
#page-loader {
    position: fixed !important;
    inset: 0 !important;
    z-index: 99999 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    pointer-events: none;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0s linear 0.3s;
}
#page-loader.is-active {
    pointer-events: all;
    opacity: 1;
    visibility: visible;
    transition: opacity 0.25s ease, visibility 0s linear 0s;
}
#page-loader.is-hiding {
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.4s ease, visibility 0s linear 0.4s;
}

/* ── Backdrop ────────────────────────────────────────────── */
.pl-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(5, 15, 30, 0.55);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

/* ── Card (tanpa logo) ───────────────────────────────────── */
.pl-card {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1.4rem;
    padding: 2.4rem 3rem;
    min-width: 200px;
    border-radius: 2rem;
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.85);
    box-shadow:
        0 24px 60px rgba(8, 54, 104, 0.22),
        0 4px 16px rgba(8, 54, 104, 0.10),
        inset 0 1px 0 rgba(255, 255, 255, 1);
    transform: scale(0.88) translateY(20px);
    opacity: 0;
    transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1),
                opacity 0.3s ease;
}
#page-loader.is-active .pl-card {
    transform: scale(1) translateY(0);
    opacity: 1;
}

/* ── Spinner container ───────────────────────────────────── */
.pl-spinner-wrap {
    position: relative;
    width: 72px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ── Ring luar — berputar searah jarum jam ───────────────── */
.pl-ring-outer {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 3.5px solid rgba(8, 54, 104, 0.10);
    border-top-color: #083668;
    border-right-color: #2563eb;
    animation: pl-spin 0.85s cubic-bezier(0.6, 0.15, 0.4, 0.85) infinite;
}

/* ── Ring tengah — berlawanan arah ──────────────────────── */
.pl-ring-mid {
    position: absolute;
    inset: 11px;
    border-radius: 50%;
    border: 3px solid rgba(14, 165, 233, 0.12);
    border-bottom-color: #0ea5e9;
    border-left-color: #38bdf8;
    animation: pl-spin-reverse 1.25s cubic-bezier(0.6, 0.15, 0.4, 0.85) infinite;
}

/* ── Dot tengah — pulse ──────────────────────────────────── */
.pl-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: linear-gradient(135deg, #083668, #2563eb);
    box-shadow: 0 0 10px rgba(37, 99, 235, 0.45);
    animation: pl-pulse 1.4s ease-in-out infinite;
}

/* ── Progress bar ────────────────────────────────────────── */
.pl-progress {
    width: 120px;
    height: 3px;
    border-radius: 9999px;
    background: rgba(8, 54, 104, 0.08);
    overflow: hidden;
    position: relative;
}
.pl-progress-bar {
    position: absolute;
    top: 0;
    left: -70%;
    height: 100%;
    width: 70%;
    border-radius: 9999px;
    background: linear-gradient(90deg,
        transparent,
        #083668 20%,
        #2563eb 50%,
        #38bdf8 80%,
        transparent);
    animation: pl-slide 1.5s ease-in-out infinite;
}

/* ── Label ───────────────────────────────────────────────── */
.pl-label {
    font-size: 0.78rem;
    font-weight: 600;
    color: #94a3b8;
    letter-spacing: 0.04em;
    margin: 0;
    animation: pl-blink 2s ease-in-out infinite;
}

/* ════ Keyframes ════════════════════════════════════════════ */
@keyframes pl-spin {
    to { transform: rotate(360deg); }
}
@keyframes pl-spin-reverse {
    to { transform: rotate(-360deg); }
}
@keyframes pl-pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 8px rgba(37, 99, 235, 0.35);
    }
    50% {
        transform: scale(1.3);
        box-shadow: 0 0 20px rgba(37, 99, 235, 0.65);
    }
}
@keyframes pl-slide {
    0%   { left: -70%; }
    100% { left: 110%; }
}
@keyframes pl-blink {
    0%, 100% { opacity: 0.5; }
    50%       { opacity: 1;   }
}

/* ── Reduced motion ──────────────────────────────────────── */
@media (prefers-reduced-motion: reduce) {
    .pl-ring-outer,
    .pl-ring-mid,
    .pl-dot,
    .pl-progress-bar,
    .pl-label { animation: none !important; }
}
</style>

{{-- ══ HTML ═══════════════════════════════════════════════════ --}}
<div id="page-loader" aria-hidden="true">
    <div class="pl-backdrop"></div>
    <div class="pl-card">
        <div class="pl-spinner-wrap">
            <div class="pl-ring-outer"></div>
            <div class="pl-ring-mid"></div>
            <div class="pl-dot"></div>
        </div>
        <div class="pl-progress">
            <div class="pl-progress-bar"></div>
        </div>
        <p class="pl-label" id="pl-label">Memuat halaman…</p>
    </div>
</div>

<script>
(function () {
    'use strict';

    var loader = document.getElementById('page-loader');
    var labelEl = document.getElementById('pl-label');
    if (!loader) return;

    var hideTimer   = null;
    var safetyTimer = null; // auto-hide jika terlalu lama
    var active      = false;

    /* ════════════════════════════════════════════════════════
       HELPER: apakah URL ini adalah perpindahan halaman nyata?
       Kembalikan false jika hanya hash/anchor di halaman sama.
    ════════════════════════════════════════════════════════ */
    function isRealNavigation(href) {
        if (!href || href.trim() === '' || href.trim() === '#') return false;

        // Langsung skip kalau mulai dengan #
        if (href.trim().startsWith('#')) return false;

        // Skip protokol non-http
        if (/^(mailto:|tel:|javascript:|data:)/i.test(href)) return false;

        try {
            var current = new URL(window.location.href);
            var target  = new URL(href, window.location.href);

            // Beda origin = external, skip loader
            if (target.origin !== current.origin) return false;

            // Sama pathname + search, beda hash saja = anchor scroll, skip
            if (target.pathname === current.pathname &&
                target.search   === current.search) {
                return false;
            }

            return true;
        } catch (_) {
            return false;
        }
    }

    /* ════ Show ═════════════════════════════════════════════ */
    function show(text) {
        if (hideTimer)   { clearTimeout(hideTimer);   hideTimer   = null; }
        if (safetyTimer) { clearTimeout(safetyTimer); safetyTimer = null; }

        if (labelEl && text) labelEl.textContent = text;

        loader.classList.remove('is-hiding');
        loader.classList.add('is-active');
        loader.setAttribute('aria-hidden', 'false');
        active = true;

        // Safety: auto-hide setelah 8 detik (cegah loader stuck)
        safetyTimer = setTimeout(function () {
            hide();
        }, 8000);
    }

    /* ════ Hide ═════════════════════════════════════════════ */
    function hide() {
        if (safetyTimer) { clearTimeout(safetyTimer); safetyTimer = null; }
        if (!active) return;

        loader.classList.remove('is-active');
        loader.classList.add('is-hiding');
        loader.setAttribute('aria-hidden', 'true');
        active = false;

        hideTimer = setTimeout(function () {
            loader.classList.remove('is-hiding');
        }, 450);
    }

    /* ════ Link click ═══════════════════════════════════════ */
    document.addEventListener('click', function (e) {
        // Hanya klik kiri tanpa modifier keyboard
        if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

        var a = e.target.closest('a[href]');
        if (!a) return;

        // Skip atribut khusus
        if (a.hasAttribute('data-no-loader')) return;
        if (a.hasAttribute('download'))       return;
        if (a.getAttribute('target') === '_blank') return;

        var href = a.getAttribute('href') || '';

        if (!isRealNavigation(href)) return;

        var text = a.dataset.loaderLabel || 'Memuat halaman…';
        show(text);
    }, true);

    /* ════ Form submit ══════════════════════════════════════ */
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (!f) return;
        if (f.hasAttribute('data-no-loader')) return;
        // Skip Livewire forms
        if (f.closest('[wire\\:id]') || f.hasAttribute('data-livewire-id')) return;

        show(f.dataset.loaderLabel || 'Menyimpan data…');
    }, true);

    /* ════ Back / Forward ═══════════════════════════════════ */
    window.addEventListener('popstate', function () {
        // Cek apakah benar-benar pindah halaman (bukan hanya hash change)
        // popstate dipicu oleh hash change juga di beberapa browser
        show('Memuat halaman…');
        // Tapi langsung set safety pendek karena mungkin hash
        if (safetyTimer) clearTimeout(safetyTimer);
        safetyTimer = setTimeout(function () { hide(); }, 1500);
    });

    /* ════ Hash change → SEMBUNYIKAN loader ════════════════ */
    // Ketika URL berubah hanya hash-nya (mis: #informasi),
    // browser tidak reload — loader harus langsung disembunyikan
    window.addEventListener('hashchange', function () {
        hide();
    });

    /* ════ Livewire ═════════════════════════════════════════ */
    document.addEventListener('livewire:navigate',  function () { show('Memuat halaman…'); });
    document.addEventListener('livewire:navigated', function () { hide(); });

    /* ════ Sembunyikan saat halaman selesai dimuat ══════════ */
    if (document.readyState === 'complete') {
        // Halaman sudah ready, pastikan loader tidak tampil
        loader.classList.remove('is-active', 'is-hiding');
        active = false;
    } else {
        window.addEventListener('load', function () { hide(); });
    }

    /* ════ Expose global API ════════════════════════════════ */
    window.PageLoader = { show: show, hide: hide, start: show };

}());
</script>
