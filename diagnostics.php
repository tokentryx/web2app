<?php
require_once 'config.php'; require_once 'layout.php'; requireLogin();
$tools=buildToolsStatus(); $allOk=buildToolsAvailable();
$testResult=null;
if(isset($_GET['test'])&&$_GET['test']==='1'){
  $bd=sys_get_temp_dir().'/web2app_test_'.time(); mkdir($bd,0755,true);
  $cfg=json_encode(['app_name'=>'DiagTest','package_name'=>'com.web2app.diagtest',
    'website_url'=>'https://example.com','primary_color'=>'#cdf94a','version_code'=>1,'version_name'=>'1.0']);
  file_put_contents($bd.'/config.json',$cfg); file_put_contents($bd.'/status','building');
  $script=escapeshellarg(ROOT_PATH.'/build-apk.sh'); $dir=escapeshellarg($bd); $c=escapeshellarg($cfg);
  $log=$bd.'/build.log';
  exec("bash $script test $dir $c > ".escapeshellarg($log)." 2>&1",$out,$code);
  $logC=file_exists($log)?file_get_contents($log):'No log';
  $ok=file_exists($bd.'/output.apk')||(trim(file_get_contents($bd.'/status'))===('done'));
  exec('rm -rf '.escapeshellarg($bd));
  $testResult=['success'=>$ok,'log'=>$logC,'code'=>$code];
}
pageHeader('Diagnostics'); bgLayers(); navBar();
?>
<main class="page-wrap" style="max-width:900px">
  <a href="dashboard.php" class="back-link" style="display:inline-flex;align-items:center;gap:.4rem;color:var(--ink-dim);font-size:.88rem;margin-bottom:1.5rem">← Dashboard</a>

  <div class="page-head" style="margin-bottom:2rem">
    <span class="eyebrow">Server Health</span>
    <h1 style="font-size:1.9rem;font-weight:800;margin:12px 0 6px">Build Diagnostics</h1>
    <p style="color:var(--ink-dim)">Verify that all APK compilation tools are correctly installed and working.</p>
  </div>

  <!-- Overall status -->
  <div class="card diag-status <?=$allOk?'diag-ok':'diag-fail'?>" style="padding:22px;margin-bottom:20px">
    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
      <div style="font-size:2.5rem;line-height:1"><?=$allOk?'✅':'❌'?></div>
      <div style="flex:1;min-width:200px">
        <div style="font-weight:700;font-size:1.05rem;color:<?=$allOk?'var(--accent-deep)':'#ff7066'?>">
          <?=$allOk?'All build tools ready — real APK compilation available':'Some tools missing — builds will fail'?>
        </div>
        <p style="color:var(--ink-dim);font-size:.88rem;margin:.3rem 0 0">
          <?php if(!$allOk): ?>
            Run <code class="mono" style="background:var(--surface-2);padding:.15rem .5rem;border-radius:.4rem">sudo bash server-setup.sh</code> on your VPS to auto-install everything.
          <?php else: ?>
            Your server is fully configured. Click "Run Test Build" to confirm end-to-end.
          <?php endif; ?>
        </p>
      </div>
      <?php if($allOk): ?>
      <a href="diagnostics.php?test=1" class="btn btn-primary btn-sm">▶ Run Test Build</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="diag-grid">
    <!-- Tool checklist -->
    <div class="card" style="padding:0;overflow:hidden">
      <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
        <h2 style="font-size:.95rem;font-weight:700;margin:0">🔧 Build Tool Status</h2>
      </div>
      <div style="padding:12px 16px;display:flex;flex-direction:column;gap:8px">
        <?php foreach($tools as $name=>$info): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 12px;background:var(--surface-2);border-radius:9px;gap:10px;flex-wrap:wrap">
          <div style="display:flex;align-items:center;gap:8px">
            <span><?=$info['ok']?'✅':'❌'?></span>
            <code class="mono" style="font-size:.82rem;color:<?=$info['ok']?'var(--accent-deep)':'#ff7066'?>"><?=e($name)?></code>
          </div>
          <div class="mono" style="font-size:.72rem;color:var(--ink-faint);word-break:break-all;text-align:right">
            <?=$info['path']?e($info['path']):'<span style="color:#ff7066">NOT FOUND</span>'?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- PHP environment -->
    <div class="card" style="padding:0;overflow:hidden">
      <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
        <h2 style="font-size:.95rem;font-weight:700;margin:0">🐘 PHP Environment</h2>
      </div>
      <div style="padding:12px 16px;display:grid;grid-template-columns:1fr 1fr;gap:8px">
        <?php
        $phpChecks=[
          'PHP Version'       =>PHP_VERSION.(version_compare(PHP_VERSION,'7.4','>=')?' ✅':' ❌ needs 7.4+'),
          'ZipArchive'        =>class_exists('ZipArchive')?'✅ enabled':'❌ php-zip missing',
          'PDO MySQL'         =>extension_loaded('pdo_mysql')?'✅ enabled':'❌ php-mysql missing',
          'exec() allowed'    =>!in_array('exec',explode(',',ini_get('disable_functions')))?'✅ yes':'❌ disabled',
          'GD / Images'       =>extension_loaded('gd')?'✅ enabled':'⚠ optional',
          'cURL'              =>extension_loaded('curl')?'✅ enabled':'⚠ optional (Stripe)',
          '/generated/ write' =>is_writable(GENERATED_PATH)?'✅ writable':'❌ not writable',
          '/uploads/ write'   =>is_writable(UPLOAD_PATH)?'✅ writable':'❌ not writable',
          'upload_max'        =>ini_get('upload_max_filesize'),
          'max_exec_time'     =>ini_get('max_execution_time').'s',
        ];
        foreach($phpChecks as $k=>$v): ?>
        <div style="background:var(--surface-2);padding:.6rem .8rem;border-radius:.5rem">
          <div style="color:var(--ink-faint);font-size:.7rem;margin-bottom:.15rem"><?=e($k)?></div>
          <div style="font-size:.82rem"><?=e($v)?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Test result -->
  <?php if($testResult!==null): ?>
  <div class="card" style="margin-top:20px;overflow:hidden;border-color:<?=$testResult['success']?'rgba(205,249,74,.25)':'rgba(255,80,60,.3)'?>">
    <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
      <h2 style="font-size:.95rem;font-weight:700;margin:0;color:<?=$testResult['success']?'var(--accent-deep)':'#ff7066'?>">
        <?=$testResult['success']?'✅ Test Build Passed':'❌ Test Build Failed'?>
      </h2>
    </div>
    <pre style="padding:16px 20px;font-size:.74rem;line-height:1.75;color:<?=$testResult['success']?'var(--ink-dim)':'#fca5a5'?>;overflow:auto;max-height:280px;white-space:pre-wrap;margin:0;background:var(--bg-2)"><?=e($testResult['log'])?></pre>
  </div>
  <?php endif; ?>

  <!-- Fix guide -->
  <?php if(!$allOk): ?>
  <div class="card" style="margin-top:20px;padding:22px">
    <h2 style="font-size:.95rem;font-weight:700;margin:0 0 14px">🛠 How to Fix</h2>
    <p style="color:var(--ink-dim);font-size:.88rem;margin-bottom:12px"><strong style="color:var(--ink)">Option 1 — Automated (recommended):</strong></p>
    <div class="mono" style="background:var(--bg-2);border:1px solid var(--border);border-radius:10px;padding:14px 16px;font-size:.78rem;color:#93c5fd;line-height:2;margin-bottom:16px">
      sudo bash /var/www/web2app/server-setup.sh
    </div>
    <p style="color:var(--ink-dim);font-size:.88rem;margin-bottom:8px"><strong style="color:var(--ink)">Option 2 — Manual (Ubuntu/Debian):</strong></p>
    <div class="mono" style="background:var(--bg-2);border:1px solid var(--border);border-radius:10px;padding:14px 16px;font-size:.78rem;color:#93c5fd;line-height:2">
      sudo apt-get install openjdk-17-jdk-headless android-sdk android-sdk-build-tools dalvik-exchange<br>
      # Place android.jar in: <?=e(ROOT_PATH)?>/sdk/android.jar<br>
      # See INSTALL.txt for keystore generation
    </div>
  </div>
  <?php endif; ?>
</main>
<style>
.diag-status.diag-ok{border-color:rgba(205,249,74,.25)}
.diag-status.diag-fail{border-color:rgba(255,80,60,.3)}
.diag-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:760px){.diag-grid{grid-template-columns:1fr}}
</style>
<?php pageFooter(); ?>
