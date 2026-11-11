<style>
/* NFC Connect V2.3 - Full viewport modal + desktop two-column profile presentation. */
.npe-desktop-backdrop{position:fixed!important;inset:0!important;z-index:2147483000!important;display:flex;align-items:center;justify-content:center;margin:0!important;padding:22px!important;max-width:none!important;min-height:100dvh!important;background:rgba(6,24,21,.78)!important;backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);overflow:auto;isolation:isolate}
.npe-desktop-backdrop[x-cloak]{display:none!important}
.npe-desktop-dialog{width:min(1280px,100%);max-height:calc(100dvh - 44px);min-height:0;display:flex;flex-direction:column;overflow:hidden;border:1px solid #d9e6dd;border-radius:22px;background:#fff;box-shadow:0 32px 120px rgba(2,18,12,.5);font-family:inherit;color:#17372e}
.npe-desktop-dialog-heading{display:flex;justify-content:space-between;align-items:center;gap:18px;padding:17px 23px;border-bottom:1px solid #e3ece5;flex:none}
.npe-desktop-heading-copy{display:flex;align-items:center;gap:12px;min-width:0}
.npe-desktop-heading-copy strong{display:block;font-size:16px;font-weight:850;letter-spacing:-.25px}
.npe-desktop-heading-copy small{display:block;color:#789085;margin-top:4px;font-size:11px;line-height:1.5}
.npe-desktop-mark{display:grid;place-items:center;flex:0 0 38px;height:38px;border-radius:10px;background:#ff795d;color:#103c31;font-size:20px;font-weight:900}
.npe-desktop-close{display:grid;place-items:center;flex:none;min-width:37px;height:37px;background:#f2f7f3;border:1px solid #e0ebe3;border-radius:11px;cursor:pointer;color:#315748;font-size:17px}
.npe-desktop-close:hover{background:#e7f2eb}
.npe-desktop-browser{margin:16px 22px 5px;min-height:0;display:flex;flex-direction:column;border:1px solid #dae5df;border-radius:15px;overflow:hidden;box-shadow:0 10px 30px rgba(16,59,40,.07)}
.npe-desktop-browser-bar{height:45px;flex:none;display:flex;align-items:center;gap:12px;padding:0 17px;border-bottom:1px solid #e3e9e6;background:#fff}
.npe-desktop-dots{display:flex;align-items:center;gap:6px}.npe-desktop-dots i{display:block;width:9px;height:9px;border-radius:50%;background:#ff8a7b}.npe-desktop-dots i:nth-child(2){background:#f5bf55}.npe-desktop-dots i:nth-child(3){background:#50cda3}
.npe-desktop-address{display:flex;align-items:center;gap:9px;justify-content:center;flex:1;min-width:0;max-width:530px;margin:auto;background:#f3f7f4;border:1px solid #e4ece7;color:#687e72;border-radius:8px;padding:7px 12px;font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.npe-desktop-address svg{width:12px;height:12px;flex:none}.npe-desktop-address span{overflow:hidden;text-overflow:ellipsis}
.npe-desktop-browser-menu{font-size:19px;color:#82948b}
.npe-desktop-canvas{min-height:0;overflow:auto;padding:32px 28px 55px;background:radial-gradient(circle at 50% 0%,#eef7f0,#e3eee8 85%);display:flex;align-items:flex-start;justify-content:center}
.npe-desktop-page-card{width:min(1060px,100%);min-width:0}
.npe-desktop-page-card .npe-phone{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);max-width:none;width:100%;min-height:480px;border:none;border-radius:24px;box-shadow:0 25px 75px rgba(11,50,35,.15);overflow:hidden;background:#fff}
.npe-desktop-page-card .npe-phone-status{display:none}
.npe-desktop-page-card .npe-phone-header{grid-column:1;grid-row:1 / span 3;padding:37px 35px 45px;display:flex;flex-direction:column;align-items:stretch;justify-content:center;min-height:480px}
.npe-desktop-page-card .npe-phone-avatar{height:112px;width:112px;margin:3px auto 18px;font-size:44px;flex:none}
.npe-desktop-page-card .npe-phone-header h2{font-size:29px;letter-spacing:-.85px}
.npe-desktop-page-card .npe-phone-header strong{font-size:13px}
.npe-desktop-page-card .npe-phone-header p{font-size:12px}
.npe-desktop-page-card .npe-phone-header .npe-preview-bio{font-size:12px;max-width:370px;margin:20px auto}
.npe-desktop-page-card .npe-social-icons{margin:19px auto 12px}
.npe-desktop-page-card .npe-social-icons span.npe-brand{width:44px;height:44px;border-radius:12px;margin:0}
.npe-desktop-page-card .npe-social-icons .npe-brand img{width:23px;height:23px}
.npe-desktop-page-card .npe-contact-btn,.npe-desktop-page-card .npe-view-btn{width:100%;max-width:390px;padding:14px;font-size:12px;border-radius:11px}
.npe-desktop-page-card .npe-preview-contacts{grid-column:2;grid-row:1;padding:38px 28px 14px;margin:0;background:white;color:#17382c}
.npe-preview-contacts{margin:0;background:#fff;padding:19px 11px 8px;color:#17382c}
.npe-preview-contacts h3{font-size:12px;font-weight:800;margin:0 0 10px}
.npe-preview-contact-grid{display:flex;gap:7px;justify-content:space-between}
.npe-preview-contact-grid span{display:flex;flex:1;min-width:0;align-items:center;justify-content:center;gap:5px;padding:11px 5px;border:1px solid #e4eee6;background:#eef6f0;border-radius:10px;font-size:10px;color:#075548;font-weight:750}
.npe-preview-contact-grid img{display:block;width:14px;height:14px;opacity:.78;filter:brightness(0) saturate(100%) invert(23%) sepia(67%) saturate(807%) hue-rotate(122deg) brightness(87%) contrast(99%)}
.npe-desktop-page-card .npe-preview-contacts h3{font-size:16px;margin-bottom:14px}
.npe-desktop-page-card .npe-preview-contact-grid span{padding:18px 8px;font-size:12px}
.npe-desktop-page-card .npe-phone-links{grid-column:2;grid-row:2;margin:0;padding:24px 28px 36px;background:#fff;border-radius:0;min-height:180px;align-self:stretch}
.npe-desktop-page-card .npe-phone-links h3{font-size:16px;margin-bottom:13px}
.npe-desktop-page-card .npe-preview-link{padding:15px 13px;margin-bottom:8px}
.npe-desktop-page-card .npe-preview-link strong{font-size:13px}
.npe-desktop-page-card .npe-preview-link small{font-size:11px}
.npe-desktop-page-card .npe-phone:not(:has(.npe-preview-contacts)) .npe-phone-links{grid-row:1 / span 2;padding-top:38px}
.npe-desktop-dialog-footer{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:12px 22px 17px;flex:none;color:#80938a;font-size:11px;line-height:1.5}
.npe-desktop-dialog-footer strong{color:#075548}
.npe-desktop-dialog-footer .npe-button{flex:none;white-space:nowrap}
.npe-device button:focus-visible,.npe-desktop-close:focus-visible,.npe-desktop-dialog-footer button:focus-visible{outline:3px solid #8bd7b2;outline-offset:3px}
@media(max-width:900px){.npe-desktop-page-card .npe-phone{display:block;min-height:0;max-width:480px;margin:auto}.npe-desktop-page-card .npe-phone-header{min-height:0;padding:30px 25px 33px}.npe-desktop-page-card .npe-preview-contacts{padding:23px 20px 6px}.npe-desktop-page-card .npe-phone-links{padding:22px 20px 28px}.npe-desktop-canvas{padding:24px 16px 34px}}
@media(max-width:760px){.npe-desktop-backdrop{padding:10px!important}.npe-desktop-dialog{max-height:calc(100dvh - 20px);border-radius:15px}.npe-desktop-dialog-heading{padding:12px 14px}.npe-desktop-browser{margin:10px 10px 2px}.npe-desktop-browser-bar{padding:0 10px;gap:7px}.npe-desktop-canvas{padding:20px 12px 30px}.npe-desktop-dialog-footer{padding:11px 12px 14px;flex-direction:column;align-items:stretch}.npe-desktop-dialog-footer .npe-button{width:100%}}
@media(prefers-reduced-motion:reduce){.npe-desktop-backdrop{transition:none!important}}

/* Desktop preview — top aligned identity */
@media (min-width: 901px) {
    .npe-desktop-page-card .npe-phone-header {
        justify-content: flex-start;
    }

    .npe-desktop-page-card .npe-phone-avatar {
        margin-top: 0;
    }
}

</style>
