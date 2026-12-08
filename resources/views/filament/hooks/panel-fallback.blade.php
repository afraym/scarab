{{-- Light fallback only if Alpine fails; avoid fighting Filament when JS works --}}
<style>
    #scarap-menu-btn {
        display: none;
        position: fixed;
        top: 12px;
        left: 12px;
        z-index: 80;
        height: 40px;
        padding: 0 14px;
        border: 0;
        border-radius: 10px;
        cursor: pointer;
        font: 600 13px/1 system-ui, sans-serif;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #1d160c;
        background: linear-gradient(180deg, #f2d48a, #c9a24e);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
    }
    html.fi-no-alpine #scarap-menu-btn { display: inline-flex; align-items: center; }

    html.fi-no-alpine [x-cloak],
    html.fi-no-alpine [x-cloak='x-cloak'],
    html.fi-no-alpine [x-cloak=''] {
        display: revert !important;
    }

    html.fi-no-alpine .fi-sidebar {
        display: flex !important;
        visibility: visible !important;
        opacity: 1 !important;
        --tw-translate-x: 0 !important;
        translate: 0 !important;
        transform: none !important;
        width: var(--sidebar-width, 18rem) !important;
    }

    html.fi-no-alpine .fi-sidebar-close-overlay {
        display: none !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    html.fi-no-alpine .fi-main,
    html.fi-no-alpine .fi-main-ctn,
    html.fi-no-alpine .fi-page {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }

    body.scarap-sidebar-closed .fi-sidebar {
        --tw-translate-x: -110% !important;
        translate: -110% 0 !important;
    }
</style>

<button type="button" id="scarap-menu-btn" aria-controls="fi-main-sidebar" aria-expanded="true">Menu</button>

<script>
    (function () {
        function openSidebar() {
            document.body.classList.remove('scarap-sidebar-closed');
            document.querySelectorAll('.fi-sidebar').forEach(function (el) {
                el.classList.add('fi-sidebar-open');
            });
            var overlay = document.querySelector('.fi-sidebar-close-overlay');
            if (overlay) {
                overlay.style.display = 'none';
                overlay.style.pointerEvents = 'none';
            }
            var btn = document.getElementById('scarap-menu-btn');
            if (btn) btn.setAttribute('aria-expanded', 'true');
        }

        function closeSidebar() {
            document.body.classList.add('scarap-sidebar-closed');
            document.querySelectorAll('.fi-sidebar').forEach(function (el) {
                el.classList.remove('fi-sidebar-open');
            });
            var btn = document.getElementById('scarap-menu-btn');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }

        function toggleSidebar() {
            if (document.body.classList.contains('scarap-sidebar-closed')) openSidebar();
            else closeSidebar();
        }

        function enableFallback() {
            if (window.Alpine) return;
            document.documentElement.classList.add('fi-no-alpine');
            document.querySelectorAll('[x-cloak]').forEach(function (el) {
                el.removeAttribute('x-cloak');
            });
            openSidebar();
        }

        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.getElementById('scarap-menu-btn');
            if (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    toggleSidebar();
                });
            }
            // Only kick in if Alpine never boots
            setTimeout(enableFallback, 1200);
            setTimeout(enableFallback, 3000);
        });
    })();
</script>
