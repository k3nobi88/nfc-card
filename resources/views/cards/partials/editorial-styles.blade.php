<style>
/* ==========================================
   NFC CONNECT — PUBLIC EDITORIAL LAYOUT
   ========================================== */

.nfc-editorial,
.nfc-editorial * {
    box-sizing: border-box;
}

.nfc-editorial {
    width: min(1120px, 100%);
    min-height: 100dvh;
    margin: 0 auto;
    padding: 22px 20px 28px;
    background: #F5F0E7;
    color: #171717;
    font-family: Arial, Helvetica, sans-serif;
}

.nfc-editorial a {
    color: inherit;
    text-decoration: none;
}

.nfc-editorial a:focus-visible {
    outline: 2px solid #171717;
    outline-offset: 4px;
}

/* Magazine masthead */

.nfc-ed-masthead {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0 16px;
    margin-bottom: 30px;
    border-bottom: 1px solid #171717;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
}

/* Hero composition */

.nfc-ed-hero {
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(0, .85fr);
    grid-template-areas:
        "heading heading"
        "portrait intro";
    gap: 20px 14px;
    align-items: start;
}

.nfc-ed-heading {
    grid-area: heading;
    min-width: 0;
}

.nfc-ed-eyebrow {
    display: block;
    margin-bottom: 18px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
}

.nfc-ed-heading h1 {
    max-width: 9ch;
    margin: 0 0 20px;
    color: #171717;
    font-family: Georgia, "Times New Roman", serif;
    font-size: clamp(52px, 13vw, 76px);
    font-weight: 400;
    line-height: .9;
    letter-spacing: -3px;
    overflow-wrap: anywhere;
}

.nfc-ed-titleline {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 6px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
}

/* Portrait */

.nfc-ed-portrait {
    grid-area: portrait;
    margin: 0;
    min-width: 0;
}

.nfc-ed-portrait img,
.nfc-ed-placeholder {
    display: block;
    width: 100%;
    aspect-ratio: 3 / 4;
    object-fit: cover;
    object-position: center;
    filter: grayscale(100%);
}

.nfc-ed-placeholder {
    display: flex;
    justify-content: center;
    align-items: center;
    background: #D8D2C8;
    font-family: Georgia, serif;
    font-size: 72px;
}

.nfc-ed-portrait figcaption {
    margin-top: 9px;
    font-size: 8px;
    letter-spacing: .8px;
    line-height: 1.5;
}

/* About */

.nfc-ed-intro {
    grid-area: intro;
    min-width: 0;
    padding-top: 12px;
    border-top: 1px solid #171717;
}

.nfc-ed-index {
    display: block;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1px;
}

.nfc-ed-intro p {
    margin: 20px 0;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 15px;
    font-style: italic;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.nfc-ed-location {
    display: block;
    font-size: 9px;
    line-height: 1.6;
    letter-spacing: .5px;
}

/* Sections */

.nfc-ed-connect,
.nfc-ed-links {
    margin-top: 44px;
}

.nfc-ed-section-heading {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 0 22px;
    border-top: 1px solid #171717;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .8px;
}

/* Contact actions */

.nfc-ed-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    align-items: center;
}

.nfc-editorial .nfc-ed-primary-action {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    padding: 14px 16px;
    background: #171717;
    color: #FFFFFF;
    border: 1px solid #171717;
    border-radius: 3px;
    font-size: 11px;
    font-weight: 700;
    transition: background .2s, transform .2s;
}

.nfc-editorial .nfc-ed-outline-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 14px;
    border: 1px solid #171717;
    border-radius: 3px;
    font-size: 11px;
    transition: background .2s, color .2s;
}

.nfc-ed-primary-action:hover {
    background: #333333;
    transform: translateY(-2px);
}

.nfc-ed-outline-action:hover {
    background: #171717;
    color: #FFFFFF;
}

/* Social links */

.nfc-ed-socials {
    display: flex;
    flex-wrap: wrap;
    gap: 14px 20px;
    margin-top: 25px;
}

.nfc-ed-social {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 11px;
    font-weight: 600;
}

.nfc-ed-social img {
    width: 18px;
    height: 18px;
    object-fit: contain;
}

.nfc-ed-social:hover,
.nfc-ed-link:hover {
    opacity: .65;
}

/* Custom links */

.nfc-editorial .nfc-ed-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 18px 0;
    border-bottom: 1px solid #C8C3BA;
    transition: opacity .2s;
}

.nfc-ed-link strong {
    display: block;
    font-family: Georgia, serif;
    font-size: 20px;
    font-weight: 400;
}

.nfc-ed-link small {
    display: block;
    margin-top: 6px;
    color: #66615A;
    font-size: 11px;
}

.nfc-ed-link > span:last-child {
    font-size: 22px;
}

/* QR Code */

.nfc-ed-qr {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    margin: 50px 0 35px;
}

.nfc-ed-qr img {
    width: 115px;
    height: 115px;
    padding: 9px;
    background: white;
    object-fit: contain;
}

.nfc-ed-qr p {
    margin: 0;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

/* Footer */

.nfc-ed-footer {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding-top: 15px;
    border-top: 1px solid #171717;
    font-size: 9px;
    letter-spacing: .7px;
}

.nfc-ed-footer strong {
    font-weight: 800;
}

/* ==========================================
   DESKTOP EDITORIAL
   ========================================== */

@media (min-width: 900px) {

    .nfc-editorial {
        padding: 42px 52px 38px;
    }

    .nfc-ed-masthead {
        margin-bottom: 55px;
        font-size: 11px;
    }

    .nfc-ed-hero {
        grid-template-columns:
            minmax(0, 1fr)
            minmax(0, .88fr);
        grid-template-areas:
            "heading portrait"
            "intro portrait";
        column-gap: 50px;
        row-gap: 40px;
    }

    .nfc-ed-heading h1 {
        max-width: none;
        font-size: clamp(72px, 7vw, 110px);
        letter-spacing: -4px;
    }

    .nfc-ed-titleline {
        font-size: 12px;
    }

    .nfc-ed-portrait img,
    .nfc-ed-placeholder {
        height: 420px;
        aspect-ratio: auto;
        object-fit: cover;
        object-position: center top;
    }

    .nfc-ed-intro {
        max-width: 440px;
        padding-top: 18px;
    }

    .nfc-ed-intro p {
        font-size: 21px;
    }

    .nfc-ed-connect,
    .nfc-ed-links {
        margin-top: 55px;
    }

    .nfc-ed-section-heading {
        font-size: 11px;
    }
}

/* Small mobile adjustment */

@media (max-width: 359px) {
    .nfc-editorial {
        padding-left: 14px;
        padding-right: 14px;
    }

    .nfc-ed-heading h1 {
        font-size: 48px;
    }

    .nfc-ed-hero {
        gap: 16px 10px;
    }

    .nfc-ed-intro p {
        font-size: 13px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .nfc-editorial a {
        transition: none;
    }
}
</style>
