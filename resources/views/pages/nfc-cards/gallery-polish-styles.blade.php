/* NFC Connect V2.5 — compact gallery and fixed drawer action rail.
   Presentation only: does not change claim, activation or authorization logic. */
.nfc-studio .nfc-gallery {
    max-width: none;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    align-items: start;
}
.nfc-studio .nfc-item {
    min-width: 0;
    max-width: none;
    border-color: #e0eae3;
    box-shadow: 0 8px 30px rgba(13, 60, 43, .045);
    transition: border-color .2s ease, box-shadow .2s ease;
}
.nfc-studio .nfc-item:hover {
    border-color: #c3dccc;
    box-shadow: 0 17px 39px rgba(13, 60, 43, .08);
}
.nfc-studio .nfc-item-body {
    padding: 15px;
}
.nfc-studio .nfc-physical-wrap {
    margin-bottom: 13px;
    padding: 0 2px;
}
.nfc-studio .nfc-physical {
    aspect-ratio: 1.586 / 1;
    min-height: 0;
    padding: clamp(16px, 1.5vw, 23px);
    border-radius: 17px;
}
.nfc-studio .nfc-card-copy strong {
    font-size: clamp(16px, 1.35vw, 21px);
    white-space: normal;
    overflow-wrap: anywhere;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.nfc-studio .nfc-contactless {
    width: 39px;
    height: 39px;
    flex-basis: 39px;
    border-radius: 12px;
}
.nfc-studio .nfc-contactless svg {
    width: 23px;
    height: 23px;
}
.nfc-studio .nfc-summary {
    align-items: center;
    margin-bottom: 10px;
}
.nfc-studio .nfc-summary h3 {
    font-size: 14px;
    font-weight: 780;
}
.nfc-studio .nfc-guidance {
    min-height: 0;
    margin-bottom: 13px;
    padding: 11px 12px;
}
.nfc-studio .nfc-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
}
.nfc-studio .nfc-actions > * {
    flex: initial;
    min-width: 0;
    width: 100%;
    padding: 10px 9px;
    white-space: normal;
    text-align: center;
}
.nfc-studio .nfc-actions > :only-child {
    grid-column: 1 / -1;
}
@media (min-width: 1500px) {
    .nfc-studio .nfc-gallery {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .nfc-studio .nfc-physical {
        padding: 20px;
    }
}
@media (min-width: 1121px) and (max-width: 1499px) {
    .nfc-studio .nfc-gallery { max-width: 1030px; }
}
@media (max-width: 1120px) {
    .nfc-studio .nfc-gallery {
        grid-template-columns: minmax(0, 1fr);
        max-width: 650px;
    }
}
@media (max-width: 760px) {
    .nfc-studio .nfc-item-body { padding: 13px; }
    .nfc-studio .nfc-gallery { gap: 14px; }
    .nfc-studio .nfc-physical { padding: 19px; }
    .nfc-studio .nfc-summary { align-items: flex-start; }
    .nfc-studio .nfc-actions { grid-template-columns: 1fr; }
}

/* Detail drawer: summary scrolls independently, actions remain available. */
.nfc-drawer-layer { z-index: 3000; }
.nfc-drawer { width: min(500px, 100vw); }
.nfc-drawer-header {
    flex-shrink: 0;
    padding: 21px 22px 18px;
}
.nfc-drawer-header h2 {
    font-size: 21px;
    font-weight: 800;
}
.nfc-drawer-body {
    flex: 1 1 auto;
    min-height: 0;
    padding: 17px 22px 20px;
    overflow-y: auto;
    overscroll-behavior: contain;
}
.nfc-drawer-hero { padding: 18px; margin-bottom: 12px; }
.nfc-drawer-hero-top { margin-bottom: 18px; }
.nfc-detail { margin-top: 12px; padding: 16px; }
.nfc-detail h3 { margin-bottom: 12px; font-weight: 780; }
.nfc-detail-list { gap: 11px; }
.nfc-checks { gap: 6px; }
.nfc-check { min-height: 35px; }
.nfc-drawer-note { margin: 12px 0 0; }
.nfc-drawer-actions {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    flex: 0 0 auto;
    gap: 8px;
    margin: 0;
    padding: 12px 22px calc(17px + env(safe-area-inset-bottom));
    background: #fff;
    border-top: 1px solid #dce8df;
    box-shadow: 0 -12px 25px rgba(10, 55, 40, .035);
}
.nfc-drawer-actions > .nfc-btn {
    width: 100%;
    min-height: 42px;
}
.nfc-drawer-footer-title {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 2px;
    color: #174a3d;
    font-size: 11px;
    font-weight: 800;
}
.nfc-drawer-footer-title span:last-child {
    color: #8a9e92;
    font-size: 10px;
    font-weight: 500;
    text-align: right;
}
@media (max-width: 760px) {
    .nfc-drawer { max-height: 92dvh; width: 100%; }
    .nfc-drawer-header { padding: 17px 18px 14px; }
    .nfc-drawer-body { padding: 13px 18px 16px; }
    .nfc-drawer-actions {
        padding: 11px 18px calc(14px + env(safe-area-inset-bottom));
    }
    .nfc-drawer-actions > .nfc-btn { min-height: 42px; }
}
@media (max-height: 720px) {
    .nfc-drawer-actions { gap: 6px; padding-top: 9px; padding-bottom: 10px; }
    .nfc-drawer-actions > .nfc-btn { min-height: 38px; }
}
