<?php
/** Opens login / register / reset pages: brand panel on the left, form card on the right. */
$layout = 'auth';
include INC . 'head.php';
?>
<body class="auth">
<a class="skip-link" href="#main-content">Skip to main content</a>
<div class="auth-shell">
  <aside class="auth-brand" aria-label="About LecturerConnect">
    <a class="auth-logo" href="<?= url('index.php') ?>"><img src="<?= asset('icons/favicon.svg') ?>" width="40" height="40" alt=""> <?= APP_NAME ?></a>
    <div>
      <h2>Academic support, one appointment away.</h2>
      <ul class="auth-points">
        <li><i class="bi bi-search" aria-hidden="true"></i> Find the right lecturer and see when they are free</li>
        <li><i class="bi bi-calendar-check" aria-hidden="true"></i> Request a slot and track the lecturer's decision</li>
        <li><i class="bi bi-star" aria-hidden="true"></i> Share feedback after each session</li>
      </ul>
    </div>
    <p class="small mb-0">Student and lecturer accounts for your university only.</p>
  </aside>
  <main id="main-content" class="auth-main" tabindex="-1"><div class="auth-card">
