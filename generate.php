<?php
require_once 'config.php'; require_once 'layout.php'; requireLogin();
$user=currentUser(); $appId=(int)($_GET['app_id']??0);
if(!$appId){flash('error','Invalid app ID.');redirect(APP_URL.'/dashboard.php');}
$stmt=db()->prepare('SELECT * FROM apps WHERE id=? AND user_id=?');
$stmt->execute([$appId,$user['id']]); $app=$stmt->fetch();
if(!$app){flash('error','App not found.');redirect(APP_URL.'/dashboard.php');}

if($app['status']==='generated'&&!empty($app['apk_path'])){ showResultPage($app,true); exit; }
if($app['status']==='failed'&&empty($_GET['retry'])){ showResultPage($app,false); exit; }

$buildDir=GENERATED_PATH.'build_'.$appId;
$statusFile=$buildDir.'/status';
$alreadyRunning=file_exists($statusFile)&&trim(file_get_contents($statusFile))===('building');
if(!$alreadyRunning) triggerBuild($app,$buildDir);
showBuildingPage($app);

function triggerBuild(array $app,string $buildDir):void{
  if(!is_dir($buildDir))mkdir($buildDir,0755,true);
  if($app['icon_path']&&file_exists(ROOT_PATH.'/'.$app['icon_path']))
    copy(ROOT_PATH.'/'.$app['icon_path'],$buildDir.'/icon_input');
  $config=json_encode(['app_name'=>$app['app_name'],'package_name'=>$app['package_name'],
    'website_url'=>$app['website_url'],'primary_color'=>$app['primary_color'],
    'version_code'=>1,'version_name'=>'1.0'],JSON_UNESCAPED_SLASHES);
  file_put_contents($buildDir.'/config.json',$config);
  db()->prepare('UPDATE apps SET status=? WHERE id=?')->execute(['building',$app['id']]);
  file_put_contents($buildDir.'/status','building');
  $script=escapeshellarg(ROOT_PATH.'/build-apk.sh');
  $id=escapeshellarg((string)$app['id']); $dir=escapeshellarg($buildDir);
  $cfg=escapeshellarg($config); $log=$buildDir.'/build.log';
  exec("nohup bash $script $id $dir $cfg >> ".escapeshellarg($log)." 2>&1 &");
}

