<?php
require_once 'config.php';
require_once 'layout.php';
startSession();
pageHeader('Web2App AI Lite — Turn any website into an Android app');
bgLayers();
navBar();
?>

<!-- ═══════════════════════════ HERO ═══════════════════════════ -->
<header class="hero-sec">
<div class="wrap">
  <span class="badge-pill">
    <span class="dot"></span>Real APK compilation · No Android Studio needed
  </span>

  <h1 class="hero-h1">
    Turn any website into<br>an <span class="hero-hl">Android app</span><br>in minutes
  </h1>
  <p class="hero-sub">
    Paste a URL. We compile a signed <b class="mono">APK</b> directly on the server —
    ready to install on any Android phone. No coding. No Android Studio.
  </p>

  <div class="url-bar">
    <div class="url-field">
      <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1"/>
        <path d="M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/>
      </svg>
      <input id="urlInput" type="text" placeholder="https://yourwebsite.com">
    </div>
    <a href="register.php" class="btn btn-primary">Generate app →</a>
  </div>

  <div class="hero-meta">
    <span>✦ <b>No credit card</b> to start</span>
    <span>⚡ Build in <b>~30 seconds</b></span>
    <span>✦ Signed <b>V1+V2+V3</b> APK</span>
    <span>✦ <b>Works on all</b> Android phones</span>
  </div>

  <!-- SHOWCASE: console + phone -->
  <div class="showcase">
    <!-- Live console -->
    <div class="console-card">
      <div class="console-top">
        <div class="win-dots"><i></i><i></i><i></i></div>
        <span class="console-title mono">build · web2app-engine</span>
        <span class="live-badge"><span class="live-dot"></span>live</span>
      </div>
      <div class="console-body" id="console"></div>
      <div class="progress-bar" style="margin:0 16px 16px;border-radius:4px;">
        <span class="progress-fill" id="consoleProg"></span>
      </div>
    </div>

    <!-- Phone mockup -->
    <div class="phone-col">
      <div class="chip chip-l mono"><span class="chip-dot"></span>APK ready · 17 KB</div>
      <div class="chip chip-r mono"><span class="chip-dot"></span>Signed ✓</div>
      <div class="phone">
        <div class="phone-notch"></div>
        <div class="phone-screen">
          <div class="scan-line"></div>
          <div class="app-top">
            <div class="app-logo" id="phoneLogo">W</div>
            <h5 class="app-name" id="phoneName">Your Brand App</h5>
            <p class="app-url" id="phoneUrl">yourwebsite.com</p>
          </div>
          <div class="app-card-mock"><div class="mock-ln ln-a"></div><div class="mock-ln ln-s"></div></div>
          <div class="app-card-mock"><div class="mock-ln ln-a"></div><div class="mock-ln"></div><div class="mock-ln ln-s"></div></div>
          <div class="app-nav-bar"><i></i><i></i><i></i><i></i></div>
        </div>
      </div>
    </div>
  </div>
</div>
</header>

<!-- ═══════════════════════════ MARQUEE ═══════════════════════════ -->
<section class="marquee-sec">
  <div class="marquee-label mono">Trusted by founders, agencies & indie makers shipping to Google Play</div>
  <div class="marquee">
    <div class="marquee-track">
      <?php
      $items = ['◆ NimbusKit','✦ Foundry','▲ Hatchworks','● Orbit Labs','◆ PixelForge','✦ Northstar','▲ Bytewave','● Loopflow','◆ Craftbase','✦ Shipfast'];
      $all = array_merge($items, $items);
      foreach ($all as $item) echo '<span class="mq-item">'.$item.'</span>';
      ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ STATS ═══════════════════════════ -->
<section class="sec" style="padding-top:80px">
  <div class="wrap reveal">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-num" data-count="6200" data-suffix="+">0</div>
        <div class="stat-lbl">Apps generated</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="30" data-suffix="s">0</div>
        <div class="stat-lbl">Average build time</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="98" data-suffix="%">0</div>
        <div class="stat-lbl">Install success rate</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="3" data-suffix=" sig">0</div>
        <div class="stat-lbl">Signing schemes (V1+V2+V3)</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ HOW IT WORKS ═══════════════════════════ -->
