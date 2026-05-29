<?php
require_once 'config.php'; require_once 'layout.php'; requireGuest();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  verifyCsrf();
  $email=trim($_POST['email']??''); $password=$_POST['password']??'';
  if($email&&$password){
    $stmt=db()->prepare('SELECT id,email,password,plan FROM users WHERE email=?'); $stmt->execute([$email]);
    $user=$stmt->fetch();
    if($user&&password_verify($password,$user['password'])){
      startSession(); session_regenerate_id(true);
      $_SESSION['user']=['id'=>$user['id'],'email'=>$user['email'],'plan'=>$user['plan']];
      $redir=$_GET['next']??'/dashboard.php';
      $redir=preg_match('/^\/[a-zA-Z0-9_\-\.\/]*$/',$redir)?$redir:'/dashboard.php';
      flash('success','Welcome back!'); redirect(APP_URL.$redir);
    } else { $error='Incorrect email or password.'; }
  } else { $error='Please fill in all fields.'; }
}
pageHeader('Sign In'); bgLayers(); navBar();
?>
<main class="auth-wrap">
  <div class="auth-card">
    <div class="auth-logo"><div class="logo-mark" style="width:40px;height:40px;font-size:17px">W</div></div>
    <h1 class="auth-h1">Welcome back</h1>
    <p class="auth-sub">Sign in to your <?=e(APP_NAME)?> account.</p>

    <?php if($error): ?>
      <div class="flash flash-error"><span class="flash-icon">✕</span><?=e($error)?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="on">
      <input type="hidden" name="<?=CSRF_TOKEN_NAME?>" value="<?=e(csrfToken())?>">
      <div class="field-group">
        <label class="field-label">Email address</label>
        <input type="email" name="email" class="field" required
               value="<?=e($_POST['email']??'')?>" placeholder="you@example.com">
      </div>
      <div class="field-group" style="margin-bottom:24px">
        <label class="field-label">Password</label>
        <input type="password" name="password" class="field" required placeholder="Your password">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px">
        Sign in →
      </button>
    </form>
    <p class="auth-foot">Don't have an account? <a href="register.php">Create one free</a></p>
  </div>
</main>
<style>
.auth-wrap{min-height:85vh;display:flex;align-items:center;justify-content:center;padding:3rem 1rem}
.auth-card{width:100%;max-width:420px}
.auth-logo{text-align:center;margin-bottom:1.5rem}
.auth-h1{font-size:1.85rem;font-weight:800;text-align:center;margin-bottom:.4rem}
.auth-sub{color:var(--ink-dim);text-align:center;font-size:.95rem;margin-bottom:1.75rem}
.auth-foot{text-align:center;color:var(--ink-dim);font-size:.875rem;margin-top:1.25rem}
.auth-foot a{color:var(--accent-deep);font-weight:600}
</style>
<?php pageFooter(); ?>