function showBuildingPage(array $app):void{
  pageHeader('Building — '.e($app['app_name'])); bgLayers(); navBar(); ?>
<main class="page-wrap" style="max-width:760px">
  <a href="dashboard.php" class="back-link" style="display:inline-flex;align-items:center;gap:.4rem;color:var(--ink-dim);font-size:.88rem;margin-bottom:1.5rem">← Dashboard</a>

  <div style="text-align:center;padding:2.5rem 0 2rem">
    <div class="build-spinner-wrap">
      <div class="build-spinner-ring"></div>
      <div class="build-spinner-icon">⚙</div>
    </div>
    <h1 style="font-size:1.85rem;font-weight:800;margin:1.25rem 0 .5rem">Building your APK</h1>
    <p style="color:var(--ink-dim)">Compiling <strong style="color:var(--ink)"><?=e($app['app_name'])?></strong> for Android…</p>
  </div>

  <div class="card" style="overflow:hidden;margin-bottom:16px">
    <!-- App bar -->
    <div style="display:flex;align-items:center;gap:12px;padding:18px 22px;border-bottom:1px solid var(--border)">
      <div style="width:38px;height:38px;border-radius:9px;background:<?=e($app['primary_color'])?>;flex-shrink:0"></div>
      <div style="min-width:0">
        <div style="font-weight:700;font-size:.95rem"><?=e($app['app_name'])?></div>
        <div class="mono" style="font-size:.75rem;color:var(--ink-faint)"><?=e($app['package_name'])?></div>
      </div>
      <span class="tag tag-amber" id="statusBadge" style="margin-left:auto">⚙ Building</span>
    </div>
    <!-- Steps -->
    <div style="padding:18px 22px">
      <?php
      $steps=[['aapt2 compile','Compiling XML resources'],['aapt2 link','Linking resources + R.java'],
              ['javac','Compiling Java source'],['dx','Converting to DEX bytecode'],['apksigner','Signing APK']];
      foreach($steps as $i=>[$tool,$label]): ?>
      <div class="build-step" id="step<?=$i?>" style="display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px dashed var(--border)<?=$i===count($steps)-1?';border:none':''?>">
        <span class="step-ic" style="font-size:1rem;width:20px;text-align:center">⬜</span>
        <span class="mono" style="font-size:.78rem;color:var(--accent-deep);width:100px;flex-shrink:0"><?=$tool?></span>
        <span style="font-size:.88rem;color:var(--ink-dim)"><?=$label?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <!-- Log line -->
    <div style="padding:12px 22px;background:var(--bg-2);border-top:1px solid var(--border)">
      <div id="logLine" class="mono" style="font-size:.78rem;color:var(--ink-faint);min-height:1.4rem">Initializing…</div>
    </div>
    <!-- Progress bar -->
    <div class="progress-bar" style="border-radius:0;height:3px">
      <span class="progress-fill" id="buildProg" style="transition:width .6s ease"></span>
    </div>
  </div>

  <!-- Error box -->
  <div id="errorBox" class="card" style="display:none;border-color:rgba(255,80,60,.3);overflow:hidden">
    <div style="padding:18px 22px;border-bottom:1px solid rgba(255,80,60,.2)">
      <h3 style="color:#ff7066;font-size:1rem;font-weight:700;margin:0">⚠ Build Failed</h3>
    </div>
    <pre id="errorLog" style="padding:16px 22px;font-size:.74rem;color:#fca5a5;overflow:auto;max-height:220px;white-space:pre-wrap;margin:0;background:var(--bg-2)"></pre>
    <div style="padding:14px 22px;display:flex;gap:10px">
      <a href="generate.php?app_id=<?=(int)$app['id']?>&retry=1" class="btn btn-primary btn-sm">↺ Retry</a>
      <a href="dashboard.php" class="btn btn-ghost btn-sm">← Dashboard</a>
    </div>
  </div>
</main>
<style>
@keyframes spin{to{transform:rotate(360deg)}}
.build-spinner-wrap{position:relative;width:80px;height:80px;margin:0 auto}
.build-spinner-ring{position:absolute;inset:0;border-radius:50%;border:2px solid var(--border-2);border-top-color:var(--accent);animation:spin 1s linear infinite}
.build-spinner-icon{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:1.8rem;animation:spin 8s linear infinite reverse}
.step-done .step-ic{color:var(--accent-deep)}
.step-active .step-ic{animation:spin .9s linear infinite;display:inline-block}
</style>
<script>
var APP_ID=<?=(int)$app['id']?>;
var STEPS=['Step 1','Step 2','Step 3','Step 4','Step 5'];
var cur=-1;
function setStep(idx){
  if(idx<=cur)return; cur=idx;
  for(var i=0;i<5;i++){
    var el=document.getElementById('step'+i); if(!el)continue;
    var ic=el.querySelector('.step-ic');
    if(i<idx){ic.textContent='✅';el.classList.add('step-done');}
    else if(i===idx){ic.textContent='🔄';el.classList.add('step-active');}
  }
  document.getElementById('buildProg').style.width=Math.round(((idx+1)/5)*100)+'%';
}
async function poll(){
  try{
    var r=await fetch('build-status.php?app_id='+APP_ID),d=await r.json();
    var log=document.getElementById('logLine'),badge=document.getElementById('statusBadge');
    if(d.status==='building'){
      log.textContent=d.message||'Building…';
      STEPS.forEach(function(kw,i){if(d.message&&d.message.includes(kw))setStep(i);});
      setTimeout(poll,2400);
    }else if(d.status==='done'){
      for(var i=0;i<5;i++){var el=document.getElementById('step'+i);if(el){el.querySelector('.step-ic').textContent='✅';el.classList.add('step-done');}}
      document.getElementById('buildProg').style.width='100%';
      badge.textContent='✓ APK Ready'; badge.className='tag tag-green';
      log.textContent='✓ Build complete! Redirecting…';
      setTimeout(function(){window.location='generate.php?app_id='+APP_ID;},1100);
    }else if(d.status==='failed'){
      badge.textContent='✗ Failed'; badge.className='tag tag-red';
      document.getElementById('errorBox').style.display='block';
      document.getElementById('errorLog').textContent=d.log||d.message||'Unknown error';
      log.textContent='✗ '+(d.message||'Build failed');
      document.querySelector('.build-spinner-ring').style.borderTopColor='#ff7066';
    }
  }catch(e){setTimeout(poll,4000);}
}
poll();
</script>
<?php pageFooter(); }

