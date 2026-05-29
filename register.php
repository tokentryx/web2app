<?php
require_once 'config.php'; require_once 'layout.php'; requireGuest();
$errors=[]; $email=$_GET['url']?'':($_POST['email']??''); $prefillUrl=htmlspecialchars($_GET['url']??'',ENT_QUOTES,'UTF-8');
if($_SERVER['REQUEST_METHOD']==='POST'){
  verifyCsrf();
  $email=trim($_POST['email']??''); $password=$_POST['password']??''; $confirm=$_POST['confirm']??'';
  if(!filter_var($email,FILTER_VALIDATE_EMAIL))$errors[]='Please enter a valid email address.';
  if(strlen($password)<8)$errors[]='Password must be at least 8 characters.';
  if($password!==$confirm)$errors[]='Passwords do not match.';
  if(!$errors){
    $stmt=db()->prepare('SELECT id FROM users WHERE email=?'); $stmt->execute([$email]);
    if($stmt->fetch()){$errors[]='An account with that email already exists.';}
    else{
      $hash=password_hash($password,PASSWORD_BCRYPT,['cost'=>12]);
      $stmt=db()->prepare('INSERT INTO users (email,password) VALUES (?,?)'); $stmt->execute([$email,$hash]);
      $id=db()->lastInsertId();
      startSession(); session_regenerate_id(true);
      $_SESSION['user']=['id'=>$id,'email'=>$email,'plan'=>'free'];
      flash('success','Welcome! Create your first Android app below.');
      redirect(APP_URL.'/dashboard.php');
    }
  }
}
pageHeader('Create Account'); bgLayers(); navBar();
?>
<main class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo"><div class="logo-mark" style="width:40px;height:40px;font-size:17px">W</div></div>
    <h1 class="auth-h1">Create your account</h1>
    <p class="auth-sub">Free forever. Build your first APK in 30 seconds.</p>

    <?php if($errors): ?>
      <div class="flash flash-error">
        <span class="flash-icon">✕</span>
        <div><?=implode('<br>',array_map('e',$errors))?></div>
      </div>
    <?php endif; ?>

    <form method="POST" novalidate autocomplete="on">
      <input type="hidden" name="<?=CSRF_TOKEN_NAME?>" value="<?=e(csrfToken())?>">
      <div class="field-group">
        <label class="field-label">Email address</label>
        <input type="email" name="email" class="field" required
               value="<?=e($_POST['email']??'')?>" placeholder="you@example.com">
      </div>
      <div class="field-group">
        <label class="field-label">Password</label>
        <input type="password" name="password" class="field" required
               placeholder="Min. 8 characters" autocomplete="new-password">
      </div>
      <div class="field-group" style="margin-bottom:24px">
        <label class="field-label">Confirm password</label>
        <input type="password" name="confirm" class="field" required
               placeholder="Re-enter password" autocomplete="new-password">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">
        Create account →
      </button>
    </form>

    <p class="auth-foot">Already have an account? <a href="login.php">Sign in</a></p>

    <?php if($prefillUrl): ?>
    <div class="auth-url-hint mono">
      <span style="color:var(--ink-faint)">URL queued:</span>
      <?=e(parse_url($prefillUrl,PHP_URL_HOST)??$prefillUrl)?>
    </div>
    <?php endif; ?>
  </div>
</main>
<style>
.auth-wrap{min-height:85vh;display:flex;align-items:center;justify-content:center;padding:3rem 1rem}
.auth-card{width:100%;max-width:430px}
.auth-logo{text-align:center;margin-bottom:1.5rem}
.auth-h1{font-size:1.85rem;font-weight:800;text-align:center;margin-bottom:.4rem}
.auth-sub{color:var(--ink-dim);text-align:center;font-size:.95rem;margin-bottom:1.75rem}
.auth-foot{text-align:center;color:var(--ink-dim);font-size:.875rem;margin-top:1.25rem}
.auth-foot a{color:var(--accent-deep);font-weight:600}
.auth-foot a:hover{text-decoration:underline}
.auth-url-hint{margin-top:1rem;text-align:center;font-size:.8rem;padding:.5rem .75rem;
  background:var(--surface-2);border:1px solid var(--border);border-radius:.5rem;color:var(--accent-deep)}
</style>
<?php pageFooter(); ?>
