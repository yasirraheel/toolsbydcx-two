@extends($activeTemplate . 'layouts.frontend')

@section('content')

<div class="dcx-homepage">

{{-- 1. HERO SECTION - VOICE STUDIO --}}
<section class="dcx-voice-hero">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
.dcx-voice-hero{font-family:"Plus Jakarta Sans",system-ui,sans-serif;background:#ffffff;color:#0b0f19;padding:64px 0 56px}.dcx-voice-hero h1{font-family:"Sora","Plus Jakarta Sans",sans-serif}.dcx-hero-badge{display:inline-flex;align-items:center;gap:8px;background:#0b0f19;color:#fff;border-radius:999px;padding:7px 16px;font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase}.dcx-hero-badge b{background:#e11d2e;color:#fff;border-radius:999px;padding:2px 8px}.dcx-voice-hero h1{font-size:clamp(32px,4.6vw,54px);line-height:1.08;font-weight:800;margin:20px 0 14px;letter-spacing:-.02em}.dcx-voice-hero h1 span{color:#e11d2e}.dcx-hero-sub{max-width:720px;margin:0 auto 30px;color:#5b6472;font-size:17px;line-height:1.65}
.dcx-voice-studio{max-width:1020px;margin:0 auto;background:#fff;border:1px solid #e6e8ee;border-radius:20px;box-shadow:0 24px 60px rgba(11,15,25,.10);padding:26px;text-align:left}.dcx-voice-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:22px}@media(max-width:768px){.dcx-voice-grid{grid-template-columns:1fr}}label.dcx-field-label{display:block;font-weight:700;font-size:13px;letter-spacing:.06em;text-transform:uppercase;margin-bottom:10px}.dcx-voice-studio textarea{width:100%;min-height:190px;border:1px solid #dfe3ea;border-radius:14px;padding:14px 16px;font-family:inherit;font-size:15px;line-height:1.6;color:#0b0f19;background:#f8f9fb;resize:vertical}.dcx-voice-studio textarea:focus{outline:2px solid #e11d2e;border-color:#e11d2e;background:#fff}.dcx-voice-meta{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:10px;flex-wrap:wrap}.dcx-voice-meta select{border:1px solid #dfe3ea;border-radius:10px;padding:8px 10px;font-family:inherit;font-weight:600;font-size:14px;background:#fff;color:#0b0f19 !important}.dcx-voice-meta small{color:#6b7280;font-weight:600}
.dcx-voice-list{display:flex;flex-direction:column;gap:10px}.dcx-voice{display:flex;align-items:center;gap:12px;border:1px solid #e6e8ee;border-radius:14px;padding:11px 14px;cursor:pointer;background:#fff}.dcx-voice:hover{border-color:#e11d2e}.dcx-voice input{accent-color:#e11d2e}.dcx-voice:has(input:checked){border-color:#e11d2e;box-shadow:0 0 0 3px rgba(225,29,46,.14);background:#fff5f5}.dcx-voice-avatar{width:40px;height:40px;border-radius:50%;background:#0b0f19;color:#fff;display:flex;align-items:center;justify-content:center;font-family:"Sora",sans-serif;font-weight:800;flex-shrink:0}.dcx-voice:has(input:checked) .dcx-voice-avatar{background:#e11d2e}.dcx-voice strong{display:block;font-size:15px}.dcx-voice small{color:#6b7280;font-size:13px}.dcx-voice .dcx-voice-tag{margin-left:auto;background:#0b0f19;color:#fff;font-size:11px;font-weight:700;padding:4px 9px;border-radius:999px}
.dcx-voice-generate{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;margin-top:22px;background:#e11d2e;color:#fff;border:none;border-radius:14px;padding:17px 24px;font-family:"Sora",sans-serif;font-size:18px;font-weight:700;text-decoration:none;box-shadow:0 12px 30px rgba(225,29,46,.35)}.dcx-voice-generate:hover{background:#b91426}.dcx-voice-note{text-align:center;color:#6b7280;font-size:13px;margin:12px 0 0}.dcx-voice-trust{display:flex;justify-content:center;gap:28px;flex-wrap:wrap;margin-top:26px;color:#5b6472;font-weight:700;font-size:14px}.dcx-voice-trust span b{color:#e11d2e}
html[data-theme="dark"] .dcx-voice-hero{background:#0b0f19;color:#f8fafc}html[data-theme="dark"] .dcx-voice-hero .dcx-hero-sub,html[data-theme="dark"] .dcx-voice-note,html[data-theme="dark"] .dcx-voice-trust{color:#aab2c0}html[data-theme="dark"] .dcx-voice-studio{background:#111827;border-color:#263144;box-shadow:0 24px 60px rgba(0,0,0,.5)}html[data-theme="dark"] .dcx-voice-studio textarea{background:#0b0f19;border-color:#263144;color:#f8fafc}html[data-theme="dark"] .dcx-voice-studio textarea:focus{background:#111827}html[data-theme="dark"] .dcx-voice-meta select{background:#111827;border-color:#263144;color:#f8fafc !important}html[data-theme="dark"] .dcx-voice{background:#0b0f19;border-color:#263144}html[data-theme="dark"] .dcx-voice:has(input:checked){background:#2a1215}html[data-theme="dark"] .dcx-voice small,html[data-theme="dark"] .dcx-voice-meta small{color:#9aa3b2}html[data-theme="dark"] .dcx-voice-hero .dcx-hero-badge{background:#f8fafc;color:#0b0f19}
</style>
<div class="container position-relative" style="z-index:1"><div class="text-center">
<span class="dcx-hero-badge"><b>NEW</b> Voice Studio &bull; AI Text-to-Speech</span>
<h1>Turn Text Into <span>Natural, Human-Like Voice</span></h1>
<p class="dcx-hero-sub">Type your script, pick a voice, and generate studio-quality speech in seconds. Realistic AI voices, voice cloning and a professional voice library &mdash; right inside ToolsByDcx.</p></div>
<div class="dcx-voice-studio"><div class="dcx-voice-grid"><div>
<label class="dcx-field-label" for="dcx-voice-text">Your text</label>
<textarea id="dcx-voice-text" maxlength="500" placeholder="Type or paste your script here...">Welcome to ToolsByDcx &mdash; your all-in-one AI workspace.</textarea>
<div class="dcx-voice-meta"><select id="dcx-voice-lang" aria-label="Language" style="min-width:160px;color:#0b0f19;background-color:#ffffff;-webkit-appearance:menulist;appearance:menulist"><option value="en-US" selected>English</option></select><small id="dcx-voice-count">0 / 500 characters</small></div></div>
<div><label class="dcx-field-label">Choose a voice</label><div class="dcx-voice-list">
<label class="dcx-voice"><input type="radio" name="dcx_voice" value="ahmed" checked><span class="dcx-voice-avatar">A</span><span><strong>Ahmed</strong><small>Male • Warm • US</small></span><span class="dcx-voice-tag">POPULAR</span></label>
<label class="dcx-voice"><input type="radio" name="dcx_voice" value="fatima"><span class="dcx-voice-avatar">F</span><span><strong>Fatima</strong><small>Female • Bright • US</small></span><span class="dcx-voice-tag">NARRATION</span></label>
<label class="dcx-voice"><input type="radio" name="dcx_voice" value="arthur"><span class="dcx-voice-avatar">A</span><span><strong>Arthur</strong><small>Male • Deep • UK</small></span><span class="dcx-voice-tag">ADS</span></label>
<label class="dcx-voice"><input type="radio" name="dcx_voice" value="elena"><span class="dcx-voice-avatar">E</span><span><strong>Elena</strong><small>Female • Calm • US</small></span><span class="dcx-voice-tag">CONVERSATIONAL</span></label>
<label class="dcx-voice"><input type="radio" name="dcx_voice" value="marcus"><span class="dcx-voice-avatar">M</span><span><strong>Marcus</strong><small>Male • Friendly • AUDIOBOOK</span></label>
<label class="dcx-voice"><input type="radio" name="dcx_voice" value="leo"><span class="dcx-voice-avatar">L</span><span><strong>Leo</strong><small>Male &bull; Energetic &bull; UK</small></span><span class="dcx-voice-tag">YOUTUBE</span></label>
</div></div></div>
<button type="button" id="dcx-voice-generate" class="dcx-voice-generate">&#9654; Generate Voice</button>
<p id="dcx-voice-preview" class="dcx-voice-note" role="status">Preview plays in your browser. Sign in to generate and download full audio.</p>
<p class="dcx-voice-note">Sign in to generate &mdash; Voice Studio Starter from Rs.800 / month. No credit card needed to try.</p></div>
<div class="dcx-voice-trust"><span><b>&#10003;</b> 99.9% Uptime Guarantee</span><span><b>&#10003;</b> Instant Session Sync</span><span><b>&#10003;</b> Zero Shared Passwords</span><span><b>&#10003;</b> Chrome, Edge &amp; Kiwi Browser</span></div></div>
<script>(function(){var t=document.getElementById("dcx-voice-text"),c=document.getElementById("dcx-voice-count");if(!t||!c)return;var u=function(){c.textContent=t.value.length+" / 500 characters";};t.addEventListener("input",u);u();})();</script>
</section>
<script>(function(){var b=document.getElementById("dcx-voice-generate");
var t=document.getElementById("dcx-voice-text");
var p=document.getElementById("dcx-voice-preview");
if(b==null||t==null)return;
b.addEventListener("click",function(){
var x=(t.value||"").trim()||"Hello, this is a preview of your voice from ToolsByDcx Voice Studio.";
var v=document.querySelector("input[name=dcx_voice]:checked");
var n=v?v.value:"ahmed";
if(("speechSynthesis" in window)==false){if(p)p.textContent="Preview is not supported in this browser.";return;}
window.speechSynthesis.cancel();
var s=new SpeechSynthesisUtterance(x);s.lang="en-US";
var vs=window.speechSynthesis.getVoices();
var k=vs.find(function(z){return z.lang&&z.lang.toLowerCase().indexOf("en")===0;});
if(k)s.voice=k;
if(p)p.textContent="Playing preview: "+n+" - English";
b.textContent="Playing preview...";
s.onend=function(){b.innerHTML="&#9654; Generate Voice";if(p)p.textContent="Preview finished. Sign in to generate and download full audio.";};
window.speechSynthesis.speak(s);});})();</script>
{{-- ============================================================
   2A. POWERED BY - VOICE ENGINES (added 2026-11-28, Step 2)
   Placed after the Voice Studio hero and before How It Works.
   ============================================================ --}}
<style>
.dcx-powered{font-family:"Plus Jakarta Sans",system-ui,sans-serif;background:#f8fafc;color:#0b0f19;padding:56px 0 64px}
.dcx-powered-inner{max-width:1140px;margin:0 auto;padding:0 20px}
.dcx-powered-eyebrow{display:inline-block;font-size:12px;font-weight:800;letter-spacing:.18em;text-transform:uppercase;color:#e11d48;background:#ffe4e6;border:1px solid #fecdd3;padding:7px 14px;border-radius:999px;margin-bottom:16px}
.dcx-powered h2{font-family:"Sora",sans-serif;font-size:clamp(28px,4vw,40px);font-weight:800;line-height:1.15;margin:0 0 12px;color:#0b0f19}
.dcx-powered-sub{font-size:17px;line-height:1.65;color:#475569;max-width:720px;margin:0 auto 36px}
.dcx-powered-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;text-align:left}
.dcx-powered-card{background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:24px 22px;transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}
.dcx-powered-card:hover{transform:translateY(-4px);border-color:#e11d48;box-shadow:0 16px 32px rgba(11,15,25,.10)}
.dcx-powered-logo{width:56px;height:56px;border-radius:14px;background:#fff;border:1px solid #e5e7eb;display:flex;align-items:center;justify-content:center;margin-bottom:16px;overflow:hidden}
.dcx-powered-logo img{width:36px;height:36px;object-fit:contain;display:block}
.dcx-powered-fallback{display:none;width:100%;height:100%;align-items:center;justify-content:center;font-family:"Sora",sans-serif;font-size:24px;font-weight:800;color:#e11d48}
.dcx-powered-card h3{font-family:"Sora",sans-serif;font-size:18px;font-weight:700;margin:0 0 4px;color:#0b0f19}
.dcx-powered-tag{font-size:13px;font-weight:700;color:#e11d48;margin:0 0 8px}
.dcx-powered-lang{display:inline-block;font-size:12px;font-weight:800;letter-spacing:.04em;color:#0b0f19;background:#f1f5f9;border:1px solid #e2e8f0;padding:5px 10px;border-radius:999px;margin-bottom:12px}
.dcx-powered-desc{font-size:14px;line-height:1.6;color:#475569;margin:0}
.dcx-powered-premium{display:inline-block;font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#fff;background:#e11d48;padding:4px 9px;border-radius:999px;margin-left:8px;vertical-align:middle}
.dcx-powered-note{font-size:14px;color:#64748b;margin:32px 0 0}
.dcx-powered-note a{color:#e11d48;font-weight:700;text-decoration:none}
.dcx-powered-note a:hover{text-decoration:underline}
@media(max-width:991px){.dcx-powered-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:575px){.dcx-powered-grid{grid-template-columns:1fr}.dcx-powered{padding:44px 0 52px}}
html[data-theme="dark"] .dcx-powered{background:#0f172a;color:#f8fafc}
html[data-theme="dark"] .dcx-powered h2,html[data-theme="dark"] .dcx-powered-card h3{color:#f8fafc}
html[data-theme="dark"] .dcx-powered-sub,html[data-theme="dark"] .dcx-powered-desc{color:#cbd5e1}
html[data-theme="dark"] .dcx-powered-card{background:#151b2d;border-color:#263146}
html[data-theme="dark"] .dcx-powered-card:hover{border-color:#e11d48;box-shadow:0 16px 32px rgba(0,0,0,.45)}
html[data-theme="dark"] .dcx-powered-lang{color:#f8fafc;background:#1e293b;border-color:#334155}
html[data-theme="dark"] .dcx-powered-note{color:#94a3b8}
html[data-theme="dark"] .dcx-powered-eyebrow{background:rgba(225,29,72,.15);border-color:rgba(225,29,72,.4)}
</style>
<section class="dcx-powered" aria-label="Powered by voice engines">
  <div class="dcx-powered-inner text-center">
    <span class="dcx-powered-eyebrow">Powered By</span>
    <h2>Powered by world-class voice engines</h2>
    <p class="dcx-powered-sub">Four leading AI voice engines &mdash; one simple workspace. Studio-quality speech in 70+ languages, with no extra setup.</p>
    <div class="dcx-powered-grid">
      <article class="dcx-powered-card">
        <div class="dcx-powered-logo"><img src="https://toolsbydcx.com/images/voice-engines/elevenlabs.svg" alt="ElevenLabs logo" onerror="this.remove();this.nextElementSibling.style.display='flex'"><span class="dcx-powered-fallback">E</span></div>
        <h3>ElevenLabs<span class="dcx-powered-premium">Premium</span></h3>
        <p class="dcx-powered-tag">Ultra-Realistic</p>
        <span class="dcx-powered-lang">70+ languages</span>
        <p class="dcx-powered-desc">Ultra-realistic, human-like voices with emotion, tone and pacing that sound truly natural.</p>
      </article>
      <article class="dcx-powered-card">
        <div class="dcx-powered-logo"><img src="https://toolsbydcx.com/images/voice-engines/minimax.svg" alt="MiniMax logo" onerror="this.remove();this.nextElementSibling.style.display='flex'"><span class="dcx-powered-fallback">M</span></div>
        <h3>MiniMax</h3>
        <p class="dcx-powered-tag">Multilingual</p>
        <span class="dcx-powered-lang">30+ languages</span>
        <p class="dcx-powered-desc">Natural multilingual voices for narration, video and global content in 30+ languages.</p>
      </article>
      <article class="dcx-powered-card">
        <div class="dcx-powered-logo"><img src="https://toolsbydcx.com/images/voice-engines/microsoft-edge.svg" alt="Microsoft Edge logo" onerror="this.remove();this.nextElementSibling.style.display='flex'"><span class="dcx-powered-fallback">E</span></div>
        <h3>Microsoft Edge TTS</h3>
        <p class="dcx-powered-tag">Clear &amp; Reliable</p>
        <span class="dcx-powered-lang">46+ languages</span>
        <p class="dcx-powered-desc">Fast, clear and reliable text-to-speech from Microsoft Edge, in 46+ languages.</p>
      </article>
      <article class="dcx-powered-card">
        <div class="dcx-powered-logo"><img src="https://toolsbydcx.com/images/voice-engines/fish-audio.svg" alt="Fish Audio logo" onerror="this.remove();this.nextElementSibling.style.display='flex'"><span class="dcx-powered-fallback">F</span></div>
        <h3>Fish Audio</h3>
        <p class="dcx-powered-tag">Models</p>
        <span class="dcx-powered-lang">13+ languages</span>
        <p class="dcx-powered-desc">Expressive AI voice models for lifelike speech, characters and creators in 13+ languages.</p>
      </article>
    </div>
    <p class="dcx-powered-note">All four engines are included in <a href="{{ url("user/login") }}">Voice Studio</a> &mdash; pick a voice, paste your script and generate.</p>
  </div>
</section>

{{-- =========================================================================
     2. HOW IT WORKS (3 STREAMLINED STEPS)
========================================================================= --}}
<section class="py-6 py-lg-7 position-relative" style="background: #0b0f19;">
    <div class="container">
        <div class="text-center mb-5 scroll-reveal">
            <span class="text-uppercase fw-bold text-primary small letter-spacing-1">@lang('EFFORTLESS WORKFLOW')</span>
            <h2 class="text-white fw-bold mt-2" style="font-size: clamp(1.8rem, 3.5vw, 2.5rem);">@lang('How ToolsByDcx Works')</h2>
            <p class="text-muted mx-auto mb-0" style="max-width: 540px;">
                @lang('Get ready in under 60 seconds. No complex setup or technical skills required.')
            </p>
        </div>

        <div class="row g-4">
            {{-- Step 1 --}}
            <div class="col-md-4 scroll-reveal">
                <div class="card h-100 p-4 feature-card position-relative">
                    <div class="step-badge position-absolute top-0 end-0 m-3 fw-bold text-muted" style="font-size: 2rem; opacity: 0.25;">01</div>
                    <div class="icon-box mb-4">
                        <i class="las la-check-circle text-primary fs-2"></i>
                    </div>
                    <h4 class="text-white fw-semibold mb-2">@lang('1. Choose a Plan')</h4>
                    <p class="text-muted small mb-0 lh-base">
                        @lang('Select the monthly subscription package that best matches your tools and productivity requirements.')
                    </p>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="col-md-4 scroll-reveal" style="transition-delay: 150ms;">
                <div class="card h-100 p-4 feature-card position-relative">
                    <div class="step-badge position-absolute top-0 end-0 m-3 fw-bold text-muted" style="font-size: 2rem; opacity: 0.25;">02</div>
                    <div class="icon-box mb-4">
                        <i class="las la-puzzle-piece text-success fs-2"></i>
                    </div>
                    <h4 class="text-white fw-semibold mb-2">@lang('2. Connect Extension')</h4>
                    <p class="text-muted small mb-0 lh-base">
                        @lang('Access your user panel to connect the official browser extension to your preferred browser.')
                    </p>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="col-md-4 scroll-reveal" style="transition-delay: 300ms;">
                <div class="card h-100 p-4 feature-card position-relative">
                    <div class="step-badge position-absolute top-0 end-0 m-3 fw-bold text-muted" style="font-size: 2rem; opacity: 0.25;">03</div>
                    <div class="icon-box mb-4">
                        <i class="las la-rocket text-warning fs-2"></i>
                    </div>
                    <h4 class="text-white fw-semibold mb-2">@lang('3. One-Click Launch')</h4>
                    <p class="text-muted small mb-0 lh-base">
                        @lang('Open the extension, click any tool, and start working immediately with active enterprise authentication.')
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2B. CHATGPT PLUS (added 2026-11-28) | Placed after How It Works and before Pricing. --}}
<style>.dcx-gpt-section{background:#ffffff;color:#0b0f19;font-family:"Plus Jakarta Sans",system-ui,sans-serif}.dcx-gpt-section h2{font-family:"Sora",sans-serif;font-size:clamp(30px,4vw,44px);line-height:1.12;font-weight:800;color:#0b0f19;margin:20px 0 16px}.dcx-gpt-badge{display:inline-flex;align-items:center;background:#e11d48;color:#ffffff;font-family:"Sora",sans-serif;font-size:12px;font-weight:800;letter-spacing:.14em;text-transform:uppercase;padding:8px 16px;border-radius:999px}.dcx-gpt-intro{font-size:18px;line-height:1.65;color:#475569;margin:0 0 28px}.dcx-gpt-benefits{list-style:none;margin:0 0 28px;padding:0;display:flex;flex-direction:column;gap:14px}.dcx-gpt-benefits li{display:flex;gap:12px;align-items:flex-start;font-size:16px;line-height:1.55;color:#0f172a}.dcx-gpt-check{flex:0 0 26px;width:26px;height:26px;border-radius:50%;background:#ffe4e6;color:#e11d48;display:inline-flex;align-items:center;justify-content:center;font-weight:800;font-size:14px;line-height:1}
.dcx-gpt-price{display:flex;align-items:baseline;gap:8px;margin:0 0 28px}.dcx-gpt-price strong{font-family:"Sora",sans-serif;font-size:clamp(34px,4vw,44px);line-height:1;color:#0b0f19}.dcx-gpt-price span{font-size:18px;color:#64748b}.dcx-gpt-actions{display:flex;gap:14px;flex-wrap:wrap}.dcx-gpt-btn-primary{display:inline-flex;align-items:center;justify-content:center;background:#e11d48;color:#ffffff;font-family:"Sora",sans-serif;font-weight:700;font-size:16px;padding:14px 28px;border-radius:999px;text-decoration:none}.dcx-gpt-btn-primary:hover{background:#be123c;color:#ffffff}.dcx-gpt-btn-outline{display:inline-flex;align-items:center;justify-content:center;background:transparent;color:#0b0f19;font-family:"Sora",sans-serif;font-weight:700;font-size:16px;padding:14px 28px;border-radius:999px;border:2px solid #0b0f19;text-decoration:none}.dcx-gpt-btn-outline:hover{background:#0b0f19;color:#ffffff}
.dcx-gpt-panel{background:#000000;color:#ffffff;border:1px solid #1f2937;border-radius:20px;padding:32px;box-shadow:0 24px 60px rgba(11,15,25,.35)}.dcx-gpt-panel-logo{display:flex;align-items:center;gap:12px;margin-bottom:24px}.dcx-gpt-panel-logo img{width:40px;height:40px;display:block}.dcx-gpt-panel-logo span{font-family:"Sora",sans-serif;font-size:20px;font-weight:700}.dcx-gpt-chat{display:flex;flex-direction:column;gap:12px;margin-bottom:24px}.dcx-gpt-bubble{border-radius:16px;padding:14px 16px;font-size:15px;line-height:1.55}.dcx-gpt-bubble-user{align-self:flex-end;background:#e11d48;color:#ffffff;border-bottom-right-radius:4px;max-width:85%}.dcx-gpt-bubble-assistant{align-self:flex-start;background:#1f2937;color:#f8fafc;border-bottom-left-radius:4px;max-width:90%}.dcx-gpt-typing{display:flex;gap:5px;align-items:center;padding:6px 2px}.dcx-gpt-typing i{width:7px;height:7px;border-radius:50%;background:#94a3b8;display:block}.dcx-gpt-panel-foot{display:flex;align-items:center;justify-content:space-between;gap:16px;border-top:1px solid #1f2937;padding-top:20px}.dcx-gpt-panel-foot strong{font-family:"Sora",sans-serif;font-size:16px}.dcx-gpt-panel-foot span{color:#94a3b8;font-size:14px}.dcx-gpt-mini{display:inline-flex;align-items:center;justify-content:center;background:#e11d48;color:#ffffff;font-family:"Sora",sans-serif;font-weight:700;font-size:14px;padding:10px 20px;border-radius:999px;text-decoration:none;white-space:nowrap}.dcx-gpt-mini:hover{background:#be123c;color:#ffffff}
html[data-theme="dark"] .dcx-gpt-section{background:#0b0f19;color:#f8fafc}html[data-theme="dark"] .dcx-gpt-section h2,html[data-theme="dark"] .dcx-gpt-benefits li,html[data-theme="dark"] .dcx-gpt-price strong{color:#f8fafc}html[data-theme="dark"] .dcx-gpt-intro,html[data-theme="dark"] .dcx-gpt-price span{color:#cbd5e1}html[data-theme="dark"] .dcx-gpt-btn-outline{color:#f8fafc;border-color:#f8fafc}html[data-theme="dark"] .dcx-gpt-btn-outline:hover{background:#f8fafc;color:#0b0f19}</style>
<section class="dcx-gpt-section py-6 py-lg-7 position-relative" aria-label="ChatGPT Plus"><div class="container"><div class="row align-items-center g-4 g-lg-5"><div class="col-12 col-lg-6"><span class="dcx-gpt-badge">ChatGPT Plus</span><h2>ChatGPT Plus, Private and Ready to Use</h2><p class="dcx-gpt-intro">Get your own private ChatGPT Plus access through the ToolsByDcx portal. No account sharing, no waiting — sign in and start chatting with GPT's most powerful model right away.</p>
<ul class="dcx-gpt-benefits"><li><span class="dcx-gpt-check">✓</span><span>Private chats — your conversations stay yours, always.</span></li><li><span class="dcx-gpt-check">✓</span><span>Portal access — sign in once and use ChatGPT Plus instantly.</span></li><li><span class="dcx-gpt-check">✓</span><span>No account sharing — your own private access, never a shared login.</span></li><li><span class="dcx-gpt-check">✓</span><span>Full Plus features — GPT's most powerful model, faster replies and priority access.</span></li></ul>
<p class="dcx-gpt-price"><strong>Rs.999</strong><span>/month</span></p><div class="dcx-gpt-actions"><a href="#pricing-plans" class="dcx-gpt-btn-primary">Get ChatGPT Plus</a><a href="https://toolsbydcx.com/user/login" class="dcx-gpt-btn-outline">Login to Portal</a></div></div>
<div class="col-12 col-lg-6"><div class="dcx-gpt-panel"><div class="dcx-gpt-panel-logo"><img src="https://toolsbydcx.com/images/chatgpt-plus/openai-white.svg" alt="OpenAI logo" width="40" height="40"><span>ChatGPT Plus</span></div><div class="dcx-gpt-chat"><div class="dcx-gpt-bubble dcx-gpt-bubble-user">Write a product launch email for my new app</div><div class="dcx-gpt-bubble dcx-gpt-bubble-assistant">Here is a draft you can send today…</div><div class="dcx-gpt-typing" aria-hidden="true"><i></i><i></i><i></i></div></div><div class="dcx-gpt-panel-foot"><div><strong>ChatGPT Plus</strong><br><span>Rs.999/month</span></div><a href="#pricing-plans" class="dcx-gpt-mini">Get Started</a></div></div></div>
</div></div></section>
{{-- =========================================================================
     3. DYNAMIC SUBSCRIPTION PLANS (FROM ADMIN)
========================================================================= --}}
<section id="pricing-plans" class="dcx-pricing-section py-6 py-lg-7 position-relative">
    <div class="container">
        <div class="text-center mb-5 scroll-reveal">
            <span class="text-uppercase fw-bold text-primary small letter-spacing-1">@lang('FLEXIBLE TIERS')</span>
            <h2 class="text-white fw-bold mt-2" style="font-size: clamp(1.8rem, 3.5vw, 2.5rem);">@lang('Tailored Subscription Plans')</h2>
            <p class="text-muted mx-auto mb-0" style="max-width: 580px;">
                @lang('Transparent pricing with full access to our automated session engine. Upgrade or cancel anytime.')
            </p>
        </div>

        <div class="row justify-content-center g-4">
            @forelse ($plans as $plan)
                <div class="col-xl-4 col-md-6 col-sm-10 scroll-reveal">
                    <div class="card pricing-card dcx-pricing-card h-100 position-relative d-flex flex-column">
                        {{-- Card Header --}}
                        <div class="card-header border-0 pt-4 pb-3 px-4 text-center bg-transparent">
                            <span class="badge dcx-plan-badge px-3 py-1 rounded-pill mb-3">
                                {{ __($plan->name) }}
                            </span>
                            @if((int) $plan->status !== \App\Constants\Status::ENABLE)
                                <span class="badge dcx-plan-status-disabled px-2 py-1 rounded-pill mb-3">@lang('Currently unavailable')</span>
                            @endif
                            <div class="dcx-plan-price-wrap d-flex align-items-baseline justify-content-center gap-1 my-2">
                                <span class="display-6 fw-bold text-white dcx-plan-price">{{ showAmount($plan->price) }}</span>
                                <span class="text-muted dcx-plan-period">/ @lang('month')</span>
                            </div>
                        </div>

                        {{-- Card Body: Features List --}}
                        <div class="card-body px-4 py-3 flex-grow-1">
                            <div class="border-top border-secondary border-opacity-20 pt-3 mb-3">
                                <span class="text-muted small fw-semibold text-uppercase" style="letter-spacing: 0.5px; font-size: 11px;">@lang('INCLUDED CAPABILITIES'):</span>
                            </div>
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-2.5">
                                @if(count($plan->frontend_capabilities) > 0)
                                    @foreach($plan->frontend_capabilities as $feature)
                                        <li class="dcx-plan-feature d-flex align-items-start gap-2.5 text-white small">
                                            <i class="las la-check-circle text-success fs-5 flex-shrink-0 mt-0.5"></i>
                                            <span>{{ __($feature) }}</span>
                                        </li>
                                    @endforeach
                                @endif

                            </ul>
                        </div>

                        {{-- Card Footer: Action Button --}}
                        <div class="card-footer border-0 p-4 bg-transparent pt-0 mt-auto">
                            @if((int) $plan->status !== \App\Constants\Status::ENABLE)
                                <button class="btn dcx-plan-action dcx-plan-action-disabled w-100 py-2.5 rounded-pill fw-bold" disabled>
                                    <i class="las la-ban me-1"></i> @lang('Currently unavailable')
                                </button>
                            @elseif(auth()->check())
                                @if(auth()->user()->plan_id == $plan->id)
                                    <button class="btn dcx-plan-action dcx-plan-action-current w-100 py-2.5 rounded-pill fw-bold" disabled>
                                        <i class="las la-check-circle me-1"></i> @lang('Current Plan')
                                    </button>
                                @else
                                    <button type="button" class="btn dcx-plan-action dcx-plan-action-primary w-100 py-2.5 rounded-pill fw-bold shadow-primary confirmationBtn" data-action="{{ route('user.plan.subscribe', $plan->id) }}" data-question="@lang('Are you sure you want to subscribe to this plan for ' . showAmount($plan->price) . '?')">
                                        <i class="las la-shopping-cart me-1"></i> @lang('Subscribe Now')
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('user.login') }}" class="btn dcx-plan-action dcx-plan-action-primary w-100 py-2.5 rounded-pill fw-bold shadow-primary">
                                    <i class="las la-sign-in-alt me-1"></i> @lang('Get Started')
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-8 text-center py-5 scroll-reveal">
                    <div class="card p-5" style="background: #111827; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px;">
                        <i class="las la-box-open mb-3" style="font-size: 3.5rem; color: #475569;"></i>
                        <h4 class="text-white">@lang('No subscription plans available right now.')</h4>
                        <p class="text-muted mb-0">@lang('Please check back shortly or contact our administrator.')</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- =========================================================================
     4. ENTERPRISE FEATURES GRID
========================================================================= --}}
<section class="py-6 py-lg-7 position-relative" style="background: #080c15;">
    <div class="container">
        <div class="text-center mb-5 scroll-reveal">
            <span class="text-uppercase fw-bold text-primary small letter-spacing-1">@lang('RELIABILITY & SECURITY')</span>
            <h2 class="text-white fw-bold mt-2" style="font-size: clamp(1.8rem, 3.5vw, 2.5rem);">@lang('Engineered For Zero Downtime')</h2>
            <p class="text-muted mx-auto mb-0" style="max-width: 540px;">
                @lang('Every feature is crafted to give you unbroken, high-speed access to productivity tools.')
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 scroll-reveal">
                <div class="card h-100 p-4 feature-card">
                    <div class="icon-box mb-3" style="background: rgba(16, 185, 129, 0.12); color: #34d399;">
                        <i class="las la-heartbeat fs-3"></i>
                    </div>
                    <h5 class="text-white fw-semibold mb-2">@lang('Session Heartbeat')</h5>
                    <p class="text-muted small mb-0 lh-base">
                        @lang('Automated health pings detect dead cookies and refresh authorization tokens before you ever notice.')
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 scroll-reveal" style="transition-delay: 100ms;">
                <div class="card h-100 p-4 feature-card">
                    <div class="icon-box mb-3" style="background: rgba(99, 102, 241, 0.12); color: #818cf8;">
                        <i class="las la-shield-virus fs-3"></i>
                    </div>
                    <h5 class="text-white fw-semibold mb-2">@lang('Isolated Sandboxing')</h5>
                    <p class="text-muted small mb-0 lh-base">
                        @lang('Encrypted token storage ensures your browser environment stays completely isolated and secure.')
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 scroll-reveal" style="transition-delay: 200ms;">
                <div class="card h-100 p-4 feature-card">
                    <div class="icon-box mb-3" style="background: rgba(59, 130, 246, 0.12); color: #60a5fa;">
                        <i class="las la-tachometer-alt fs-3"></i>
                    </div>
                    <h5 class="text-white fw-semibold mb-2">@lang('Lightning Fast')</h5>
                    <p class="text-muted small mb-0 lh-base">
                        @lang('Open AI platforms and design tools instantaneously without entering 2FA codes or solving endless captchas.')
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 scroll-reveal" style="transition-delay: 300ms;">
                <div class="card h-100 p-4 feature-card">
                    <div class="icon-box mb-3" style="background: rgba(245, 158, 11, 0.12); color: #fbbf24;">
                        <i class="las la-clock fs-3"></i>
                    </div>
                    <h5 class="text-white fw-semibold mb-2">@lang('24/7 Monitoring')</h5>
                    <p class="text-muted small mb-0 lh-base">
                        @lang('Background monitoring daemons continuously verify platform availability and session validity.')
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     5. FAQ ACCORDION
========================================================================= --}}
<section class="py-6 py-lg-7 position-relative" style="background: #0b0f19;">
    <div class="container">
        <div class="text-center mb-5 scroll-reveal">
            <span class="text-uppercase fw-bold text-primary small letter-spacing-1">@lang('FAQ')</span>
            <h2 class="text-white fw-bold mt-2" style="font-size: clamp(1.8rem, 3.5vw, 2.5rem);">@lang('Frequently Asked Questions')</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion custom-dark-accordion scroll-reveal" id="landingFaqAccordion">
                    {{-- FAQ Item 1 --}}
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="faqHeadingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseOne">
                                @lang('How do I access tools after purchasing a subscription?')
                            </button>
                        </h2>
                        <div id="faqCollapseOne" class="accordion-collapse collapse" data-bs-parent="#landingFaqAccordion">
                            <div class="accordion-body">
                                @lang('Simply install our official browser extension. Once installed and logged into your ToolsByDcx account, click on any platform in the extension to automatically launch your authenticated session.')
                            </div>
                        </div>
                    </div>

                    {{-- FAQ Item 2 --}}
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="faqHeadingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseTwo">
                                @lang('Do I ever need to know or enter the account passwords?')
                            </button>
                        </h2>
                        <div id="faqCollapseTwo" class="accordion-collapse collapse" data-bs-parent="#landingFaqAccordion">
                            <div class="accordion-body">
                                @lang('Never. Our platform utilizes session authentication tokens. The extension automatically injects the secure session into your browser, meaning you never handle raw credentials.')
                            </div>
                        </div>
                    </div>

                    {{-- FAQ Item 3 --}}
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="faqHeadingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseThree">
                                @lang('What browsers are compatible with the extension?')
                            </button>
                        </h2>
                        <div id="faqCollapseThree" class="accordion-collapse collapse" data-bs-parent="#landingFaqAccordion">
                            <div class="accordion-body">
                                @lang('The ToolsByDcx extension is fully compatible with Chrome, Microsoft Edge, and Kiwi Browser.')
                            </div>
                        </div>
                    </div>

                    {{-- FAQ Item 4 --}}
                    <div class="accordion-item mb-3">
                        <h2 class="accordion-header" id="faqHeadingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapseFour">
                                @lang('Can I renew or extend my plan easily?')
                            </button>
                        </h2>
                        <div id="faqCollapseFour" class="accordion-collapse collapse" data-bs-parent="#landingFaqAccordion">
                            <div class="accordion-body">
                                @lang('Yes, you can easily renew or recharge your balance anytime through your account dashboard with our automated and manual payment gateways.')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</div>

@auth
    <x-confirmation-modal addClass="custom--modal" :customButton=true />
@endauth

{{-- =========================================================================
     PAGE STYLES & SCROLL-TRIGGERED ANIMATIONS
========================================================================= --}}
<style>
    /* Theme Colors & Accents */
    :root {
        --landing-bg: #0b0f19;
        --landing-card: #111827;
        --landing-card-border: rgba(255, 255, 255, 0.08);
        --landing-primary: #6366f1;
        --landing-primary-hover: #4f46e5;
    }

    body {
        background-color: var(--landing-bg) !important;
        color: #cbd5e1;
        overflow-x: hidden;
    }

    .text-gradient-primary {
        background: linear-gradient(135deg, #a5b4fc 0%, #6366f1 50%, #38bdf8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .shadow-primary {
        box-shadow: 0 4px 20px rgba(99, 102, 241, 0.45) !important;
    }

    .shadow-primary:hover {
        box-shadow: 0 8px 30px rgba(99, 102, 241, 0.65) !important;
        transform: translateY(-2px);
    }

    /* Cards */
    .feature-card {
        background: var(--landing-card) !important;
        border: 1px solid var(--landing-card-border) !important;
        border-radius: 16px !important;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .feature-card:hover {
        transform: translateY(-6px);
        border-color: rgba(99, 102, 241, 0.4) !important;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.6), 0 0 20px rgba(99, 102, 241, 0.15) !important;
    }

    .pricing-card {
        background: #111827 !important;
        border: 1px solid rgba(148, 163, 184, 0.2) !important;
        border-radius: 22px !important;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease !important;
    }

    .pricing-card:hover {
        transform: translateY(-6px);
        border-color: rgba(129, 140, 248, 0.8) !important;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.45), 0 0 28px rgba(99, 102, 241, 0.18) !important;
    }

    .dcx-pricing-section {
        background: radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.12) 0%, #0b0f19 72%);
    }

    .dcx-pricing-card .card-header {
        min-height: 148px;
    }

    .dcx-plan-badge {
        color: #c7d2fe !important;
        background: rgba(99, 102, 241, 0.16) !important;
        border: 1px solid rgba(129, 140, 248, 0.38) !important;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .dcx-plan-price {
        font-size: clamp(2rem, 4vw, 2.65rem) !important;
        letter-spacing: -0.04em;
    }

    .dcx-plan-period {
        font-size: 0.85rem;
        white-space: nowrap;
    }

    .dcx-plan-feature {
        font-size: 14px;
        line-height: 1.45;
        color: #e2e8f0 !important;
    }

    .dcx-plan-feature i {
        color: #34d399 !important;
    }

    .dcx-plan-action {
        min-height: 48px;
        border-radius: 12px !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    }

    .dcx-plan-action-primary {
        color: #fff !important;
        background: linear-gradient(135deg, #6366f1, #4f46e5) !important;
        border: 1px solid rgba(165, 180, 252, 0.25) !important;
        box-shadow: 0 10px 24px rgba(79, 70, 229, 0.28);
    }

    .dcx-plan-action-primary:hover,
    .dcx-plan-action-primary:focus-visible {
        color: #fff !important;
        background: linear-gradient(135deg, #818cf8, #6366f1) !important;
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(79, 70, 229, 0.4);
    }

    .dcx-plan-action-current {
        color: #6ee7b7 !important;
        background: rgba(16, 185, 129, 0.08) !important;
        border: 1px solid rgba(52, 211, 153, 0.48) !important;
    }

    .dcx-plan-status-disabled {
        color: #fed7aa !important;
        background: rgba(249, 115, 22, 0.14) !important;
        border: 1px solid rgba(249, 115, 22, 0.35) !important;
        font-size: 11px;
    }

    .dcx-plan-action-disabled {
        color: #cbd5e1 !important;
        background: rgba(100, 116, 139, 0.18) !important;
        border: 1px solid rgba(148, 163, 184, 0.25) !important;
        cursor: not-allowed;
    }

    .icon-box {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background: rgba(99, 102, 241, 0.12);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Accordion */
    .custom-dark-accordion .accordion-item {
        background: #111827 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 12px !important;
        overflow: hidden;
    }

    .custom-dark-accordion .accordion-button {
        background: #111827 !important;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 15px;
        box-shadow: none !important;
        padding: 1.15rem 1.25rem;
    }

    .custom-dark-accordion .accordion-button:not(.collapsed) {
        color: var(--landing-primary) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .custom-dark-accordion .accordion-button::after {
        filter: invert(1);
    }

    .custom-dark-accordion .accordion-body {
        color: #94a3b8;
        font-size: 14px;
        line-height: 1.6;
        padding: 1.25rem;
        background: #0f172a;
    }

    /* Scroll Down Entrance Animations */
    .scroll-reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .scroll-reveal.revealed {
        opacity: 1;
        transform: translateY(0);
    }

    html {
        scroll-behavior: smooth;
    }

    /* Light mode landing page: keep the same layout, but replace the dark
       presentation with a calm, high-contrast surface and the brand orange. */
    html[data-theme="light"] .dcx-homepage {
        --landing-bg: #f7f8fc;
        --landing-card: #ffffff;
        --landing-card-border: #e2e8f0;
        --landing-primary: #f97316;
        --landing-primary-hover: #ea580c;
        color: #334155;
        background: #f7f8fc;
    }

    html[data-theme="light"] body {
        background: #f7f8fc !important;
        color: #334155 !important;
    }

    html[data-theme="light"] .dcx-homepage .hero-section {
        min-height: 74vh !important;
        background:
            radial-gradient(circle at 50% -22%, rgba(249, 115, 22, .16) 0%, rgba(255, 255, 255, 0) 58%),
            linear-gradient(180deg, #fffaf5 0%, #ffffff 72%) !important;
    }

    html[data-theme="light"] .dcx-homepage .hero-section > .position-absolute {
        background: radial-gradient(circle, rgba(249, 115, 22, .13) 0%, transparent 70%) !important;
        opacity: .75;
    }

    html[data-theme="light"] .dcx-homepage .hero-section .text-white,
    html[data-theme="light"] .dcx-homepage .hero-section .text-white-50,
    html[data-theme="light"] .dcx-homepage .hero-section h1,
    html[data-theme="light"] .dcx-homepage .hero-section h2,
    html[data-theme="light"] .dcx-homepage .hero-section h3,
    html[data-theme="light"] .dcx-homepage .hero-section span.fw-semibold {
        color: #0f172a !important;
    }

    html[data-theme="light"] .dcx-homepage .hero-section .lead {
        color: #64748b !important;
    }

    html[data-theme="light"] .dcx-homepage .hero-section .d-inline-flex.rounded-pill {
        background: rgba(249, 115, 22, .08) !important;
        border-color: rgba(249, 115, 22, .25) !important;
        box-shadow: 0 8px 22px rgba(249, 115, 22, .1) !important;
    }

    html[data-theme="light"] .dcx-homepage .hero-section .badge {
        background: #f97316 !important;
        color: #fff !important;
    }

    html[data-theme="light"] .dcx-homepage .text-gradient-primary {
        background: linear-gradient(135deg, #c2410c 0%, #f97316 55%, #fb923c 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    html[data-theme="light"] .dcx-homepage .hero-section .btn-primary,
    html[data-theme="light"] .dcx-homepage .dcx-plan-action-primary {
        color: #fff !important;
        background: linear-gradient(135deg, #f97316, #ea580c) !important;
        border-color: #f97316 !important;
        box-shadow: 0 12px 26px rgba(249, 115, 22, .22) !important;
    }

    html[data-theme="light"] .dcx-homepage .hero-section .btn-primary:hover,
    html[data-theme="light"] .dcx-homepage .dcx-plan-action-primary:hover,
    html[data-theme="light"] .dcx-homepage .dcx-plan-action-primary:focus-visible {
        color: #fff !important;
        background: linear-gradient(135deg, #fb923c, #f97316) !important;
        box-shadow: 0 16px 30px rgba(249, 115, 22, .28) !important;
    }

    html[data-theme="light"] .dcx-homepage > section:nth-of-type(2),
    html[data-theme="light"] .dcx-homepage > section:nth-of-type(4),
    html[data-theme="light"] .dcx-homepage > section:nth-of-type(5) {
        background: #f7f8fc !important;
    }

    html[data-theme="light"] .dcx-homepage > section:nth-of-type(3) {
        background:
            radial-gradient(circle at 50% 0%, rgba(249, 115, 22, .08), transparent 56%),
            #ffffff !important;
    }

    html[data-theme="light"] .dcx-homepage .text-white,
    html[data-theme="light"] .dcx-homepage .dcx-plan-feature,
    html[data-theme="light"] .dcx-homepage .feature-card h4,
    html[data-theme="light"] .dcx-homepage .feature-card h5,
    html[data-theme="light"] .dcx-homepage .pricing-card h4,
    html[data-theme="light"] .dcx-homepage .pricing-card h5,
    html[data-theme="light"] .dcx-homepage .pricing-card .dcx-plan-price,
    html[data-theme="light"] .dcx-homepage .pricing-card .card-body span {
        color: #0f172a !important;
    }

    html[data-theme="light"] .dcx-homepage .text-muted,
    html[data-theme="light"] .dcx-homepage .text-white-50,
    html[data-theme="light"] .dcx-homepage p.text-muted,
    html[data-theme="light"] .dcx-homepage .dcx-plan-period,
    html[data-theme="light"] .dcx-homepage .dcx-plan-feature span {
        color: #64748b !important;
    }

    html[data-theme="light"] .dcx-homepage .feature-card,
    html[data-theme="light"] .dcx-homepage .pricing-card,
    html[data-theme="light"] .dcx-homepage .custom-dark-accordion .accordion-item,
    html[data-theme="light"] .dcx-homepage .card {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .06) !important;
    }

    html[data-theme="light"] .dcx-homepage .feature-card:hover,
    html[data-theme="light"] .dcx-homepage .pricing-card:hover {
        border-color: rgba(249, 115, 22, .52) !important;
        box-shadow: 0 18px 38px rgba(15, 23, 42, .1), 0 0 0 4px rgba(249, 115, 22, .06) !important;
    }

    html[data-theme="light"] .dcx-homepage .dcx-pricing-section {
        background: linear-gradient(180deg, #ffffff 0%, #fffaf5 100%) !important;
    }

    html[data-theme="light"] .dcx-homepage .dcx-plan-badge {
        color: #c2410c !important;
        background: rgba(249, 115, 22, .1) !important;
        border-color: rgba(249, 115, 22, .3) !important;
    }

    html[data-theme="light"] .dcx-homepage .dcx-plan-action-current {
        color: #047857 !important;
        background: #ecfdf5 !important;
        border-color: #a7f3d0 !important;
    }

    html[data-theme="light"] .dcx-homepage .custom-dark-accordion .accordion-button {
        color: #0f172a !important;
        background: #ffffff !important;
    }

    html[data-theme="light"] .dcx-homepage .custom-dark-accordion .accordion-button:not(.collapsed) {
        color: #c2410c !important;
        border-bottom-color: #e2e8f0 !important;
    }

    html[data-theme="light"] .dcx-homepage .custom-dark-accordion .accordion-body {
        color: #64748b !important;
        background: #f8fafc !important;
    }

    html[data-theme="light"] .dcx-homepage .icon-box {
        background: rgba(249, 115, 22, .1) !important;
    }

    html[data-theme="light"] .dcx-homepage .icon-box i,
    html[data-theme="light"] .dcx-homepage .text-primary,
    html[data-theme="light"] .dcx-homepage .letter-spacing-1 {
        color: #ea580c !important;
    }

    html[data-theme="light"] .dcx-homepage .border-top,
    html[data-theme="light"] .dcx-homepage .border-secondary {
        border-color: #e2e8f0 !important;
    }

    @media (max-width: 767px) {
        html[data-theme="light"] .dcx-homepage .hero-section {
            min-height: auto !important;
            padding-top: 4.5rem !important;
            padding-bottom: 4.5rem !important;
        }
    }
</style>

@push('script')
<script>
    (function($) {
        "use strict";

        // Intersection Observer for smooth scroll animations
        function initScrollReveal() {
            var reveals = document.querySelectorAll('.scroll-reveal');
            if (!('IntersectionObserver' in window)) {
                // Fallback for older browsers
                reveals.forEach(function(el) { el.classList.add('revealed'); });
                return;
            }

            var observer = new IntersectionObserver(function(entries, obs) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        obs.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            });

            reveals.forEach(function(el) {
                observer.observe(el);
            });
        }

        $(document).ready(function() {
            initScrollReveal();
        });
    })(jQuery);
</script>
@endpush

@endsection
