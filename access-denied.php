<?php
http_response_code(403);
$pageTitle = 'Access denied';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'auth-start.php';
?>
<div class="text-center">
  <i class="bi bi-shield-lock display-3 text-muted" aria-hidden="true"></i>
  <h1 class="mt-2">Access denied</h1>
  <p class="auth-sub">You do not have permission to open this page. If you think this is a mistake, contact your administrator.</p>
  <div class="d-flex justify-content-center gap-2 flex-wrap"><a class="btn btn-primary" href="<?= url('login.php') ?>">Go to log in</a><a class="btn btn-outline-primary" href="<?= url('index.php') ?>">Back to home</a></div>
</div>
<?php include INC . 'auth-end.php'; ?>
