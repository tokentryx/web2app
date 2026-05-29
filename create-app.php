<?php
require_once 'config.php'; require_once 'layout.php'; requireLogin();
$user=currentUser();
if(!canCreateApp($user)){ flash('error','Plan limit reached. Upgrade to Pro for unlimited apps.'); redirect(APP_URL.'/dashboard.php'); }
$errors=[]; $v=['app_name'=>'','website_url'=>$_GET['url']??'','package_name'=>'','primary_color'=>'#cdf94a'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  verifyCsrf();
  $v['app_name']=trim($_POST['app_name']??''); $v['website_url']=trim($_POST['website_url']??'');
  $v['package_name']=trim($_POST['package_name']??''); $v['primary_color']=trim($_POST['primary_color']??'#cdf94a');
  if(empty($v['app_name']))$errors[]='App name is required.';
  elseif(strlen($v['app_name'])>150)$errors[]='App name too long (max 150 chars).';
  if(empty($v['website_url']))$errors[]='Website URL is required.';
  elseif(!filter_var($v['website_url'],FILTER_VALIDATE_URL))$errors[]='Enter a valid URL (include https://).';
  if(empty($v['package_name']))$errors[]='Package name is required.';
  elseif(!preg_match('/^[a-z][a-z0-9_]*(\.[a-z][a-z0-9_]*){1,}$/',$v['package_name']))
    $errors[]='Package name must be like: com.example.myapp (lowercase, dots only)';
  if(!preg_match('/^#[0-9A-Fa-f]{6}$/',$v['primary_color']))$v['primary_color']='#cdf94a';
  $iconPath=null;
  if(!empty($_FILES['icon']['name'])){
    $file=$_FILES['icon']; $finfo=new finfo(FILEINFO_MIME_TYPE); $mime=$finfo->file($file['tmp_name']);
    if(!in_array($mime,['image/png','image/jpeg','image/gif','image/webp'],true))$errors[]='Icon must be PNG, JPG, GIF or WebP.';
    elseif($file['size']>2*1024*1024)$errors[]='Icon must be under 2 MB.';
    else{
      if(!is_dir(UPLOAD_PATH))mkdir(UPLOAD_PATH,0755,true);
      $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
      $fname=uniqid('icon_',true).'.'.$ext;
      if(move_uploaded_file($file['tmp_name'],UPLOAD_PATH.$fname))$iconPath='uploads/icons/'.$fname;
      else $errors[]='Failed to save icon. Check folder permissions.';
    }
  }
  if(!$errors){
    $stmt=db()->prepare('INSERT INTO apps (user_id,app_name,website_url,package_name,primary_color,icon_path) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$user['id'],$v['app_name'],$v['website_url'],$v['package_name'],$v['primary_color'],$iconPath]);
    $appId=(int)db()->lastInsertId();
    db()->prepare('INSERT INTO generation_log (user_id,app_id,action,ip_address) VALUES (?,?,?,?)')->execute([$user['id'],$appId,'app_created',$_SERVER['REMOTE_ADDR']??'']);
    redirect(APP_URL.'/generate.php?app_id='.$appId);
  }
}
pageHeader('New App Project'); bgLayers(); navBar();
?>
<main class="page-wrap">
  <div class="page-back"><a href="dashboard.php" class="back-link">← Back to Dashboard</a></div>

  <div class="page-head">
    <span class="eyebrow">New Project</span>
    <h1 style="font-size:1.9rem;font-weight:800;margin:12px 0 6px">Configure your app</h1>
    <p style="color:var(--ink-dim);font-size:.95rem">Fill in the details below. We'll compile a signed APK ready to install on any Android phone.</p>
  </div>

  <div class="form-layout">
    <!-- FORM -->
    <div class="form-main card" style="padding:0;overflow:hidden">
      <?php if($errors): ?>
      <div style="padding:20px 28px 0">
        <div class="flash flash-error">
          <span class="flash-icon">✕</span>
          <div><?=implode('<br>',array_map('e',$errors))?></div>
        </div>
      </div>
      <?php endif; ?>
      <form method="POST" enctype="multipart/form-data" id="appForm">
        <input type="hidden" name="<?=CSRF_TOKEN_NAME?>" value="<?=e(csrfToken())?>">

        <div class="form-section">
          <div class="form-section-label mono">01 — Website</div>
          <div class="field-group">
            <label class="field-label">Website URL <span class="req">*</span></label>
            <div class="field-icon-wrap">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/>
              </svg>
              <input type="url" name="website_url" class="field field-with-icon" id="urlInput"
                     value="<?=e($v['website_url'])?>" placeholder="https://yourwebsite.com" required>
            </div>
            <p class="field-hint">The URL that loads in your app's WebView. Must be publicly accessible.</p>
          </div>
        </div>

        <div class="form-section">
          <div class="form-section-label mono">02 — Identity</div>
          <div class="form-grid2">
            <div class="field-group">
              <label class="field-label">App Name <span class="req">*</span></label>
              <input type="text" name="app_name" class="field" id="nameInput"
                     value="<?=e($v['app_name'])?>" placeholder="My Awesome App" maxlength="150" required>
            </div>
            <div class="field-group">
              <label class="field-label">Package Name <span class="req">*</span></label>
              <input type="text" name="package_name" class="field mono" id="pkgInput"
                     value="<?=e($v['package_name'])?>" placeholder="com.example.myapp" required>
              <p class="field-hint">Lowercase letters, dots. E.g. <span class="mono" style="color:var(--accent-deep)">com.acme.store</span></p>
            </div>
          </div>
        </div>

        <div class="form-section">
          <div class="form-section-label mono">03 — Branding</div>
          <div class="form-grid2">
            <div class="field-group">
              <label class="field-label">Accent / Splash Color</label>
              <div class="color-row">
                <input type="color" name="primary_color" id="colorPicker"
                       value="<?=e($v['primary_color'])?>" class="color-swatch">
                <input type="text" id="colorHex" class="field mono"
                       value="<?=e($v['primary_color'])?>" placeholder="#cdf94a" maxlength="7" readonly>
              </div>
            </div>
            <div class="field-group">
              <label class="field-label">App Icon <span style="font-weight:400;color:var(--ink-faint)">(PNG · max 2 MB · optional)</span></label>
              <div class="file-drop" id="fileDrop">
                <input type="file" name="icon" id="iconFile" accept="image/png,image/jpeg,image/gif,image/webp" class="file-input">
                <div class="file-drop-inner" id="fileDropInner">
                  <span style="font-size:1.5rem">🖼</span>
                  <span style="color:var(--ink-dim);font-size:.88rem">Drop icon here or <u>browse</u></span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary" style="padding:14px 32px;font-size:1rem">
            ⚙ Generate &amp; Build APK →
          </button>
          <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </div>

    <!-- LIVE PREVIEW -->
    <div class="preview-col">
      <div class="preview-label mono">Live Preview</div>

      <!-- Phone -->
      <div class="preview-phone-wrap">
        <div class="mini-phone">
          <div class="mini-notch"></div>
          <div class="mini-screen">
            <div class="mini-top">
              <div class="mini-logo" id="prevLogo" style="background:<?=e($v['primary_color'])?>">
                <?=($v['app_name']?strtoupper(substr($v['app_name'],0,1)):'W')?>
              </div>
              <div class="mini-app-name" id="prevName"><?=($v['app_name']?:APP_NAME)?></div>
              <div class="mini-url" id="prevUrl"><?=($v['website_url']?parse_url($v['website_url'],PHP_URL_HOST):'yourwebsite.com')?></div>
            </div>
            <div style="margin:8px 10px 0;padding:9px;border-radius:9px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07)">
              <div style="height:5px;border-radius:3px;background:rgba(255,255,255,.1);margin-bottom:5px;width:90%"></div>
              <div style="height:5px;border-radius:3px;background:rgba(255,255,255,.07);width:60%"></div>
            </div>
            <div class="mini-nav" id="prevNav" style="background:color-mix(in srgb,<?=e($v['primary_color'])?> 15%,rgba(255,255,255,.03))">
              <i style="background:<?=e($v['primary_color'])?>"></i><i></i><i></i><i></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Package name preview -->
      <div class="preview-meta card" style="padding:16px">
        <div class="preview-row">
          <span class="preview-key mono">app_name</span>
          <span id="prevMetaName" class="preview-val"><?=e($v['app_name']?:APP_NAME)?></span>
        </div>
        <div class="preview-row">
          <span class="preview-key mono">package</span>
          <span id="prevMetaPkg" class="preview-val mono" style="font-size:.78rem;color:var(--accent-deep)"><?=e($v['package_name']?:'com.example.app')?></span>
        </div>
        <div class="preview-row">
          <span class="preview-key mono">color</span>
          <span id="prevMetaColor" class="preview-val mono"><?=e($v['primary_color'])?></span>
        </div>
        <div class="preview-row" style="border:none">
          <span class="preview-key mono">output</span>
          <span class="preview-val" style="color:var(--accent-deep)">Signed APK · V1+V2+V3</span>
        </div>
      </div>

      <!-- Build info -->
      <div class="build-info">
        <div class="build-info-row"><span class="build-dot"></span>javac → dx → aapt2 → zipalign → apksigner</div>
        <div class="build-info-row"><span class="build-dot"></span>Build time ~30 seconds</div>
        <div class="build-info-row"><span class="build-dot"></span>Installs on Android 5.0+</div>
      </div>
    </div>
  </div>
</main>

<style>
.page-wrap{max-width:1060px;margin:0 auto;padding:2.5rem 1.5rem}
.page-back{margin-bottom:1.25rem}
.back-link{color:var(--ink-dim);font-size:.88rem;display:inline-flex;align-items:center;gap:.4rem;transition:color .2s}
.back-link:hover{color:var(--ink)}
.page-head{margin-bottom:2rem}
.form-layout{display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start}
@media(max-width:900px){.form-layout{grid-template-columns:1fr}}
.form-section{padding:22px 28px;border-bottom:1px solid var(--border)}
.form-section:last-of-type{border-bottom:none}
.form-section-label{font-size:11px;font-weight:700;color:var(--accent-deep);letter-spacing:.1em;text-transform:uppercase;margin-bottom:16px}
.form-grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:600px){.form-grid2{grid-template-columns:1fr}}
.form-actions{padding:20px 28px;background:var(--surface-2);border-top:1px solid var(--border);display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.field-icon-wrap{position:relative}
.field-icon-wrap svg{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:var(--ink-faint);pointer-events:none}
.field-with-icon{padding-left:38px}
.field-hint{color:var(--ink-faint);font-size:.78rem;margin-top:.4rem}
.req{color:var(--accent-deep)}
.color-row{display:flex;gap:10px;align-items:center}
.color-swatch{width:46px;height:44px;border-radius:10px;border:1px solid var(--border-2);padding:0;cursor:pointer;background:none}
.file-drop{position:relative;border:1px dashed var(--border-2);border-radius:10px;cursor:pointer;transition:border-color .2s}
.file-drop:hover{border-color:var(--accent-deep)}
.file-input{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%}
.file-drop-inner{padding:18px;display:flex;flex-direction:column;align-items:center;gap:6px;text-align:center;pointer-events:none}

/* preview */
.preview-col{display:flex;flex-direction:column;gap:14px;position:sticky;top:90px}
.preview-label{font-size:11px;font-weight:700;color:var(--ink-faint);letter-spacing:.12em;text-transform:uppercase;margin-bottom:4px}
.preview-phone-wrap{display:flex;justify-content:center}
.mini-phone{width:160px;height:310px;border-radius:26px;background:var(--bg-2);border:1px solid var(--border-2);padding:7px;
  box-shadow:0 20px 50px -20px rgba(0,0,0,.7)}
.mini-notch{width:48px;height:12px;background:var(--bg);border-radius:0 0 8px 8px;margin:0 auto;position:relative;z-index:2}
.mini-screen{width:100%;height:calc(100% - 12px);border-radius:20px;overflow:hidden;background:linear-gradient(180deg,var(--bg-2),#0a0c0a);position:relative}
.mini-top{padding:14px 10px 8px;text-align:center}
.mini-logo{width:36px;height:36px;border-radius:9px;margin:0 auto;display:grid;place-items:center;
  color:#0a0c0a;font-family:'Bricolage Grotesque';font-weight:800;font-size:16px}
.mini-app-name{font-family:'Bricolage Grotesque';font-size:10px;margin-top:7px;color:#f3f5ec;font-weight:700}
.mini-url{font-family:'JetBrains Mono';font-size:7px;color:#6a6f60;margin-top:2px}
.mini-nav{position:absolute;bottom:0;left:0;right:0;height:36px;border-top:1px solid rgba(255,255,255,.08);
  display:flex;justify-content:space-around;align-items:center}
.mini-nav i{width:14px;height:14px;border-radius:4px;background:rgba(255,255,255,.12)}
.preview-meta{background:var(--surface)}
.preview-row{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:8px 0;
  border-bottom:1px dashed var(--border);font-size:.82rem}
.preview-key{color:var(--ink-faint);font-size:.72rem;flex-shrink:0}
.preview-val{text-align:right;word-break:break-all;font-weight:500}
.build-info{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:14px}
.build-info-row{display:flex;align-items:center;gap:8px;font-size:.78rem;color:var(--ink-dim);padding:3px 0}
.build-dot{width:5px;height:5px;border-radius:50%;background:var(--accent);flex-shrink:0}
</style>

<script>
var nameI=document.getElementById('nameInput'),pkgI=document.getElementById('pkgInput'),
    urlI=document.getElementById('urlInput'),colorP=document.getElementById('colorPicker'),
    colorH=document.getElementById('colorHex');
var prevLogo=document.getElementById('prevLogo'),prevName=document.getElementById('prevName'),
    prevUrl=document.getElementById('prevUrl'),prevNav=document.getElementById('prevNav'),
    prevMetaName=document.getElementById('prevMetaName'),prevMetaPkg=document.getElementById('prevMetaPkg'),
    prevMetaColor=document.getElementById('prevMetaColor');

function setColor(c){
  prevLogo.style.background=c; prevMetaColor.textContent=c;
  prevNav.style.background='color-mix(in srgb,'+c+' 15%,rgba(255,255,255,.03))';
  prevNav.querySelector('i').style.background=c; colorH.value=c;
}
nameI.addEventListener('input',function(){
  var v=nameI.value;
  prevName.textContent=v||'<?=APP_NAME?>';
  prevLogo.textContent=v?v.trim().charAt(0).toUpperCase():'W';
  prevMetaName.textContent=v||'App Name';
  if(!pkgI.value&&v){
    var slug=v.toLowerCase().replace(/[^a-z0-9]/g,'');
    pkgI.value='com.app.'+slug; prevMetaPkg.textContent='com.app.'+slug;
  }
});
urlI.addEventListener('input',function(){
  try{ var h=new URL(urlI.value).hostname; prevUrl.textContent=h; }
  catch(e){ prevUrl.textContent=urlI.value||'yourwebsite.com'; }
});
pkgI.addEventListener('input',function(){ prevMetaPkg.textContent=pkgI.value||'com.example.app'; });
colorP.addEventListener('input',function(){ setColor(colorP.value); });
document.getElementById('iconFile').addEventListener('change',function(e){
  if(e.target.files[0]){
    var r=new FileReader();
    r.onload=function(ev){
      prevLogo.style.backgroundImage='url('+ev.target.result+')';
      prevLogo.style.backgroundSize='cover'; prevLogo.textContent='';
    };
    r.readAsDataURL(e.target.files[0]);
    document.getElementById('fileDropInner').innerHTML='<span style="font-size:1.2rem">✅</span><span style="color:var(--ink-dim);font-size:.82rem">'+e.target.files[0].name+'</span>';
  }
});
</script>
<?php pageFooter(); ?>