function showResultPage(array $app,bool $success):void{
  pageHeader(($success?'APK Ready':'Build Failed').' — '.e($app['app_name'])); bgLayers(); navBar(); ?>
<main class="page-wrap" style="max-width:740px">
  <a href="dashboard.php" class="back-link" style="display:inline-flex;align-items:center;gap:.4rem;color:var(--ink-dim);font-size:.88rem;margin-bottom:1.5rem">← Dashboard</a>
<?php if($success): ?>
  <div style="text-align:center;padding:2rem 0 1.75rem">
    <div style="font-size:3.5rem;margin-bottom:1rem">🎉</div>
    <span class="eyebrow" style="justify-content:center">Build complete</span>
    <h1 style="font-size:2rem;font-weight:800;margin:14px 0 .5rem">Your APK is ready</h1>
    <p style="color:var(--ink-dim)">Signed with V1+V2+V3. Install on any Android 5.0+ phone.</p>
  </div>

  <!-- App info -->
  <div class="card" style="padding:20px;margin-bottom:14px;display:flex;gap:14px;align-items:center;flex-wrap:wrap">
    <div style="width:52px;height:52px;border-radius:13px;background:<?=e($app['primary_color'])?>;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-family:'Bricolage Grotesque';font-weight:800;font-size:22px;color:#0a0c0a">
      <?=strtoupper(substr($app['app_name'],0,1))?>
    </div>
    <div style="flex:1;min-width:0">
      <div style="font-weight:700;font-size:1.05rem"><?=e($app['app_name'])?></div>
      <div class="mono" style="font-size:.78rem;color:var(--ink-faint)"><?=e($app['package_name'])?></div>
      <div style="font-size:.82rem;color:var(--ink-dim);margin-top:2px;word-break:break-all"><?=e($app['website_url'])?></div>
    </div>
    <span class="tag tag-green">✓ Signed APK</span>
  </div>

  <!-- Download card -->
  <div class="card" style="padding:28px;text-align:center;border-color:rgba(205,249,74,.25);margin-bottom:14px;position:relative;overflow:hidden">
    <div style="position:absolute;inset:0;background:radial-gradient(circle at 50% 0%,var(--accent-glow),transparent 65%);pointer-events:none"></div>
    <div style="font-size:2.5rem;margin-bottom:.75rem">⬇️</div>
    <h2 style="font-size:1.15rem;font-weight:700;margin:0 0 .4rem">Download your signed APK</h2>
    <p style="color:var(--ink-dim);font-size:.9rem;margin:0 0 1.5rem">Ready to install · V1+V2+V3 signed · Android 5.0+</p>
    <a href="download.php?id=<?=(int)$app['id']?>" class="btn btn-primary" style="font-size:1rem;padding:14px 32px">
      📲 Download APK
    </a>
    <p style="color:var(--ink-faint);font-size:.78rem;margin:.9rem 0 .5rem">Or scan QR to install directly on your phone</p>
    <div id="qrcode" style="margin:.75rem auto;width:fit-content;padding:.75rem;background:#fff;border-radius:.75rem;display:inline-block"></div>
  </div>

  <!-- Install steps -->
  <div class="card" style="padding:22px;margin-bottom:14px">
    <h3 style="font-size:.95rem;font-weight:700;margin:0 0 16px">📲 How to install on your phone</h3>
    <?php
    $steps=[
      ['1','Download the APK','Tap the button above, or scan the QR code on your Android device.'],
      ['2','Allow unknown sources','Settings → Security → Install unknown apps → allow for your browser or Files app.'],
      ['3','Open & install','Tap the downloaded .apk file. Tap Install. Tap Open.'],
    ];
    foreach($steps as [$n,$t,$d]): ?>
    <div style="display:flex;gap:12px;align-items:flex-start;margin-bottom:14px<?=$n==='3'?';margin-bottom:0':''?>">
      <div style="width:26px;height:26px;border-radius:50%;background:rgba(205,249,74,.12);border:1px solid rgba(205,249,74,.25);display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono';font-size:.78rem;font-weight:700;color:var(--accent-deep);flex-shrink:0"><?=$n?></div>
      <div>
        <div style="font-weight:600;font-size:.9rem"><?=$t?></div>
        <div style="color:var(--ink-dim);font-size:.84rem"><?=$d?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:flex;gap:10px;flex-wrap:wrap">
    <a href="create-app.php" class="btn btn-primary btn-sm">+ Build Another App</a>
    <a href="dashboard.php" class="btn btn-ghost btn-sm">← Dashboard</a>
  </div>

<?php else: ?>
  <div style="text-align:center;padding:3rem 0 2rem">
    <div style="font-size:3rem;margin-bottom:1rem">⚠️</div>
    <h1 style="font-size:1.75rem;font-weight:800">Build Failed</h1>
    <p style="color:var(--ink-dim);margin:.5rem 0 1.5rem">Check <a href="diagnostics.php" style="color:var(--accent-deep)">diagnostics</a> to verify build tools are installed.</p>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap">
      <a href="generate.php?app_id=<?=(int)$app['id']?>&retry=1" class="btn btn-primary">↺ Retry Build</a>
      <a href="diagnostics.php" class="btn btn-ghost">🩺 Diagnostics</a>
    </div>
  </div>
<?php endif; ?>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
var qrEl=document.getElementById('qrcode');
if(qrEl){new QRCode(qrEl,{text:'<?=e(APP_URL.'/download.php?id='.(int)$app['id'])?>',width:148,height:148,colorDark:'#000',colorLight:'#ffffff'});}
</script>
<?php pageFooter(); }
