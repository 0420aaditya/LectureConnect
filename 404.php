<?php
http_response_code(404);
define('USE_ABSOLUTE_BASE', true);   // The browser URL can be at any depth, so use absolute asset paths
$pageTitle = 'Page not found';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'auth-start.php';
?>
<div class="text-center">
  <i class="bi bi-compass display-3 text-muted" aria-hidden="true"></i>
  <h1 class="mt-2">Page not found</h1>
  <p class="auth-sub">The page you are looking for does not exist or has moved.</p>
  <div class="d-flex justify-content-center gap-2 flex-wrap"><a class="btn btn-primary" href="<?= url('index.php') ?>">Back to home</a><a class="btn btn-outline-primary" href="<?= url('login.php') ?>">Log in</a></div>
</div>
<?php include INC . 'auth-end.php'; ?>