<section class="sec" id="how" style="padding-top:40px">
<div class="wrap">
  <div class="sec-head reveal">
    <span class="eyebrow">The pipeline</span>
    <h2>From URL to installable APK — fully automated</h2>
    <p>Four steps. The server handles every compilation decision so you never open a terminal.</p>
  </div>
  <div class="steps-grid reveal">
    <div class="step-card">
      <span class="step-ico">🔗</span>
      <div class="step-no mono">STEP 01</div>
      <h4>Enter your URL</h4>
      <p>Drop in a website URL, pick an app name and package ID. Upload an icon or we generate one from your brand color.</p>
    </div>
    <div class="step-card">
      <span class="step-ico">⚙️</span>
      <div class="step-no mono">STEP 02</div>
      <h4>Server builds</h4>
      <p>Our build pipeline runs <span class="mono" style="color:var(--accent-deep)">javac → dx → aapt2 → zipalign → apksigner</span> in seconds.</p>
    </div>
    <div class="step-card">
      <span class="step-ico">✅</span>
      <div class="step-no mono">STEP 03</div>
      <h4>Signed APK ready</h4>
      <p>A fully signed APK with V1, V2 and V3 signatures. Verified. Ready to install without Android Studio.</p>
    </div>
    <div class="step-card">
      <span class="step-ico">📲</span>
      <div class="step-no mono">STEP 04</div>
      <h4>Download & install</h4>
      <p>Scan the QR code or download the APK directly. Enable "Install unknown apps" and tap install. Done.</p>
    </div>
  </div>

  <!-- Build pipeline card -->
  <div class="pipeline-card reveal">
    <div class="pipeline-left">
      <span class="eyebrow">Build pipeline</span>
      <h3 style="margin-top:14px">Real compilation, not just templates</h3>
      <p style="color:var(--ink-dim);font-size:14.5px;margin:12px 0 20px">Every app is compiled fresh: Java source → DEX bytecode → APK resources → aligned → signed. The same toolchain used by Android Studio, running on our server.</p>
      <a href="register.php" class="btn btn-ghost btn-sm">Start building free →</a>
    </div>
    <div class="pipeline-right">
      <?php
      $pipeline = [
        ['javac',     'Java → .class bytecode',    '#cdf94a'],
        ['dx',        '.class → classes.dex',       '#cdf94a'],
        ['aapt2',     'XML resources → binary',     '#cdf94a'],
        ['zipalign',  'APK alignment (4-byte)',      '#cdf94a'],
        ['apksigner', 'V1 + V2 + V3 signature',    '#cdf94a'],
      ];
      foreach ($pipeline as [$tool,$desc,$color]):
      ?>
      <div class="pipe-row">
        <span class="pipe-tool mono"><?= $tool ?></span>
        <span class="pipe-arrow">→</span>
        <span class="pipe-desc"><?= $desc ?></span>
        <span class="pipe-check">✓</span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
</section>

<!-- ═══════════════════════════ FEATURES ═══════════════════════════ -->
<section class="sec" id="features" style="padding-top:40px">
<div class="wrap">
  <div class="sec-head reveal">
    <span class="eyebrow">Native, not just a wrapper</span>
    <h2>Everything a real app needs — built in</h2>
    <p>Features that keep your app fast, usable, and installable on every Android device.</p>
  </div>
  <div class="features-grid reveal">
    <?php
    $feats = [
      ['📱','WebView engine',       'Hardened WebView with back-press handling, progress bar, and error fallback.'],
      ['🔗','External links',       'tel:, mailto:, and external URLs open in the native default handler.'],
      ['🎨','Custom branding',      'Your icon, splash color, and app name baked into every resource.'],
      ['📦','Signed APK',           'V1+V2+V3 signed with a 2048-bit RSA keystore. Verifies cleanly.'],
      ['⚡','30-second builds',     'Full javac → DEX → APK pipeline completes in under 30 seconds.'],
      ['📲','QR install code',      'QR code generated on the download page — scan and install instantly.'],
      ['🔐','Secure auth',          'bcrypt passwords, CSRF tokens, session management and rate limiting.'],
      ['💳','Stripe billing',       'Optional Pro plan with Stripe Checkout and webhook-based upgrades.'],
      ['🩺','Diagnostics page',     'Admin tool to check every build dependency and run a live test build.'],
    ];
    foreach ($feats as [$ic,$title,$desc]):
    ?>
    <div class="feat-card">
      <div class="feat-icon"><?= $ic ?></div>
      <h4><?= $title ?></h4>
      <p><?= $desc ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- ═══════════════════════════ COMPARISON ═══════════════════════════ -->
