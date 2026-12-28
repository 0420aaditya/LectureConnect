<?php
$pageTitle = 'Log in';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'auth-start.php';
?>
<h1>Welcome back</h1><p class="auth-sub">Log in to book or manage appointments.</p>
<div id="liveAlerts" aria-live="polite"></div>
<!-- Phase 3: this form will POST to login.php, which checks the password and starts a session. -->
<form method="post" action="login.php" data-validate data-demo data-demo-redirect data-demo-message="Demo login: opening the portal you chose." class="row g-3" novalidate>
  <?php ui_field(['name' => 'email', 'label' => 'University email', 'type' => 'email', 'required' => true, 'placeholder' => 'name@university.example', 'autocomplete' => 'username', 'error' => 'Enter your university email address.']);
  ui_field(['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true, 'error' => 'Enter your password.']); ?>
  <div class="col-12 d-flex justify-content-between flex-wrap gap-2">
    <div class="form-check"><input class="form-check-input" type="checkbox" id="remember_me" name="remember_me"><label class="form-check-label" for="remember_me">Remember me</label></div>
    <a href="<?= url('forgot-password.php') ?>">Forgot password?</a>
  </div>
  <fieldset class="col-12 demo-role"><legend class="form-label fs-6">Demo only: open this portal after logging in</legend>
    <div class="d-flex flex-wrap gap-3">
      <?php foreach (['student/dashboard.php' => 'Student', 'lecturer/dashboard.php' => 'Lecturer', 'admin/dashboard.php' => 'Administrator'] as $path => $label): ?>
        <div class="form-check"><input class="form-check-input" type="radio" name="demo_role" id="demo-<?= e(strtolower($label)) ?>" value="<?= e($path) ?>"<?= $label === 'Student' ? ' checked' : '' ?>><label class="form-check-label" for="demo-<?= e(strtolower($label)) ?>"><?= e($label) ?></label></div>
      <?php endforeach; ?>
    </div>
    <div class="form-text">In Phase 3 your account decides the portal. This choice is a stand-in until real login exists.</div></fieldset>
  <div class="col-12"><button class="btn btn-primary w-100" type="submit">Log in</button></div>
  <p class="col-12 text-center mb-0">New student? <a href="<?= url('register.php') ?>">Create an account</a></p>
</form>
<?php include INC . 'auth-end.php'; ?>
