/* NFC Connect: client-side image adjustment. No third-party libraries or requests. */
(function () {
    'use strict';
    if (window.__nfcPhotoAdjustInstalled) return;
    window.__nfcPhotoAdjustInstalled = true;

    const DIM = 360;
    const OUTPUT = 800;
    let dialog = null;
    let canvas = null;
    let ctx = null;
    let image = null;
    let objectUrl = null;
    let zoom = 1;
    let offsetX = 0;
    let offsetY = 0;
    let pointer = null;
    let opener = null;
    let busy = false;

    const select = (selector) => dialog ? dialog.querySelector(selector) : null;
    const findEditor = () => document.querySelector('.npe');
    const clamp = (value, low, high) => Math.min(high, Math.max(low, value));

    function modal() {
        if (dialog) return dialog;
        dialog = document.createElement('div');
        dialog.className = 'npe-crop-overlay';
        dialog.hidden = true;
        dialog.innerHTML = `
          <div class="npe-crop-dialog" role="dialog" aria-modal="true" aria-labelledby="npe-crop-title" aria-describedby="npe-crop-description">
            <div class="npe-crop-head">
              <div><p class="npe-crop-eyebrow">NFC Connect / Profile Photo</p><h2 id="npe-crop-title">Adjust your photo</h2><p id="npe-crop-description">Make sure your face fits perfectly in the circle.</p></div>
              <button type="button" class="npe-crop-close" data-crop-action="cancel" aria-label="Close photo adjuster">&times;</button>
            </div>
            <div class="npe-crop-stage"><canvas id="npe-crop-canvas" width="360" height="360" aria-label="Drag your photo to reposition it inside the circular crop area"></canvas></div>
            <p class="npe-crop-tip">Drag the image to reposition · Scroll or use the slider to zoom</p>
            <div class="npe-crop-tools"><label for="npe-crop-zoom">Zoom</label><input type="range" id="npe-crop-zoom" min="1" max="3" step="0.01" value="1"><output id="npe-crop-percent" for="npe-crop-zoom">100%</output></div>
            <p class="npe-crop-error" id="npe-crop-error" role="alert" aria-live="assertive"></p>
            <div class="npe-crop-actions"><button type="button" class="npe-crop-btn" data-crop-action="reset">Reset</button><button type="button" class="npe-crop-btn" data-crop-action="cancel">Cancel</button><button type="button" class="npe-crop-btn primary" data-crop-action="apply">Apply Crop</button></div>
          </div>`;
        document.body.appendChild(dialog);
        canvas = select('#npe-crop-canvas');
        ctx = canvas.getContext('2d', { alpha: false });
        canvas.addEventListener('pointerdown', event => {
            if (!image || busy) return;
            event.preventDefault();
            pointer = { id: event.pointerId, x: event.clientX, y: event.clientY };
            canvas.setPointerCapture(event.pointerId);
        });
        canvas.addEventListener('pointermove', event => {
            if (!pointer || pointer.id !== event.pointerId || !image || busy) return;
            const factor = DIM / canvas.getBoundingClientRect().width;
            offsetX += (event.clientX - pointer.x) * factor;
            offsetY += (event.clientY - pointer.y) * factor;
            pointer.x = event.clientX;
            pointer.y = event.clientY;
            draw();
        });
        const endPointer = event => {
            if (pointer && pointer.id === event.pointerId) pointer = null;
        };
        canvas.addEventListener('pointerup', endPointer);
        canvas.addEventListener('pointercancel', endPointer);
        canvas.addEventListener('wheel', event => {
            if (!image || busy) return;
            event.preventDefault();
            setZoom(zoom + (event.deltaY > 0 ? -0.08 : 0.08));
        }, { passive: false });
        select('#npe-crop-zoom').addEventListener('input', event => setZoom(Number(event.target.value)));
        dialog.addEventListener('click', event => {
            if (event.target === dialog) return close();
            const btn = event.target.closest('[data-crop-action]');
            if (!btn || busy) return;
            if (btn.dataset.cropAction === 'cancel') close();
            if (btn.dataset.cropAction === 'reset') { zoom = 1; offsetX = offsetY = 0; draw(); }
            if (btn.dataset.cropAction === 'apply') apply();
        });
        return dialog;
    }

    function feedback(message) {
        const element = findEditor()?.querySelector('#npe-crop-status');
        if (element) element.textContent = message;
    }

    function error(message) {
        const element = select('#npe-crop-error');
        if (element) element.textContent = message;
    }

    function setZoom(value) {
        zoom = clamp(value, 1, 3);
        draw();
    }

    function imageDimensions() {
        const base = Math.max(DIM / image.naturalWidth, DIM / image.naturalHeight);
        return {
            width: image.naturalWidth * base * zoom,
            height: image.naturalHeight * base * zoom,
        };
    }

    function drawImage(context, scale) {
        const { width, height } = imageDimensions();
        const maxX = Math.max(0, (width - DIM) / 2);
        const maxY = Math.max(0, (height - DIM) / 2);
        offsetX = clamp(offsetX, -maxX, maxX);
        offsetY = clamp(offsetY, -maxY, maxY);
        context.drawImage(image,
            ((DIM - width) / 2 + offsetX) * scale,
            ((DIM - height) / 2 + offsetY) * scale,
            width * scale, height * scale
        );
    }

    function draw() {
        if (!image || !ctx) return;
        ctx.clearRect(0, 0, DIM, DIM);
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, DIM, DIM);
        drawImage(ctx, 1);
        // Guide: the outer shaded area will be hidden by the circular avatar view.
        ctx.fillStyle = 'rgba(4, 27, 23, .47)';
        ctx.beginPath();
        ctx.rect(0, 0, DIM, DIM);
        ctx.arc(DIM / 2, DIM / 2, DIM * .455, 0, Math.PI * 2, true);
        ctx.fill('evenodd');
        ctx.beginPath();
        ctx.arc(DIM / 2, DIM / 2, DIM * .455, 0, Math.PI * 2);
        ctx.lineWidth = 3;
        ctx.strokeStyle = '#ffffff';
        ctx.stroke();
        select('#npe-crop-zoom').value = String(zoom);
        select('#npe-crop-percent').textContent = `${Math.round(zoom * 100)}%`;
    }

    async function loadSource(source) {
        let url;
        if (source instanceof File) {
            if (!['image/jpeg','image/png','image/webp'].includes(source.type)) throw new Error('Choose a JPG, PNG or WebP image.');
            if (source.size > 5 * 1024 * 1024) throw new Error('Image must be under 5 MB.');
            if (source.size === 0) throw new Error('The image is empty.');
            objectUrl = URL.createObjectURL(source);
            url = objectUrl;
        } else {
            url = source;
        }
        const candidate = new Image();
        candidate.decoding = 'async';
        candidate.src = url;
        try { await candidate.decode(); }
        catch { throw new Error('Could not load that photo. Choose another image.'); }
        if (candidate.naturalWidth > 8000 || candidate.naturalHeight > 8000) throw new Error('Image resolution must not exceed 8000 × 8000.');
        if (candidate.naturalWidth < 1 || candidate.naturalHeight < 1) throw new Error('Invalid photo dimensions.');
        image = candidate;
    }

    async function open(source, button) {
        if (!findEditor()) return;
        modal();
        opener = button;
        image = null;
        pointer = null;
        zoom = 1; offsetX = offsetY = 0;
        error('');
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
        try {
            await loadSource(source);
        } catch (exception) {
            feedback(exception.message);
            if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
            return;
        }
        dialog.hidden = false;
        document.body.style.overflow = 'hidden';
        draw();
        select('[data-crop-action="apply"]').focus();
    }

    function close() {
        if (!dialog || busy) return;
        dialog.hidden = true;
        document.body.style.overflow = '';
        pointer = null;
        image = null;
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
        if (opener && opener.isConnected) opener.focus();
    }

    async function apply() {
        if (!image || busy) return;
        const input = findEditor()?.querySelector('#npe-photo-upload');
        if (!input) { error('Photo upload field not found. Refresh the page and try again.'); return; }
        busy = true;
        const button = select('[data-crop-action="apply"]');
        button.disabled = true;
        button.textContent = 'Preparing...';
        error('');
        try {
            const output = document.createElement('canvas');
            output.width = output.height = OUTPUT;
            const context = output.getContext('2d', { alpha: false });
            context.fillStyle = '#ffffff';
            context.fillRect(0, 0, OUTPUT, OUTPUT);
            drawImage(context, OUTPUT / DIM);
            const blob = await new Promise(resolve => output.toBlob(resolve, 'image/jpeg', .9));
            if (!blob) throw new Error('Could not generate your adjusted photo.');
            const data = new DataTransfer();
            data.items.add(new File([blob], 'nfc-profile-adjusted.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
            input.files = data.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
            feedback('Photo adjusted! Click Save Changes to publish your new photo.');
            busy = false;
            close();
        } catch (exception) {
            error(exception.message || 'Could not apply the crop. Please try again.');
        } finally {
            busy = false;
            button.disabled = false;
            button.textContent = 'Apply Crop';
        }
    }

    document.addEventListener('change', event => {
        if (event.target?.id !== 'npe-upload') return;
        const file = event.target.files?.[0];
        event.target.value = '';
        if (file) open(file, findEditor()?.querySelector('label[for=\"npe-upload\"]') || event.target);
    });
    document.addEventListener('click', event => {
        const adjust = event.target.closest('#npe-adjust-photo');
        if (!adjust) return;
        const avatar = findEditor()?.querySelector('.npe-avatar img');
        if (!avatar) return feedback('Upload a photo first, then adjust it.');
        open(avatar.currentSrc || avatar.src, adjust);
    });
    document.addEventListener('keydown', event => {
        if (!dialog || dialog.hidden) return;
        if (event.key === 'Escape') { event.preventDefault(); close(); }
        if (event.key === 'Tab') {
            const focusables = [...dialog.querySelectorAll('button:not([disabled]),input:not([disabled])')];
            if (!focusables.length) return;
            const first = focusables[0], last = focusables[focusables.length-1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
})();
