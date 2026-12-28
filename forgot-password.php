<?php
$pageTitle = 'Forgot password';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'auth-start.php';
?>
<h1>Reset your password</h1><p class="auth-sub">Enter your university email. If an account exists, we will send a reset link.</p>
<div id="liveAlerts" aria-live="polite"></div>
<form method="post" action="forgot-password.php" data-validate data-demo data-demo-message="Demo mode: if this were live, a reset link would now be emailed." class="row g-3" novalidate>
  <?php ui_field(['name' => 'email', 'label' => 'University email', 'type' => 'email', 'required' => true, 'error' => 'Enter a valid email address.']); ?>
  <div class="col-12"><button class="btn btn-primary w-100" type="submit">Send reset link</button></div>
  <p class="col-12 text-center mb-0"><a href="<?= url('reset-password.php') ?>">I have a reset link</a> &middot; <a href="<?= url('login.php') ?>">Back to log in</a></p>
</form>
<?php include INC . 'auth-end.php'; ?>
