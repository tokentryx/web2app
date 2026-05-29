<?php
require_once 'config.php'; require_once 'layout.php'; requireLogin();
$user=currentUser(); $flash=renderFlash();
$stmt=db()->prepare('SELECT * FROM apps WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([$user['id']]); $apps=$stmt->fetchAll();
$appCount=count($apps); $limit=$user['plan']==='pro'?PRO_APP_LIMIT:FREE_APP_LIMIT;
$canCreate=$appCount<$limit;
$built=count(array_filter($apps,fn($a)=>$a['status']==='generated'));
$building=count(array_filter($apps,fn($a)=>$a['status']==='building'));
pageHeader('Dashboard'); bgLayers(); navBar();
?>
<main class="dash-wrap">
  <?=$flash?>

  <!-- HEADER -->
  <div class="dash-head">
    <div>
      <h1 style="font-size:1.75rem;font-weight:800;margin:0 0 .3rem">My Apps</h1>
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <span style="color:var(--ink-dim);font-size:.9rem"><?=$appCount?> / <?=$limit>=PRO_APP_LIMIT?'∞':$limit?> used</span>
        <span class="tag <?=$user['plan']==='pro'?'tag-green':'tag-blue?'"><?=strtoupper(e($user['plan']))?></span>
      </div>
    </div>
    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
      <a href="diagnostics.php" class="btn btn-ghost btn-sm">🩺 Diagnostics</a>
      <?php if($canCreate): ?>
        <a href="create-app.php" class="btn btn-primary">+ New App</a>
      <?php else: ?>
        <a href="index.php#pricing" class="btn btn-primary">⬆ Upgrade</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- STATS STRIP -->
  <div class="dash-stats">
    <?php foreach([
      ['📱','Total Apps',$appCount],['✅','Built APKs',$built],
      ['⚙️','Building',$building],['💎','Plan',ucfirst($user['plan'])]
    ] as [$ic,$lb,$vl]): ?>
    <div class="dash-stat">
      <div class="dash-stat-icon"><?=$ic?></div>
      <div class="dash-stat-val"><?=e((string)$vl)?></div>
      <div class="dash-stat-lbl"><?=e($lb)?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- APP CARDS -->
  <?php if(!$apps): ?>
  <div class="empty-state">
    <div class="empty-icon">📱</div>
    <h2>No apps yet</h2>
    <p>Build your first signed Android APK — no coding, no Android Studio.</p>
    <a href="create-app.php" class="btn btn-primary" style="margin-top:.5rem">+ Create Your First App</a>
  </div>
  <?php else: ?>
  <div class="app-grid">
    <?php foreach($apps as $app):
      $status=$app['status'];
      $tagClass=match($status){'generated'=>'tag-green','building'=>'tag-amber','failed'=>'tag-red',default=>'tag-blue'};
      $tagText=match($status){'generated'=>'✓ APK Ready','building'=>'⚙ Building…','failed'=>'✗ Failed',default=>'Pending'};
    ?>
    <div class="app-card" <?=$status==='building'?'id="app-card-'.$app['id'].'"':''?>>
      <div class="app-card-top">
        <div class="app-swatch" style="background:<?=e($app['primary_color'])?>"></div>
        <div style="min-width:0">
          <div class="app-card-name"><?=e($app['app_name'])?></div>
          <div class="app-card-pkg mono"><?=e($app['package_name'])?></div>
        </div>
      </div>
      <div class="app-card-url mono">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0;opacity:.5"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>
        <?=e($app['website_url'])?>
      </div>
      <div class="app-card-foot">
        <span class="tag <?=$tagClass?>" <?=$status==='building'?'id="badge-'.$app['id'].'"':''?>>
          <?=$tagText?>
        </span>
        <span style="color:var(--ink-faint);font-size:.78rem"><?=date('M j, Y',strtotime($app['created_at']))?></span>
      </div>
      <?php if($status==='generated'&&$app['apk_path']): ?>
        <a href="download.php?id=<?=(int)$app['id']?>" class="btn btn-primary" style="justify-content:center;width:100%">
          📲 Download APK
        </a>
      <?php elseif($status==='building'): ?>
        <button class="btn btn-ghost" id="btn-<?=$app['id']?>" disabled style="justify-content:center;width:100%">
          <span style="display:inline-block;animation:spin .9s linear infinite">⚙</span>&nbsp;Building…
        </button>
      <?php elseif($status==='failed'): ?>
        <a href="generate.php?app_id=<?=(int)$app['id']?>&retry=1" class="btn btn-danger" style="justify-content:center;width:100%">
          ↺ Retry Build
        </a>
      <?php else: ?>
        <a href="generate.php?app_id=<?=(int)$app['id']?>" class="btn btn-primary" style="justify-content:center;width:100%">
          ⚙ Build APK
        </a>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <?php if(!$canCreate&&$user['plan']==='free'): ?>
  <div class="upgrade-bar">
    <div>
      <strong>Unlock unlimited apps with Pro</strong>
      <p>$9/month — generate as many apps as you need.</p>
    </div>
    <a href="index.php#pricing" class="btn btn-primary btn-sm">Upgrade to Pro →</a>
  </div>
  <?php endif; ?>
</main>

<style>
.dash-wrap{max-width:1100px;margin:0 auto;padding:2.5rem 1.5rem}
.dash-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;margin-bottom:2rem}
.dash-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:2rem}
.dash-stat{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);
  padding:20px 18px;text-align:center}
