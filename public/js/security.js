/**
 * ============================================
 * Ceylon Chronicles Tours — Content Protection
 * ============================================
 */

(function () {
    'use strict';

    // ── CUSTOM ALERT MODAL ──────────────────────────────

    function createSecurityModal() {
        if (document.getElementById('security-modal')) return;

        const modal = document.createElement('div');
        modal.id = 'security-modal';
        modal.innerHTML = `
            <div id="security-modal-backdrop"
                style="
                    position:fixed; inset:0; z-index:999999;
                    background:rgba(0,0,0,0.7); backdrop-filter:blur(8px);
                    display:flex; align-items:center; justify-content:center;
                    opacity:0; transition:opacity 0.3s ease;
                    pointer-events:none;
                ">
                <div style="
                    background:linear-gradient(135deg,#0f2417,#1a4a2e);
                    border:1px solid rgba(107,217,56,0.3);
                    border-radius:24px;
                    padding:40px 36px;
                    max-width:400px;
                    width:90%;
                    text-align:center;
                    box-shadow:0 25px 60px rgba(0,0,0,0.5), 0 0 40px rgba(107,217,56,0.1);
                    transform:scale(0.9);
                    transition:transform 0.3s ease;
                " id="security-modal-box">
                    <div style="
                        width:64px; height:64px;
                        background:rgba(107,217,56,0.15);
                        border-radius:50%;
                        display:flex; align-items:center; justify-content:center;
                        margin:0 auto 20px;
                        border:2px solid rgba(107,217,56,0.3);
                    ">
                        <svg width="28" height="28" fill="none" viewBox="0 0 24 24">
                            <path d="M12 2L4 6v6c0 5.5 3.8 10.7 8 12 4.2-1.3 8-6.5 8-12V6L12 2z"
                                stroke="#6bd938" stroke-width="2" stroke-linejoin="round" fill="rgba(107,217,56,0.1)"/>
                            <path d="M9 12l2 2 4-4" stroke="#6bd938" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <h3 style="
                        color:#ffffff; font-size:20px; font-weight:700;
                        margin-bottom:10px; font-family:sans-serif;
                    ">Content Protected</h3>
                    <p style="
                        color:rgba(255,255,255,0.7); font-size:14px;
                        line-height:1.6; margin-bottom:8px; font-family:sans-serif;
                    ">This content is protected by copyright.</p>
                    <p style="
                        color:rgba(107,217,56,0.8); font-size:13px;
                        font-family:sans-serif; margin-bottom:28px;
                    ">© Ceylon Chronicles Tours. All rights reserved.</p>
                    <button id="security-modal-close" style="
                        background:linear-gradient(135deg,#6bd938,#2d7a3a);
                        color:#ffffff; border:none; border-radius:50px;
                        padding:12px 32px; font-size:14px; font-weight:700;
                        cursor:pointer; font-family:sans-serif;
                        transition:transform 0.2s ease, box-shadow 0.2s ease;
                        box-shadow:0 4px 15px rgba(107,217,56,0.4);
                    "
                    onmouseover="this.style.transform='scale(1.05)'"
                    onmouseout="this.style.transform='scale(1)'">
                        I Understand
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        document.getElementById('security-modal-close').addEventListener('click', hideSecurityModal);
        document.getElementById('security-modal-backdrop').addEventListener('click', function (e) {
            if (e.target === this) hideSecurityModal();
        });
    }

    function showSecurityModal() {
        createSecurityModal();
        const backdrop = document.getElementById('security-modal-backdrop');
        const box      = document.getElementById('security-modal-box');
        backdrop.style.pointerEvents = 'all';
        requestAnimationFrame(() => {
            backdrop.style.opacity = '1';
            box.style.transform    = 'scale(1)';
        });
    }

    function hideSecurityModal() {
        const backdrop = document.getElementById('security-modal-backdrop');
        const box      = document.getElementById('security-modal-box');
        if (!backdrop) return;
        backdrop.style.opacity    = '0';
        backdrop.style.pointerEvents = 'none';
        box.style.transform       = 'scale(0.9)';
    }

    // ── RIGHT CLICK DISABLE ─────────────────────────────

    document.addEventListener('contextmenu', function (e) {
        e.preventDefault();
        showSecurityModal();
    });

    // ── TEXT SELECTION DISABLE ──────────────────────────
    // CSS via JS injection (works even if CSS loads late)
    const selectionStyle = document.createElement('style');
    selectionStyle.textContent = `
        body, body * {
            -webkit-user-select: none !important;
            -moz-user-select:    none !important;
            -ms-user-select:     none !important;
            user-select:         none !important;
        }
        /* ✅ Re-enable select on form inputs */
        input, textarea, select, [contenteditable] {
            -webkit-user-select: text !important;
            -moz-user-select:    text !important;
            user-select:         text !important;
        }
    `;
    document.head.appendChild(selectionStyle);

    // ── DRAG DISABLE ────────────────────────────────────

    document.addEventListener('dragstart', function (e) {
        e.preventDefault();
    });

    // ── KEYBOARD SHORTCUT BLOCKING ──────────────────────

    document.addEventListener('keydown', function (e) {
        const key  = e.key  ? e.key.toLowerCase()  : '';
        const code = e.code ? e.code.toLowerCase() : '';

        // F12 — DevTools
        if (e.keyCode === 123) {
            e.preventDefault();
            showSecurityModal();
            return false;
        }

        // Ctrl / Cmd combinations
        if (e.ctrlKey || e.metaKey) {
            const blocked = [
                'u',  // View Source
                's',  // Save Page
                'a',  // Select All
                'p',  // Print
                'c',  // Copy (blocked outside form)
                'x',  // Cut
                'i',  // Inspector shortcut (some browsers)
            ];

            if (blocked.includes(key)) {
                // Allow copy/cut/paste inside form fields
                const tag = document.activeElement
                    ? document.activeElement.tagName.toLowerCase()
                    : '';
                const isFormField = ['input', 'textarea', 'select'].includes(tag) ||
                    document.activeElement.getAttribute('contenteditable') === 'true';

                if (key === 'c' || key === 'x') {
                    if (isFormField) return; // allow in forms
                }
                if (key === 'v') return; // always allow paste

                e.preventDefault();
                if (['u', 's', 'p'].includes(key)) {
                    showSecurityModal();
                }
                return false;
            }

            // Ctrl+Shift+I / Ctrl+Shift+J / Ctrl+Shift+C — DevTools
            if (e.shiftKey && ['i', 'j', 'c'].includes(key)) {
                e.preventDefault();
                showSecurityModal();
                return false;
            }

            // Ctrl+Shift+Delete — Clear history (some browsers)
            if (e.shiftKey && key === 'delete') {
                e.preventDefault();
                return false;
            }
        }

        // F-keys that open dev tools in various browsers
        // F5 = refresh (allow), F11 = fullscreen (allow)
        const blockedFKeys = ['f1', 'f3', 'f4', 'f6', 'f7', 'f8', 'f9', 'f10'];
        if (blockedFKeys.includes(key)) {
            e.preventDefault();
            return false;
        }
    });

    // ── COPY EVENT OVERRIDE ─────────────────────────────

    document.addEventListener('copy', function (e) {
        const tag = document.activeElement
            ? document.activeElement.tagName.toLowerCase()
            : '';
        const isFormField = ['input', 'textarea'].includes(tag);
        if (isFormField) return;

        e.preventDefault();
        // Optionally put a copyright notice in clipboard
        if (e.clipboardData) {
            e.clipboardData.setData('text/plain',
                '© Ceylon Chronicles Tours — All rights reserved. https://www.ceylonchroniclestours.com'
            );
        }
    });

    // ── CUT EVENT DISABLE ───────────────────────────────

    document.addEventListener('cut', function (e) {
        const tag = document.activeElement
            ? document.activeElement.tagName.toLowerCase()
            : '';
        if (['input', 'textarea'].includes(tag)) return;
        e.preventDefault();
    });

    // ── PRINT DISABLE (Ctrl+P) ──────────────────────────
    // CSS media query to blank print
    const printStyle = document.createElement('style');
    printStyle.textContent = `
        @media print {
            body { display: none !important; }
        }
    `;
    document.head.appendChild(printStyle);

    // ── DEVTOOLS DETECTION ──────────────────────────────
    // Detects if DevTools is open via window size difference

    let devToolsOpen = false;

    function detectDevTools() {
        const threshold = 160;
        const widthDiff  = window.outerWidth  - window.innerWidth;
        const heightDiff = window.outerHeight - window.innerHeight;

        if (widthDiff > threshold || heightDiff > threshold) {
            if (!devToolsOpen) {
                devToolsOpen = true;
                showSecurityModal();
            }
        } else {
            devToolsOpen = false;
        }
    }

    setInterval(detectDevTools, 1500);

    // ── IMAGE DRAG PROTECTION ───────────────────────────

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('img').forEach(function (img) {
            img.setAttribute('draggable', 'false');
            img.addEventListener('dragstart', function (e) { e.preventDefault(); });
            img.addEventListener('contextmenu', function (e) {
                e.preventDefault();
                showSecurityModal();
            });
        });
    });

    // ── INIT MODAL ON LOAD ──────────────────────────────
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', createSecurityModal);
    } else {
        createSecurityModal();
    }

})();
