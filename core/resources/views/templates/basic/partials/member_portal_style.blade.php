<style>
html[data-theme] body.dcx-member-portal {
 --portal-bg:#f8f6f6;--portal-panel:#fff;--portal-text:#21191b;--portal-muted:#65575b;--portal-line:#e9dce0;--portal-soft:#fff0f2;--portal-red:#b81026;
}
html[data-theme=dark] body.dcx-member-portal {
 --portal-bg:#0d0b0c;--portal-panel:#181315;--portal-text:#fff6f7;--portal-muted:#c9b9be;--portal-line:#3a292f;--portal-soft:#32171e;--portal-red:#ff7180;
}
html[data-theme] .dcx-member-portal .page-wrapper {background:var(--portal-bg)!important;color:var(--portal-text);}
html[data-theme] .dcx-member-portal ::selection {background:#b81026!important;color:white!important;}
html[data-theme] .dcx-member-portal :is(.sidebar-card-floating,.card,.modal-content,.dcx-tts-studio,.studio-head) {
 background-color:var(--portal-panel)!important;border-color:var(--portal-line)!important;color:var(--portal-text);border-radius:16px;
}
html[data-theme] .dcx-member-portal .page-wrapper>.container-fluid {padding-top:1rem!important;}
html[data-theme] .dcx-member-portal .page-wrapper .mb-30 {margin-bottom:.9rem!important;}
html[data-theme] .dcx-member-portal .page-wrapper .sidebar-card-floating .nav-link {white-space:normal!important;min-width:0;max-width:100%;padding-inline:.75rem;border-radius:10px;}
html[data-theme] .dcx-member-portal .page-wrapper .sidebar-card-floating .nav-link span {white-space:normal!important;overflow-wrap:anywhere;min-width:0;}
html[data-theme] .dcx-member-portal .page-wrapper .sidebar-card-floating .nav-link.active {background:var(--portal-soft)!important;box-shadow:none!important;}
html[data-theme] .dcx-member-portal .page-wrapper .sidebar-card-floating .nav-link.active,
html[data-theme] .dcx-member-portal .page-wrapper .sidebar-card-floating .nav-link.active * {color:var(--portal-red)!important;-webkit-text-fill-color:var(--portal-red)!important;}
html[data-theme] .dcx-member-portal .page-wrapper :is(.dcx-user-greeting,.text-muted) {color:var(--portal-muted)!important;}
html[data-theme] .dcx-member-portal .page-wrapper :is(.text--primary,.text--base,.dcx-user-greeting span,.dcx-user-greeting i) {color:var(--portal-red)!important;-webkit-text-fill-color:var(--portal-red)!important;}
html[data-theme] .dcx-member-portal .page-wrapper .btn.btn--base {background:#b81026!important;color:#fff!important;border-color:#b81026!important;border-radius:10px;}
.dcx-voice-intro {padding:1rem 1.25rem;margin-bottom:1rem;border-radius:16px;border:1px solid var(--portal-line);background:linear-gradient(110deg,var(--portal-panel),var(--portal-soft));color:var(--portal-text);}
.dcx-voice-intro p {color:var(--portal-red);margin:0 0 .25rem;font-weight:600;}
.dcx-voice-intro h2 {color:var(--portal-text)!important;font-size:clamp(1.35rem,3vw,2rem);margin:0 0 .3rem;}
.dcx-voice-intro div {color:var(--portal-muted);}
</style>
<style>
.dcx-member-portal :is(.studio-shell,.tts-library,.dcx-clone-layout){min-width:0}
html[data-theme] .dcx-member-portal :is(.studio-composer,.studio-side,.studio-head,.tts-panel,.tts-panel__header,.dcx-clone-card,.dcx-clone-hero){background:var(--portal-panel)!important;border-color:var(--portal-line)!important;color:var(--portal-text)!important}
html[data-theme] .dcx-member-portal :is(.studio-provider,.studio-select,.studio-voice-picker,.tts-provider-tab,.tts-filter-field input,.tts-filter-field select,.dcx-clone-field input,.dcx-clone-upload,.dcx-clone-recorder){background:var(--portal-bg)!important;color:var(--portal-text)!important;border-color:var(--portal-line)!important;border-radius:10px}
html[data-theme] .dcx-member-portal :is(.studio-provider,.studio-tab,.tts-provider-tab).is-active{background:var(--portal-soft)!important;color:var(--portal-red)!important;border-color:var(--portal-red)!important}
html[data-theme] .dcx-member-portal :is(.studio-generate,.dcx-clone-submit){background:#b81026!important;color:#fff!important;border-color:#b81026!important;border-radius:10px}
html[data-theme] .dcx-member-portal .studio-script {color:var(--portal-text)!important;background:var(--portal-panel)!important}
.dcx-member-portal .studio-script::placeholder{color:var(--portal-muted)!important;opacity:1}
.dcx-member-portal .tts-provider-tabs{display:flex;gap:.55rem;flex-wrap:wrap}
.dcx-member-portal .tts-library__toolbar{border:1px solid var(--portal-line);border-radius:14px;padding:1rem;margin-block:1rem;background:var(--portal-bg)}
.dcx-member-portal .tts-library__grid{gap:.85rem}
.dcx-member-portal .tts-library__grid > article{border-radius:14px;border-color:var(--portal-line);background:var(--portal-panel)}
.dcx-member-portal .dcx-clone-card {border-radius:16px}
.dcx-member-portal .dcx-clone-upload {border-style:dashed}
@media(max-width:760px){
 .dcx-member-portal .studio-shell,.dcx-member-portal .dcx-clone-layout{grid-template-columns:minmax(0,1fr)!important}
 .dcx-member-portal .tts-library__toolbar{display:flex;flex-wrap:wrap}
 .dcx-member-portal .tts-filter-field{flex:1 1 130px;min-width:0}
}
</style>

<style>
html[data-theme] .dcx-member-portal :is(.dcx-music__hero,.dcx-music__card,.chat-history-card,.custom--card){
 background:var(--portal-panel)!important;color:var(--portal-text)!important;border:1px solid var(--portal-line)!important;border-radius:16px
}
html[data-theme] .dcx-member-portal :is(.dcx-music__hero,.chat-history-card__header,.custom--card>.card-header){
 background:linear-gradient(110deg,var(--portal-panel),var(--portal-soft))!important;border-color:var(--portal-line)!important;color:var(--portal-text)!important
}
html[data-theme] .dcx-member-portal :is(.dcx-music__heading,.dcx-music__heading h1,.dcx-music__heading h2,.chat-history-card__header h2,.custom--card .card-title){
 color:var(--portal-text)!important
}
html[data-theme] .dcx-member-portal :is(.dcx-music__icon,.dcx-music__mode.is-active,.dcx-music__history-count){
 background:var(--portal-soft)!important;color:var(--portal-red)!important;border-color:var(--portal-line)!important
}
html[data-theme] .dcx-member-portal :is(.dcx-music__mode,.dcx-music__field input,.dcx-music__field textarea,.dcx-music__field select,.chat-history-empty){
 background:var(--portal-bg)!important;color:var(--portal-text)!important;border-color:var(--portal-line)!important;border-radius:10px
}
html[data-theme] .dcx-member-portal .dcx-music__submit{background:#b81026!important;color:#fff!important;border-color:#b81026!important;border-radius:10px}
html[data-theme] .dcx-member-portal .custom--card :is(.card-body .bg--gray,.card-body .bg-light){
 background:var(--portal-bg)!important;border-color:var(--portal-line)!important;color:var(--portal-text)!important;border-radius:12px
}
@media(max-width:760px){.dcx-member-portal .dcx-music__grid{grid-template-columns:minmax(0,1fr)!important}.dcx-member-portal .chat-history-card__header{flex-wrap:wrap}}
</style>

<style>
/* studio-engine-homepage-logo */
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--elevenlabs{background:#fff url(/images/voice-engines/elevenlabs.svg) center/60% auto no-repeat!important;color:transparent!important}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--elevenlabs::before{visibility:hidden}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--minimax{background:#fff url(/images/voice-engines/minimax.svg) center/60% auto no-repeat!important;color:transparent!important}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--minimax::before{visibility:hidden}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--edge{background:#fff url(/images/voice-engines/microsoft-edge.svg) center/60% auto no-repeat!important;color:transparent!important}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--edge::before{visibility:hidden}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--fishaudio{background:#fff url(/images/voice-engines/fish-audio.svg) center/60% auto no-repeat!important;color:transparent!important}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-settings .studio-providers .studio-provider i.studio-provider__icon--fishaudio::before{visibility:hidden}
.dcx-member-portal .studio-shell{grid-template-columns:minmax(0,1fr) minmax(260px,32%)}
@media(max-width:991px){.dcx-member-portal .studio-shell{grid-template-columns:minmax(0,1fr)}}
</style>

<style>
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-tip code {
 background: var(--portal-soft) !important;
 color: var(--portal-red) !important;
 -webkit-text-fill-color: var(--portal-red) !important;
}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-provider {
 color: var(--portal-text) !important;
 -webkit-text-fill-color: var(--portal-text) !important;
}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-provider i {
 -webkit-text-fill-color: initial !important;
}
</style>

<!-- dcx-voice-brand-contrast -->
<style>
html[data-theme] body.dcx-member-portal .sidebar-card-floating {
 position:sticky;top:1rem;background:var(--portal-panel)!important;border:1px solid var(--portal-line)!important;
 border-radius:12px!important;box-shadow:none!important;padding:.45rem!important;
}
html[data-theme] body.dcx-member-portal .sidebar-card-floating .nav-link {
 display:flex;align-items:center;gap:.65rem!important;min-height:42px;padding:.55rem .65rem;
 color:var(--portal-muted)!important;border:0!important;border-radius:8px;background:transparent!important;
 box-shadow:none!important;font-size:.9rem;line-height:1.3;
}
html[data-theme] body.dcx-member-portal .sidebar-card-floating .nav-link :is(i,span) {
 color:inherit!important;-webkit-text-fill-color:currentColor!important;
}
html[data-theme] body.dcx-member-portal .sidebar-card-floating .nav-link:is(.active,:hover,:focus-visible) {
 background:var(--portal-soft)!important;color:var(--portal-red)!important;
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-panel {box-shadow:none!important}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-library__toolbar {box-shadow:none!important}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card {
 display:flex;flex-direction:column;gap:.55rem;min-width:0;padding:.9rem!important;
 border:1px solid var(--portal-line)!important;border-radius:14px!important;background:var(--portal-panel)!important;
 color:var(--portal-text)!important;box-shadow:none!important;
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card:hover {border-color:var(--portal-red)!important;transform:none!important}
html[data-theme] body.dcx-member-portal .dcx-tts :is(.tts-voice-card__description,.tts-voice-card__meta) {color:var(--portal-muted)!important}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__actions {margin-top:auto;padding-top:.55rem;border-top:1px solid var(--portal-line);flex-wrap:wrap;gap:.35rem}
html[data-theme] body.dcx-member-portal .dcx-tts :is(.tts-voice-avatar,.tts-heading__icon) {background:#b81026!important;color:#fff!important}
html[data-theme] body.dcx-member-portal .dcx-tts :is(.tts-voice-badge,.tts-reset,.tts-voice-action,.tts-status-chip,.tts-provider-tab.is-active) {
 background:var(--portal-soft)!important;border-color:var(--portal-line)!important;color:var(--portal-red)!important;
 -webkit-text-fill-color:var(--portal-red)!important;
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__actions button:last-child {
 background:#b81026!important;border-color:#b81026!important;color:#fff!important;-webkit-text-fill-color:#fff!important;
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__actions button:last-child:is(:hover,:focus-visible) {
 background:#900b1d!important;color:#fff!important;-webkit-text-fill-color:#fff!important;
}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-provider-badge,
html[data-theme] body.dcx-member-portal .dcx-clone-page :is(.dcx-clone-count,.dcx-clone-card__link,.dcx-clone-upload i) {
 color:var(--portal-red)!important;-webkit-text-fill-color:var(--portal-red)!important;
 background-color:var(--portal-soft)!important;border-color:var(--portal-line)!important;
}
html[data-theme] body.dcx-member-portal .dcx-clone-page .dcx-clone-upload :is(strong,span) {
 color:var(--portal-text)!important;-webkit-text-fill-color:var(--portal-text)!important;
}
html[data-theme] body.dcx-member-portal .dcx-clone-page :is(.dcx-clone-card__intro,.dcx-clone-highlight p) {color:var(--portal-muted)!important}
html[data-theme] body.dcx-member-portal :is(.dcx-tts .tts-voice-action,.dcx-tts-studio .studio-provider,.dcx-clone-page .dcx-clone-card__link):is(:hover,:focus-visible) {
 background:var(--portal-soft)!important;color:var(--portal-red)!important;-webkit-text-fill-color:var(--portal-red)!important;
}
@media(max-width:760px) {
 html[data-theme] body.dcx-member-portal .sidebar-card-floating {position:relative;top:auto}
 html[data-theme] body.dcx-member-portal .dcx-tts .tts-library__grid {grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr))!important}
}
</style>

<style>
.member-rail-brand{display:none}
@media (min-width:992px) {
 html[data-theme] body.dcx-member-portal .page-wrapper > .container-fluid > .row > .col-lg-3 {
  flex:0 0 var(--member-nav-width);width:var(--member-nav-width);padding:0;margin:0;
 }
 html[data-theme] body.dcx-member-portal {--member-nav-width:clamp(208px,19vw,260px)}
 html[data-theme] body.dcx-member-portal .page-wrapper > .container-fluid > .row > .col-lg-9 {
  flex:0 0 calc(100% - var(--member-nav-width));width:calc(100% - var(--member-nav-width));min-width:0;
 }
 html[data-theme] body.dcx-member-portal .page-wrapper .sidebar-card-floating {
  position:fixed!important;inset:0 auto 0 0;width:var(--member-nav-width);height:100dvh;max-height:none!important;
  z-index:1031;display:flex;flex-direction:column;overflow:hidden!important;
  border:0!important;border-right:1px solid var(--portal-line)!important;border-radius:0!important;
  padding:0!important;box-shadow:none!important;
 }
 html[data-theme] body.dcx-member-portal .member-rail-links {
  overflow-y:auto;overscroll-behavior:contain;flex:1;min-height:0;padding:.2rem .65rem 1rem;scrollbar-width:thin;
 }
 html[data-theme] body.dcx-member-portal .member-rail-brand {
  display:flex;align-items:center;min-height:70px;padding:.8rem 1rem;border-bottom:1px solid var(--portal-line);margin-bottom:.55rem;
 }
 .member-rail-brand img {max-width:150px;max-height:38px;object-fit:contain}
 html[data-theme] body.dcx-member-portal .page-wrapper > :first-child {
  padding-left:var(--member-nav-width);
 }
}
@media (max-width:991.98px){
 .member-rail-brand {display:none!important}
 .member-rail-links {display:contents}
}
</style>

<style>
.member-wordmark{display:inline-flex;color:var(--portal-text,#181415);font-weight:750;letter-spacing:-.035em;white-space:nowrap;line-height:1}
.member-wordmark b{color:var(--portal-red,#b81026);font-weight:inherit}
html[data-theme] body.dcx-member-portal .page-wrapper nav.navbar-wrapper {box-sizing:border-box;min-width:0}
html[data-theme] body.dcx-member-portal .page-wrapper nav.navbar-wrapper .navbar-brand {display:inline-flex;align-items:center;gap:.5rem}
@media(min-width:992px){
 html[data-theme] body.dcx-member-portal .page-wrapper nav.navbar-wrapper {
  margin-inline-start:var(--member-nav-width)!important;width:calc(100% - var(--member-nav-width))!important;padding-inline:1rem!important;
 }
 html[data-theme] body.dcx-member-portal .page-wrapper nav.navbar-wrapper .navbar-brand {display:none}
 html[data-theme] body.dcx-member-portal .member-rail-brand {gap:.6rem;font-size:1.15rem}
 html[data-theme] body.dcx-member-portal .member-rail-brand img {width:35px;height:35px}
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-provider-tabs {
 padding:.5rem!important;background:var(--portal-bg)!important;border:1px solid var(--portal-line)!important;border-radius:12px!important;gap:.35rem;
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-provider-tab[data-provider="all"]{order:-1}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-provider-tab.is-active {
 background:#b81026!important;color:#fff!important;-webkit-text-fill-color:#fff!important;box-shadow:none!important
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-provider-tab.is-active :is(i,span,strong) {color:inherit!important;-webkit-text-fill-color:currentColor!important}
html[data-theme] body.dcx-member-portal .dcx-tts :is(.tts-library__summary strong,.tts-heading strong,.tts-search-wrap i) {
 color:var(--portal-red)!important;-webkit-text-fill-color:var(--portal-red)!important
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-provider-tab:not(.is-active) :is(span,strong) {color:var(--portal-red)!important;background:var(--portal-soft)!important}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-library__toolbar input,
html[data-theme] body.dcx-member-portal .dcx-tts .tts-library__toolbar select {font-size:.9rem;min-width:0;padding-inline:.6rem}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__description {
 min-height:0!important;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;line-height:1.45;
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__actions {
 display:flex!important;align-items:center;justify-content:flex-end;flex-wrap:wrap;
}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__actions > :first-child {margin-inline-end:auto;max-width:100%;min-width:0}
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__meta :is(span,small),
html[data-theme] body.dcx-member-portal .dcx-tts .tts-voice-card__actions > :first-child {
 color:var(--portal-text)!important;background:var(--portal-bg)!important;border-color:var(--portal-line)!important;
}

html[data-theme] body.dcx-member-portal .navbar-wrapper .profile-dropdown > .dropdown-menu.show {
    visibility: visible;
    opacity: 1;
    transform: none;
    top: 100%;
    right: 0;
    left: auto;
}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-voice-meta > * {
    color: #9f102a;
    background: #fff0f2;
    border-color: #edc7ce;
}
html[data-theme="dark"] body.dcx-member-portal .dcx-tts-studio .studio-voice-meta > * {
    color: #ffd9e0;
    background: #3a1822;
    border-color: #784251;
}

html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-helper__menu {
    --helper-menu-bg: #fff;
    --helper-menu-text: #25191c;
    --helper-menu-hover-bg: #fff0f2;
    --helper-menu-hover-text: #9f102a;
    background: var(--helper-menu-bg);
}
html[data-theme="dark"] body.dcx-member-portal .dcx-tts-studio .studio-helper__menu {
    --helper-menu-bg: #21181b;
    --helper-menu-text: #f9eef1;
    --helper-menu-hover-bg: #46202b;
    --helper-menu-hover-text: #ffd9e0;
}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-helper__menu button {
    color: var(--helper-menu-text);
}
html[data-theme] body.dcx-member-portal .dcx-tts-studio .studio-helper__menu button:is(:hover,:focus-visible,:active) {
    background: var(--helper-menu-hover-bg);
    color: var(--helper-menu-hover-text);
}

html[data-theme] body.dcx-member-portal :is(.dcx-tool-card .btn--base, .dcx-gemini-action) {
    color: #fff !important;
    background: #b50e2a !important;
    border-color: #b50e2a !important;
}
html[data-theme] body.dcx-member-portal :is(.dcx-tool-card .btn--base, .dcx-gemini-action):is(:hover,:focus-visible,:active) {
    color: #fff !important;
    background: #8e0b21 !important;
    border-color: #8e0b21 !important;
}
html[data-theme] body.dcx-member-portal :is(.dcx-tool-card .btn, .dcx-dashboard-action, .dcx-gemini-action) :is(i,.btn-text) {
    color: inherit !important;
}
html[data-theme] body.dcx-member-portal .dcx-tool-card .btn-outline--base {
    color: #9f102a !important;
    border-color: currentColor !important;
}
html[data-theme="dark"] body.dcx-member-portal .dcx-tool-card .btn-outline--base {
    color: #ffd0d9 !important;
}
html[data-theme] body.dcx-member-portal .dcx-tool-card .btn-outline--base:is(:hover,:focus-visible,:active) {
    color: #fff !important;
    background: #8e0b21 !important;
    border-color: #8e0b21 !important;
}
html[data-theme] body.dcx-member-portal .card:has(> .dcx-dashboard-action.mt-auto) {
    display: flex;
    flex-direction: column;
}
html[data-theme] body.dcx-member-portal :is(.dcx-dashboard-action, .dcx-tool-card .btn, .dcx-gemini-action) {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    white-space: normal !important;
    min-height: 42px;
}
html[data-theme] body.dcx-member-portal .dcx-tool-card .product-item__button {
    flex-wrap: wrap;
}
</style>