<section class="sec" style="padding-top:40px">
<div class="wrap">
  <div class="sec-head reveal">
    <span class="eyebrow">Why Web2App AI Lite</span>
    <h2>The fast lane to an installable app</h2>
  </div>
  <div class="cmp reveal">
    <div class="cmp-row cmp-head">
      <div></div>
      <div class="cmp-us">Web2App AI</div>
      <div>Android Studio</div>
      <div>Hire Dev</div>
    </div>
    <?php
    $rows = [
      ['Time to APK',         '~30 seconds','Hours–days','2–6 weeks'],
      ['Cost',                'From $0',    'Free + time','$2k–$15k'],
      ['Coding required',     'None',       'Expert',     'None'],
      ['Signed output',       'Yes ✓',      'Yes ✓',      'Yes ✓'],
      ['Server compilation',  'Yes ✓',      'Local only', 'Local only'],
      ['QR install code',     'Included',   '—',          'Extra'],
    ];
    foreach ($rows as [$label, $us, $b, $c]):
    ?>
    <div class="cmp-row">
      <div><?= $label ?></div>
      <div class="cmp-us"><span class="cmp-yes"><?= $us ?></span></div>
      <div><?= $b ?></div>
      <div><?= $c ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- ═══════════════════════════ PRICING ═══════════════════════════ -->
<section class="sec" id="pricing" style="padding-top:40px">
<div class="wrap">
  <div class="sec-head reveal">
    <span class="eyebrow">Pricing</span>
    <h2>Start free. Scale when you ship.</h2>
    <p>Every plan includes real APK compilation, signed output, and QR install codes.</p>
  </div>
  <div class="pricing-grid reveal">
    <div class="plan-card">
      <div class="plan-name">Free</div>
      <div class="plan-price">$0<span>/mo</span></div>
      <p class="plan-desc">Kick the tyres and ship your first app today.</p>
      <ul class="plan-features">
        <li>1 app project</li>
        <li>Full APK compilation</li>
        <li>V1+V2+V3 signed output</li>
        <li>QR install code</li>
        <li>Custom icon & color</li>
      </ul>
      <a href="register.php" class="btn btn-ghost" style="width:100%;justify-content:center;">Get started free</a>
    </div>
    <div class="plan-card plan-featured">
      <div class="plan-popular">Most popular</div>
      <div class="plan-name">Pro</div>
      <div class="plan-price">$9<span>/mo</span></div>
      <p class="plan-desc">For founders shipping real products.</p>
      <ul class="plan-features">
        <li>Unlimited app projects</li>
        <li>Full APK compilation</li>
        <li>Priority build queue</li>
        <li>Custom icon & branding</li>
        <li>QR install code</li>
        <li>Priority support</li>
      </ul>
      <a href="register.php" class="btn btn-primary" style="width:100%;justify-content:center;">Start Pro trial</a>
    </div>
    <div class="plan-card">
      <div class="plan-name">Business</div>
      <div class="plan-price">$29<span>/mo</span></div>
      <p class="plan-desc">For agencies shipping apps for clients.</p>
      <ul class="plan-features">
        <li>Everything in Pro</li>
        <li>Team workspaces</li>
        <li>API access & webhooks</li>
        <li>White-label builds</li>
        <li>Dedicated support</li>
        <li>Custom keystore upload</li>
      </ul>
      <a href="register.php" class="btn btn-ghost" style="width:100%;justify-content:center;">Contact sales</a>
    </div>
  </div>
</div>
</section>

