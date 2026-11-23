<style>
/* Photo adjuster v2.1: scoped overlay, independent of the main dashboard shell. */
.npe .npe-photo-feedback{font-size:11px;color:#668479;line-height:1.5;margin-top:10px;max-width:380px}
.npe-crop-overlay[hidden]{display:none!important}
.npe-crop-overlay{position:fixed;inset:0;z-index:2147483000;display:flex;align-items:center;justify-content:center;padding:20px;background:rgba(4,30,26,.78);backdrop-filter:blur(5px);font-family:Inter,ui-sans-serif,system-ui,Arial,sans-serif}
.npe-crop-dialog{width:min(480px,100%);max-height:min(98vh,850px);overflow:auto;background:#fff;border:1px solid #daeee0;border-radius:24px;box-shadow:0 28px 90px rgba(3,25,19,.3);padding:24px;color:#19392c}
.npe-crop-head{display:flex;align-items:flex-start;justify-content:space-between;gap:15px;margin-bottom:16px}
.npe-crop-eyebrow{color:#078067;letter-spacing:1.4px;font-size:10px;font-weight:900;margin:0 0 7px;text-transform:uppercase}
.npe-crop-head h2{font-size:23px;line-height:1.25;letter-spacing:-.8px;margin:0 0 5px;color:#143529}
.npe-crop-head p{font-size:12px;color:#71867b;line-height:1.5;margin:0}
.npe-crop-close{width:34px;height:34px;flex:none;display:grid;place-items:center;border:1px solid #e1eae3;border-radius:10px;background:#fff;font-size:22px;cursor:pointer;color:#516b5d}
.npe-crop-stage{display:grid;place-items:center;padding:13px;border-radius:17px;background:linear-gradient(145deg,#e7f5e9,#f5f9f5);border:1px solid #dbece1}
.npe-crop-stage canvas{display:block;width:min(100%,320px);aspect-ratio:1;border-radius:13px;cursor:grab;touch-action:none;background:#e5eee9;box-shadow:0 9px 25px #0755481a;user-select:none}
.npe-crop-stage canvas:active{cursor:grabbing}
.npe-crop-tip{font-size:11px;color:#779184;text-align:center;margin:10px 0 17px}
.npe-crop-tools{display:flex;align-items:center;gap:14px;margin:12px 0 7px}
.npe-crop-tools label{font-size:12px;font-weight:800;white-space:nowrap}
.npe-crop-tools input{flex:1;min-width:40px;accent-color:#075548}
.npe-crop-tools output{font-size:12px;font-weight:800;color:#075548;min-width:44px;text-align:right}
.npe-crop-error{font-size:12px;color:#b84139;min-height:17px;margin:11px 0 0}
.npe-crop-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center;justify-content:flex-end;border-top:1px solid #edf0ed;padding-top:17px;margin-top:14px}
.npe-crop-btn{border:1px solid #dce8df;border-radius:10px;min-height:41px;padding:10px 14px;font-size:12px;font-weight:800;font-family:inherit;background:#fff;color:#365648;cursor:pointer}
.npe-crop-btn:hover{background:#f0f8f2}
.npe-crop-btn.primary{background:#075548;color:#fff;border-color:#075548}
.npe-crop-btn.primary:hover{background:#0a6c59}
.npe-crop-btn:disabled{opacity:.55;cursor:wait}
.npe-crop-overlay :focus-visible{outline:3px solid #84cfa6;outline-offset:3px}
@media(max-width:520px){.npe-crop-overlay{padding:10px}.npe-crop-dialog{padding:17px;border-radius:17px}.npe-crop-stage{padding:9px}.npe-crop-head h2{font-size:20px}.npe-crop-actions .npe-crop-btn{flex:1}}
@media(prefers-reduced-motion:reduce){.npe-crop-overlay{backdrop-filter:none}}
</style>