.dash-stat-icon{font-size:1.4rem;margin-bottom:.4rem}
.dash-stat-val{font-family:'Bricolage Grotesque';font-weight:800;font-size:1.6rem;color:var(--accent-deep)}
.dash-stat-lbl{color:var(--ink-dim);font-size:.8rem;margin-top:.1rem}
.app-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:14px}
.app-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);
  padding:20px;display:flex;flex-direction:column;gap:12px;
  transition:border-color .2s,transform .2s}
.app-card:hover{border-color:var(--border-2);transform:translateY(-2px)}
.app-card-top{display:flex;align-items:center;gap:12px}
.app-swatch{width:42px;height:42px;border-radius:10px;flex-shrink:0}
.app-card-name{font-weight:700;font-size:.97rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.app-card-pkg{font-size:.76rem;color:var(--ink-faint);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.app-card-url{display:flex;align-items:center;gap:6px;background:var(--surface-2);border-radius:8px;
  padding:.45rem .7rem;font-size:.76rem;color:var(--ink-dim);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.app-card-foot{display:flex;justify-content:space-between;align-items:center}
.empty-state{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);
  padding:4rem;text-align:center}
.empty-icon{font-size:3rem;margin-bottom:1rem}
.empty-state h2{font-size:1.3rem;margin-bottom:.5rem}
.empty-state p{color:var(--ink-dim)}
.upgrade-bar{margin-top:2rem;background:var(--surface);border:1px solid rgba(205,249,74,.2);
  border-radius:var(--radius);padding:1.25rem 1.5rem;
  display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem}
.upgrade-bar p{color:var(--ink-dim);font-size:.88rem;margin:.3rem 0 0}
@keyframes spin{to{transform:rotate(360deg)}}
</style>

<?php
$buildingApps=array_filter($apps,fn($a)=>$a['status']==='building');
if($buildingApps):$ids=array_column(array_values($buildingApps),'id');
?>
<script>
var BUILDING=<?=json_encode($ids)?>;
async function pollAll(){
  var anyBuilding=false;
  for(var id of BUILDING){
    try{
      var r=await fetch('build-status.php?app_id='+id),d=await r.json();
      var badge=document.getElementById('badge-'+id),btn=document.getElementById('btn-'+id);
      if(d.status==='done'){
        if(badge){badge.textContent='✓ APK Ready';badge.className='tag tag-green';}
        if(btn)btn.outerHTML='<a href="download.php?id='+id+'" class="btn btn-primary" style="justify-content:center;width:100%">📲 Download APK</a>';
      }else if(d.status==='failed'){
        if(badge){badge.textContent='✗ Failed';badge.className='tag tag-red';}
        if(btn)btn.outerHTML='<a href="generate.php?app_id='+id+'&retry=1" class="btn btn-danger" style="justify-content:center;width:100%">↺ Retry</a>';
      }else{anyBuilding=true;}
    }catch(e){anyBuilding=true;}
  }
  if(anyBuilding)setTimeout(pollAll,4000);
}
pollAll();
</script>
<?php endif; ?>
<?php pageFooter(); ?>
