<?php
/**
 * Web2App AI Lite — Shared Layout (Bricolage Grotesque design system)
 */

function pageHeader(string $title, string $bodyClass = ''): void {
    $appName = APP_NAME;
    echo <<<HTML
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>{$title} — {$appName}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&family=Hanken+Grotesk:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#0a0c0a;--bg-2:#0f120d;
  --surface:rgba(255,255,255,.028);--surface-2:rgba(255,255,255,.055);
  --border:rgba(255,255,255,.09);--border-2:rgba(255,255,255,.15);
  --ink:#f3f5ec;--ink-dim:#9aa094;--ink-faint:#5f6359;
  --accent:#cdf94a;--accent-deep:#a6d520;--accent-glow:rgba(205,249,74,.32);
  --red:rgba(255,90,80,.85);--amber:#e0b341;
  --radius:18px;--maxw:1180px;
}
html[data-theme="light"]{
  --bg:#f4f5ef;--bg-2:#ebede3;
  --surface:rgba(10,12,10,.025);--surface-2:rgba(10,12,10,.05);
  --border:rgba(10,12,10,.10);--border-2:rgba(10,12,10,.17);
  --ink:#13160e;--ink-dim:#56594d;--ink-faint:#8b8e80;
  --accent:#7fb800;--accent-deep:#6aa000;--accent-glow:rgba(127,184,0,.22);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{
  background:var(--bg);color:var(--ink);
  font-family:'Hanken Grotesk',sans-serif;font-size:16px;line-height:1.6;
  -webkit-font-smoothing:antialiased;overflow-x:hidden;
  transition:background .35s,color .35s;
}
h1,h2,h3,h4,h5{font-family:'Bricolage Grotesque',sans-serif;font-weight:700;line-height:1.06;letter-spacing:-.02em}
.mono{font-family:'JetBrains Mono',monospace}
a{color:inherit;text-decoration:none}
.wrap{max-width:var(--maxw);margin:0 auto;padding:0 24px}

/* BG FX */
.bg-fx{position:fixed;inset:0;z-index:-2;pointer-events:none;
  background:radial-gradient(circle at 30% 0%,rgba(205,249,74,.09),transparent 55%)}
html[data-theme="light"] .bg-fx{background:radial-gradient(circle at 30% 0%,rgba(127,184,0,.08),transparent 55%)}
.blob{position:fixed;border-radius:50%;filter:blur(110px);opacity:.5;z-index:-1;pointer-events:none}
.blob.a{width:520px;height:520px;background:var(--accent-glow);top:-180px;left:-120px;animation:drift 22s ease-in-out infinite}
.blob.b{width:420px;height:420px;background:rgba(110,160,255,.09);top:40%;right:-160px;animation:drift 27s ease-in-out infinite reverse}
@keyframes drift{0%,100%{transform:translate(0,0)}50%{transform:translate(60px,80px)}}
.grain{position:fixed;inset:0;z-index:-1;pointer-events:none;opacity:.38;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.85' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.55'/%3E%3C/svg%3E");
  mix-blend-mode:overlay}

/* NAV */
nav.site-nav{position:sticky;top:0;z-index:100;
  backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
  background:color-mix(in srgb,var(--bg) 76%,transparent);
  border-bottom:1px solid var(--border)}
.nav-in{display:flex;align-items:center;justify-content:space-between;height:70px}
.logo{display:flex;align-items:center;gap:10px;font-family:'Bricolage Grotesque';font-weight:800;font-size:19px}
.logo-mark{width:32px;height:32px;border-radius:9px;display:grid;place-items:center;
  background:var(--accent);color:#0a0c0a;font-family:'JetBrains Mono';font-weight:700;font-size:14px;
  box-shadow:0 6px 20px -6px var(--accent-glow);flex-shrink:0}
.nav-links{display:flex;gap:28px;font-size:14.5px;color:var(--ink-dim)}
.nav-links a{transition:color .2s}.nav-links a:hover{color:var(--ink)}
.nav-right{display:flex;align-items:center;gap:10px}
.theme-btn{width:38px;height:38px;border-radius:10px;border:1px solid var(--border-2);
  background:var(--surface-2);cursor:pointer;display:grid;place-items:center;font-size:16px;
  transition:border-color .2s,transform .2s;flex-shrink:0}
.theme-btn:hover{border-color:var(--accent-deep);transform:rotate(-14deg)}
@media(max-width:860px){.nav-links{display:none}.nav-right .btn-ghost{display:none}}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:8px;font-family:'Hanken Grotesk',sans-serif;
  font-weight:600;font-size:15px;padding:12px 22px;border-radius:12px;cursor:pointer;
  border:1px solid transparent;transition:transform .18s,box-shadow .22s,background .18s,opacity .18s;white-space:nowrap}