<!-- ═══════════════════════════ TESTIMONIALS ═══════════════════════════ -->
<section class="sec" style="padding-top:40px">
<div class="wrap">
  <div class="sec-head reveal">
    <span class="eyebrow">Loved by builders</span>
    <h2>Apps shipped, hours saved</h2>
  </div>
  <div class="tcards reveal">
    <?php
    $testimonials = [
      ['MR','Maria Rusu','Founder, NimbusKit','★★★★★',
       '"I had our store live on Google Play the same afternoon. The APK installed first try — no errors, no fuss."'],
      ['DK','Daniel Kovács','Lead Dev, PixelForge','★★★★★',
       '"We run an agency. This turned a 3-week deliverable into a same-day one. Clients think we\'re wizards."'],
      ['AT','Alex Thompson','Indie developer','★★★★★',
       '"The QR code on the download page is genius. I handed my phone to a client, they scanned it, done."'],
    ];
    foreach ($testimonials as [$init,$name,$role,$stars,$quote]):
    ?>
    <div class="tcard">
      <div class="tcard-stars"><?= $stars ?></div>
      <p><?= $quote ?></p>
      <div class="tcard-who">
        <div class="tcard-av"><?= $init ?></div>
        <div>
          <b><?= $name ?></b>
          <small><?= $role ?></small>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- ═══════════════════════════ FAQ ═══════════════════════════ -->
<section class="sec" id="faq" style="padding-top:40px">
<div class="wrap">
  <div class="sec-head reveal">
    <span class="eyebrow">FAQ</span>
    <h2>Questions, answered</h2>
  </div>
  <div class="faq reveal">
    <?php
    $faqs = [
      ['Will the APK install without errors?',
       'Yes. The APK is fully signed with V1, V2 and V3 schemes, which satisfies all Android versions from 5.0 (API 21) to the latest. Just enable "Install unknown apps" in your Android settings, tap the file, and install.'],
      ['Do I need Android Studio or Java on my phone?',
       'Absolutely not. Compilation happens entirely on our server. You just download the finished .apk file and install it like any other file.'],
      ['Can I customize the icon, colors and app name?',
       'Yes. Upload your own PNG icon, pick any hex color for the splash and toolbar, and set your app name and package ID. The generator wires everything into the compiled resources.'],
      ['What is the difference between this and a template ZIP?',
       'v1 generated project files you had to compile yourself in Android Studio. v2 compiles a real APK on the server using javac, dx, aapt2, zipalign and apksigner — the same tools Android Studio uses. You download a finished binary, not source code.'],
      ['What happens when I update my website?',
       'Since the app loads your live site in a WebView, content updates appear instantly with no rebuild needed. You only need to rebuild if you change native settings like the icon, color or package name.'],
      ['Can I publish to Google Play?',
       'You can publish a debug-signed APK for testing, but Google Play requires a release keystore you control. The Pro plan adds support for uploading your own keystore so the signed output is Play-Store-ready.'],
    ];
    foreach ($faqs as [$q,$a]):
    ?>
    <div class="faq-item">
      <div class="faq-q"><?= $q ?><span class="faq-plus">+</span></div>
      <div class="faq-a"><p><?= $a ?></p></div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
</section>

<!-- ═══════════════════════════ CTA ═══════════════════════════ -->
<section class="reveal" style="padding:0 0 96px">
<div class="cta-block">
  <span class="eyebrow" style="justify-content:center">Ready when you are</span>
  <h2 style="margin-top:16px;font-size:clamp(2rem,4.4vw,3.2rem)">Your website deserves to be on Android</h2>
  <p style="color:var(--ink-dim);max-width:46ch;margin:12px auto 28px">
    Free to start. Real APK in 30 seconds. No Android Studio, no terminal, no nonsense.
  </p>
  <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
    <a href="register.php" class="btn btn-primary" style="font-size:1rem;padding:14px 28px">Generate my app — free →</a>
    <a href="#how" class="btn btn-ghost" style="font-size:1rem;padding:14px 28px">See how it works</a>
  </div>
</div>
</section>

<style>
/* ── HERO ── */
.hero-sec{padding:80px 0 64px;text-align:center}
.hero-h1{font-size:clamp(2.6rem,6.5vw,5rem);margin:24px auto 0;max-width:14ch}
.hero-hl{color:var(--accent-deep);position:relative;white-space:nowrap}
.hero-hl::after{content:"";position:absolute;left:0;right:0;bottom:.06em;height:.14em;
  background:var(--accent);opacity:.3;border-radius:3px}
.hero-sub{max-width:54ch;margin:20px auto 0;color:var(--ink-dim);font-size:clamp(.98rem,1.7vw,1.15rem)}
.url-bar{margin:32px auto 0;max-width:560px;display:flex;gap:8px;
  background:var(--surface-2);border:1px solid var(--border-2);border-radius:14px;padding:8px;
  box-shadow:0 24px 60px -28px rgba(0,0,0,.6)}
