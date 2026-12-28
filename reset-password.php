<?php
$pageTitle = 'Choose a new password';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'auth-start.php';
?>
<h1>Choose a new password</h1><p class="auth-sub">Use at least 8 characters.</p>
<div id="liveAlerts" aria-live="polite"></div>
<!-- Phase 3: this page will read a secure token from the link and check it before changing the password. -->
<form method="post" action="reset-password.php" data-validate data-demo data-demo-message="Demo mode: the password is valid but was not changed." class="row g-3" novalidate>
  <?php ui_field(['name' => 'new_password', 'label' => 'New password', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'attrs' => 'minlength="8"', 'error' => 'Use at least 8 characters.']);
  ui_field(['name' => 'confirm_password', 'label' => 'Confirm new password', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'attrs' => 'data-match="#new_password"', 'error' => 'Confirm your new password.']); ?>
  <div class="col-12"><button class="btn btn-primary w-100" type="submit">Save new password</button></div>
</form>
<?php include INC . 'auth-end.php'; ?>