.btn:hover{transform:translateY(-2px)}
.btn-primary{background:var(--accent);color:#0a0c0a;
  box-shadow:0 0 0 1px var(--accent),0 12px 34px -10px var(--accent-glow)}
.btn-primary:hover{box-shadow:0 0 0 1px var(--accent),0 18px 44px -8px var(--accent-glow)}
.btn-ghost{background:var(--surface-2);border-color:var(--border-2);color:var(--ink)}
.btn-ghost:hover{border-color:var(--accent-deep)}
.btn-danger{background:rgba(255,80,60,.12);border-color:rgba(255,80,60,.3);color:#ff7066}
.btn-danger:hover{border-color:rgba(255,80,60,.6)}
.btn-sm{padding:8px 16px;font-size:13.5px;border-radius:9px}
.btn[disabled]{opacity:.45;cursor:not-allowed;pointer-events:none}

/* EYEBROW */
.eyebrow{font-family:'JetBrains Mono',monospace;font-size:12px;letter-spacing:.18em;
  text-transform:uppercase;color:var(--accent-deep);display:inline-flex;align-items:center;gap:8px}
.eyebrow::before{content:"";width:22px;height:1px;background:var(--accent-deep)}

/* CARDS */
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius)}
.card-inner{padding:28px}

/* BADGE */
.badge-pill{display:inline-flex;align-items:center;gap:9px;font-size:13px;color:var(--ink-dim);
  background:var(--surface-2);border:1px solid var(--border);padding:7px 14px;border-radius:100px}
.badge-pill .dot{width:7px;height:7px;border-radius:50%;background:var(--accent);
  box-shadow:0 0 9px var(--accent);animation:pulse 2s infinite;flex-shrink:0}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.38}}

/* STATUS BADGES */
.tag{font-family:'JetBrains Mono';font-size:11px;background:var(--surface-2);
  border:1px solid var(--border-2);padding:3px 9px;border-radius:6px;color:var(--ink-dim)}
