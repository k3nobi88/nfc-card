<style>
/* NFC CONNECT — EDITORIAL PROFILE PREVIEW */

.npe .npe-phone.npe-layout-editorial {
    background: #F5F0E7 !important;
    color: #171717 !important;
    --phone-deep: #F5F0E7;
    --phone-light: #F5F0E7;
}

/* Phone status bar */
.npe .npe-layout-editorial .npe-phone-status {
    height: 36px;
    padding: 0 18px;
    background: #F5F0E7 !important;
    color: #171717 !important;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 600;
    box-sizing: border-box;
}

.npe .npe-layout-editorial .npe-phone-status svg {
    color: #171717;
    fill: currentColor;
}

.npe .npe-layout-editorial .npe-ed {
    background: #F5F0E7;
    color: #171717;
    min-height: 100%;
    padding-bottom: 22px;
    font-family: Arial, Helvetica, sans-serif;
}

/* Magazine masthead */
.npe .npe-ed-masthead {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 14px 18px 12px;
    margin: 0 0 22px;
    border-bottom: 1px solid #222;
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1px;
}

.npe .npe-ed-masthead span {
    min-width: 0;
}

/* Editorial hero */
.npe .npe-ed-hero {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(0, 0.85fr);
    grid-template-areas:
        "heading heading"
        "portrait intro";
    gap: 18px 12px;
    padding: 0 18px;
    align-items: start;
}

.npe .npe-ed-heading {
    grid-area: heading;
    min-width: 0;
}

.npe .npe-ed-eyebrow {
    display: block;
    margin-bottom: 12px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
}

.npe .npe-ed-heading h2 {
    margin: 0 0 18px;
    max-width: 8ch;
    color: #161616;
    font-family: Georgia, "Times New Roman", serif;
    font-weight: 400;
    font-size: clamp(42px, 13vw, 66px);
    line-height: 0.88;
    letter-spacing: -3px;
    overflow-wrap: anywhere;
}

.npe .npe-ed-titleline {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 6px;
    margin-bottom: 12px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Black and white portrait */
.npe .npe-ed-portrait {
    grid-area: portrait;
    margin: 0;
    min-width: 0;
}

.npe .npe-ed-portrait img,
.npe .npe-ed-placeholder {
    display: block;
    width: 100%;
    aspect-ratio: 3 / 4;
    object-fit: cover;
    object-position: center;
    filter: grayscale(100%);
}

.npe .npe-ed-placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #D8D2C8;
    color: #222;
    font-family: Georgia, serif;
    font-size: 80px;
}

.npe .npe-ed-portrait figcaption {
    margin-top: 8px;
    font-size: 8px;
    letter-spacing: 0.8px;
    line-height: 1.4;
}

/* Asymmetric biography */
.npe .npe-ed-intro {
    grid-area: intro;
    min-width: 0;
    padding-top: 4px;
    border-top: 1px solid #222;
}

.npe .npe-ed-index {
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 0.7px;
}

.npe .npe-ed-intro p {
    margin: 18px 0;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 14px;
    font-style: italic;
    line-height: 1.45;
    overflow-wrap: anywhere;
}

.npe .npe-ed-location {
    display: block;
    font-size: 8px;
    line-height: 1.6;
    letter-spacing: 0.5px;
}

/* Contact section */
.npe .npe-ed-connect,
.npe .npe-ed-links {
    padding: 0 18px;
    margin-top: 34px;
}

.npe .npe-ed-section-heading {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    border-top: 1px solid #171717;
    padding: 10px 0 18px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 0.8px;
}

.npe .npe-ed-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

.npe .npe-ed-primary-action {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 12px 14px;
    background: #171717;
    color: #FFFFFF;
    border-radius: 3px;
    font-size: 11px;
    font-weight: 600;
}

.npe .npe-ed-outline-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 12px;
    border: 1px solid #171717;
    border-radius: 3px;
    color: #171717;
    font-size: 10px;
}

/* Social accounts */
.npe .npe-ed-socials {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 16px;
    margin-top: 24px;
}

.npe .npe-ed-social {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 10px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.npe .npe-ed-social img {
    width: 16px;
    height: 16px;
    object-fit: contain;
}

/* Custom links */
.npe .npe-ed-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid #C8C3BA;
}

.npe .npe-ed-link strong {
    display: block;
    font-family: Georgia, serif;
    font-size: 17px;
    font-weight: 400;
}

.npe .npe-ed-link small {
    display: block;
    margin-top: 5px;
    color: #66615A;
    font-size: 10px;
}

.npe .npe-ed-link > span {
    font-size: 20px;
}

.npe .npe-ed-empty {
    font-family: Georgia, serif;
    font-size: 13px;
    font-style: italic;
}

/* Footer */
.npe .npe-ed-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin: 32px 18px 0;
    padding-top: 12px;
    border-top: 1px solid #171717;
    font-size: 8px;
    letter-spacing: 0.6px;
}

.npe .npe-ed-footer strong {
    font-weight: 800;
}

/* ==========================================
   EDITORIAL — RESPONSIVE DESKTOP COMPOSITION
   ========================================== */

@media (min-width: 901px) {

    /* Override the Classic desktop grid */
    .npe .npe-desktop-page-card
    .npe-phone.npe-layout-editorial {
        display: block !important;
        grid-template-columns: none;
        width: 100%;
        min-height: 0;
        background: #F5F0E7 !important;
    }

    /* Hide phone-only status bar */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-phone-status {
        display: none !important;
    }

    /* Full-width editorial canvas */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 32px 0 36px;
    }

    /* Magazine heading */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-masthead {
        padding: 0 48px 18px;
        margin-bottom: 40px;
        font-size: 10px;
    }

    /* Two-column editorial hero */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-hero {
        display: grid;
        grid-template-columns:
            minmax(0, 1fr)
            minmax(0, 0.88fr);
        grid-template-areas:
            "heading portrait"
            "intro portrait";
        column-gap: 48px;
        row-gap: 35px;
        padding: 0 48px;
        align-items: start;
    }

    /* Large serif heading */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-heading h2 {
        font-size: clamp(68px, 6vw, 108px);
        line-height: 0.9;
        letter-spacing: -4px;
        max-width: none;
        overflow-wrap: anywhere;
    }

    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-titleline {
        font-size: 12px;
        margin-top: 26px;
    }

    /* Portrait on the right */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-portrait {
        grid-area: portrait;
        width: 100%;
        min-width: 0;
    }

    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-portrait img,
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-placeholder {
        width: 100%;
        height: 410px;
        aspect-ratio: auto;
        object-fit: cover;
        object-position: center top;
    }

    /* Biography below the heading */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-intro {
        grid-area: intro;
        max-width: 430px;
        padding-top: 18px;
    }

    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-intro p {
        font-size: 20px;
        line-height: 1.5;
    }

    /* Full-width contact and links */
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-connect,
    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-links {
        padding: 0 48px;
        margin-top: 45px;
    }

    .npe .npe-desktop-page-card
    .npe-layout-editorial .npe-ed-footer {
        margin: 48px 48px 0;
    }
}

</style>
