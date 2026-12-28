<?php
/**
 * Opens every portal page: head, sidebars (desktop + mobile offcanvas), top bar and <main>.
 * The page must set $pageTitle, $role ('student'|'lecturer'|'admin') and $activePage first.
 */
$layout = 'portal';
include INC . 'head.php';
?>
<body class="portal role-<?= e($role) ?>">
<a class="skip-link" href="#main-content">Skip to main content</a>
<div class="portal-shell">
  <aside class="sidebar d-none d-lg-flex"><?php include INC . $role . '-sidebar.php'; ?></aside>
  <div class="offcanvas offcanvas-start sidebar" tabindex="-1" id="mobileSidebar" aria-label="Menu">
    <div class="offcanvas-header justify-content-end pb-0"><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close menu"></button></div>
    <div class="offcanvas-body d-flex flex-column p-0"><?php include INC . $role . '-sidebar.php'; ?></div>
  </div>
  <div class="portal-main">
    <?php include INC . 'header.php'; ?>
    <main id="main-content" class="portal-content" tabindex="-1">
      <?php include INC . 'alerts.php'; ?>