.tag-green{background:rgba(205,249,74,.12);border-color:rgba(205,249,74,.25);color:var(--accent-deep)}
.tag-amber{background:rgba(224,179,65,.12);border-color:rgba(224,179,65,.25);color:#e0b341}
.tag-red  {background:rgba(255,80,60,.12); border-color:rgba(255,80,60,.25); color:#ff7066}
.tag-blue {background:rgba(110,160,255,.12);border-color:rgba(110,160,255,.25);color:#8eb4ff}

/* FLASH */
.flash{display:flex;align-items:flex-start;gap:10px;padding:14px 18px;border-radius:12px;margin-bottom:20px;font-size:14.5px}
.flash-icon{font-size:15px;flex-shrink:0;margin-top:1px}
.flash-success{background:rgba(205,249,74,.10);border:1px solid rgba(205,249,74,.22);color:#c4f040}
.flash-error  {background:rgba(255,80,60,.10); border:1px solid rgba(255,80,60,.22); color:#ff8c84}
.flash-info   {background:rgba(110,160,255,.10);border:1px solid rgba(110,160,255,.22);color:#8eb4ff}

/* FORM FIELDS */
.field-group{margin-bottom:18px}
.field-label{display:block;font-size:13px;color:var(--ink-dim);font-weight:500;
  font-family:'JetBrains Mono';letter-spacing:.04em;text-transform:uppercase;margin-bottom:8px}
.field{width:100%;background:var(--surface-2);border:1px solid var(--border-2);border-radius:10px;
  padding:11px 15px;color:var(--ink);font-size:15px;font-family:'Hanken Grotesk',sans-serif;
  transition:border-color .2s,box-shadow .2s;outline:none}
.field:focus{border-color:var(--accent-deep);box-shadow:0 0 0 3px rgba(205,249,74,.12)}
.field::placeholder{color:var(--ink-faint)}
select.field{cursor:pointer}

/* PROGRESS */
.progress-bar{height:4px;border-radius:4px;background:var(--surface-2);overflow:hidden}
.progress-fill{display:block;height:100%;width:0;background:var(--accent);
  border-radius:4px;box-shadow:0 0 10px var(--accent-glow);transition:width .5s ease}

/* REVEAL */
.reveal{opacity:0;transform:translateY(24px);transition:opacity .7s cubic-bezier(.2,.7,.2,1),transform .7s cubic-bezier(.2,.7,.2,1)}
.reveal.in{opacity:1;transform:none}

/* SECTION */
.sec{padding:96px 0}
.sec-head{text-align:center;max-width:58ch;margin:0 auto 52px}
.sec-head h2{font-size:clamp(1.9rem,4vw,3rem);margin:16px 0 14px}
.sec-head p{color:var(--ink-dim);font-size:1.04rem}

/* SPIN */
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes floaty{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
@keyframes scanmove{0%,100%{top:-54px}50%{top:100%}}

/* FOOTER */
footer.site-footer{border-top:1px solid var(--border);margin-top:96px;padding:56px 0 28px}
.foot-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr;gap:36px}
@media(max-width:760px){.foot-grid{grid-template-columns:1fr 1fr}}
.foot-grid p{color:var(--ink-dim);font-size:14px;margin-top:12px;max-width:30ch}
.foot-col h5{font-family:'JetBrains Mono';font-size:11.5px;letter-spacing:.12em;text-transform:uppercase;
  color:var(--ink-faint);margin-bottom:14px}
.foot-col a{display:block;color:var(--ink-dim);font-size:14px;margin-bottom:9px;transition:color .2s}
.foot-col a:hover{color:var(--accent-deep)}
.foot-bot{display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-top:44px;
  padding-top:22px;border-top:1px solid var(--border);color:var(--ink-faint);font-size:13px}
</style>
HTML;
}

function bgLayers(): void {
    echo '<div class="bg-fx"></div><div class="blob a"></div><div class="blob b"></div><div class="grain"></div>';
}

function navBar(string $active = ''): void {
    $user = currentUser();
    $appName = APP_NAME;
    $authLinks = $user
        ? '<a href="dashboard.php" class="btn btn-ghost btn-sm">Dashboard</a>
           <a href="logout.php" class="btn btn-ghost btn-sm">Sign out</a>'
        : '<a href="login.php" class="btn btn-ghost btn-sm">Sign in</a>
           <a href="register.php" class="btn btn-primary btn-sm">Start building</a>';
    echo <<<HTML
<nav class="site-nav">
  <div class="wrap nav-in">
    <a href="index.php" class="logo">
      <div class="logo-mark">W</div>{$appName}
    </a>
    <div class="nav-links">
      <a href="index.php#how">How it works</a>
      <a href="index.php#features">Features</a>
      <a href="index.php#pricing">Pricing</a>
    </div>
    <div class="nav-right">
      <button class="theme-btn" id="themeBtn" aria-label="Toggle theme">🌙</button>
      {$authLinks}
    </div>
  </div>
</nav>
<script>
(function(){
  var root=document.documentElement,tb=document.getElementById('themeBtn');
  var saved=localStorage.getItem('theme')||'dark';
  root.setAttribute('data-theme',saved);
  tb.textContent=saved==='light'?'🌙':'☀️';
  tb.addEventListener('click',function(){
    var light=root.getAttribute('data-theme')==='light';
    var next=light?'dark':'light';
    root.setAttribute('data-theme',next);
    localStorage.setItem('theme',next);
    tb.textContent=next==='light'?'🌙':'☀️';
  });
})();
</script>
HTML;
}

function pageFooter(): void {
    $year = date('Y');
    $appName = APP_NAME;
    echo <<<HTML
<footer class="site-footer">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <div class="logo" style="margin-bottom:0">
          <div class="logo-mark">W</div>{$appName}
        </div>
        <p>The platform that turns any website into a publishable Android app in minutes.</p>
      </div>
      <div class="foot-col">
        <h5>Product</h5>
        <a href="index.php#how">How it works</a>
        <a href="index.php#features">Features</a>
        <a href="index.php#pricing">Pricing</a>
        <a href="diagnostics.php">Diagnostics</a>
      </div>
      <div class="foot-col">
        <h5>Account</h5>
        <a href="dashboard.php">Dashboard</a>
        <a href="create-app.php">New App</a>
        <a href="register.php">Sign up</a>
        <a href="login.php">Sign in</a>
      </div>
      <div class="foot-col">
        <h5>Support</h5>
        <a href="INSTALL.txt">Install guide</a>
        <a href="diagnostics.php">Build tools</a>
        <a href="index.php#faq">FAQ</a>
      </div>
    </div>
    <div class="foot-bot">
      <span>© {$year} {$appName}. All rights reserved.</span>
      <span class="mono" style="font-size:12px">v2.0 · Real APK Compilation</span>
    </div>
  </div>
</footer>
<script>
(function(){
  var io=new IntersectionObserver(function(es){
    es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});
  },{threshold:.12});
  document.querySelectorAll('.reveal').forEach(function(el){io.observe(el);});
})();
</script>
</body></html>
HTML;
}

function renderFlash(): string {
    $f = getFlash();
    if (!$f) return '';
    $cls  = match($f['type']) { 'success' => 'flash-success', 'error' => 'flash-error', default => 'flash-info' };
    $icon = match($f['type']) { 'success' => '✓', 'error' => '✕', default => 'ℹ' };
    return '<div class="flash '.$cls.'"><span class="flash-icon">'.$icon.'</span>'.
           htmlspecialchars($f['msg'], ENT_QUOTES, 'UTF-8').'</div>';
}
