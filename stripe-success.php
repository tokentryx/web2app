<?php
require_once 'config.php';
require_once 'layout.php';
requireLogin();

// Optionally verify session here; plan upgrade is handled by webhook.
// Just show a thank-you page.

$user = currentUser();

pageHeader('Upgrade Successful');
navBar();
?>

<main style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:3rem 1rem;text-align:center;">
  <div style="max-width:500px;">
    <div style="font-size:4rem;margin-bottom:1.25rem;">🎉</div>
    <h1 style="font-size:2rem;font-weight:800;margin:0 0 .75rem;">Welcome to Pro!</h1>
    <p style="color:var(--muted);line-height:1.7;margin:0 0 2rem;">
      Your account has been upgraded. You can now generate unlimited Android app projects.
      If your plan badge hasn't updated yet, wait a few seconds and refresh — the webhook may still be processing.
    </p>
    <a href="dashboard.php" class="btn btn-primary" style="font-size:1.05rem;padding:.8rem 2rem;">
      Go to Dashboard →
    </a>
  </div>
</main>

<?php pageFooter(); ?>
