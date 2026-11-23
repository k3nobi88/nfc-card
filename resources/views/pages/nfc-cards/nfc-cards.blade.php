<div class="nfc-studio">
    <style>
        .nfc-studio{--ink:#15352d;--forest:#075548;--deep:#043d34;--teal:#0b7763;--coral:#ff7655;--muted:#5f756b;--line:#dfe8e1;color:var(--ink);max-width:1540px;margin:0 auto;padding:32px 36px 58px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Arial,sans-serif}
        .nfc-studio *,.nfc-studio *::before,.nfc-studio *::after{box-sizing:border-box}
        .nfc-studio a[href],.nfc-studio button,.nfc-studio select,.nfc-studio label[for]{cursor:pointer}
        .nfc-studio button:disabled,.nfc-studio select:disabled{cursor:not-allowed}
        .nfc-studio [x-cloak]{display:none!important}
        .nfc-reveal{animation:nfc-enter .52s both cubic-bezier(.18,.76,.22,1);animation-delay:var(--delay,0ms)}
        @keyframes nfc-enter{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
        .nfc-header{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;margin-bottom:26px}
        .nfc-eyebrow{margin:0 0 8px;color:#08715f;font-size:11px;font-weight:800;letter-spacing:1.1px;text-transform:uppercase}
        .nfc-title{margin:0 0 9px;color:var(--ink);font-size:clamp(29px,3.1vw,40px);font-weight:820;line-height:1.12;letter-spacing:-1.35px}
        .nfc-title span{color:var(--coral)}
        .nfc-subtitle{max-width:640px;margin:0;color:var(--muted);font-size:13px;line-height:1.65}
        .nfc-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;padding:11px 16px;border:1px solid var(--forest);border-radius:12px;background:var(--forest);color:#fff;font-family:inherit;font-size:12px;font-weight:780;line-height:1.25;text-decoration:none;box-shadow:0 8px 18px rgba(7,85,72,.12);transition:transform .18s,background .18s,border-color .18s,box-shadow .18s}
        .nfc-btn:hover{background:#086a59;border-color:#086a59;transform:translateY(-2px)}
        .nfc-btn.secondary{border-color:#b8cfc0;background:#fff;color:var(--forest);box-shadow:none}
        .nfc-btn.secondary:hover{background:#eef6f1;border-color:#8fb09b}
        .nfc-btn.danger{border-color:#dca99e;background:#fff7f4;color:#96382d;box-shadow:none}
        .nfc-btn.danger:hover{background:#ffebe6;border-color:#c98779}
        .nfc-btn:active{transform:scale(.98)}
        .nfc-btn:disabled{opacity:.58;transform:none;box-shadow:none}
        .nfc-studio :is(a[href],button,select,input):focus-visible{outline:3px solid var(--teal);outline-offset:3px}
        .nfc-alert{display:flex;align-items:flex-start;gap:11px;margin-bottom:18px;padding:14px 16px;border-radius:13px;font-size:12px;line-height:1.55}
        .nfc-alert.success{border:1px solid #b7d9c2;background:#e9f6ed;color:#155f43}
        .nfc-alert.error{border:1px solid #e4b7ad;background:#fff1ed;color:#873128}
        .nfc-alert svg{flex:0 0 18px;margin-top:1px}
        .nfc-claim{display:grid;grid-template-columns:minmax(210px,.75fr) minmax(0,1.25fr);gap:30px;align-items:center;margin-bottom:24px;padding:24px 26px;border:1px solid #cbded0;border-radius:19px;background:linear-gradient(135deg,#f8fbf8,#edf5ef);box-shadow:0 12px 30px rgba(23,67,49,.035)}
        .nfc-claim h2{margin:0 0 7px;font-size:18px;letter-spacing:-.45px}
        .nfc-claim p{margin:0;color:var(--muted);font-size:12px;line-height:1.65}
        .nfc-field label{display:block;margin-bottom:8px;color:#294d42;font-size:12px;font-weight:750}
        .nfc-field-row{display:flex;align-items:flex-start;gap:9px}
        .nfc-input{width:100%;min-height:44px;border:1px solid #9fb9aa;border-radius:11px;background:#fff;color:var(--ink);padding:11px 13px;font-size:13px}
        .nfc-input::placeholder{color:#647b70}
        .nfc-input:focus{border-color:var(--teal);box-shadow:0 0 0 3px rgba(11,119,99,.1)}
        .nfc-error{margin-top:7px;color:#9a3329;font-size:11px;font-weight:650;line-height:1.5}
        .nfc-busy{position:fixed;z-index:500;right:22px;bottom:22px;display:flex;align-items:center;gap:10px;padding:13px 15px;border:1px solid #bcd4c4;border-radius:13px;background:#fff;color:#245246;box-shadow:0 16px 42px rgba(15,56,41,.14);font-size:12px;font-weight:750}
        .nfc-spinner{width:16px;height:16px;border:2px solid #c7dcd0;border-top-color:var(--forest);border-radius:50%;animation:nfc-spin .75s linear infinite}
        @keyframes nfc-spin{to{transform:rotate(360deg)}}
        .nfc-gallery-head{display:flex;align-items:end;justify-content:space-between;gap:18px;margin:0 2px 16px}
        .nfc-gallery-head h2{margin:0 0 4px;font-size:18px;letter-spacing:-.45px}
        .nfc-gallery-head p{margin:0;color:var(--muted);font-size:12px;line-height:1.55}
        .nfc-count{flex-shrink:0;padding:8px 11px;border:1px solid #bfd6c5;border-radius:10px;background:#eef5ef;color:#285f50;font-size:11px;font-weight:800}
        .nfc-gallery{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
        .nfc-item{min-width:0;border:1px solid var(--line);border-radius:21px;background:#fff;box-shadow:0 8px 26px rgba(24,62,47,.03)}
        .nfc-item-body{padding:18px}
        .nfc-physical-wrap{position:relative;z-index:1;margin-bottom:18px;padding:0 5px;perspective:1000px}
        .nfc-physical-wrap::after{content:"";position:absolute;z-index:-1;left:9%;right:9%;bottom:-8px;height:22px;border-radius:50%;background:rgba(12,52,41,.19);filter:blur(15px);opacity:.52}
        .nfc-physical{position:relative;isolation:isolate;display:flex;flex-direction:column;justify-content:space-between;width:100%;aspect-ratio:1.586/1;min-height:230px;padding:24px;overflow:hidden;border:1px solid rgba(255,255,255,.18);border-radius:19px;color:#fff;box-shadow:0 18px 34px rgba(5,56,46,.18),inset 0 1px 0 rgba(255,255,255,.17);transform-style:preserve-3d;transition:transform .22s,box-shadow .22s;will-change:transform}
        .nfc-physical.forest{background:linear-gradient(132deg,#033f36,#075a4b 52%,#0b7763)}
        .nfc-physical.deep{background:linear-gradient(135deg,#172f29,#29483d 58%,#3b6555)}
        .nfc-physical.earth{background:linear-gradient(135deg,#703a31,#8b4839 54%,#a45240)}
        .nfc-physical::before{content:"";position:absolute;z-index:-1;width:310px;height:310px;top:-205px;right:-80px;border:1px solid rgba(255,255,255,.2);border-radius:50%;box-shadow:0 0 0 48px rgba(255,255,255,.035),0 0 0 104px rgba(255,255,255,.025)}
        .nfc-physical::after{content:"";position:absolute;z-index:-1;inset:0;background:linear-gradient(110deg,rgba(255,255,255,.08),transparent 34%,transparent 70%,rgba(255,255,255,.04))}
        .nfc-physical-top,.nfc-physical-bottom{display:flex;align-items:flex-start;justify-content:space-between;gap:18px}
        .nfc-brand{font-size:14px;font-weight:820;letter-spacing:-.3px}.nfc-brand span{color:#ffc0b0}
        .nfc-contactless{display:grid;place-items:center;width:45px;height:45px;flex:0 0 45px;border:1px solid rgba(255,255,255,.24);border-radius:14px;background:rgba(0,0,0,.12)}
        .nfc-card-copy{min-width:0}.nfc-card-copy strong{display:block;max-width:100%;margin-bottom:5px;overflow:hidden;color:#fff;font-size:clamp(18px,2.3vw,25px);font-weight:820;line-height:1.18;letter-spacing:-.65px;text-overflow:ellipsis;white-space:nowrap}.nfc-card-copy span{display:block;color:rgba(255,255,255,.88);font-size:11px;line-height:1.5}
        .nfc-visual-status{display:inline-flex;align-items:center;gap:7px;flex-shrink:0;padding:7px 9px;border:1px solid rgba(255,255,255,.3);border-radius:9px;background:rgba(0,0,0,.22);color:#fff;font-size:10px;font-weight:800;white-space:nowrap}
        .nfc-visual-status::before,.nfc-status::before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
        .nfc-summary{display:flex;align-items:flex-start;justify-content:space-between;gap:14px;margin-bottom:14px}.nfc-summary h3{margin:0 0 5px;overflow-wrap:anywhere;font-size:16px;letter-spacing:-.35px}.nfc-summary p{margin:0;color:var(--muted);font-size:11px;line-height:1.5;overflow-wrap:anywhere}
        .nfc-status{display:inline-flex;align-items:center;gap:7px;flex-shrink:0;padding:7px 9px;border-radius:9px;font-size:10px;font-weight:820;line-height:1.25;white-space:nowrap}
        .nfc-status.active{background:#d9f0e1;color:#075f41}.nfc-status.ready{background:#ffedcf;color:#744006}.nfc-status.review{background:#ffe6e0;color:#8c3127}.nfc-status.neutral{background:#e8eeea;color:#465c52}
        .nfc-guidance{display:flex;align-items:flex-start;gap:9px;min-height:58px;margin:0 0 16px;padding:12px 13px;border:1px solid #dbe5de;border-radius:12px;background:#f8faf8;color:#496158;font-size:11px;line-height:1.55}.nfc-guidance.review{border-color:#e7bbb1;background:#fff3f0;color:#7d3028}.nfc-guidance svg{flex:0 0 17px;margin-top:1px}
        .nfc-actions{display:flex;flex-wrap:wrap;gap:9px}.nfc-actions>*{flex:1 1 145px}
        .nfc-link-editor{margin:0 18px 18px;padding:20px;border:1px solid #c9dbce;border-radius:15px;background:#f5f9f6;animation:nfc-editor .28s ease both}
        @keyframes nfc-editor{from{opacity:0;transform:translateY(-7px)}to{opacity:1;transform:translateY(0)}}
        .nfc-link-editor h4{margin:0 0 5px;font-size:15px}.nfc-link-editor>p{margin:0 0 15px;color:var(--muted);font-size:11px;line-height:1.55}.nfc-editor-actions{display:flex;flex-wrap:wrap;gap:9px;margin-top:13px}
        .nfc-empty{display:grid;grid-template-columns:68px minmax(0,1fr) auto;gap:20px;align-items:center;padding:30px;border:1px dashed #accbb6;border-radius:20px;background:#fff}.nfc-empty-icon{display:grid;place-items:center;width:62px;height:62px;border-radius:17px;background:#e7f2ea;color:var(--forest)}.nfc-empty h2{margin:0 0 7px;font-size:19px}.nfc-empty p{margin:0;color:var(--muted);font-size:12px;line-height:1.65}

.nfc-drawer-layer {
    --ink: #15352d;
    --forest: #075548;
    --deep: #043d34;
    --teal: #0b7763;
    --coral: #ff7655;
    --muted: #5f756b;
    --line: #dfe8e1;

    position: fixed;
    inset: 0;
    z-index: 1000;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif;
}

.nfc-drawer-layer[x-cloak] {
    display: none !important;
}

.nfc-drawer-layer :is(a[href], button, select, input):focus-visible {
    outline: 3px solid var(--teal);
    outline-offset: 3px;
}
.nfc-drawer-backdrop{position:absolute;inset:0;border:0;border-radius:0;background:rgba(13,35,28,.5)}
        .nfc-drawer{position:absolute;inset:0 0 0 auto;display:flex;flex-direction:column;width:min(480px,100vw);max-width:100%;background:#f7f8f5;box-shadow:-24px 0 70px rgba(8,44,34,.18)}
        .nfc-drawer-header{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;padding:24px 24px 20px;border-bottom:1px solid var(--line);background:#fff}.nfc-drawer-header p{margin:0 0 6px;color:var(--muted);font-size:11px}.nfc-drawer-header h2{margin:0;font-size:22px;letter-spacing:-.65px;overflow-wrap:anywhere}
        .nfc-close{display:grid;place-items:center;width:44px;height:44px;flex:0 0 44px;border:1px solid #b9cfc0;border-radius:12px;background:#fff;color:#38584d}.nfc-close:hover{background:#e8f2eb}
        .nfc-drawer-body{flex:1;min-height:0;overflow-y:auto;overscroll-behavior:contain;padding:20px 24px 30px}
        .nfc-drawer-hero{position:relative;overflow:hidden;margin-bottom:16px;padding:19px;border-radius:16px;background:linear-gradient(135deg,#043d34,#0a6f5c);color:#fff;box-shadow:0 14px 30px rgba(5,67,54,.13)}.nfc-drawer-hero::after{content:"";position:absolute;width:150px;height:150px;top:-95px;right:-45px;border:1px solid rgba(255,255,255,.2);border-radius:50%;box-shadow:0 0 0 34px rgba(255,255,255,.035)}.nfc-drawer-hero-top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:25px}.nfc-drawer-hero small{color:#d7eee5;font-size:10px}.nfc-drawer-hero strong{display:block;margin-top:5px;font-size:17px;overflow-wrap:anywhere}
        .nfc-detail{margin-top:14px;padding:18px;border:1px solid var(--line);border-radius:15px;background:#fff}.nfc-detail h3{margin:0 0 14px;font-size:14px}.nfc-detail-list{display:grid;gap:12px;margin:0}.nfc-detail-row{display:grid;grid-template-columns:minmax(0,.8fr) minmax(0,1.2fr);gap:14px}.nfc-detail-row dt{color:var(--muted);font-size:11px}.nfc-detail-row dd{margin:0;color:#294c41;font-size:11px;font-weight:750;text-align:right;overflow-wrap:anywhere}
        .nfc-checks{display:grid;gap:10px}.nfc-check{display:flex;align-items:center;gap:11px;min-height:43px;color:#526a60;font-size:11px;line-height:1.45}.nfc-check-icon{display:grid;place-items:center;width:27px;height:27px;flex:0 0 27px;border-radius:9px;background:#e6ece8;color:#53685e;font-weight:850}.nfc-check.done{color:#245346;font-weight:700}.nfc-check.done .nfc-check-icon{background:#d5efde;color:#076a49}
        .nfc-drawer-note{margin:14px 0 0;padding:13px 14px;border-radius:12px;background:#e8f1eb;color:#415d52;font-size:11px;line-height:1.6}.nfc-drawer-note.review{background:#ffece7;color:#7b3028}.nfc-drawer-actions{display:grid;gap:9px;margin-top:16px}
        .nfc-drawer-enter,.nfc-drawer-leave{transition:transform .28s cubic-bezier(.2,.8,.2,1)}.nfc-drawer-enter-start,.nfc-drawer-leave-end{transform:translateX(100%)}.nfc-drawer-enter-end,.nfc-drawer-leave-start{transform:translateX(0)}
        @media(max-width:1120px){.nfc-gallery{grid-template-columns:1fr}.nfc-physical{min-height:260px}}
        @media(max-width:760px){.nfc-studio{padding:23px 16px 40px}.nfc-header{align-items:flex-start;flex-direction:column;margin-bottom:20px}.nfc-header .nfc-btn{width:100%}.nfc-claim{grid-template-columns:1fr;gap:18px;padding:20px}.nfc-field-row{flex-direction:column}.nfc-field-row>*{width:100%}.nfc-gallery{gap:14px}.nfc-item-body{padding:13px}.nfc-physical-wrap{padding:0}.nfc-physical{min-height:0;padding:19px;border-radius:16px}.nfc-summary{flex-direction:column}.nfc-actions>*{flex-basis:100%}.nfc-link-editor{margin:0 13px 13px;padding:17px}.nfc-editor-actions>*{width:100%}.nfc-empty{grid-template-columns:1fr;align-items:start;padding:23px}.nfc-empty .nfc-btn{width:100%}.nfc-drawer{inset:auto 0 0;width:100%;max-height:92dvh;border-radius:20px 20px 0 0}.nfc-drawer-header{padding:20px 18px 17px}.nfc-drawer-body{padding:17px 18px calc(24px + env(safe-area-inset-bottom))}.nfc-drawer-enter-start,.nfc-drawer-leave-end{transform:translateY(100%)}.nfc-drawer-enter-end,.nfc-drawer-leave-start{transform:translateY(0)}.nfc-busy{right:15px;bottom:15px;max-width:calc(100vw - 30px)}}
        @media(max-width:440px){.nfc-gallery-head{align-items:flex-start;flex-direction:column;gap:10px}.nfc-physical{aspect-ratio:auto;min-height:205px}.nfc-physical-top,.nfc-physical-bottom{gap:11px}.nfc-card-copy strong{font-size:18px}.nfc-visual-status{font-size:9px}.nfc-detail-row{grid-template-columns:1fr;gap:4px}.nfc-detail-row dd{text-align:left}}
        @media(prefers-reduced-motion:reduce){.nfc-studio *,.nfc-studio *::before,.nfc-studio *::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}.nfc-reveal,.nfc-link-editor,.nfc-physical{transform:none!important}}

/* ===== PREMIUM NFC GALLERY POLISH ===== */

.nfc-gallery {
    grid-template-columns:
        repeat(auto-fit, minmax(min(100%, 390px), 1fr));
    max-width: 1040px;
    align-items: start;
}

.nfc-item {
    max-width: 510px;
    transition:
        box-shadow .24s ease,
        border-color .24s ease;
}

.nfc-item:hover {
    border-color: #c7dfd0;
    box-shadow: 0 16px 38px rgba(24, 62, 47, .07);
}

.nfc-physical {
    min-height: 0;
    padding: 22px;
    border-radius: 17px;
    box-shadow:
        0 14px 28px rgba(5, 56, 46, .16),
        inset 0 1px 0 rgba(255, 255, 255, .17);
}

.nfc-physical-wrap {
    margin-bottom: 16px;
}

.nfc-contactless {
    background: rgba(255, 255, 255, .09);
    border-color: rgba(255, 255, 255, .22);
}

.nfc-card-copy strong {
    font-size: clamp(17px, 1.8vw, 23px);
}

@media (max-width: 440px) {
    .nfc-physical {
        min-height: 205px;
        padding: 18px;
    }
}


/* ===== MOBILE NFC CARD FIX ===== */

@media (max-width: 440px) {
    .nfc-studio .nfc-physical {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        grid-template-rows: auto 1fr auto;
        align-items: stretch;
        width: 100%;
        min-height: 205px;
        aspect-ratio: 1.586 / 1;
        padding: 18px;
        overflow: hidden;
    }

    .nfc-studio .nfc-physical-top {
        grid-row: 1;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        width: 100%;
        gap: 10px;
    }

    .nfc-studio .nfc-physical-bottom {
        grid-row: 3;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        width: 100%;
        gap: 10px;
        margin-top: 0;
    }

    .nfc-studio .nfc-card-copy {
        flex: 1 1 auto;
        min-width: 0;
    }

    .nfc-studio .nfc-card-copy strong {
        display: block;
        font-size: 17px;
        line-height: 1.25;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .nfc-studio .nfc-visual-status {
        flex: 0 0 auto;
        max-width: 45%;
        white-space: normal;
        text-align: center;
        font-size: 9px;
    }

    .nfc-studio .nfc-contactless {
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
    }
}


    @include('pages.nfc-cards.gallery-polish-styles')

/* ======================================
   NFC CONNECT — OBSIDIAN LIME NFC CARDS
   ====================================== */

.nfc-studio {
    --ink: #171B25;
    --forest: #171B25;
    --deep: #171B25;
    --teal: #5078F7;
    --coral: #D8FA53;
    --muted: #647084;
    --line: #E2E7EF;
}

/* Page heading */
.nfc-studio .nfc-eyebrow {
    color: #2957D4;
}

.nfc-studio .nfc-title {
    color: #171B25;
}

.nfc-studio .nfc-subtitle,
.nfc-studio .nfc-gallery-head p {
    color: #647084;
}

.nfc-studio .nfc-title span,
.nfc-studio .nfc-brand span {
    color: #D8FA53;
}

/* Primary buttons */
.nfc-studio .nfc-btn,
.nfc-drawer-layer .nfc-btn {
    background: #D8FA53;
    border-color: #D8FA53;
    color: #171B25;
    box-shadow: none;
}

.nfc-studio .nfc-btn:hover,
.nfc-drawer-layer .nfc-btn:hover {
    background: #C6ED35;
    border-color: #C6ED35;
}

/* Secondary buttons */
.nfc-studio .nfc-btn.secondary,
.nfc-drawer-layer .nfc-btn.secondary {
    background: #FFFFFF;
    border-color: #D5DCE6;
    color: #171B25;
}

.nfc-studio .nfc-btn.secondary:hover,
.nfc-drawer-layer .nfc-btn.secondary:hover {
    background: #F4F6FA;
    border-color: #BFC9D8;
}

/* Destructive actions remain red */
.nfc-studio .nfc-btn.danger,
.nfc-drawer-layer .nfc-btn.danger {
    background: #FFF1F3;
    border-color: #F1BFC9;
    color: #B62B41;
}

.nfc-studio .nfc-btn.danger:hover,
.nfc-drawer-layer .nfc-btn.danger:hover {
    background: #FFE3E9;
}

/* Card gallery */
.nfc-studio .nfc-item {
    border-color: #E2E7EF;
    box-shadow: 0 8px 28px rgba(23,27,37,.04);
}

.nfc-studio .nfc-item:hover {
    border-color: #C2CBD9;
    box-shadow: 0 15px 35px rgba(23,27,37,.08);
}

/* Physical NFC cards */
.nfc-studio .nfc-physical.forest {
    background: linear-gradient(
        135deg,
        #171B25 0%,
        #252D3B 75%,
        #303747 100%
    );
}

.nfc-studio .nfc-physical.deep {
    background: linear-gradient(
        135deg,
        #171B25 0%,
        #263248 60%,
        #364868 100%
    );
}

.nfc-studio .nfc-physical.earth {
    background: linear-gradient(
        135deg,
        #171B25 0%,
        #303747 100%
    );
}

.nfc-studio .nfc-physical::before {
    border-color: rgba(216,250,83,.3);
    box-shadow:
        0 0 0 48px rgba(216,250,83,.035),
        0 0 0 104px rgba(80,120,247,.035);
}

.nfc-studio .nfc-contactless {
    color: #D8FA53;
    background: rgba(216,250,83,.08);
    border-color: rgba(216,250,83,.25);
}

.nfc-studio .nfc-card-copy span {
    color: #B6BECD;
}

/* Warning cards get a distinct treatment */
.nfc-studio .nfc-item.is-review .nfc-physical {
    background: linear-gradient(
        135deg,
        #251D27,
        #49303A
    );
    border-color: rgba(255,179,191,.35);
}

.nfc-studio .nfc-item.is-review .nfc-contactless {
    color: #FFB3BF;
    border-color: rgba(255,179,191,.3);
}

.nfc-studio .nfc-item.is-review .nfc-visual-status {
    border-color: rgba(255,179,191,.45);
    color: #FFD0D8;
}

/* Badges and guidance */
.nfc-studio .nfc-count {
    background: #E8EEFF;
    border-color: #D4DEFF;
    color: #2957D4;
}

.nfc-studio .nfc-status.active {
    background: #E3F8E9;
    color: #166C4E;
}

.nfc-studio .nfc-status.ready {
    background: #FFF1D6;
    color: #9A5800;
}

.nfc-studio .nfc-status.review {
    background: #FFE8ED;
    color: #B62B41;
}

.nfc-studio .nfc-status.neutral {
    background: #E8EBF2;
    color: #303747;
}

.nfc-studio .nfc-guidance {
    background: #F4F6FA;
    border-color: #E2E7EF;
    color: #536074;
}

.nfc-studio .nfc-guidance.review {
    background: #FFF1F3;
    border-color: #F1BFC9;
    color: #9F3348;
}

/* Claim / Link profile forms */
.nfc-studio .nfc-claim,
.nfc-studio .nfc-link-editor {
    background: #FFFFFF;
    border-color: #E2E7EF;
}

.nfc-studio .nfc-field label {
    color: #303747;
}

.nfc-studio .nfc-input {
    border-color: #D5DCE6;
    color: #171B25;
}

.nfc-studio .nfc-input:focus {
    outline: none;
    border-color: #5078F7;
    box-shadow: 0 0 0 3px rgba(80,120,247,.12);
}

/* Card details drawer */
.nfc-drawer-layer {
    --ink: #171B25;
    --forest: #171B25;
    --teal: #5078F7;
    --muted: #647084;
    --line: #E2E7EF;
}

.nfc-drawer-layer .nfc-drawer {
    background: #F4F6FA;
    color: #171B25;
}

.nfc-drawer-layer .nfc-drawer-hero {
    background: linear-gradient(135deg,#171B25,#303747);
}

.nfc-drawer-layer .nfc-drawer-hero small {
    color: #B6BECD;
}

.nfc-drawer-layer .nfc-detail,
.nfc-drawer-layer .nfc-drawer-actions {
    border-color: #E2E7EF;
}

.nfc-drawer-layer .nfc-detail-row dd {
    color: #171B25;
}

.nfc-drawer-layer .nfc-check.done .nfc-check-icon {
    background: #D8FA53;
    color: #171B25;
}

.nfc-drawer-layer .nfc-drawer-footer-title {
    color: #171B25;
}

.nfc-studio :is(a[href],button,select,input):focus-visible,
.nfc-drawer-layer :is(a[href],button,select,input):focus-visible {
    outline: 3px solid #5078F7;
    outline-offset: 3px;
}

    </style>

    @php
        $activeAccount = auth()->user()
            ->accounts()
            ->whereKey(session('active_account_id'))
            ->where('status', 'active')
            ->first();

        $cards = collect();
        $availableProfiles = collect();

        if ($activeAccount) {
            $activeAccountId = $activeAccount->id;

            $cards = auth()->user()
                ->nfcCards()
                ->where(function ($query) use ($activeAccountId) {
                    $query->where('account_id', $activeAccountId)
                        ->orWhere(function ($legacyQuery) use ($activeAccountId) {
                            $legacyQuery
                                ->whereNull('account_id')
                                ->whereNotNull('digital_card_id')
                                ->whereHas('digitalCard', function ($profileQuery) use ($activeAccountId) {
                                    $profileQuery->where('account_id', $activeAccountId);
                                });
                        });
                })
                ->with('digitalCard')
                ->latest()
                ->get();

            $availableProfiles = $activeAccount
                ->digitalCards()
                ->where('user_id', auth()->id())
                ->orderBy('display_name')
                ->get();
        }
    @endphp

    <div class="nfc-busy" wire:loading.delay wire:target="registerNfcCard,startLinkingProfile,cancelLinkingProfile,linkDigitalProfile,toggleNfcStatus" role="status" aria-live="polite">
        <span class="nfc-spinner" aria-hidden="true"></span>
        Updating your NFC cards...
    </div>

    <header class="nfc-header nfc-reveal">
        <div>
            <p class="nfc-eyebrow">NFC Connect / Physical Cards</p>
            <h1 class="nfc-title">My NFC Cards<span>.</span></h1>
            <p class="nfc-subtitle">Claim physical cards, connect the right digital profile and control what happens when someone taps.</p>
        </div>

        @if ($activeAccount)
            <button type="button" class="nfc-btn" wire:click="$toggle('showRegisterForm')" wire:loading.attr="disabled" wire:target="showRegisterForm" aria-expanded="{{ $showRegisterForm ? 'true' : 'false' }}" aria-controls="nfc-claim-panel">
                <span aria-hidden="true">+</span>
                {{ $showRegisterForm ? 'Close claim form' : 'Claim NFC card' }}
            </button>
        @endif
    </header>

    @if (session()->has('success'))
        <div class="nfc-alert success nfc-reveal" role="status">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @error('nfcCard')
        <div class="nfc-alert error nfc-reveal" role="alert">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/></svg>
            <span>{{ $message }}</span>
        </div>
    @enderror

    @if (! ($showRegisterForm && $activeAccount))
        @error('activationCode')
            <div class="nfc-alert error nfc-reveal" role="alert">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/></svg>
                <span>{{ $message }}</span>
            </div>
        @enderror
    @endif

    @if ($showRegisterForm && $activeAccount)
        <section id="nfc-claim-panel" class="nfc-claim nfc-reveal" aria-labelledby="nfc-claim-title" wire:key="nfc-claim-form">
            <div>
                <h2 id="nfc-claim-title">Claim a physical NFC card</h2>
                <p>Use the private activation code supplied with your card. The code is verified securely and is never displayed again.</p>
            </div>
            <form wire:submit="registerNfcCard">
                <div class="nfc-field">
                    <label for="activation-code">Activation code</label>
                    <div class="nfc-field-row">
                        <input id="activation-code" type="text" class="nfc-input" wire:model="activationCode" placeholder="Enter the code supplied with your card" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="100" required>
                        <button type="submit" class="nfc-btn" wire:loading.attr="disabled" wire:target="registerNfcCard">
                            <span wire:loading.remove wire:target="registerNfcCard">Claim card</span>
                            <span wire:loading wire:target="registerNfcCard">Verifying...</span>
                        </button>
                        <button type="button" class="nfc-btn secondary" wire:click="$set('showRegisterForm', false)">Cancel</button>
                    </div>
                    @error('activationCode')<div class="nfc-error" role="alert">{{ $message }}</div>@enderror
                </div>
            </form>
        </section>
    @endif

    @if (! $activeAccount)
        <section class="nfc-empty nfc-reveal" aria-labelledby="nfc-workspace-title">
            <div class="nfc-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="29" height="29" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></div>
            <div><h2 id="nfc-workspace-title">Choose a workspace first</h2><p>Select your personal or business workspace so only its NFC cards and digital profiles are shown.</p></div>
            <a href="{{ route('dashboard.select-workspace') }}" class="nfc-btn">Select workspace</a>
        </section>
    @else
        <div class="nfc-gallery-head nfc-reveal" style="--delay:70ms">
            <div><h2>Your physical cards</h2><p>{{ $activeAccount->name }} &middot; Tap-ready status and next steps</p></div>
            <span class="nfc-count">{{ $cards->count() }} {{ \Illuminate\Support\Str::plural('card', $cards->count()) }}</span>
        </div>

        @if ($cards->isEmpty())
            <section class="nfc-empty nfc-reveal" style="--delay:130ms" aria-labelledby="nfc-empty-title">
                <div class="nfc-empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M8 10a4 4 0 0 1 0 4M11 8a7 7 0 0 1 0 8"/></svg></div>
                <div><h2 id="nfc-empty-title">No NFC cards in this workspace</h2><p>Claim your first physical card with its activation code. You can then link a digital profile and activate NFC tapping.</p></div>
                <button type="button" class="nfc-btn" wire:click="$set('showRegisterForm', true)">Claim your first card</button>
            </section>
        @else
            <section class="nfc-gallery" aria-label="Your NFC card gallery">
                @foreach ($cards as $card)
                    @php
                        $needsReview = $card->is_active && $card->claimed_at === null;
                        $isClaimed = $card->claimed_at !== null;
                        $hasProfile = $card->digital_card_id !== null && $card->digitalCard !== null;
                        $profileMatchesWorkspace = $hasProfile
                            && (int) $card->digitalCard->account_id === (int) $activeAccount->id
                            && (int) $card->digitalCard->user_id === (int) auth()->id();
                        $profileIsActive = $profileMatchesWorkspace && $card->digitalCard->is_active;
                        $isReady = $card->is_active && $isClaimed && $profileIsActive;
                        $canActivate = ! $card->is_active && $isClaimed && $profileIsActive;

                        if ($needsReview) {
                            $statusLabel = 'Needs Review';
                            $statusClass = 'review';
                            $guidance = 'This legacy card is active without a verified claim. It cannot be treated as shareable until its claim status is corrected.';
                        } elseif ($isReady) {
                            $statusLabel = 'Active';
                            $statusClass = 'active';
                            $guidance = 'This card is ready. An NFC tap opens the linked digital profile.';
                        } elseif (! $isClaimed) {
                            $statusLabel = 'Claim incomplete';
                            $statusClass = 'review';
                            $guidance = 'This legacy card does not have a verified claim record and cannot be activated from this screen.';
                        } elseif (! $hasProfile) {
                            $statusLabel = 'Needs profile';
                            $statusClass = 'neutral';
                            $guidance = 'Link one of your digital profiles before activating this NFC card.';
                        } elseif (! $profileMatchesWorkspace) {
                            $statusLabel = 'Needs setup';
                            $statusClass = 'review';
                            $guidance = 'The current profile is not eligible for this workspace. Choose a profile from the active workspace.';
                        } elseif (! $card->digitalCard->is_active) {
                            $statusLabel = 'Profile disabled';
                            $statusClass = 'neutral';
                            $guidance = 'The linked profile is disabled. Enable it before activating this NFC card.';
                        } elseif ($canActivate) {
                            $statusLabel = 'Ready to activate';
                            $statusClass = 'ready';
                            $guidance = 'The card is claimed and linked to an active profile. Activate it when you are ready to share.';
                        } else {
                            $statusLabel = 'Needs setup';
                            $statusClass = 'neutral';
                            $guidance = 'Review the card details and complete any missing setup step.';
                        }

                        $gradientClass = ['forest', 'deep', 'earth'][$loop->index % 3];
                        $cardName = $card->label ?: 'NFC Card #' . $card->id;
                        $profileName = $hasProfile ? $card->digitalCard->display_name : 'No profile linked';
                    @endphp

                    <article class="nfc-item nfc-reveal {{ $needsReview ? 'is-review' : '' }}" style="--delay:{{ 120 + min($loop->index * 65, 390) }}ms" wire:key="nfc-card-{{ $card->id }}" x-data="{ drawerOpen:false, rx:0, ry:0 }" x-on:keydown.escape.window="if (drawerOpen) { drawerOpen=false; $nextTick(() => $refs.detailsTrigger.focus()) }">
                        <div class="nfc-item-body">
                            <div class="nfc-physical-wrap" aria-hidden="true">
                                <div class="nfc-physical {{ $gradientClass }}" x-on:mousemove="if (window.matchMedia('(hover: hover)').matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) { const r=$el.getBoundingClientRect(); ry=(($event.clientX-r.left)/r.width-.5)*7; rx=-(($event.clientY-r.top)/r.height-.5)*5 }" x-on:mouseleave="rx=0;ry=0" x-bind:style="'transform:perspective(1000px) rotateX('+rx+'deg) rotateY('+ry+'deg) translateY('+(rx||ry?-3:0)+'px)'">

<div class="nfc-physical-top">
    <div class="nfc-brand">
        NFC Connect<span>.</span>
    </div>

    <div class="nfc-contactless">
        <svg
            viewBox="0 0 24 24"
            width="26"
            height="26"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <rect x="3" y="8" width="5" height="8" rx="1.5"/>
            <path d="M11 8 C14 10 14 14 11 16"/>
            <path d="M14 5 C19 9 19 15 14 19"/>
            <path d="M17 2 C24 8 24 16 17 22"/>
        </svg>
    </div>
</div>

<div class="nfc-physical-bottom">
    <div class="nfc-card-copy">
        <strong>{{ $cardName }}</strong>
        <span>{{ $profileName }}</span>
    </div>

    <span class="nfc-visual-status">
        {{ $statusLabel }}
    </span>
</div>

                                </div>
                            </div>

                            <div class="nfc-summary">
                                <div><h3>{{ $cardName }}</h3><p>Card #{{ $card->id }} &middot; {{ $profileName }}</p></div>
                                <span class="nfc-status {{ $statusClass }}">{{ $statusLabel }}</span>
                            </div>

                            <div class="nfc-guidance {{ $needsReview ? 'review' : '' }}">
                                <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                                <span>{{ $guidance }}</span>
                            </div>

                            <div class="nfc-actions">
                                @if ($isReady)
                                    <a href="{{ route('nfc.redirect', $card->token) }}" target="_blank" rel="noopener noreferrer" class="nfc-btn">Open linked profile <span aria-hidden="true">&#8599;</span></a>
                                @elseif ($card->is_active)
                                    <button type="button" class="nfc-btn danger" wire:click="toggleNfcStatus({{ $card->id }})" wire:confirm="Deactivate this NFC card? Taps will stop opening its linked profile." wire:loading.attr="disabled" wire:target="toggleNfcStatus({{ $card->id }})"><span wire:loading.remove wire:target="toggleNfcStatus({{ $card->id }})">Deactivate NFC</span><span wire:loading wire:target="toggleNfcStatus({{ $card->id }})">Deactivating...</span></button>
                                @elseif ($canActivate)
                                    <button type="button" class="nfc-btn" wire:click="toggleNfcStatus({{ $card->id }})" wire:confirm="Activate this NFC card now?" wire:loading.attr="disabled" wire:target="toggleNfcStatus({{ $card->id }})"><span wire:loading.remove wire:target="toggleNfcStatus({{ $card->id }})">Activate NFC</span><span wire:loading wire:target="toggleNfcStatus({{ $card->id }})">Activating...</span></button>
                                @elseif ($availableProfiles->isNotEmpty() && $isClaimed)
                                    <button type="button" class="nfc-btn" wire:click="startLinkingProfile({{ $card->id }})" wire:loading.attr="disabled" wire:target="startLinkingProfile({{ $card->id }})">{{ $hasProfile ? 'Change linked profile' : 'Link a profile' }}</button>
                                @else
                                    <a href="{{ route('dashboard.digital-cards') }}" class="nfc-btn">Manage digital profiles</a>
                                @endif

                                <button type="button" class="nfc-btn secondary" x-ref="detailsTrigger" x-on:click="drawerOpen=true; $nextTick(() => $refs.drawerClose.focus())" x-bind:aria-expanded="drawerOpen.toString()" aria-controls="nfc-drawer-{{ $card->id }}">View card details</button>
                            </div>
                        </div>

                        @if ($linkingNfcCardId === $card->id)
                            <section class="nfc-link-editor" aria-labelledby="nfc-link-title-{{ $card->id }}" wire:key="nfc-link-editor-{{ $card->id }}" x-init="$nextTick(() => $refs.profileSelect.focus())">
                                <h4 id="nfc-link-title-{{ $card->id }}">{{ $hasProfile ? 'Change linked profile' : 'Link a digital profile' }}</h4>
                                <p>Only your profiles from {{ $activeAccount->name }} are available here.</p>
                                <form wire:submit="linkDigitalProfile({{ $card->id }})">
                                    <div class="nfc-field">
                                        <label for="nfc-profile-{{ $card->id }}">Digital profile</label>
                                        <select id="nfc-profile-{{ $card->id }}" class="nfc-input" wire:model="selectedDigitalCardId" x-ref="profileSelect" required>
                                            <option value="">Select a digital profile</option>
                                            @foreach ($availableProfiles as $profile)
                                                <option value="{{ $profile->id }}">{{ $profile->display_name }}{{ $profile->is_active ? '' : ' (disabled)' }}</option>
                                            @endforeach
                                        </select>
                                        @error('selectedDigitalCardId')<div class="nfc-error" role="alert">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="nfc-editor-actions">
                                        <button type="submit" class="nfc-btn" wire:loading.attr="disabled" wire:target="linkDigitalProfile({{ $card->id }})"><span wire:loading.remove wire:target="linkDigitalProfile({{ $card->id }})">Save linked profile</span><span wire:loading wire:target="linkDigitalProfile({{ $card->id }})">Saving...</span></button>
                                        <button type="button" class="nfc-btn secondary" wire:click="cancelLinkingProfile" wire:loading.attr="disabled" wire:target="cancelLinkingProfile">Cancel</button>
                                    </div>
                                </form>
                            </section>
                        @endif


<template x-teleport="body">
    <div class="nfc-drawer-layer" x-show="drawerOpen" x-cloak>

                            <button type="button" class="nfc-drawer-backdrop" x-show="drawerOpen" x-transition.opacity x-on:click="drawerOpen=false; $nextTick(() => $refs.detailsTrigger.focus())" aria-label="Close card details"></button>
                            <aside id="nfc-drawer-{{ $card->id }}" class="nfc-drawer" x-show="drawerOpen" x-trap.noscroll="drawerOpen" x-transition:enter="nfc-drawer-enter" x-transition:enter-start="nfc-drawer-enter-start" x-transition:enter-end="nfc-drawer-enter-end" x-transition:leave="nfc-drawer-leave" x-transition:leave-start="nfc-drawer-leave-start" x-transition:leave-end="nfc-drawer-leave-end" role="dialog" aria-modal="true" aria-labelledby="nfc-drawer-title-{{ $card->id }}">
                                <header class="nfc-drawer-header">
                                    <div><p>Physical NFC card #{{ $card->id }}</p><h2 id="nfc-drawer-title-{{ $card->id }}">{{ $cardName }}</h2></div>
                                    <button type="button" class="nfc-close" x-ref="drawerClose" x-on:click="drawerOpen=false; $nextTick(() => $refs.detailsTrigger.focus())" aria-label="Close card details"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
                                </header>
                                <div class="nfc-drawer-body">
                                    <div class="nfc-drawer-hero">
                                        <div class="nfc-drawer-hero-top"><span class="nfc-brand">NFC Connect<span>.</span></span><span class="nfc-visual-status">{{ $statusLabel }}</span></div>
                                        <small>Linked digital profile</small><strong>{{ $profileName }}</strong>
                                    </div>

                                    <section class="nfc-detail" aria-labelledby="nfc-identity-title-{{ $card->id }}">
                                        <h3 id="nfc-identity-title-{{ $card->id }}">Card identity and status</h3>
                                        <dl class="nfc-detail-list">
                                            <div class="nfc-detail-row"><dt>Card name</dt><dd>{{ $cardName }}</dd></div>
                                            <div class="nfc-detail-row"><dt>Current status</dt><dd>{{ $statusLabel }}</dd></div>
                                            <div class="nfc-detail-row"><dt>Workspace</dt><dd>{{ $activeAccount->name }}</dd></div>
                                            <div class="nfc-detail-row"><dt>Digital profile</dt><dd>{{ $profileName }}</dd></div>
                                            <div class="nfc-detail-row"><dt>Profile status</dt><dd>{{ ! $hasProfile ? 'Not linked' : ($card->digitalCard->is_active ? 'Enabled' : 'Disabled') }}</dd></div>
                                        </dl>
                                    </section>

                                    <section class="nfc-detail" aria-labelledby="nfc-readiness-title-{{ $card->id }}">
                                        <h3 id="nfc-readiness-title-{{ $card->id }}">Activation readiness</h3>
                                        <div class="nfc-checks">
                                            <div class="nfc-check {{ $isClaimed ? 'done' : '' }}"><span class="nfc-check-icon" aria-hidden="true">{{ $isClaimed ? '✓' : '1' }}</span><span>Card claim is verified</span></div>
                                            <div class="nfc-check {{ $profileMatchesWorkspace ? 'done' : '' }}"><span class="nfc-check-icon" aria-hidden="true">{{ $profileMatchesWorkspace ? '✓' : '2' }}</span><span>An owned profile from this workspace is linked</span></div>
                                            <div class="nfc-check {{ $profileIsActive ? 'done' : '' }}"><span class="nfc-check-icon" aria-hidden="true">{{ $profileIsActive ? '✓' : '3' }}</span><span>The linked digital profile is enabled</span></div>
                                            <div class="nfc-check {{ $isReady ? 'done' : '' }}"><span class="nfc-check-icon" aria-hidden="true">{{ $isReady ? '✓' : '4' }}</span><span>NFC tapping is active and ready</span></div>
                                        </div>
                                    </section>

                                    <p class="nfc-drawer-note {{ $needsReview ? 'review' : '' }}">{{ $guidance }}</p>

                                </div>
                                <footer class="nfc-drawer-actions" aria-label="Card actions">
                                    <div class="nfc-drawer-footer-title">
                                        <span>Card actions</span>
                                        <span>Changes take effect immediately</span>
                                    </div>
                                        @if ($isReady)
                                            <a href="{{ route('nfc.redirect', $card->token) }}" target="_blank" rel="noopener noreferrer" class="nfc-btn">Open linked profile <span aria-hidden="true">&#8599;</span></a>
                                        @endif

                                        @if ($availableProfiles->isNotEmpty() && $isClaimed)
                                            <button type="button" class="nfc-btn secondary" wire:click="startLinkingProfile({{ $card->id }})" wire:loading.attr="disabled" wire:target="startLinkingProfile({{ $card->id }})" x-on:click="drawerOpen=false">{{ $hasProfile ? 'Change linked profile' : 'Link a digital profile' }}</button>
                                        @else
                                            <a href="{{ route('dashboard.digital-cards') }}" class="nfc-btn secondary">Manage digital profiles</a>
                                        @endif

                                        @if ($card->is_active)
                                            <button type="button" class="nfc-btn danger" wire:click="toggleNfcStatus({{ $card->id }})" wire:confirm="Deactivate this NFC card? Taps will stop opening its linked profile." wire:loading.attr="disabled" wire:target="toggleNfcStatus({{ $card->id }})"><span wire:loading.remove wire:target="toggleNfcStatus({{ $card->id }})">Deactivate NFC</span><span wire:loading wire:target="toggleNfcStatus({{ $card->id }})">Deactivating...</span></button>
                                        @elseif ($canActivate)
                                            <button type="button" class="nfc-btn" wire:click="toggleNfcStatus({{ $card->id }})" wire:confirm="Activate this NFC card now?" wire:loading.attr="disabled" wire:target="toggleNfcStatus({{ $card->id }})"><span wire:loading.remove wire:target="toggleNfcStatus({{ $card->id }})">Activate NFC</span><span wire:loading wire:target="toggleNfcStatus({{ $card->id }})">Activating...</span></button>
                                        @endif

                                </footer>
        </aside>
    </div>
</template>
</article>
                @endforeach
            </section>
        @endif
    @endif
</div>
