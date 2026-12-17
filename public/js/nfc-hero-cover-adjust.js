/* NFC Connect — Hero Cover Image Adjuster */
(() => {
    'use strict';

    if (window.__nfcHeroCoverAdjustInstalled) return;
    window.__nfcHeroCoverAdjustInstalled = true;

    const clamp = (v, min, max) =>
        Math.min(max, Math.max(min, v));

    let dialog, stage, photo, source, wire, editor, opener;
    let mode = 'mobile';
    let settings = null;
    let drag = null;

    const number = (name, fallback) => {
        const value = Number(
            wire.$get ? wire.$get(name) : wire.get(name)
        );
        return Number.isFinite(value) ? value : fallback;
    };

    function createModal() {
        if (dialog) return;

        const style = document.createElement('style');

        style.textContent = `
            .nfc-hca-dialog {
                width: min(92vw, 790px);
                max-height: 92dvh;
                padding: 22px;
                border: 0;
                border-radius: 20px;
                background: #fff;
                color: #1c2420;
                box-shadow: 0 25px 80px #0005;
                overflow: auto;
                font: inherit;
            }
            .nfc-hca-dialog::backdrop {
                background: #0b1412bb;
                backdrop-filter: blur(5px);
            }
            .nfc-hca-head,
            .nfc-hca-actions {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }
            .nfc-hca-head h2 {
                margin: 0;
                font-size: 22px;
            }
            .nfc-hca-head p,
            .nfc-hca-hint {
                font-size: 12px;
                color: #6f7b75;
            }
            .nfc-hca-switch {
                display: flex;
                gap: 8px;
                margin: 20px 0 14px;
            }
            .nfc-hca-switch button,
            .nfc-hca-actions button,
            .nfc-hca-close {
                padding: 10px 16px;
                border: 1px solid #ced8d1;
                border-radius: 10px;
                background: #fff;
                color: #1c2420;
                cursor: pointer;
                font: inherit;
            }
            .nfc-hca-switch button[aria-pressed="true"],
            .nfc-hca-primary {
                background: #17382c !important;
                color: white !important;
                border-color: #17382c !important;
            }
            .nfc-hca-viewport {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 18px 10px;
                background: #ecf0ed;
                border-radius: 14px;
                overflow: hidden;
            }
            .nfc-hca-stage {
                position: relative;
                overflow: hidden;
                touch-action: none;
                cursor: grab;
                background: #18202b;
                user-select: none;
                border-radius: 10px;
                max-width: 100%;
            }
            .nfc-hca-stage:active {
                cursor: grabbing;
            }
            .nfc-hca-stage.mobile {
                width: 250px;
                aspect-ratio: var(--frame-ratio, 10 / 21);
            }
            .nfc-hca-stage.desktop {
                width: 670px;
                aspect-ratio: var(--frame-ratio, 16 / 9);
            }
            .nfc-hca-stage img {
                position: absolute;
                max-width: none;
                pointer-events: none;
                user-select: none;
            }
            .nfc-hca-tools {
                display: flex;
                align-items: center;
                gap: 12px;
                margin: 20px 0;
            }
            .nfc-hca-tools input {
                flex: 1;
                min-width: 0;
                accent-color: #17382c;
            }
            .nfc-hca-tools output {
                width: 46px;
                text-align: right;
                font-size: 12px;
            }
            .nfc-hca-actions {
                border-top: 1px solid #e2e7e3;
                padding-top: 16px;
            }
            .nfc-hca-actions > div {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            @media (max-width: 480px) {
                .nfc-hca-dialog { padding: 15px; }
                .nfc-hca-stage.mobile {
                    width: 210px;
                }
            }
        `;

        document.head.appendChild(style);

        dialog = document.createElement('dialog');
        dialog.className = 'nfc-hca-dialog';
        dialog.setAttribute('aria-labelledby', 'nfc-hca-title');

        dialog.innerHTML = `
            <div class="nfc-hca-head">
                <div>
                    <h2 id="nfc-hca-title">Adjust Hero Cover</h2>
                    <p>Set the framing for each screen separately.</p>
                </div>
                <button type="button"
                    class="nfc-hca-close"
                    data-hca="cancel"
                    aria-label="Close">×</button>
            </div>

            <div class="nfc-hca-switch">
                <button type="button" data-mode="mobile"
                    aria-pressed="true">Mobile</button>
                <button type="button" data-mode="desktop"
                    aria-pressed="false">Desktop</button>
            </div>

            <div class="nfc-hca-viewport">
                <div class="nfc-hca-stage mobile" tabindex="0" role="group" aria-label="Cover position. Use arrow keys to move the image.">
                    <img alt="Hero cover framing preview"
                        draggable="false">
                </div>
            </div>

            <p class="nfc-hca-hint">
                Drag or use the arrow keys to reposition your image.
                Adjust zoom for each screen.
            </p>

            <div class="nfc-hca-tools">
                <label for="nfc-hca-zoom">Zoom</label>
                <input id="nfc-hca-zoom" type="range"
                    min="1" max="3" step="0.01" value="1">
                <output id="nfc-hca-percent">100%</output>
            </div>

            <div class="nfc-hca-actions">
                <button type="button" data-hca="reset">
                    Reset this view
                </button>
                <div>
                    <button type="button" data-hca="cancel">
                        Cancel
                    </button>
                    <button type="button" class="nfc-hca-primary"
                        data-hca="apply">
                        Apply Adjustment
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(dialog);
        stage = dialog.querySelector('.nfc-hca-stage');
        photo = stage.querySelector('img');

        stage.addEventListener('keydown', event => {
            const direction = { ArrowLeft: [1, 0], ArrowRight: [-1, 0], ArrowUp: [0, 1], ArrowDown: [0, -1] }[event.key];
            if (!direction || !source) return;
            event.preventDefault();
            const current = settings[mode];
            current.x = clamp(current.x + direction[0] * 2, 0, 100);
            current.y = clamp(current.y + direction[1] * 2, 0, 100);
            draw();
        });
        new ResizeObserver(draw).observe(stage);

        stage.addEventListener('pointerdown', event => {
            if (!source || !dialog.open || event.button !== 0) return;

            event.preventDefault();
            drag = {
                id: event.pointerId,
                x: event.clientX,
                y: event.clientY
            };
            stage.setPointerCapture(event.pointerId);
        });

        stage.addEventListener('pointermove', event => {
            if (!drag || drag.id !== event.pointerId || !source) return;

            const current = settings[mode];
            const scale = Math.max(
                stage.clientWidth / source.naturalWidth,
                stage.clientHeight / source.naturalHeight
            ) * current.zoom;

            const overflowX = Math.max(
                0, source.naturalWidth * scale - stage.clientWidth
            );
            const overflowY = Math.max(
                0, source.naturalHeight * scale - stage.clientHeight
            );

            if (overflowX) {
                current.x = clamp(
                    current.x -
                    (event.clientX - drag.x) * 100 / overflowX,
                    0, 100
                );
            }

            if (overflowY) {
                current.y = clamp(
                    current.y -
                    (event.clientY - drag.y) * 100 / overflowY,
                    0, 100
                );
            }

            drag.x = event.clientX;
            drag.y = event.clientY;
            draw();
        });

        const endDrag = event => {
            if (drag?.id === event.pointerId) drag = null;
        };

        stage.addEventListener('pointerup', endDrag);
        stage.addEventListener('pointercancel', endDrag);

        dialog.querySelector('#nfc-hca-zoom')
            .addEventListener('input', event => {
                settings[mode].zoom = clamp(
                    Number(event.target.value), 1, 3
                );
                draw();
            });

        dialog.addEventListener('click', event => {
            const tab = event.target.closest('[data-mode]');

            if (tab) {
                mode = tab.dataset.mode;
                draw();
                return;
            }

            const action = event.target
                .closest('[data-hca]')?.dataset.hca;

            if (action === 'cancel') dialog.close();

            if (action === 'reset') {
                settings[mode] = { x: 50, y: 50, zoom: 1 };
                draw();
            }

            if (action === 'apply') apply();
        });

        dialog.addEventListener('close', () => {
            source = null;
            photo.removeAttribute('src');
            drag = null;
            if (opener?.isConnected) opener.focus();
        });
    }

    function draw() {
        if (!source || !dialog.open) return;

        const current = settings[mode];
        stage.classList.toggle('mobile', mode === 'mobile');
        stage.classList.toggle('desktop', mode === 'desktop');

        dialog.querySelectorAll('[data-mode]').forEach(button => {
            button.setAttribute(
                'aria-pressed',
                String(button.dataset.mode === mode)
            );
        });

        const frame = mode === 'mobile'
            ? editor.querySelector('.npe-phone-wrap .dp-identity')
            : document.querySelector('.npe-desktop-page-card .dp-identity');
        const ratio = frame?.offsetHeight ? frame.offsetWidth / frame.offsetHeight : (mode === 'mobile' ? 10 / 21 : 16 / 9);
        stage.style.setProperty('--frame-ratio', ratio);
        const width = stage.clientWidth;
        const height = stage.clientHeight;
        if (!width || !height) return;

        const scale = Math.max(
            width / source.naturalWidth,
            height / source.naturalHeight
        ) * current.zoom;

        const imageWidth = source.naturalWidth * scale;
        const imageHeight = source.naturalHeight * scale;

        photo.style.width = `${imageWidth}px`;
        photo.style.height = `${imageHeight}px`;
        photo.style.left =
            `${-(imageWidth - width) * current.x / 100}px`;
        photo.style.top =
            `${-(imageHeight - height) * current.y / 100}px`;

        dialog.querySelector('#nfc-hca-zoom').value =
            String(current.zoom);

        dialog.querySelector('#nfc-hca-percent').textContent =
            `${Math.round(current.zoom * 100)}%`;
    }

    async function openEditor(button) {
        editor = button.closest('.npe');

        const cover = editor?.querySelector(
            '[data-hero-cover-source]'
        );

        const component = button.closest('[wire\\:id]');
        wire = component && window.Livewire?.find(
            component.getAttribute('wire:id')
        );

        if (!cover || !wire) {
            alert('Hero Cover is not ready. Refresh and try again.');
            return;
        }

        createModal();

        const candidate = new Image();
        candidate.src = cover.currentSrc || cover.src;

        try {
            await candidate.decode();
        } catch {
            alert('Could not load the cover image.');
            return;
        }

        if (!candidate.naturalWidth || !candidate.naturalHeight) {
            return;
        }

        opener = button;
        source = candidate;
        photo.src = candidate.src;

        settings = {
            mobile: {
                x: number('heroCoverMobileX', 50),
                y: number('heroCoverMobileY', 50),
                zoom: number('heroCoverMobileZoom', 1)
            },
            desktop: {
                x: number('heroCoverDesktopX', 50),
                y: number('heroCoverDesktopY', 50),
                zoom: number('heroCoverDesktopZoom', 1)
            }
        };

        mode = 'mobile';
        dialog.showModal();
        requestAnimationFrame(draw);
    }

    function apply() {
        if (!wire || !settings) return;

        for (const name of ['Mobile', 'Desktop']) {
            const values = settings[name.toLowerCase()];

            const setValue = (field, value) => {
                if (wire.$set) wire.$set(field, value, false);
                else wire.set(field, value, false);
            };

            setValue(`heroCover${name}X`, Math.round(values.x));
            setValue(`heroCover${name}Y`, Math.round(values.y));
            setValue(
                `heroCover${name}Zoom`,
                Math.round(values.zoom * 100) / 100
            );
        }

        wire.$refresh();

        const status = editor?.querySelector(
            '#npe-hero-adjust-status'
        );

        if (status) {
            status.textContent =
                'Adjustment applied. Press Save Changes to keep it.';
        }

        dialog.close();
    }

    document.addEventListener('click', event => {
        const button = event.target.closest(
            '#npe-adjust-hero-cover'
        );

        if (button) openEditor(button);
    });
})();