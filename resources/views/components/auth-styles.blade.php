<style>
    .nfc-auth {
        --auth-forest: #075548;
        --auth-deep: #043d34;
        --auth-ink: #15352d;
        --auth-muted: #63766e;
        --auth-coral: #ff7655;
        --auth-line: #dce7df;
        box-sizing: border-box;
        display: grid;
        grid-template-columns: minmax(0, 0.96fr) minmax(0, 1.04fr);
        min-height: 100vh;
        min-height: 100dvh;
        width: 100%;
        color: var(--auth-ink);
        background: #f5f7f3;
        font-family: Inter, 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif;
        -webkit-font-smoothing: antialiased;
    }
    .nfc-auth *, .nfc-auth *::before, .nfc-auth *::after { box-sizing: border-box; }
    .nfc-auth__brand {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 100%;
        overflow: hidden;
        padding: clamp(30px, 5vw, 76px);
        isolation: isolate;
        color: #fff;
        background: radial-gradient(circle at 92% 9%, rgba(153, 220, 156, .16), transparent 30%),
            linear-gradient(145deg, #0b5b4d 0%, #07483e 45%, #042f2b 100%);
    }
    .nfc-auth__brand::after {
        content: '';
        position: absolute;
        z-index: -1;
        width: 520px;
        height: 520px;
        right: -270px;
        bottom: -290px;
        border-radius: 50%;
        border: 1px solid rgba(255,255,255,.14);
        box-shadow: 0 0 0 55px rgba(255,255,255,.025), 0 0 0 118px rgba(255,255,255,.019);
        pointer-events: none;
    }
    .nfc-auth__wordmark { display: inline-flex; align-items: center; gap: 12px; color: inherit; text-decoration: none; width: fit-content; }
    .nfc-auth__mark { display: grid; place-items: center; width: 42px; height: 42px; background: var(--auth-coral); color: #15352d; border-radius: 13px; font-size: 23px; font-weight: 900; line-height: 1; }
    .nfc-auth__wordmark-text { font-size: 19px; font-weight: 800; letter-spacing: -.65px; }
    .nfc-auth__wordmark-text span { color: #ffb19f; }
    .nfc-auth__brand-content { max-width: 480px; padding-top: 76px; }
    .nfc-auth__eyebrow { display: inline-flex; align-items: center; gap: 9px; font-size: 11px; font-weight: 750; letter-spacing: 1.8px; text-transform: uppercase; color: #c2e8da; }
    .nfc-auth__eyebrow::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--auth-coral); }
    .nfc-auth__hero { max-width: 520px; margin: 22px 0 18px; font-size: clamp(38px, 4.2vw, 67px); line-height: 1.04; letter-spacing: -2.7px; font-weight: 780; }
    .nfc-auth__hero em { color: #ffc1aa; font-style: normal; }
    .nfc-auth__pitch { max-width: 375px; color: #c5ded4; font-size: 14px; line-height: 1.85; }
    .nfc-auth__mini-card { width: min(100%, 340px); margin-top: 42px; padding: 22px 24px; border: 1px solid rgba(255,255,255,.18); border-radius: 20px; background: linear-gradient(135deg, rgba(255,255,255,.12), rgba(255,255,255,.035)); box-shadow: 0 22px 60px rgba(0,0,0,.12); backdrop-filter: blur(8px); }
    .nfc-auth__mini-top { display: flex; align-items: center; justify-content: space-between; font-size: 13px; font-weight: 750; }
    .nfc-auth__mini-symbol { width: 34px; height: 34px; display: grid; place-items: center; border: 1px solid rgba(255,255,255,.2); border-radius: 11px; }
    .nfc-auth__mini-bottom { margin-top: 56px; }
    .nfc-auth__mini-bottom strong { display: block; font-size: 19px; line-height: 1.3; letter-spacing: -.4px; }
    .nfc-auth__mini-bottom small { display: block; margin-top: 5px; color: #c8e1d6; font-size: 11px; }
    .nfc-auth__brand-foot { display: flex; flex-wrap: wrap; gap: 8px 17px; margin-top: 48px; color: #9ccbbb; font-size: 11px; letter-spacing: .2px; }
    .nfc-auth__form-side { display: flex; align-items: center; justify-content: center; padding: clamp(24px, 5.2vw, 76px); }
    .nfc-auth__panel { width: 100%; max-width: 420px; }
    .nfc-auth__form-eyebrow { color: var(--auth-forest); font-size: 11px; font-weight: 790; letter-spacing: 1.7px; text-transform: uppercase; }
    .nfc-auth__title { margin: 12px 0 10px; font-size: clamp(29px, 3vw, 38px); line-height: 1.16; letter-spacing: -1.55px; font-weight: 800; }
    .nfc-auth__subtitle { margin: 0 0 32px; color: var(--auth-muted); font-size: 14px; line-height: 1.75; }
    .nfc-auth__form { display: grid; gap: 18px; }
    .nfc-auth__field { min-width: 0; }
    .nfc-auth__label { display: block; margin-bottom: 8px; color: #264b40; font-size: 12px; font-weight: 730; }
    .nfc-auth__input-wrap { position: relative; }
    .nfc-auth__input { display: block; width: 100%; min-height: 50px; padding: 0 15px; border: 1px solid #d5e1d8; border-radius: 12px; background: #fff; color: var(--auth-ink); font: inherit; font-size: 14px; transition: border-color .18s,box-shadow .18s,background .18s; outline: none; }
    .nfc-auth__input::placeholder { color: #9baaa2; }
    .nfc-auth__input:hover { border-color: #abcbbb; }
    .nfc-auth__input:focus { border-color: #147762; box-shadow: 0 0 0 4px rgba(14,118,96,.12); }
    .nfc-auth__input[aria-invalid='true'] { border-color: #d7354b; }
    .nfc-auth__input[aria-invalid='true']:focus { box-shadow: 0 0 0 4px rgba(215,53,75,.09); }
    .nfc-auth__password-input { padding-right: 78px; }
    .nfc-auth__show { position: absolute; top: 50%; right: 8px; transform: translateY(-50%); padding: 8px; border: 0; border-radius: 8px; background: transparent; color: #386558; font: inherit; font-size: 12px; font-weight: 720; cursor: pointer; }
    .nfc-auth__show:hover { background: #edf5ef; }
    .nfc-auth__show:focus-visible, .nfc-auth__link:focus-visible, .nfc-auth__button:focus-visible { outline: 3px solid #ffb59b; outline-offset: 3px; }
    .nfc-auth__error { margin: 6px 0 0; color: #bf2742; font-size: 12px; line-height: 1.5; }
    .nfc-auth__hint { margin: 6px 0 0; font-size: 11px; color: var(--auth-muted); line-height: 1.6; }
    .nfc-auth__options { display: flex; align-items: center; justify-content: space-between; margin: 0 0 2px; }
    .nfc-auth__remember { display: inline-flex; align-items: center; gap: 9px; font-size: 12px; color: #547267; cursor: pointer; }
    .nfc-auth__remember input { accent-color: var(--auth-forest); width: 15px; height: 15px; }
    .nfc-auth__button { display: inline-flex; align-items: center; justify-content: center; width: 100%; min-height: 52px; padding: 12px 20px; border: 0; border-radius: 12px; background: #075548; color: #fff; font: inherit; font-size: 14px; font-weight: 780; cursor: pointer; transition: transform .16s,background .16s,box-shadow .16s; box-shadow: 0 8px 19px rgba(7,85,72,.15); }
    .nfc-auth__button:hover { background: #064539; transform: translateY(-1px); box-shadow: 0 11px 25px rgba(7,85,72,.19); }
    .nfc-auth__button:disabled { opacity: .68; cursor: wait; transform: none; }
    .nfc-auth__switch { margin: 28px 0 0; padding-top: 23px; border-top: 1px solid var(--auth-line); text-align: center; font-size: 13px; color: var(--auth-muted); }
    .nfc-auth__link { color: #086b58; font-weight: 790; text-decoration: none; text-underline-offset: 3px; }
    .nfc-auth__link:hover { text-decoration: underline; }
    .nfc-auth__legal { margin: 25px 0 0; color: #8b9d92; text-align: center; font-size: 11px; line-height: 1.65; }
    @media (max-width: 900px) {
        .nfc-auth { grid-template-columns: .78fr 1.22fr; }
        .nfc-auth__brand { padding: 32px; }
        .nfc-auth__hero { font-size: 43px; }
        .nfc-auth__mini-card { margin-top: 30px; }
        .nfc-auth__form-side { padding: 36px; }
    }
    @media (max-width: 720px) {
        .nfc-auth { display: block; }
        .nfc-auth__brand { min-height: 135px; padding: 24px; }
        .nfc-auth__brand-content, .nfc-auth__brand-foot { display: none; }
        .nfc-auth__brand::after { width: 250px; height: 250px; right: -160px; bottom: -180px; }
        .nfc-auth__form-side { min-height: calc(100dvh - 135px); align-items: flex-start; padding: 31px 22px 42px; }
        .nfc-auth__panel { margin: 0 auto; }
        .nfc-auth__subtitle { margin-bottom: 25px; }
    }
    @media (max-width: 380px) {
        .nfc-auth__form-side { padding-inline: 17px; }
        .nfc-auth__title { font-size: 29px; }
        .nfc-auth__brand { padding: 22px 18px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .nfc-auth *, .nfc-auth *::before, .nfc-auth *::after { transition: none !important; }
    }
</style>
