<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
<meta name="color-scheme" content="light dark"/>
<link rel="icon" href="{{ siteFavicon() }}"/>
<title>{{ gs('site_name') }} — Home</title>
@if (data_get($seoContents ?? null, 'description'))
<meta name="description" content="{{ data_get($seoContents, 'description') }}">
@endif
@if (!empty($seoImage))
<meta property="og:image" content="{{ $seoImage }}">
@endif
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet"/>
<style>
/* ===== DCX BRANDING — Logo: Black / Red / White =====
   Light: white bg · black text · red accents
   Dark:  black bg · white text · red accents
   Fonts: Sora (headings — clean, light, premium tech feel, max SemiBold 600, never ExtraBold)
          Plus Jakarta Sans (body — soft, highly readable, regular/medium weights) */
:root{
  --accent:#e30613; --accent-bright:#ff1f2c; --accent-dark:#b3000d; --accent-soft:#fff0f0;
  --bg:#ffffff; --bg-soft:#f5f5f6; --surface:#ffffff; --surface-2:#f7f7f8;
  --ink:#0a0a0a; --ink-2:#26262a; --ink-3:#6b6b72; --line:#e8e8eb; --line-2:#d8d8dd;
  --dark:#000000; --radius:24px;
  --font-display:"Sora","Plus Jakarta Sans",system-ui,sans-serif;
  --font-body:"Plus Jakarta Sans",system-ui,-apple-system,sans-serif;
  --font-accent:"Sora","Plus Jakarta Sans",system-ui,sans-serif;
  --shadow-sm:0 2px 12px rgba(0,0,0,.04),0 1px 3px rgba(0,0,0,.06);
  --shadow:0 24px 60px -12px rgba(0,0,0,.13),0 4px 16px rgba(0,0,0,.06);
  --shadow-red:0 16px 36px -8px rgba(227,6,19,.45);
  --ease:cubic-bezier(.22,1,.36,1);
}
html[data-theme="dark"]{
  --accent:#ff202c; --accent-bright:#ff3540; --accent-dark:#e30613; --accent-soft:#2b0a0c;
  --bg:#000000; --bg-soft:#0a0a0b; --surface:#101012; --surface-2:#17171a;
  --ink:#ffffff; --ink-2:#e8e8ec; --ink-3:#a3a3ad; --line:#232327; --line-2:#333338;
  --shadow:0 24px 60px -12px rgba(0,0,0,.8); --shadow-sm:0 2px 12px rgba(0,0,0,.4);
  --shadow-red:0 16px 36px -8px rgba(255,32,44,.35);
}
*{box-sizing:border-box} html{scroll-behavior:smooth}
body{margin:0;font-family:var(--font-body);font-weight:400;background:var(--bg);color:var(--ink);-webkit-font-smoothing:antialiased;text-rendering:optimizeLegibility;overflow-x:hidden;transition:background-color .45s ease,color .45s ease}
h1,h2,h3,.display{font-family:var(--font-display);font-weight:600;letter-spacing:-.018em;margin:0;line-height:1.12}
::selection{background:var(--accent);color:#fff}
p{margin:0} a{color:inherit} button{font-family:inherit;cursor:pointer} img{max-width:100%}
.wrap{max-width:1180px;margin:0 auto;padding:0 24px}
@media(max-width:600px){.wrap{padding:0 18px}}

/* TOPBAR */
.topbar{position:sticky;top:0;z-index:50;background:color-mix(in srgb,var(--bg) 84%,transparent);backdrop-filter:blur(18px) saturate(1.5);border-bottom:1px solid var(--line);transition:box-shadow .3s ease,background-color .45s ease}
.topbar.scrolled{box-shadow:0 10px 34px rgba(0,0,0,.09)}
.topbar-in{display:flex;align-items:center;gap:16px;height:72px}
.brand{display:flex;align-items:center;gap:11px;text-decoration:none;font-family:var(--font-display);font-weight:600;font-size:1.15rem;letter-spacing:-.02em}
.brand img{width:42px;height:42px;object-fit:contain;border-radius:11px;background:#fff;border:1px solid var(--line);padding:2px;transition:transform .45s var(--ease)}
.brand:hover img{transform:rotate(-6deg) scale(1.07)}
.brand .red{color:var(--accent)}
.nav{margin-left:auto;display:flex;align-items:center;gap:2px}
.nav a{position:relative;text-decoration:none;font-weight:500;font-size:.92rem;color:var(--ink-3);padding:9px 13px;border-radius:999px;transition:color .25s,background .25s}
.nav a::after{content:"";position:absolute;left:14px;right:14px;bottom:5px;height:2px;border-radius:2px;background:var(--accent);transform:scaleX(0);transform-origin:left;transition:transform .35s var(--ease)}
.nav a:hover{background:var(--surface-2);color:var(--ink)}
.nav a:hover::after{transform:scaleX(1)}
.pill-btn{position:relative;overflow:hidden;display:inline-flex;align-items:center;gap:7px;border:1px solid var(--line);background:var(--surface);color:var(--ink);border-radius:999px;padding:9px 16px;font-weight:600;font-size:.88rem;min-height:42px;transition:all .25s var(--ease);white-space:nowrap}
.pill-btn:hover{border-color:var(--ink);transform:translateY(-1px);box-shadow:var(--shadow-sm)}
.pill-btn:active{transform:translateY(0) scale(.97)}
.pill-btn.solid{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.pill-btn.solid:hover{background:var(--accent);border-color:var(--accent);color:#fff;box-shadow:var(--shadow-red)}
.pill-btn svg{width:16px;height:16px;flex:none}
@media(max-width:860px){.nav a:not(.pill-btn){display:none!important}}
@media(max-width:640px){
 .topbar-in{gap:8px;height:64px}
 .brand{font-size:1.02rem;gap:8px;min-width:0}
 .brand img{width:34px;height:34px;border-radius:9px}
 .nav{gap:6px;flex:none}
 .pill-btn{padding:8px 12px;font-size:.82rem;min-height:38px}
 #themeBtn span{display:none}
 #themeBtn{padding:8px 10px}
}

/* COMMON */
section{padding:92px 0}
@media(max-width:700px){section{padding:62px 0}}
.label{display:inline-flex;align-items:center;gap:8px;font-weight:600;font-size:.73rem;letter-spacing:.15em;text-transform:uppercase;color:var(--accent)}
.label::before{content:"";width:22px;height:2px;background:var(--accent);border-radius:2px}
.label.center::after{content:"";width:22px;height:2px;background:var(--accent);border-radius:2px}
.sec-head{text-align:center;max-width:700px;margin:0 auto 46px}
.sec-head.left{text-align:left;margin:0 0 36px}
.sec-head.left .label::before{display:none}
.sec-head h2{font-size:clamp(1.95rem,4.2vw,2.75rem);font-weight:600;margin-top:14px}
.sec-head p{color:var(--ink-3);font-size:1.03rem;line-height:1.75;margin-top:14px;font-weight:400}

/* ===== ANIMATIONS — smooth, premium, reduced-motion safe ===== */
@keyframes fadeUp{from{opacity:0;transform:translateY(26px)}to{opacity:1;transform:none}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes scaleIn{from{opacity:0;transform:translateY(18px) scale(.975)}to{opacity:1;transform:none}}
@keyframes floatY{0%,100%{transform:translateY(0)}50%{transform:translateY(-7px)}}
@keyframes pulseRing{0%{box-shadow:0 0 0 0 rgba(227,6,19,.45)}70%{box-shadow:0 0 0 11px rgba(227,6,19,0)}100%{box-shadow:0 0 0 0 rgba(227,6,19,0)}}
@keyframes glowDrift{0%,100%{transform:translateX(-4%) scale(1)}50%{transform:translateX(4%) scale(1.08)}}
@keyframes marquee{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes shineSweep{from{transform:translateX(-130%) skewX(-18deg)}to{transform:translateX(240%) skewX(-18deg)}}
@keyframes popIn{0%{transform:scale(.6);opacity:0}70%{transform:scale(1.12)}100%{transform:scale(1);opacity:1}}
.hero-anim>*{animation:fadeUp .85s var(--ease) both}
.hero-anim>*:nth-child(1){animation-delay:.02s}.hero-anim>*:nth-child(2){animation-delay:.10s}.hero-anim>*:nth-child(3){animation-delay:.19s}.hero-anim>*:nth-child(4){animation-delay:.28s}.hero-anim>*:nth-child(5){animation-delay:.37s}
.gen-anim{animation:scaleIn .9s var(--ease) .25s both}
.reveal{opacity:0;transform:translateY(24px);transition:opacity .8s ease var(--d,0s),transform .8s var(--ease) var(--d,0s)}
.reveal.rv-left{transform:translateX(-28px)} .reveal.rv-right{transform:translateX(28px)} .reveal.rv-scale{transform:translateY(16px) scale(.96)}
.reveal.in{opacity:1;transform:none}
.marquee{border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:var(--ink);color:var(--bg);overflow:hidden;padding:13px 0;-webkit-mask-image:linear-gradient(90deg,transparent,black 7%,black 93%,transparent);mask-image:linear-gradient(90deg,transparent,black 7%,black 93%,transparent)}
.marquee-track{display:flex;gap:0;width:max-content;animation:marquee 30s linear infinite}
.marquee:hover .marquee-track{animation-play-state:paused}
.marquee-track span{font-family:var(--font-display);font-weight:500;font-size:.86rem;letter-spacing:.13em;text-transform:uppercase;white-space:nowrap;padding:0 18px;display:flex;align-items:center;gap:36px}
.marquee-track i{font-style:normal;color:var(--accent-bright);font-size:.7rem}
@media(prefers-reduced-motion:reduce){
 .reveal,.hero-anim>*,.gen-anim{opacity:1!important;transform:none!important;transition:none!important;animation:none!important}
 .marquee-track,.mock,.play{animation:none!important}
 html{scroll-behavior:auto}
}

/* HERO */
.hero-wrap{position:relative;overflow:hidden;background:
 radial-gradient(700px 340px at 50% -60px, rgba(227,6,19,.13), transparent 65%),
 linear-gradient(var(--line) 1px,transparent 1px),linear-gradient(90deg,var(--line) 1px,transparent 1px);
 background-size:auto,56px 56px,56px 56px;background-position:center top,center,center;
 -webkit-mask-image:linear-gradient(to bottom,black 0%,black 78%,transparent 100%);mask-image:linear-gradient(to bottom,black 0%,black 78%,transparent 100%)}
.hero{padding:76px 0 18px;text-align:center;position:relative}
.hero h1{font-size:clamp(2.55rem,6.4vw,4.45rem);font-weight:500;max-width:940px;margin:18px auto 0;line-height:1.08;letter-spacing:-.02em}
.hero h1 em{font-family:var(--font-accent);font-style:normal;font-weight:600;letter-spacing:-.02em;color:var(--accent);position:relative;white-space:nowrap;padding-right:.02em}
.hero .sub{color:var(--ink-3);font-size:clamp(1rem,2vw,1.13rem);font-weight:400;line-height:1.75;max-width:620px;margin:22px auto 0}
.hero-meta{display:flex;gap:28px;justify-content:center;flex-wrap:wrap;margin-top:28px}
.hero-meta div{text-align:center}
.hero-meta b{font-family:var(--font-display);font-size:1.35rem;display:block}
.hero-meta div>span{font-size:.78rem;font-weight:700;color:var(--ink-3);letter-spacing:.05em;text-transform:uppercase;display:block;margin-top:3px}
.hero-meta b .count{font-size:inherit!important;font-weight:inherit;color:inherit;letter-spacing:inherit;text-transform:none;display:inline;margin:0}
.trust{display:flex;align-items:center;justify-content:center;gap:10px;margin-top:18px;color:var(--ink-3);font-weight:500;font-size:.88rem}
.avatars{display:flex}
.avatars i{width:28px;height:28px;border-radius:50%;border:2px solid var(--bg);background:var(--ink);color:var(--bg);font-style:normal;font-size:.68rem;font-weight:600;display:flex;align-items:center;justify-content:center;margin-left:-7px}
.avatars i:first-child{margin-left:0;background:var(--accent);color:#fff}
.stars{color:#f59e0b;letter-spacing:2px;font-size:.9rem}

/* GENERATOR - premium product card */
.generator{margin:42px auto 0;max-width:1040px;background:var(--surface);border:1px solid var(--line);border-radius:28px;box-shadow:var(--shadow);overflow:hidden;text-align:left;position:relative;z-index:2}
.gen-top{display:flex;align-items:center;gap:10px;padding:16px 22px;border-bottom:1px solid var(--line);background:var(--surface-2)}
.dot{width:10px;height:10px;border-radius:50%}
.gen-top b{font-family:var(--font-display);font-size:.92rem;margin-left:6px}
.gen-top .gen-live{margin-left:auto;font-size:.78rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--accent);background:var(--accent-soft);padding:6px 10px;border-radius:999px;white-space:nowrap}
.gen-grid{display:grid;grid-template-columns:1.4fr 1fr;min-height:340px}
@media(max-width:860px){.gen-grid{grid-template-columns:1fr}}
.gen-left{padding:24px;border-right:1px solid var(--line);display:flex;flex-direction:column}
@media(max-width:860px){.gen-left{border-right:none;border-bottom:1px solid var(--line)}}
.gen-label{font-size:.74rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--ink-3);margin-bottom:12px;display:flex;justify-content:space-between;align-items:center}
.gen-text{width:100%;flex:1;min-height:170px;resize:none;border:none;background:transparent;color:var(--ink);font-size:1.02rem;line-height:1.75;font-weight:400;outline:none;font-family:inherit}
.gen-text::placeholder{color:var(--ink-3)}
.gen-foot{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding-top:16px;border-top:1px dashed var(--line);margin-top:8px}
.gen-foot select{border:1px solid var(--line);border-radius:999px;background:var(--surface);color:var(--ink);padding:9px 13px;font-weight:700;font-size:.88rem;min-height:40px}
.char{margin-left:auto;color:var(--ink-3);font-size:.82rem;font-weight:700;font-variant-numeric:tabular-nums}
.gen-right{padding:20px;background:var(--bg)}
.voice-list{display:flex;flex-direction:column;gap:8px;max-height:300px;overflow:auto;padding-right:4px;scrollbar-width:thin}
.voice-item{display:flex;align-items:center;gap:12px;border:1px solid var(--line);background:var(--surface);border-radius:16px;padding:11px 12px;text-align:left;width:100%;color:var(--ink);transition:.18s}
.voice-item:hover{border-color:var(--line-2);transform:translateX(2px)}
.voice-item.active{border-color:var(--accent);background:var(--accent-soft);box-shadow:0 0 0 1px var(--accent)}
.v-av{width:44px;height:44px;border-radius:13px;flex:none;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-weight:600;color:#fff;background:#111;font-size:.92rem;overflow:hidden}
.voice-item.active .v-av{background:var(--accent)}
.v-av img{width:100%;height:100%;object-fit:cover}
.v-name{font-weight:600;font-size:.96rem;line-height:1.2}
.v-style{color:var(--ink-3);font-size:.8rem;font-weight:400}
.v-play{margin-left:auto;width:36px;height:36px;flex:none;border-radius:50%;background:var(--ink);color:var(--bg);display:flex;align-items:center;justify-content:center;font-size:.65rem;padding-left:2px}
.voice-item.active .v-play{background:var(--accent);color:#fff}
.gen-action{padding:18px 22px 22px;border-top:1px solid var(--line);display:flex;gap:12px;align-items:center;flex-wrap:wrap;background:var(--surface)}
.gen-btn{position:relative;overflow:hidden;flex:1;min-width:220px;border:none;border-radius:999px;padding:17px 22px;font-size:1rem;font-weight:600;font-family:var(--font-display);color:#fff;background:linear-gradient(100deg,var(--accent) 20%,var(--accent-dark) 95%);box-shadow:var(--shadow-red);display:flex;align-items:center;justify-content:center;gap:10px;transition:transform .25s var(--ease),box-shadow .25s,filter .25s}
.gen-btn::after{content:"";position:absolute;top:0;bottom:0;width:38%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.35),transparent);transform:translateX(-130%) skewX(-18deg)}
.gen-btn:hover{transform:translateY(-2px);filter:brightness(1.06);box-shadow:0 20px 42px -8px rgba(227,6,19,.55)}
.gen-btn:hover::after{animation:shineSweep .8s ease}
.gen-btn:active{transform:translateY(0) scale(.98)}
.gen-btn:disabled{opacity:.65;transform:none}
.gen-btn svg{transition:transform .3s var(--ease)} .gen-btn:hover svg{transform:scale(1.15)}
.gen-note{font-size:.84rem;color:var(--ink-3);font-weight:400;line-height:1.5;max-width:260px}
.gen-status{display:none;margin:0 22px 20px;align-items:center;gap:12px;background:var(--bg-soft);border:1px solid var(--line);border-radius:14px;padding:13px 16px;font-weight:700;font-size:.92rem}
.gen-status.show{display:flex}
.wave{display:flex;gap:3px;align-items:flex-end;height:20px}
.wave i{width:4px;background:var(--accent);border-radius:2px;animation:wv 1s ease-in-out infinite}
.wave i:nth-child(2){animation-delay:.12s}.wave i:nth-child(3){animation-delay:.24s}.wave i:nth-child(4){animation-delay:.36s}.wave i:nth-child(5){animation-delay:.48s}
@keyframes wv{0%,100%{height:6px}50%{height:19px}}
@media(prefers-reduced-motion:reduce){.wave i{animation:none}}

/* USECASES */
.usecases{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;max-width:1040px;margin:18px auto 0;position:relative;z-index:2}
@media(max-width:860px){.usecases{grid-template-columns:repeat(2,1fr)}}
@media(max-width:480px){.usecases{grid-template-columns:1fr}}
.usecase{background:var(--surface);border:1px solid var(--line);border-radius:20px;padding:20px;text-align:left;transition:transform .35s var(--ease),box-shadow .35s,border-color .35s}
.usecase:hover{transform:translateY(-5px);box-shadow:var(--shadow);border-color:transparent}
.uc-icon{width:46px;height:46px;border-radius:13px;background:var(--ink);color:var(--bg);display:flex;align-items:center;justify-content:center;transition:transform .35s var(--ease)}
.usecase:hover .uc-icon{transform:rotate(-6deg) scale(1.08)}
.uc-icon svg{width:21px;height:21px}
.usecase:nth-child(1) .uc-icon{background:var(--accent);color:#fff}
.usecase h3{font-size:.98rem;margin-top:14px}
.usecase p{color:var(--ink-3);font-size:.86rem;font-weight:400;margin-top:5px;line-height:1.6}

/* CARDS */
.grid{display:grid;gap:16px}.grid.c4{grid-template-columns:repeat(4,1fr)}.grid.c3{grid-template-columns:repeat(3,1fr)}.grid.c2{grid-template-columns:repeat(2,1fr)}
@media(max-width:980px){.grid.c4{grid-template-columns:repeat(2,1fr)}}
@media(max-width:820px){.grid.c3,.grid.c2{grid-template-columns:1fr}}
@media(max-width:540px){.grid.c4{grid-template-columns:1fr}}
.engine-card{background:var(--surface);border:1px solid var(--line);border-radius:22px;padding:26px;transition:transform .35s var(--ease),box-shadow .35s,border-color .35s;position:relative;overflow:hidden}
.engine-card:hover{transform:translateY(-6px);box-shadow:var(--shadow);border-color:transparent}
.engine-card .mono{transition:transform .35s var(--ease)} .engine-card:hover .mono{transform:rotate(-5deg) scale(1.07)}
.engine-card::before{content:"";position:absolute;top:0;left:0;right:0;height:3px;background:var(--accent);opacity:0;transition:.25s}
.engine-card:hover::before{opacity:1}
.mono{width:54px;height:54px;border-radius:15px;background:var(--ink);color:var(--bg);display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-weight:600;font-size:1rem;letter-spacing:-.02em;overflow:hidden}
.mono img{width:100%;height:100%;object-fit:contain;background:#fff;padding:5px}
.mono.red{background:var(--accent);color:#fff}
/* ACTUAL BRAND LOGOS — theme-aware tiles: monochrome marks use currentColor (black in light, white in dark);
   colour marks (Microsoft, Google, Fish) sit on a soft tile that reads correctly in both modes */
.mono.has-logo{background:var(--surface-2);border:1px solid var(--line);color:var(--ink);padding:11px}
.mono.has-logo svg{width:100%;height:100%;display:block}
.feature-logo{width:58px;height:58px;border-radius:16px;background:var(--surface-2);border:1px solid var(--line);color:var(--ink);display:flex;align-items:center;justify-content:center;padding:12px;margin-top:20px}
.feature-logo svg{width:100%;height:100%;display:block}
.uc-icon.has-img{background:#fff!important;color:inherit;padding:0;overflow:hidden;border:1px solid var(--line)}
.uc-icon.has-img img{width:100%;height:100%;object-fit:contain;padding:5px;display:block}
.engine-card h3{font-size:1.12rem;margin-top:16px}
.engine-card p{color:var(--ink-3);font-weight:400;line-height:1.65;margin-top:7px;font-size:.93rem;min-height:72px}
.lang-row{display:flex;align-items:center;justify-content:space-between;margin-top:16px;padding-top:16px;border-top:1px solid var(--line)}
.lang-row b{color:var(--ink);font-size:.9rem}
.badge{font-size:.68rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;padding:6px 9px;border-radius:999px;background:var(--accent);color:#fff}
.badge.ghost{background:var(--surface-2);color:var(--ink-3);border:1px solid var(--line)}

/* STEPS */
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;position:relative}
@media(max-width:820px){.steps{grid-template-columns:1fr}}
.step{background:var(--surface);border:1px solid var(--line);border-radius:22px;padding:28px}
.step-top{display:flex;align-items:center;justify-content:space-between}
.step-num{font-family:var(--font-display);font-size:3.2rem;font-weight:600;color:var(--line-2);line-height:1}
.step-icon{width:44px;height:44px;border-radius:50%;background:var(--accent-soft);color:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:600}
.step h3{margin-top:18px;font-size:1.08rem}
.step p{color:var(--ink-3);font-weight:400;line-height:1.65;margin-top:7px;font-size:.94rem}

/* FEATURE */
.feature{display:grid;grid-template-columns:1.05fr .95fr;border-radius:30px;overflow:hidden;border:1px solid var(--line);background:var(--surface);box-shadow:var(--shadow-sm)}
@media(max-width:900px){.feature{grid-template-columns:1fr}}
.feature-txt{padding:44px}
@media(max-width:600px){.feature-txt{padding:28px 22px}}
.feature-txt h2{font-size:clamp(1.8rem,3.4vw,2.4rem);font-weight:600;margin-top:14px}
.feature-txt .lead{color:var(--ink-3);font-weight:400;line-height:1.7;margin-top:14px;font-size:1rem}
.feat-list{list-style:none;margin:24px 0 0;padding:0;display:grid;gap:13px}
.feat-list li{display:flex;gap:11px;font-weight:500;align-items:flex-start;line-height:1.55;font-size:.96rem}
.tick{flex:none;width:22px;height:22px;border-radius:50%;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.68rem;margin-top:2px}
.feature-side{background:#000;color:#fff;padding:32px;display:flex;flex-direction:column;gap:18px;position:relative;overflow:hidden}
.feature-side::after{content:"";position:absolute;width:340px;height:340px;border-radius:50%;background:radial-gradient(circle,rgba(227,6,19,.38),transparent 65%);top:-120px;right:-80px;pointer-events:none;animation:glowDrift 9s ease-in-out infinite}
.mock{position:relative;z-index:1;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:18px;padding:18px;backdrop-filter:blur(6px);animation:floatY 7s ease-in-out infinite}
.mock-head{font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:#a1a1aa;font-weight:600;margin-bottom:14px;display:flex;justify-content:space-between}
.bubble{background:#fff;color:#111;border-radius:14px 14px 14px 4px;padding:11px 13px;font-size:.88rem;font-weight:400;line-height:1.5;max-width:88%}
.bubble.ai{background:#262628;color:#fff;border-radius:14px 14px 4px 14px;margin-left:auto;margin-top:10px}
.video-mock{aspect-ratio:16/9;background:linear-gradient(135deg,#1c1c1f,#09090b);border-radius:12px;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.play{width:58px;height:58px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;padding-left:3px;box-shadow:0 10px 26px rgba(227,6,19,.5);z-index:1;animation:pulseRing 2.2s ease-out infinite;transition:transform .3s var(--ease)}
.video-mock:hover .play{transform:scale(1.12)}
.video-mock::before{content:"A cinematic shot of Karachi at golden hour, rain reflections…";position:absolute;left:12px;right:12px;bottom:10px;font-size:.72rem;color:#d4d4d8;font-weight:600;line-height:1.4}
.vm-player{display:flex;align-items:center;gap:12px;margin-top:12px;background:#262628;border-radius:12px;padding:11px 12px}
.vm-play{width:40px;height:40px;border-radius:50%;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.78rem;flex:none;padding-left:3px;box-shadow:0 8px 20px rgba(227,6,19,.45)}
.vm-bars{display:flex;align-items:center;gap:3px;flex:1;min-width:0}
.vm-bars i{display:block;width:4px;border-radius:2px;background:#fff;opacity:.92;flex:none}
.vm-meta{font-size:.72rem;color:#a1a1aa;font-weight:600;white-space:nowrap}
.vm-voice{display:flex;justify-content:space-between;gap:10px;margin-top:12px;font-size:.78rem;color:#d4d4d8;font-weight:500}
.vm-voice b{color:#fff;font-weight:600}
.price-row{position:relative;z-index:1;display:flex;align-items:flex-end;justify-content:space-between;gap:14px;flex-wrap:wrap}
.price{font-family:var(--font-display);font-size:2.45rem;font-weight:600;line-height:1}
.per{color:#a1a1aa;font-weight:700;font-size:.88rem;margin-top:5px}
.side-note{color:#a1a1aa;font-weight:400;line-height:1.6;font-size:.88rem;position:relative;z-index:1}
.feature-img{width:100%;border-radius:14px;max-height:180px;object-fit:cover;position:relative;z-index:1}
.btn{position:relative;overflow:hidden;display:inline-flex;align-items:center;justify-content:center;gap:8px;border-radius:999px;padding:14px 26px;font-weight:500;font-family:var(--font-display);font-size:.95rem;text-decoration:none;border:none;min-height:52px;transition:transform .25s var(--ease),box-shadow .25s,background .25s,border-color .25s}
.btn:hover{transform:translateY(-2px)} .btn:active{transform:scale(.98)}
.btn-red{background:var(--accent);color:#fff;box-shadow:var(--shadow-red)}
.btn-red::after{content:"";position:absolute;top:0;bottom:0;width:38%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.32),transparent);transform:translateX(-130%) skewX(-18deg)}
.btn-red:hover{background:var(--accent-dark);box-shadow:0 18px 38px -8px rgba(227,6,19,.55)}
.btn-red:hover::after{animation:shineSweep .8s ease}
.btn-white{background:#fff;color:#0a0a0b}
.btn-ghost{background:transparent;color:var(--ink);border:1.5px solid var(--line-2)}
.btn-row{display:flex;gap:10px;flex-wrap:wrap;margin-top:28px}

/* PRICING */
.pricing-note{text-align:center;margin:-22px auto 26px;max-width:560px;color:var(--ink-3);font-weight:600;font-size:.9rem;line-height:1.6}
.price-card{background:var(--surface);border:1px solid var(--line);border-radius:26px;padding:30px;display:flex;flex-direction:column;transition:transform .35s var(--ease),box-shadow .35s,border-color .35s;position:relative}
.price-card:hover{transform:translateY(-7px);box-shadow:var(--shadow);border-color:var(--line-2)}
.price-card.hot{background:#000;color:#fff;border-color:#000;box-shadow:var(--shadow)}
.price-card.hot:hover{box-shadow:0 28px 64px -12px rgba(227,6,19,.35)}
.price-card.hot p{color:#a1a1aa}
.price-card .plan-top{display:flex;align-items:center;justify-content:space-between;gap:10px}
.price-card h3{font-size:1.05rem}
.pop{font-size:.68rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;background:var(--accent);color:#fff;padding:6px 10px;border-radius:999px}
.amount{font-family:var(--font-display);font-size:2.35rem;font-weight:600;margin-top:18px;letter-spacing:-.03em}
.amount small{font-size:.92rem;color:var(--ink-3);font-family:"Plus Jakarta Sans",sans-serif;font-weight:500}
.price-card.hot .amount small{color:#a1a1aa}
.price-card p{color:var(--ink-3);font-weight:400;line-height:1.65;margin-top:10px;font-size:.94rem;flex:1}
.price-card ul{list-style:none;padding:0;margin:18px 0 0;display:grid;gap:9px}
.price-card li{font-size:.88rem;font-weight:500;display:flex;gap:8px;align-items:center}
.price-card li::before{content:"✓";width:19px;height:19px;border-radius:50%;background:var(--accent-soft);color:var(--accent);display:flex;align-items:center;justify-content:center;font-size:.62rem;flex:none}
.price-card.hot li::before{background:rgba(227,6,19,.2)}
.price-card .btn{margin-top:24px;width:100%}
.hidden-plan-msg{grid-column:1/-1;text-align:center;color:var(--ink-3);font-weight:700;padding:28px;border:1px dashed var(--line-2);border-radius:18px}

/* FAQ CTA FOOTER */
.faq details{background:var(--surface);border:1px solid var(--line);border-radius:18px;padding:4px 22px;margin-bottom:10px;transition:.2s}
.faq details[open]{border-color:var(--line-2);box-shadow:var(--shadow-sm)}
.faq summary{font-weight:500;padding:16px 0;cursor:pointer;list-style:none;display:flex;justify-content:space-between;gap:14px;align-items:center;font-size:.99rem}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";width:30px;height:30px;border-radius:50%;background:var(--surface-2);display:flex;align-items:center;justify-content:center;flex:none;font-weight:400;font-size:1.2rem}
.faq details[open] summary::after{content:"−";background:var(--accent);color:#fff}
.faq details p{color:var(--ink-3);font-weight:400;line-height:1.7;padding:0 0 18px;max-width:640px}
.cta-card{background:#000;color:#fff;border-radius:30px;padding:64px 28px;text-align:center;position:relative;overflow:hidden}
.cta-card::before{content:"";position:absolute;inset:0;background:radial-gradient(560px 260px at 50% -40px,rgba(227,6,19,.45),transparent 65%);animation:glowDrift 8s ease-in-out infinite}
.cta-card h2{font-size:clamp(1.9rem,4.2vw,2.7rem);font-weight:600;position:relative}
.cta-card p{color:#a1a1aa;font-weight:400;margin:16px auto 0;max-width:520px;line-height:1.7;position:relative}
.cta-card .btn{margin-top:28px;position:relative}
footer{border-top:1px solid var(--line);padding:38px 0 46px;color:var(--ink-3);font-weight:400;font-size:.92rem;background:var(--surface)}
footer .wrap{display:flex;gap:18px;align-items:center;flex-wrap:wrap}
footer img{width:36px;height:36px;object-fit:contain;border-radius:9px;background:#fff;border:1px solid var(--line)}
footer nav{margin-left:auto;display:flex;gap:18px;flex-wrap:wrap}
footer nav a{text-decoration:none;font-weight:700} footer nav a:hover{color:var(--accent)}

/* EXTRA MOTION POLISH */
.step{transition:transform .35s var(--ease),box-shadow .35s,border-color .35s}
.step:hover{transform:translateY(-5px);box-shadow:var(--shadow);border-color:transparent}
.step:hover .step-num{color:var(--accent);transition:color .3s}
.voice-item{transition:transform .25s var(--ease),border-color .25s,background .25s,box-shadow .25s}
.voice-item:active{transform:scale(.985)}
.voice-item.active .v-play{animation:popIn .35s var(--ease)}
.generator{transition:box-shadow .4s ease}
.generator:focus-within{box-shadow:0 28px 70px -12px rgba(227,6,19,.22),var(--shadow)}
.faq details{transition:border-color .25s,box-shadow .25s,transform .25s}
.faq details:hover{transform:translateX(3px)}
footer nav a{transition:color .2s,transform .2s;display:inline-block} footer nav a:hover{transform:translateY(-1px)}
.count{font-variant-numeric:tabular-nums}

/* TOAST */
.toast{position:fixed;left:50%;bottom:22px;transform:translateX(-50%) translateY(16px);background:var(--ink);color:var(--bg);padding:12px 20px;border-radius:999px;font-weight:600;font-size:.9rem;z-index:90;opacity:0;pointer-events:none;transition:.25s;box-shadow:var(--shadow)}
.toast.show{opacity:1;transform:translateX(-50%)}

.engine-card .theme-matched-engine-logo img { filter: brightness(0); }
html[data-theme="dark"] .engine-card .theme-matched-engine-logo img { filter: brightness(0) invert(1); }
</style>
</head>
<body>
<header class="topbar"><div class="wrap topbar-in">
<a class="brand" href="#top"><img id="brandLogo" src="" alt="DCX logo"/><span id="brandName">ToolsBy<span class="red">DCX</span></span></a>
<nav class="nav" id="topNav">
<a href="#sec-voice">Voice Studio</a><a href="#sec-chatgpt">ChatGPT Plus</a><a href="#sec-pricing">Pricing</a><a href="#sec-faq" class="keep">FAQ</a>
<button class="pill-btn" id="themeBtn" type="button" aria-label="Theme"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8Z"/></svg><span>Theme</span></button>
<a class="pill-btn solid" href="{{ route('user.login') }}" style="text-decoration:none"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg>Login</a>
</nav></div></header>

<main id="top"><div id="sections"></div></main>

<footer><div class="wrap"><img id="footLogo" src="" alt=""/><span id="footText">© ToolsByDCX — Voice &amp; ChatGPT Plus in one portal.</span><nav><a href="#sec-voice">Voice</a><a href="#sec-pricing">Pricing</a><a href="#sec-faq">FAQ</a></nav></div></footer>

<div class="toast" id="toast" role="status"></div>

<script>
/* ===== BACKEND ADMIN PANEL SETTINGS (System Setting → Homepage) =====
   Ye settings SIRF backend admin panel mein hongi — homepage / frontend par
   koi Settings button ya Settings panel NAHI hoga.
   1) mostPopularPlan  — Admin dropdown: kaun sa plan "Most Popular" highlight hoga.
   2) voiceStudioVoice — Admin dropdown: Voice Studio section ki voice note / preview
      mein kaun si voice dikhegi (aur Voice Studio generator mein default selected voice). */
var DEFAULT_CONFIG={
 brand:{name:"ToolsByDCX",logo:"",footer:"© ToolsByDCX — Voice Generation aur ChatGPT Plus, ek hi portal se."},
 loginUrl:"https://toolsbydcx.com/user/login",
 colors:{accent:"#e30613",accentDark:"#b3000d"},
 order:["voice","engines","how","voiceplan","chatgpt","pricing","faq","cta"],
 visible:{voice:true,engines:true,how:true,voiceplan:true,chatgpt:true,pricing:true,faq:true,cta:true},
 adminSettings:{
  mostPopularPlan:"Flow Creator",
  voiceStudioVoice:"Ahmed"
 },
 voice:{
  kicker:"AI Voice Studio",heading:"Turn text into studio-quality voice, in seconds.",sub:"Write your script, pick a voice you love, and generate natural, ready-to-publish audio — for audiobooks, videos, ads and content. No mic. No studio. No waiting.",
  placeholder:"Type your text here… Welcome to ToolsByDCX — where every word gets the perfect voice.",
  button:"Generate Voice",langLabel:"Language",defaultLanguage:"English",languages:["English","Urdu","Hindi","Arabic","Spanish"],
  badges:["70+ Languages","Instant MP3","No recording needed"],
  voices:[
   {name:"Ahmed",style:"Warm · Narration",lang:"Urdu",icon:"",initials:"AH",visible:true},
   {name:"Fatima",style:"Soft · Audiobook",lang:"Urdu",icon:"",initials:"FA",visible:true},
   {name:"Arthur",style:"Deep · Cinematic",lang:"English",icon:"",initials:"AR",visible:true},
   {name:"Elena",style:"Bright · Commercial",lang:"English",icon:"",initials:"EL",visible:true},
   {name:"Marcus",style:"Bold · Voice Acting",lang:"English",icon:"",initials:"MA",visible:true},
   {name:"Leo",style:"Calm · Meditation",lang:"English",icon:"",initials:"LE",visible:true},
   {name:"Sofia",style:"Warm · Podcast",lang:"English",icon:"",initials:"SO",visible:false},
   {name:"Priya",style:"Clear · Narration",lang:"Hindi",icon:"",initials:"PR",visible:false},
   {name:"Omar",style:"Deep · Dubbing",lang:"Arabic",icon:"",initials:"OM",visible:false},
   {name:"Zara",style:"Energetic · Social Media",lang:"Urdu",icon:"",initials:"ZA",visible:false}
  ],
  usecases:[
   {icon:"book",image:"",title:"Audiobooks",text:"Long stories and books with natural, chapter-ready narration."},
   {icon:"leaf",image:"",title:"Meditation",text:"Slow, soft and calming guided voices that actually relax."},
   {icon:"mask",image:"",title:"Voice Acting",text:"Expressive character voices for dialogues and scenes."},
   {icon:"megaphone",image:"",title:"Commercials",text:"Energetic, crystal-clear voiceovers for ads and promos."}
  ]
 },
 engines:{
  kicker:"Powered By The Best",heading:"World-class voice engines. One simple studio.",sub:"Har engine ki apni strength hai — project ke hisaab se choose karein, quality har dafa premium.",
  items:[
   {icon:"EL",logo:"elevenlabs",image:"",name:"ElevenLabs",text:"The most realistic AI voices available — real emotion, natural pauses, human-like delivery.",langs:"70+ Languages",badge:"Premium",visible:true},
   {icon:"MM",logo:"minimax",image:"",name:"MiniMax",text:"Fast, clear multilingual generation built for long scripts and daily content at scale.",langs:"30+ Languages",badge:"",visible:true},
   {icon:"ME",logo:"microsoft",image:"",name:"Microsoft Edge TTS",text:"Reliable, natural-sounding voices — a perfect everyday workhorse for creators.",langs:"46+ Languages",badge:"",visible:true},
   {icon:"FA",logo:"fish",image:"",name:"Fish Audio",text:"Flexible custom models and voice cloning for a sound that is uniquely yours.",langs:"13+ Languages",badge:"Models",visible:true}
  ]
 },
 how:{heading:"From text to voice in 3 steps",sub:"Koi technical knowledge nahi chahiye — bas likho, choose karo, generate karo.",
  steps:[
   {title:"Write your text",text:"Type or paste your script into the studio — Urdu, English or any supported language."},
   {title:"Pick your voice",text:"Browse voices by style and language, preview them, and choose the perfect fit."},
   {title:"Generate & download",text:"Hit generate, listen to the preview, and download your MP3 — ready to publish."}
  ]},
 voiceplan:{logo:"voice",kicker:"Voice Studio Plan",heading:"Your own Voice Studio. 100K credits included.",sub:"Full Voice Studio access through the DCX portal — turn any script into studio-quality voice for audiobooks, videos, ads and content. No mic. No studio. No waiting.",
  features:["AI Text-to-Speech","Realistic AI Voices","Voice Cloning","AI Dubbing & Translation"],
  price:"Rs. 800",per:"/ month",sideNote:"100K credits included. Portal access is delivered right after payment — start generating in minutes.",button:"Get Voice Studio",button2:"Login to Portal",image:""},
 chatgpt:{logo:"openai",kicker:"ChatGPT Plus",heading:"Your own ChatGPT Plus. Truly private chats.",sub:"Full ChatGPT Plus access through the DCX portal — your conversations stay yours. No sharing, no strangers, no compromises.",
  features:["100% private chats — only you can see them","Instant portal access, no account sharing","Full access to the latest Plus models","Works beautifully on mobile & desktop"],
  price:"Rs. 999",per:"/ month",sideNote:"Portal login details are delivered right after payment — start in minutes.",button:"Get Access",button2:"Login to Portal",image:""},
 pricing:{heading:"Simple, honest pricing",sub:"Choose the plan that fits — every plan includes full portal access. No hidden charges, ever.",
  plans:[
   {name:"Voice Studio",price:"Rs. 800",per:"/month",text:"Voice Studio Starter Plan — 100K credits for studio-quality AI voice generation.",button:"Choose Voice Studio",hot:false,visible:true,points:["AI Text-to-Speech","Realistic AI Voices","Voice Cloning","AI Dubbing & Translation"]},
   {name:"ChatGPT",price:"Rs. 999",per:"/month",text:"Private ChatGPT Plus through the portal — your chats, only yours.",button:"Choose ChatGPT",hot:false,visible:true,points:["Private chats","Portal access","Latest Plus models"]},
   {name:"Flow Creator",price:"Rs. 1,999",per:"/month",text:"Google Flow / Veo 3 video generation for serious creators.",button:"Choose Flow",hot:true,visible:true,points:["Veo 3 video generation","Flow portal access","HD cinematic output"]},
   {name:"Flow + ChatGPT",price:"Rs. 2,999",per:"/month",text:"The complete bundle — ChatGPT Plus + Flow Creator in one plan, one portal.",button:"Choose Bundle",hot:false,visible:true,points:["Everything in both plans","One portal, one login","Best value bundle"]},
   {name:"Full Plan",price:"Rs. 1,000",per:"/month",text:"Full access plan — currently hidden in admin, homepage par nahi dikhta.",button:"Choose Full Plan",hot:false,visible:false,points:["Full portal access","All tools included"]},
   {name:"ElevenLabs TTS 100K",price:"Rs. 800",per:"/month",text:"ElevenLabs TTS 100K characters plan — currently hidden in admin.",button:"Choose TTS Plan",hot:false,visible:false,points:["100K characters","ElevenLabs premium voices"]}
  ]},
 faq:{heading:"Frequently asked questions",items:[
  {q:"Are my ChatGPT Plus chats really private?",a:"Yes — completely. You get your own personal access through the portal, so nobody else can see your conversations."},
  {q:"How long does voice generation take?",a:"Usually just a few seconds. Even long scripts are typically ready in under a minute."},
  {q:"How do I get access after payment?",a:"As soon as payment is confirmed, your portal login details are sent to you and you can start right away."},
  {q:"Can I change my plan later?",a:"Yes, you can upgrade or switch plans anytime through the portal."}
 ]},
 cta:{heading:"Everything you need. One portal.",sub:"Voice generation and ChatGPT Plus — premium tools, simple access, honest pricing.",button:"See Our Pricing Plans"}
};
var CONFIG=JSON.parse(JSON.stringify(DEFAULT_CONFIG));
var homepage = {{ \Illuminate\Support\Js::from($museHomepage) }};
Object.entries(homepage.settings).forEach(function(entry) {
 var key=entry[0], value=entry[1];
 CONFIG[key]=Array.isArray(value)||typeof value!=="object"||value===null
  ? value : Object.assign({},CONFIG[key],value);
});
CONFIG.brand.logo=homepage.logo;
CONFIG.loginUrl=homepage.loginUrl;
CONFIG.pricing.plans=homepage.plans;
var selectedVoice=0;
/* Backend admin setting: Voice Studio ki default voice wahi hogi jo admin ne
   adminSettings.voiceStudioVoice mein select ki hai (agar wo homepage voices mein hai). */
(function(){var n=CONFIG.adminSettings&&CONFIG.adminSettings.voiceStudioVoice;if(!n)return;var vis=CONFIG.voice.voices.filter(function(vo){return vo.visible!==false}).slice(0,6);for(var i=0;i<vis.length;i++){if(vis[i].name===n){selectedVoice=i;break}}})();
function esc(s){return String(s==null?"":s).replace(/[&<>"']/g,function(c){return{"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]})}
function $(id){return document.getElementById(id)}
var toastTimer=null; function toast(m){var t=$("toast");t.textContent=m;t.classList.add("show");clearTimeout(toastTimer);toastTimer=setTimeout(function(){t.classList.remove("show")},2600)}
function applyTheme(mode){var dark=mode==="dark"||(mode==="auto"&&window.matchMedia("(prefers-color-scheme: dark)").matches);document.documentElement.setAttribute("data-theme",dark?"dark":"light");$("themeBtn").querySelector("span").textContent=dark?"Light":"Dark"}
var themeMode="light"; try { if(localStorage.getItem("toolsbydcx-theme")==="dark") themeMode="dark"; } catch(error) {}

/* ===== ACTUAL BRAND LOGOS (per model / engine) =====
   Monochrome marks (ElevenLabs bars, OpenAI knot) use currentColor,
   so they render black on light tiles and white on dark tiles — correct in both modes.
   Colour marks (Microsoft squares, Google G, Fish Audio) keep their real brand colours.
   The MiniMax mark is a bold filled M in currentColor, so it reads correctly on the
   normal soft tile in both light and dark modes — no inversion. */
var BRAND_LOGOS={
 elevenlabs:'<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="4.6" y="3.5" width="5.1" height="17" rx="1.1"/><rect x="14.3" y="3.5" width="5.1" height="17" rx="1.1"/></svg>',
 minimax:'<svg viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="M16.278 2c1.156 0 2.093.927 2.093 2.07v12.501a.74.74 0 00.744.709.74.74 0 00.743-.709V9.099a2.06 2.06 0 012.071-2.049A2.06 2.06 0 0124 9.1v6.561a.649.649 0 01-.652.645.649.649 0 01-.653-.645V9.1a.762.762 0 00-.766-.758.762.762 0 00-.766.758v7.472a2.037 2.037 0 01-2.048 2.026 2.037 2.037 0 01-2.048-2.026v-12.5a.785.785 0 00-.788-.753.785.785 0 00-.789.752l-.001 15.904A2.037 2.037 0 0113.441 22a2.037 2.037 0 01-2.048-2.026V18.04c0-.356.292-.645.652-.645.36 0 .652.289.652.645v1.934c0 .263.142.506.372.638.23.131.514.131.744 0a.734.734 0 00.372-.638V4.07c0-1.143.937-2.07 2.093-2.07zm-5.674 0c1.156 0 2.093.927 2.093 2.07v11.523a.648.648 0 01-.652.645.648.648 0 01-.652-.645V4.07a.785.785 0 00-.789-.78.785.785 0 00-.789.78v14.013a2.06 2.06 0 01-2.07 2.048 2.06 2.06 0 01-2.071-2.048V9.1a.762.762 0 00-.766-.758.762.762 0 00-.766.758v3.8a2.06 2.06 0 01-2.071 2.049A2.06 2.06 0 010 12.9v-1.378c0-.357.292-.646.652-.646.36 0 .653.29.653.646V12.9c0 .418.343.757.766.757s.766-.339.766-.757V9.099a2.06 2.06 0 012.07-2.048 2.06 2.06 0 012.071 2.048v8.984c0 .419.343.758.767.758.423 0 .766-.339.766-.758V4.07c0-1.143.937-2.07 2.093-2.07z"/></svg>',
 microsoft:'<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="8.6" height="8.6" fill="#f25022"/><rect x="12.4" y="3" width="8.6" height="8.6" fill="#7fba00"/><rect x="3" y="12.4" width="8.6" height="8.6" fill="#00a4ef"/><rect x="12.4" y="12.4" width="8.6" height="8.6" fill="#ffb900"/></svg>',
 fish:'<svg viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="M23.556 12.189c.244 0 .444.126.444.28v.951c0 .154-.2.28-.444.28s-.444-.126-.444-.28v-.952c0-.153.2-.279.444-.279zm-1.764.372c.244 0 .444.126.444.28v2.095c0 .153-.2.279-.444.279-.245 0-.444-.126-.444-.28V12.84c0-.153.2-.28.444-.28zm-1.765.434c.244 0 .444.125.444.279v2.355c0 .154-.2.28-.444.28s-.444-.126-.444-.28v-2.355c0-.154.2-.28.444-.28zm-1.764.359c.244 0 .444.125.444.279v2.33c0 .153-.2.279-.444.279s-.444-.126-.444-.28v-2.33c0-.153.2-.278.444-.278zm-1.765.316c.245 0 .444.126.444.28v2.017c0 .154-.2.28-.444.28s-.444-.126-.444-.28V13.95c0-.154.2-.28.444-.28zm-1.755 1.287c.244 0 .444.125.444.28v.64c0 .153-.2.278-.444.278s-.444-.125-.444-.279v-.64c0-.154.2-.28.444-.28z"/><path d="M23.556 9.63c.244 0 .444.125.444.279v1.575c0 .154-.2.28-.444.28s-.444-.126-.444-.28V9.909c0-.154.2-.28.444-.28zm-1.764-1.058c.244 0 .444.125.444.28v2.81c0 .153-.2.278-.444.278-.245 0-.444-.125-.444-.279v-2.81c0-.154.2-.28.444-.28zm-1.765-.398c.244 0 .444.126.444.28v3.667c0 .153-.2.28-.444.28s-.444-.127-.444-.28V8.453c0-.153.2-.28.444-.28zM18.263 8c.244 0 .444.126.444.28v4.29c0 .154-.2.28-.444.28s-.444-.126-.444-.28V8.28c0-.154.2-.28.444-.28zm-1.765.109c.245 0 .444.126.444.28v4.355c0 .154-.2.28-.444.28s-.444-.126-.444-.28V8.388c0-.153.2-.28.444-.28zm-1.755.273c.244 0 .444.125.444.28v5.434c0 .153-.2.28-.444.28s-.444-.126-.444-.28V8.66c0-.154.2-.28.444-.28zm-1.801.463c.244 0 .444.125.444.279v6.162c0 .154-.2.28-.444.28s-.444-.126-.444-.28V9.124c0-.154.2-.28.444-.28zm-1.764.784c.244 0 .444.126.444.28v5.928c0 .154-.2.28-.444.28-.245 0-.444-.126-.444-.28V9.909c0-.154.2-.28.444-.28zm-1.765 1.022c.245 0 .444.126.444.28v5.161c0 .154-.2.28-.444.28s-.444-.126-.444-.28V10.93c0-.154.2-.28.444-.28zm-1.764.706c.244 0 .444.126.444.28v5.084c0 .153-.2.279-.444.279s-.444-.126-.444-.28v-5.083c0-.154.2-.28.444-.28zm-1.756.585c.245 0 .444.126.444.28v2.705c0 .154-.2.28-.444.28s-.444-.126-.444-.28v-2.706c0-.153.2-.279.444-.279zM4.076 9.304c.244 0 .444.126.444.28v3.771c0 .154-.2.28-.444.28s-.444-.126-.444-.28V9.584c0-.154.2-.28.444-.28zm-1.814.247c.244 0 .443.126.443.28v1.16c0 .153-.2.279-.443.279-.245 0-.444-.126-.444-.28V9.83c0-.153.2-.279.444-.279zM.444 9.395c.244 0 .444.126.444.28v.523c0 .153-.2.279-.444.279S0 10.351 0 10.197v-.522c0-.154.2-.28.444-.28zm5.45-.442c.244 0 .443.126.443.28v.392c0 .154-.2.28-.444.28s-.444-.126-.444-.28v-.393c0-.154.2-.28.444-.28z"/></svg>',
 openai:'<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.281 9.821a5.984 5.984 0 0 0-.515-4.91 6.046 6.046 0 0 0-6.51-2.9A6.065 6.065 0 0 0 4.981 4.907a5.985 5.985 0 0 0-3.997 2.9 6.046 6.046 0 0 0 .742 7.096 5.98 5.98 0 0 0 .511 4.911 5.996 5.996 0 0 0 6.514 2.9A5.985 5.985 0 0 0 13.26 24a6.056 6.056 0 0 0 5.772-4.206 5.99 5.99 0 0 0 3.997-2.9 6.056 6.056 0 0 0-.747-7.073zM13.26 22.43a4.476 4.476 0 0 1-2.876-1.04l.141-.081 4.778-2.758a.795.795 0 0 0 .392-.681v-6.737l2.02 1.168a.071.071 0 0 1 .038.052v5.583a4.504 4.504 0 0 1-4.494 4.494zM3.6 18.304a4.47 4.47 0 0 1-.535-3.014l.142.085 4.783 2.759a.771.771 0 0 0 .78 0l5.843-3.369v2.332a.08.08 0 0 1-.033.062L9.74 19.95a4.5 4.5 0 0 1-6.14-1.646zM2.34 7.896a4.485 4.485 0 0 1 2.366-1.973V11.6a.766.766 0 0 0 .388.676l5.815 3.355-2.02 1.168a.076.076 0 0 1-.071 0l-4.83-2.786A4.504 4.504 0 0 1 2.34 7.872zm16.596 3.855-5.833-3.387 2.02-1.164a.076.076 0 0 1 .071 0l4.83 2.786a4.494 4.494 0 0 1-.676 8.104v-5.678a.79.79 0 0 0-.407-.667zm2.01-3.023-.141-.085-4.774-2.782a.776.776 0 0 0-.785 0L9.409 9.23V6.897a.066.066 0 0 1 .028-.061l4.83-2.787a4.5 4.5 0 0 1 6.68 4.66zm-12.64 4.135-2.02-1.164a.08.08 0 0 1-.038-.057V6.075a4.5 4.5 0 0 1 7.375-3.453l-.142.08L8.704 5.46a.795.795 0 0 0-.393.681zm1.097-2.365 2.602-1.5 2.607 1.5v2.999l-2.597 1.5-2.607-1.5Z"/></svg>',
 google:'<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.27c0-.85-.08-1.66-.22-2.45H12v4.64h6.45a5.52 5.52 0 0 1-2.4 3.58v2.97h3.88c2.27-2.09 3.57-5.17 3.57-8.74z"/><path fill="#34A853" d="M12 24c3.24 0 5.96-1.07 7.94-2.91l-3.88-2.97c-1.08.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.71-4.95H1.28v3.07A12 12 0 0 0 12 24z"/><path fill="#FBBC05" d="M5.29 14.32A7.2 7.2 0 0 1 4.91 12c0-.81.14-1.59.38-2.32V6.61H1.28a12 12 0 0 0 0 10.78l4.01-3.07z"/><path fill="#EA4335" d="M12 4.73c1.76 0 3.35.61 4.6 1.8l3.44-3.44A11.98 11.98 0 0 0 12 0 12 12 0 0 0 1.28 6.61l4.01 3.07C6.23 6.84 8.88 4.73 12 4.73z"/></svg>',
 voice:'<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="2.2" y="10" width="3" height="4" rx="1.5"/><rect x="6.7" y="7" width="3" height="10" rx="1.5"/><rect x="11.2" y="4" width="3" height="16" rx="1.5"/><rect x="15.7" y="7" width="3" height="10" rx="1.5"/><rect x="20.2" y="10" width="2.6" height="4" rx="1.3"/></svg>'
};
function brandLogo(key){return BRAND_LOGOS[key]||""}
var UC_ICONS={
 book:'<svg viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd" aria-hidden="true"><path d="M6.5 2.5A2.5 2.5 0 0 0 4 5v14.5A2.5 2.5 0 0 0 6.5 22H20V2.5H6.5Zm10.5 15.4-3.5-2.6-3.5 2.6V5h7v12.9Z"/></svg>',
 leaf:'<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 20.6c-4.9 0-8.8-2.7-10.1-7 3-.6 5.6.1 7.5 1.7C8.1 12 8.7 8 12 5.3c3.3 2.7 3.9 6.7 2.6 10 1.9-1.6 4.5-2.3 7.5-1.7-1.3 4.3-5.2 7-10.1 7Z"/></svg>',
 mask:'<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 1.8a3.1 3.1 0 0 1 3.1 3.1v6.2a3.1 3.1 0 0 1-6.2 0V4.9A3.1 3.1 0 0 1 12 1.8Z"/><path d="M17.9 10.4a1.05 1.05 0 0 1 2 .35 8.1 8.1 0 0 1-6.9 8.2v1.3h3.2a1.05 1.05 0 1 1 0 2.1H7.8a1.05 1.05 0 1 1 0-2.1H11v-1.3a8.1 8.1 0 0 1-6.9-8.2 1.05 1.05 0 0 1 2-.35A6 6 0 0 0 12 16.9a6 6 0 0 0 5.9-6.5Z"/></svg>',
 megaphone:'<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.9 4.6a.85.85 0 0 1 1.3.72v13.36a.85.85 0 0 1-1.3.72L8.6 13.3V10.7L20.9 4.6Z"/><path d="M6.1 9.7H4.35A1.85 1.85 0 0 0 2.5 11.55v.9A1.85 1.85 0 0 0 4.35 14.3h1.75V9.7ZM8.6 14.45l1.35 5.3a1.9 1.9 0 0 0 3.68-.96l-.95-4.34H8.6Z"/></svg>'
};
function ucIcon(k){return UC_ICONS[k]||'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1M7.7 16.3l-2.1 2.1"/></svg>'}
function featList(items){return '<ul class="feat-list">'+items.map(function(f){return '<li><span class="tick">✓</span><span>'+esc(f)+'</span></li>'}).join("")+'</ul>'}

function getVisibleVoices(){return CONFIG.voice.voices.filter(function(vo){return vo.visible!==false}).slice(0,6)}
function renderVoice(){
 var v=CONFIG.voice;
 var visibleVoices=getVisibleVoices();
 if(selectedVoice>=visibleVoices.length) selectedVoice=0;
 var voices=visibleVoices.map(function(vo,i){var av=vo.icon?'<span class="v-av"><img src="'+esc(vo.icon)+'" alt=""/></span>':'<span class="v-av">'+esc(vo.initials||vo.name.slice(0,2).toUpperCase())+'</span>';return '<button type="button" class="voice-item'+(i===selectedVoice?" active":"")+'" data-voice="'+i+'">'+av+'<span><span class="v-name">'+esc(vo.name)+'</span><br/><span class="v-style">'+esc(vo.style)+' · '+esc(vo.lang)+'</span></span><span class="v-play">▶</span></button>'}).join("");
 if(!voices) voices='<div class="hidden-plan-msg">No voices are shown — in the backend admin panel → Voices, Show the 6 voices you want on the homepage.</div>';
 var ucs=v.usecases.map(function(u,ui){var ucIco=u.image?'<div class="uc-icon has-img"><img src="'+esc(u.image)+'" alt="'+esc(u.title)+' icon"/></div>':'<div class="uc-icon">'+ucIcon(u.icon)+'</div>';return '<div class="usecase reveal" style="--d:'+(ui*0.08)+'s">'+ucIco+'<h3>'+esc(u.title)+'</h3><p>'+esc(u.text)+'</p></div>'}).join("");
 var defLang=v.defaultLanguage||"English"; if(v.languages.indexOf(defLang)===-1) defLang=v.languages[0];
 var langs=v.languages.map(function(l){return '<option'+(l===defLang?" selected":"")+'>'+esc(l)+'</option>'}).join("");
 return '<section id="sec-voice" style="padding:0 0 28px"><div class="hero-wrap"><div class="wrap"><div class="hero hero-anim">'
 +'<span class="label center">'+esc(v.kicker)+'</span><h1>'+esc(v.heading).replace("studio-quality","<em>studio-quality</em>")+'</h1><p class="sub">'+esc(v.sub)+'</p>'
 +'<div class="hero-meta"><div><b><span class="count" data-count="70">0</span>+</b><span>Languages</span></div><div><b><span class="count" data-count="4">0</span></b><span>Pro Engines</span></div><div><b>&lt; <span class="count" data-count="60">0</span>s</b><span>Generation</span></div><div><b>MP3</b><span>Instant Download</span></div></div>'
 +'<div class="trust"><span class="avatars"><i>AH</i><i>FA</i><i>AR</i><i>+</i></span><span><span class="stars">★★★★★</span> &nbsp;Loved by creators for audiobooks, ads &amp; content</span></div>'
 +'</div></div></div><div class="wrap">'
 +'<div class="generator gen-anim"><div class="gen-top"><span class="dot" style="background:#ff5f57"></span><span class="dot" style="background:#febc2e"></span><span class="dot" style="background:#28c840"></span><b>DCX Voice Studio</b><span class="gen-live">Live Preview</span></div>'
 +'<div class="gen-grid"><div class="gen-left"><div class="gen-label"><span>Your Script</span><span style="letter-spacing:0;text-transform:none">Max 1,000 characters</span></div>'
 +'<textarea class="gen-text" id="genText" maxlength="1000" placeholder="'+esc(v.placeholder)+'">'+esc(v.placeholder)+'</textarea>'
 +'<div class="gen-foot"><label for="genLang" style="font-weight:600;font-size:.85rem;color:var(--ink-3)">'+esc(v.langLabel)+'</label><select id="genLang">'+langs+'</select><span class="char" id="charCount">0 / 1000</span></div></div>'
 +'<div class="gen-right"><div class="gen-label"><span>Choose Voice</span><span>'+visibleVoices.length+' voices</span></div><div class="voice-list">'+voices+'</div></div></div>'
 +'<div class="gen-action"><button class="gen-btn" id="genBtn" type="button"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2M12 19v3"/></svg>'+esc(v.button)+'</button><p class="gen-note">Free preview in your browser. Full studio quality unlocks with any plan.</p></div>'
 +'<div class="gen-status" id="genStatus"><span class="wave"><i></i><i></i><i></i><i></i><i></i></span><span id="genStatusText"></span></div></div>'
 +'<div class="usecases">'+ucs+'</div></div><div class="marquee" aria-hidden="true" style="margin-top:26px"><div class="marquee-track">'+('<span>ElevenLabs <i>◆</i> MiniMax <i>◆</i> Microsoft Edge TTS <i>◆</i> Fish Audio <i>◆</i> 70+ Languages <i>◆</i> ChatGPT Plus <i>◆</i> Private Chats <i>◆</i></span>').repeat(2)+'</div></div></section>';
}
function renderEngines(){
 var e=CONFIG.engines; var items=e.items.filter(function(it){return it.visible!==false});
 var cards=items.map(function(it,idx){var mono=it.image?'<div class="mono has-logo'+(Number(it.themeMatchedImage)===1?' theme-matched-engine-logo':'')+'"><img src="'+esc(it.image)+'" alt="'+esc(it.name)+' logo"/></div>':(BRAND_LOGOS[it.logo]?'<div class="mono has-logo" role="img" aria-label="'+esc(it.name)+' logo">'+BRAND_LOGOS[it.logo]+'</div>':'<div class="mono'+(idx===0?" red":"")+'">'+esc(it.icon||it.name.slice(0,2).toUpperCase())+'</div>');return '<div class="engine-card reveal" style="--d:'+(idx*0.08)+'s">'+mono+'<h3>'+esc(it.name)+'</h3><p>'+esc(it.text)+'</p><div class="lang-row"><b>'+esc(it.langs)+'</b>'+(it.badge?'<span class="badge">'+esc(it.badge)+'</span>':'<span class="badge ghost">Included</span>')+'</div></div>'}).join("");
 if(!cards) cards='<div class="hidden-plan-msg">All engines are hidden — backend admin panel se koi engine ON karein.</div>';
 return '<section id="sec-engines"><div class="wrap"><div class="sec-head reveal"><span class="label center">'+esc(e.kicker)+'</span><h2>'+esc(e.heading)+'</h2><p>'+esc(e.sub)+'</p></div><div class="grid c4">'+cards+'</div></div></section>';
}
function renderHow(){
 var h=CONFIG.how; var icons=["✎","◉","↓"];
 return '<section id="sec-how" style="background:var(--bg-soft);border-top:1px solid var(--line);border-bottom:1px solid var(--line)"><div class="wrap"><div class="sec-head reveal"><span class="label center">How It Works</span><h2>'+esc(h.heading)+'</h2><p>'+esc(h.sub)+'</p></div><div class="steps">'
 +h.steps.map(function(s,i){return '<div class="step reveal" style="--d:'+(i*0.1)+'s"><div class="step-top"><span class="step-num">0'+(i+1)+'</span><span class="step-icon">'+icons[i%3]+'</span></div><h3>'+esc(s.title.replace(/^\d+\.\s*/,''))+'</h3><p>'+esc(s.text)+'</p></div>'}).join("")+'</div></div></section>';
}
function renderFeature(cfg,anchor,isVeo,mockType){
 var img=cfg.image?'<img class="feature-img" src="'+esc(cfg.image)+'" alt=""/>' :"";
 var mock;
 if(mockType==="voice"){
  var bars=[10,18,26,14,30,20,12,24,16,28,11,19,25,13,21,9,17,23].map(function(h){return '<i style="height:'+h+'px"></i>'}).join("");
  /* Backend admin setting: is voice note / preview ki voice admin panel se select hoti hai */
  var vsName=(CONFIG.adminSettings&&CONFIG.adminSettings.voiceStudioVoice)||"";
  var vsVoice=null; CONFIG.voice.voices.forEach(function(x){if(x.name===vsName)vsVoice=x});
  if(!vsVoice) vsVoice=CONFIG.voice.voices[0]||{name:"Ahmed",style:"Warm · Narration",lang:"English"};
  var vsLabel=esc(vsVoice.name)+" — "+esc(vsVoice.style);
  mock='<div class="mock"><div class="mock-head"><span>Your Voice Studio</span><span>100K Credits</span></div><div class="bubble">Welcome to my audiobook — chapter one begins now, in a warm, natural voice.</div><div class="vm-player"><span class="vm-play">▶</span><span class="vm-bars">'+bars+'</span><span class="vm-meta">0:42 · MP3</span></div><div class="vm-voice"><span>Voice · <b>'+vsLabel+'</b></span><span>'+esc(vsVoice.lang)+'</span></div></div>';
 } else if(isVeo){
  mock='<div class="mock"><div class="mock-head"><span>Veo 3 · Preview</span><span>00:08 · HD</span></div><div class="video-mock"><span class="play">▶</span></div></div>';
 } else {
  mock='<div class="mock"><div class="mock-head"><span>Your Private Chat</span><span>Only you</span></div><div class="bubble">Write a 30-second ad script for my clothing brand, in Roman Urdu.</div><div class="bubble ai">Done — here is a punchy, ready-to-record script with a strong hook in the first 3 seconds…</div></div>';
 }
 return '<section id="'+anchor+'"><div class="wrap"><div class="feature reveal"><div class="feature-txt"><span class="label">'+esc(cfg.kicker||"")+'</span>'+(cfg.logo&&BRAND_LOGOS[cfg.logo]?'<div class="feature-logo" role="img" aria-label="'+esc(cfg.kicker||"")+' logo">'+BRAND_LOGOS[cfg.logo]+'</div>':"")+'<h2>'+esc(cfg.heading)+'</h2><p class="lead">'+esc(cfg.sub)+'</p>'+featList(cfg.features)
 +'<div class="btn-row"><a class="btn btn-red" href="'+esc(cfg.buttonLink||"#sec-pricing")+'">'+esc(cfg.button)+'</a><a class="btn btn-ghost" href="'+esc(cfg.button2Link||CONFIG.loginUrl)+'">'+esc(cfg.button2)+'</a></div></div>'
 +'<div class="feature-side">'+img+mock+'<div class="price-row"><div><div class="price">'+esc(cfg.price)+'</div><div class="per">'+esc(cfg.per)+'</div></div><a class="btn btn-white" href="'+esc(cfg.sideButtonLink||"#sec-pricing")+'" style="min-height:46px;padding:11px 20px">'+esc(cfg.sideButton||"Get Started →")+'</a></div><p class="side-note">'+esc(cfg.sideNote)+'</p></div></div></div></section>';
}
function renderPricing(){
 var p=CONFIG.pricing; var visible=p.plans.filter(function(pl){return pl.visible!==false});
 /* Backend admin setting: "Most Popular" plan admin panel se choose hota hai —
    jis plan ka naam adminSettings.mostPopularPlan se match kare, sirf usi par
    highlight + Most Popular badge lagega. */
 var popularName=(CONFIG.adminSettings&&CONFIG.adminSettings.mostPopularPlan)||"";
 var cards=visible.map(function(pl,pi){
  var isHot=popularName?(pl.name===popularName):!!pl.hot;
  var points=(pl.points&&pl.points.length?pl.points:["Portal access included","Instant activation"]).map(function(pt){return '<li>'+esc(pt)+'</li>'}).join("");
  var style="btn "+(isHot?"btn-red":"btn-ghost");
  var button=pl.current
    ? '<button class="'+style+'" disabled>'+esc(pl.button)+'</button>'
    : pl.subscribeUrl
      ? '<form method="post" action="'+esc(pl.subscribeUrl)+'" data-subscription-confirmation="'+esc(pl.confirmation)+'"><input type="hidden" name="_token" value="'+esc(homepage.csrfToken)+'"><button class="'+style+'" type="submit">'+esc(pl.button)+'</button></form>'
      : '<a class="'+style+'" href="'+esc(pl.href)+'">'+esc(pl.button)+'</a>';
  return '<div class="price-card reveal'+(isHot?" hot":"")+'" style="--d:'+(pi*0.09)+'s"><div class="plan-top"><h3>'+esc(pl.name)+'</h3>'+(isHot?'<span class="pop">Most Popular</span>':"")+'</div><div class="amount">'+esc(pl.price)+' <small>'+esc(pl.per)+'</small></div><p>'+esc(pl.text)+'</p><ul>'+points+'</ul>'+button+'</div>';
 }).join("");
 if(!visible.length) cards='<div class="hidden-plan-msg">Abhi saare plans hidden hain — homepage par koi plan nahi dikh raha.<br/>Backend admin panel → Plans mein kisi plan ko <b>Show</b> karein, wo foran yahan aa jayega.</div>';
 return '<section id="sec-pricing" style="background:var(--bg-soft);border-top:1px solid var(--line);border-bottom:1px solid var(--line)"><div class="wrap"><div class="sec-head reveal"><span class="label center">Pricing</span><h2>'+esc(p.heading)+'</h2><p>'+esc(p.sub)+'</p></div>'
 +'<div class="grid c3">'+cards+'</div></div></section>';
}
function renderFaq(){
 var f=CONFIG.faq; return '<section id="sec-faq" class="faq"><div class="wrap" style="max-width:820px"><div class="sec-head reveal"><span class="label center">FAQ</span><h2>'+esc(f.heading)+'</h2></div>'
 +f.items.map(function(it,fi){return '<details class="reveal" style="--d:'+(fi*0.06)+'s"><summary>'+esc(it.q)+'</summary><p>'+esc(it.a)+'</p></details>'}).join("")+'</div></section>';
}
function renderCta(){
 var c=CONFIG.cta; return '<section id="sec-cta" style="padding-top:8px"><div class="wrap"><div class="cta-card reveal"><h2>'+esc(c.heading)+'</h2><p>'+esc(c.sub)+'</p><a class="btn btn-red" href="'+esc(c.buttonLink||"#sec-pricing")+'">'+esc(c.button)+' →</a></div></div></section>';
}
var RENDERERS={voice:renderVoice,engines:renderEngines,how:renderHow,voiceplan:function(){return renderFeature(CONFIG.voiceplan,"sec-voice-plan",false,"voice")},chatgpt:function(){return renderFeature(CONFIG.chatgpt,"sec-chatgpt",false)},pricing:renderPricing,faq:renderFaq,cta:renderCta};
var SECTION_NAMES={voice:"Voice Generation — Hero",engines:"Powered By — Engines",how:"How It Works",voiceplan:"Voice Studio Plan",chatgpt:"ChatGPT Plus",pricing:"Pricing — Plans",faq:"FAQ",cta:"Final CTA"};

function renderCustomSection(key){
 var section=(CONFIG.customSections||[])[Number(key.slice(7))];
 if(!section)return "";
 var link=section.link&&section.button?'<a class="btn btn-red" href="'+esc(section.link)+'">'+esc(section.button)+'</a>':"";
 var image=section.image?'<img src="'+esc(section.image)+'" alt="" loading="lazy" style="max-width:100%;height:auto">':"";
 return '<section id="sec-'+esc(key)+'"><div class="wrap"><div class="cta-card"><h2>'+esc(section.heading)+'</h2><p>'+esc(section.text)+'</p>'+image+link+'</div></div></section>';
}
function render(){
 document.documentElement.style.setProperty("--accent",CONFIG.colors.accent);
 document.documentElement.style.setProperty("--accent-dark",CONFIG.colors.accentDark);
 $("brandLogo").src=CONFIG.brand.logo; $("footLogo").src=CONFIG.brand.logo;
 $("brandName").innerHTML=esc(CONFIG.brand.name).replace(/DCX/g,'<span class="red">DCX</span>');
 $("footText").textContent=CONFIG.brand.footer;
 $("sections").innerHTML=CONFIG.order.filter(function(k){return CONFIG.visible[k]}).map(function(k){return RENDERERS[k]?RENDERERS[k]():renderCustomSection(k)}).join("");
 bindGenerator(); initReveal();
}
function animateCounts(){
 document.querySelectorAll(".count").forEach(function(el){
  var target=parseInt(el.getAttribute("data-count"),10)||0; var start=null;
  if(window.matchMedia("(prefers-reduced-motion: reduce)").matches){el.textContent=target;return}
  function step(ts){if(!start)start=ts;var pr=Math.min((ts-start)/1100,1);var eased=1-Math.pow(1-pr,3);el.textContent=Math.round(target*eased);if(pr<1)requestAnimationFrame(step)}
  requestAnimationFrame(step);
 });
}
function initReveal(){
 animateCounts();
 var els=document.querySelectorAll(".reveal"); if(!("IntersectionObserver" in window)){els.forEach(function(e){e.classList.add("in")});return}
 var ob=new IntersectionObserver(function(en){en.forEach(function(x){if(x.isIntersecting){x.target.classList.add("in");ob.unobserve(x.target)}})},{threshold:.08,rootMargin:"0px 0px -6% 0px"});
 els.forEach(function(e){ob.observe(e)});
}
window.addEventListener("scroll",function(){var tb=document.querySelector(".topbar");if(tb)tb.classList.toggle("scrolled",window.scrollY>10)},{passive:true});
function bindGenerator(){
 var ta=$("genText"); if(!ta) return; var cc=$("charCount");
 function upd(){cc.textContent=ta.value.length+" / 1000"} ta.addEventListener("input",upd); upd();
 document.querySelectorAll(".voice-item").forEach(function(el){el.addEventListener("click",function(){selectedVoice=parseInt(el.getAttribute("data-voice"),10);document.querySelectorAll(".voice-item").forEach(function(x){x.classList.remove("active")});el.classList.add("active")})});
 $("genBtn").addEventListener("click",function(){
  var text=ta.value.trim(); var st=$("genStatus"),stx=$("genStatusText"),btn=$("genBtn");
  if(!text){toast("Pehle text likhein");ta.focus();return}
  var visibleVoices=getVisibleVoices(); var vo=visibleVoices[selectedVoice]||visibleVoices[0];
  st.classList.add("show"); btn.disabled=true; stx.textContent="Generating with "+(vo?vo.name:"")+" · "+$("genLang").value+"…";
  if("speechSynthesis" in window){window.speechSynthesis.cancel();var u=new SpeechSynthesisUtterance(text);var langMap={"English":"en-US","Urdu":"ur-PK","Hindi":"hi-IN","Arabic":"ar-SA","Spanish":"es-ES"};u.lang=langMap[$("genLang").value]||"en-US";u.rate=.98;u.pitch=selectedVoice%2?1.12:.92;u.onend=u.onerror=function(){btn.disabled=false;stx.textContent="Preview ready — "+(vo?vo.name:"")+" · "+$("genLang").value+" · MP3 download plans mein available hai"};setTimeout(function(){window.speechSynthesis.speak(u)},320)}
  else setTimeout(function(){btn.disabled=false;stx.textContent="Preview ready — "+(vo?vo.name:"")},900);
 });
}
</script>
<script>
$("themeBtn").addEventListener("click",function(){themeMode=document.documentElement.getAttribute("data-theme")==="dark"?"light":"dark";applyTheme(themeMode); try { localStorage.setItem("toolsbydcx-theme",themeMode); } catch(error) {} });
applyTheme(themeMode); render();
$("sections").addEventListener("submit",function(event){
 var message=event.target.dataset.subscriptionConfirmation;
 if(message&&!window.confirm(message))event.preventDefault();
});
</script>
</body>
</html>