.url-field{flex:1;display:flex;align-items:center;gap:10px;padding:0 14px;min-width:0;color:var(--ink-faint)}
.url-field input{flex:1;background:none;border:none;outline:none;color:var(--ink);
  font-family:'JetBrains Mono';font-size:14.5px;min-width:0}
.url-field input::placeholder{color:var(--ink-faint)}
.hero-meta{margin-top:16px;display:flex;gap:20px;justify-content:center;flex-wrap:wrap;
  font-size:13px;color:var(--ink-faint)}
.hero-meta b{color:var(--accent-deep)}

/* ── SHOWCASE ── */
.showcase{margin:56px auto 0;max-width:960px;display:grid;grid-template-columns:1.3fr .85fr;gap:20px;align-items:stretch}
@media(max-width:820px){.showcase{grid-template-columns:1fr}}

.console-card{background:linear-gradient(160deg,var(--bg-2),var(--bg));border:1px solid var(--border-2);
  border-radius:var(--radius);overflow:hidden;text-align:left;box-shadow:0 30px 80px -36px rgba(0,0,0,.7)}
.console-top{display:flex;align-items:center;gap:7px;padding:13px 16px;border-bottom:1px solid var(--border)}
.win-dots{display:flex;gap:6px}
.win-dots i{width:11px;height:11px;border-radius:50%;background:var(--border-2)}
.console-title{margin-left:8px;font-size:12px;color:var(--ink-faint)}
.live-badge{margin-left:auto;font-family:'JetBrains Mono';font-size:11px;color:var(--accent-deep);
  display:flex;align-items:center;gap:5px}
.live-dot{width:6px;height:6px;border-radius:50%;background:var(--accent);
  box-shadow:0 0 7px var(--accent);animation:pulse 1.4s infinite}
.console-body{padding:16px 18px 8px;font-family:'JetBrains Mono';font-size:12.5px;line-height:1.95;min-height:220px}
.log-line{opacity:0;transform:translateY(4px);transition:opacity .3s,transform .3s}
.log-line.show{opacity:1;transform:none}
.log-ok{color:var(--accent-deep)}.log-pend{color:var(--amber)}.log-dim{color:var(--ink-faint)}

/* ── PHONE ── */
.phone-col{display:flex;align-items:center;justify-content:center;position:relative}
.phone{width:210px;height:420px;border-radius:32px;background:var(--bg-2);
  border:1px solid var(--border-2);padding:9px;position:relative;
  box-shadow:0 40px 90px -34px rgba(0,0,0,.8),inset 0 0 0 1px rgba(255,255,255,.03);
  animation:floaty 6s ease-in-out infinite}
.phone-notch{position:absolute;top:9px;left:50%;transform:translateX(-50%);
  width:60px;height:17px;background:var(--bg);border-radius:0 0 11px 11px;z-index:3}
