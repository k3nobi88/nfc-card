<style>
/* NFC Connect V2.4 — interaction and accessibility polish. */
.npe-validation-summary{display:flex;align-items:flex-start;gap:12px;margin:15px 30px 0;padding:14px 17px;border:1px solid #f0c8bf;border-radius:13px;background:#fff4f1;color:#863b30;font-size:12px;line-height:1.5}
.npe-validation-summary svg{flex:none;width:19px;height:19px;margin-top:1px}
.npe-validation-summary strong{display:block;font-size:13px}.npe-validation-summary p{margin:4px 0 0;overflow-wrap:anywhere}
.npe-auto-save-note{display:flex;align-items:flex-start;gap:9px;padding:12px 13px;margin:12px 0 19px;border-radius:12px;background:#edf7f0;border:1px solid #d8e8dd;color:#326a57;font-size:11px;line-height:1.6}
.npe-auto-save-note svg{width:16px;height:16px;flex:none;margin-top:1px}
.npe-link-entry-polished{gap:12px;align-items:center;padding:12px 12px}
.npe-link-entry-polished.is-paused{background:#f9faf8;border-style:dashed}
.npe-link-entry-polished .npe-link-meta{flex:1 1 190px;min-width:0;overflow:hidden}
.npe-link-entry-polished .npe-link-meta small{max-width:100%;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.npe-link-title{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:3px}
.npe-link-status{display:inline-flex;align-items:center;font-size:10px;font-weight:800;border-radius:99px;padding:4px 8px;line-height:1;background:#e7f4e9;color:#1b8057;border:1px solid #d6ebdb}
.npe-link-status.is-hidden{background:#f2f3f1;color:#84928b;border-color:#e6ebe6}
.npe-link-entry-polished .npe-link-actions{display:flex;gap:5px;align-items:center;justify-content:flex-end;flex-wrap:wrap;min-width:0}
.npe-link-entry-polished .npe-link-actions button{min-width:32px;height:32px;display:inline-flex;justify-content:center;align-items:center;padding:6px 8px;border:1px solid #dfe9e1;border-radius:9px;background:#fff;color:#42695b;font-size:11px;font-weight:750;transition:background .18s,border-color .18s,color .18s;cursor:pointer}
.npe-link-entry-polished .npe-link-actions button:hover{background:#e9f4ed;border-color:#bcd9c6;color:#075548}
.npe-link-entry-polished .npe-link-actions button:disabled{opacity:.32;cursor:not-allowed;pointer-events:none;background:#f7f9f7}
.npe-link-entry-polished .npe-link-actions .npe-icon-action{width:32px;flex:none;padding:6px}
.npe-link-entry-polished .npe-link-actions svg{width:15px;height:15px;display:block}
.npe-link-entry-polished .npe-link-actions .npe-icon-danger{color:#af6258}
.npe-link-entry-polished .npe-link-actions .npe-icon-danger:hover{color:#b74637;background:#fff0eb;border-color:#f1d6cf}
.npe-field-hint{display:block;margin-top:7px;line-height:1.6;font-size:11px;color:#789184}
.npe-link-entry-polished .npe-link-actions button:focus-visible,.npe-nav-item:focus-visible,.npe-button:focus-visible{outline:3px solid #82cba6;outline-offset:2px}
@media(max-width:1220px){.npe-link-entry-polished{flex-wrap:wrap}.npe-link-entry-polished .npe-link-actions{width:100%;justify-content:flex-start;padding-left:52px}}
@media(max-width:760px){.npe-validation-summary{margin:12px 14px}.npe-link-entry-polished .npe-link-actions{padding-left:0}.npe-link-entry-polished .npe-link-meta{flex:1 1 calc(100% - 65px)}}
@media(prefers-reduced-motion:reduce){.npe-link-entry-polished .npe-link-actions button{transition:none!important}}
</style>