.phone-screen{width:100%;height:100%;border-radius:24px;overflow:hidden;position:relative;
  background:linear-gradient(180deg,var(--bg-2),#0a0c0a)}
.app-top{padding:28px 14px 12px;text-align:center}
.app-logo{width:44px;height:44px;border-radius:12px;background:var(--accent);margin:0 auto;
  display:grid;place-items:center;color:#0a0c0a;font-family:'Bricolage Grotesque';font-weight:800;
  font-size:20px;box-shadow:0 8px 22px -6px var(--accent-glow)}
.app-name{font-family:'Bricolage Grotesque';font-size:13px;margin-top:9px;color:#f3f5ec}
.app-url{font-size:9px;color:#8a8f80;margin-top:2px;font-family:'JetBrains Mono'}
.app-card-mock{margin:10px 10px 0;padding:11px;border-radius:11px;
  background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07)}
.mock-ln{height:6px;border-radius:4px;background:rgba(255,255,255,.10);margin-bottom:6px}
.ln-a{width:90%}.ln-s{width:55%}
.app-nav-bar{position:absolute;bottom:0;left:0;right:0;height:46px;
  background:rgba(255,255,255,.05);border-top:1px solid rgba(255,255,255,.08);
  display:flex;justify-content:space-around;align-items:center;backdrop-filter:blur(6px)}
.app-nav-bar i{width:17px;height:17px;border-radius:5px;background:rgba(255,255,255,.14)}
.app-nav-bar i:first-child{background:var(--accent)}
.scan-line{position:absolute;left:0;right:0;height:52px;
  background:linear-gradient(180deg,transparent,var(--accent-glow),transparent);
  animation:scanmove 2.8s ease-in-out infinite}
.chip{position:absolute;font-family:'JetBrains Mono';font-size:11px;font-weight:500;
  background:var(--surface-2);border:1px solid var(--border-2);padding:7px 11px;border-radius:9px;
  display:flex;align-items:center;gap:6px;box-shadow:0 14px 30px -14px rgba(0,0,0,.7);
  backdrop-filter:blur(8px)}
.chip-dot{width:6px;height:6px;border-radius:50%;background:var(--accent);box-shadow:0 0 7px var(--accent);flex-shrink:0}
.chip-l{top:20%;left:-50px;animation:floaty 5s ease-in-out infinite}
.chip-r{bottom:26%;right:-56px;animation:floaty 5.6s ease-in-out infinite .6s}
@media(max-width:560px){.chip{display:none}}

/* ── MARQUEE ── */
.marquee-sec{padding:36px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);margin-top:64px}
.marquee-label{text-align:center;font-size:11.5px;letter-spacing:.16em;text-transform:uppercase;
  color:var(--ink-faint);margin-bottom:22px}
.marquee{display:flex;overflow:hidden;-webkit-mask:linear-gradient(90deg,transparent,#000 10%,#000 90%,transparent)}
.marquee-track{display:flex;gap:52px;animation:scroll 28s linear infinite;flex-shrink:0}
@keyframes scroll{to{transform:translateX(-50%)}}
.mq-item{font-family:'Bricolage Grotesque';font-weight:700;font-size:18px;color:var(--ink-faint);
  white-space:nowrap;display:flex;align-items:center;gap:8px;opacity:.6}

/* ── STATS ── */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
@media(max-width:760px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
.stat-card{padding:28px 20px;border:1px solid var(--border);border-radius:var(--radius);
  background:var(--surface);text-align:center}
.stat-num{font-family:'Bricolage Grotesque';font-weight:800;font-size:2.6rem;color:var(--accent-deep)}
.stat-lbl{color:var(--ink-dim);font-size:13.5px;margin-top:4px}

/* ── STEPS ── */
.steps-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
@media(max-width:900px){.steps-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.steps-grid{grid-template-columns:1fr}}
.step-card{padding:24px;border:1px solid var(--border);border-radius:var(--radius);
  background:var(--surface);position:relative;transition:border-color .25s,transform .25s}
.step-card:hover{border-color:var(--border-2);transform:translateY(-4px)}
.step-ico{position:absolute;top:22px;right:22px;font-size:20px;opacity:.5}
.step-no{font-size:11px;color:var(--accent-deep);font-weight:700;margin-bottom:12px}
.step-card h4{font-size:1.1rem;margin-bottom:8px}
.step-card p{color:var(--ink-dim);font-size:14px}

/* ── PIPELINE ── */
.pipeline-card{margin-top:36px;display:grid;grid-template-columns:1fr 1fr;gap:0;
  border:1px solid var(--border-2);border-radius:var(--radius);overflow:hidden;background:var(--surface)}
@media(max-width:760px){.pipeline-card{grid-template-columns:1fr}}
.pipeline-left{padding:36px}
.pipeline-right{padding:28px;background:var(--bg-2);border-left:1px solid var(--border)}
@media(max-width:760px){.pipeline-right{border-left:none;border-top:1px solid var(--border)}}
.pipe-row{display:flex;align-items:center;gap:10px;padding:10px 0;font-size:13px;
  border-bottom:1px dashed var(--border)}
.pipe-row:last-child{border:none}
.pipe-tool{font-size:12px;color:var(--ink-faint);width:88px;flex-shrink:0}
.pipe-arrow{color:var(--ink-faint);font-size:12px}
.pipe-desc{flex:1;color:var(--ink);font-size:13.5px}
.pipe-check{color:var(--accent-deep);font-weight:700;font-size:15px}

/* ── FEATURES ── */
.features-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:860px){.features-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.features-grid{grid-template-columns:1fr}}
.feat-card{padding:24px;border:1px solid var(--border);border-radius:var(--radius);background:var(--surface);
  transition:border-color .25s,transform .25s,background .2s}
.feat-card:hover{border-color:var(--accent-deep);transform:translateY(-4px);background:var(--surface-2)}
.feat-icon{width:42px;height:42px;border-radius:11px;background:var(--surface-2);
  border:1px solid var(--border-2);display:grid;place-items:center;font-size:19px;margin-bottom:15px}
.feat-card:hover .feat-icon{background:var(--accent);border-color:var(--accent)}
.feat-card h4{font-size:1.05rem;margin-bottom:7px}
.feat-card p{color:var(--ink-dim);font-size:13.5px}

/* ── COMPARISON ── */
.cmp{border:1px solid var(--border-2);border-radius:var(--radius);overflow:hidden}
.cmp-row{display:grid;grid-template-columns:1.7fr 1fr 1fr 1fr}
.cmp-row>div{padding:15px 17px;border-bottom:1px solid var(--border);font-size:14px}
.cmp-row:last-child>div{border-bottom:none}
.cmp-head>div{font-family:'Bricolage Grotesque';font-weight:700;font-size:14px;background:var(--surface-2)}
.cmp-head .cmp-us{color:var(--accent-deep)}
.cmp-row>div:first-child{text-align:left;color:var(--ink-dim);font-weight:500}
.cmp-row>div:not(:first-child){text-align:center}
.cmp-us{background:color-mix(in srgb,var(--accent) 7%,transparent)}
.cmp-yes{color:var(--accent-deep);font-weight:700}
@media(max-width:660px){.cmp-row{font-size:12px}.cmp-row>div{padding:11px 8px}}

/* ── PRICING ── */
.pricing-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;align-items:start}
@media(max-width:860px){.pricing-grid{grid-template-columns:1fr;max-width:400px;margin:0 auto}}
.plan-card{padding:30px;border:1px solid var(--border);border-radius:var(--radius);
  background:var(--surface);position:relative}
.plan-card.plan-featured{border-color:var(--accent);background:var(--surface-2);
  box-shadow:0 30px 70px -34px var(--accent-glow)}
.plan-popular{position:absolute;top:-12px;left:50%;transform:translateX(-50%);
  background:var(--accent);color:#0a0c0a;font-family:'JetBrains Mono';font-size:11px;
  font-weight:700;padding:4px 14px;border-radius:100px;white-space:nowrap}
.plan-name{font-family:'Bricolage Grotesque';font-size:1.25rem;font-weight:700}
.plan-price{font-family:'Bricolage Grotesque';font-weight:800;font-size:2.8rem;margin:12px 0 2px}
.plan-price span{font-size:.95rem;color:var(--ink-faint);font-weight:400}
.plan-desc{color:var(--ink-dim);font-size:13.5px;min-height:36px;margin-bottom:4px}
.plan-features{list-style:none;margin:20px 0;display:flex;flex-direction:column;gap:10px}
.plan-features li{font-size:14px;color:var(--ink-dim);display:flex;gap:9px;align-items:flex-start}
.plan-features li::before{content:"✓";color:var(--accent-deep);font-weight:700;flex-shrink:0}

/* ── TESTIMONIALS ── */
.tcards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
@media(max-width:860px){.tcards{grid-template-columns:1fr}}
.tcard{padding:24px;border:1px solid var(--border);border-radius:var(--radius);background:var(--surface)}
.tcard-stars{color:var(--accent);font-size:13px;letter-spacing:2px;margin-bottom:11px}
.tcard p{font-size:14.5px;color:var(--ink-dim);margin-bottom:17px}
.tcard-who{display:flex;align-items:center;gap:11px}
.tcard-av{width:37px;height:37px;border-radius:50%;background:var(--surface-2);
  border:1px solid var(--border-2);display:grid;place-items:center;
  font-family:'Bricolage Grotesque';font-weight:700;font-size:13px;color:var(--accent-deep);flex-shrink:0}
.tcard-who b{font-size:14px;display:block}
.tcard-who small{color:var(--ink-faint);font-size:12px}

/* ── FAQ ── */
.faq{max-width:740px;margin:0 auto}
.faq-item{border:1px solid var(--border);border-radius:14px;margin-bottom:11px;
  background:var(--surface);overflow:hidden}
.faq-q{padding:18px 22px;cursor:pointer;display:flex;justify-content:space-between;
  align-items:center;gap:16px;font-family:'Bricolage Grotesque';font-weight:600;font-size:1rem}
.faq-plus{font-family:'JetBrains Mono';font-size:17px;color:var(--accent-deep);
  transition:transform .3s;flex-shrink:0}
.faq-item.open .faq-plus{transform:rotate(45deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height .35s ease}
.faq-a p{padding:0 22px 19px;color:var(--ink-dim);font-size:14.5px}

/* ── CTA ── */
.cta-block{margin:0 24px;border-radius:28px;text-align:center;padding:72px 24px;
  border:1px solid var(--border-2);
  background:radial-gradient(circle at 50% 0%,var(--accent-glow),transparent 60%),var(--bg-2)}
</style>

<script>
/* rotating placeholder */
var phs=['https://yourwebsite.com','https://myshop.io','https://blog.example.com','https://portfolio.me'];
var pi=0,inp=document.getElementById('urlInput');
if(inp){setInterval(function(){pi=(pi+1)%phs.length;inp.setAttribute('placeholder',phs[pi]);},2700);}

/* URL bar → redirect to register with pre-fill */
if(inp){inp.addEventListener('keydown',function(e){
  if(e.key==='Enter'){window.location='register.php?url='+encodeURIComponent(inp.value);}
});}
document.querySelector('.url-bar .btn-primary').addEventListener('click',function(e){
  var v=document.getElementById('urlInput').value.trim();
  if(v){e.preventDefault();window.location='register.php?url='+encodeURIComponent(v);}
});

/* live build console */
var steps=[
  {t:'$ web2app build --url yourwebsite.com', c:''},
  {t:'→ Writing Android project files...',     c:'log-pend'},
  {t:'✓ AndroidManifest.xml · MainActivity.java',c:'log-ok'},
  {t:'→ Step 1/5: Compiling resources (aapt2)...',c:'log-pend'},
  {t:'✓ resources.arsc compiled',               c:'log-ok'},
  {t:'→ Step 3/5: Compiling Java (javac)...',   c:'log-pend'},
  {t:'✓ classes.dex generated (dx)',            c:'log-ok'},
  {t:'→ Step 5/5: Signing APK...',             c:'log-pend'},
  {t:'✓ output.apk  (17 KB) · V1+V2+V3 signed', c:'log-ok'},
  {t:'● Done in 28s — APK ready to install',    c:'log-ok'},
];
var con=document.getElementById('console'),prog=document.getElementById('consoleProg');
function runConsole(){
  if(!con)return;
  con.innerHTML='';var i=0;
  function tick(){
    if(i<steps.length){
      var s=steps[i],ln=document.createElement('div');
      ln.className='log-line';
      ln.innerHTML='<span class="'+(s.c||'')+'">'+s.t+'</span>';
      con.appendChild(ln);
      requestAnimationFrame(function(){ln.classList.add('show');});
      if(prog)prog.style.width=Math.round(((i+1)/steps.length)*100)+'%';
      i++;setTimeout(tick,i<2?650:900);
    }else{setTimeout(runConsole,3600);}
  }
  tick();
}
runConsole();

/* stat count-up */
var seen=new Set(),so=new IntersectionObserver(function(es){
  es.forEach(function(e){
    if(!e.isIntersecting||seen.has(e.target))return;
    seen.add(e.target);
    var el=e.target,end=+el.dataset.count,suf=el.dataset.suffix||'',cur=0,step=end/55;
    var t=setInterval(function(){cur+=step;if(cur>=end){cur=end;clearInterval(t);}
      el.textContent=Math.round(cur).toLocaleString()+suf;},22);
  });
},{threshold:.5});
document.querySelectorAll('[data-count]').forEach(function(el){so.observe(el);});

/* FAQ accordion */
document.querySelectorAll('.faq-item').forEach(function(item){
  item.querySelector('.faq-q').addEventListener('click',function(){
    var open=item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(function(i){
      i.classList.remove('open');i.querySelector('.faq-a').style.maxHeight=null;});
    if(!open){item.classList.add('open');
      item.querySelector('.faq-a').style.maxHeight=item.querySelector('.faq-a').scrollHeight+'px';}
  });
});
</script>

<?php pageFooter(); ?>
