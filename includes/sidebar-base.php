<?php
/**
 * Prints the sidebar menu. Each role file (student-sidebar.php etc.) sets $navItems first.
 * $role and $activePage come from the page. $navItems = ['key' => ['Label', 'bi-icon', 'file.php']]
 */
$roleLabels = ['student' => 'Student portal', 'lecturer' => 'Lecturer portal', 'admin' => 'Administrator portal'];
?>
<a class="sidebar-brand" href="<?= url($role . '/dashboard.php') ?>">
  <img src="<?= asset('icons/favicon.svg') ?>" width="34" height="34" alt="">
  <span><?= APP_NAME ?><small><?= e($roleLabels[$role]) ?></small></span>
</a>
<nav aria-label="<?= e(ucfirst($role)) ?> navigation">
  <ul class="sidebar-nav">
    <?php foreach ($navItems as $key => [$label, $icon, $file]): ?>
      <li><a href="<?= url($role . '/' . $file) ?>" class="<?= ($activePage ?? '') === $key ? 'active' : '' ?>"<?= ($activePage ?? '') === $key ? ' aria-current="page"' : '' ?>>
        <i class="bi <?= e($icon) ?>" aria-hidden="true"></i><span><?= e($label) ?></span></a></li>
    <?php endforeach; ?>
  </ul>
</nav>
<div class="sidebar-foot"><a href="<?= url('login.php') ?>"><i class="bi bi-box-arrow-left" aria-hidden="true"></i> Log out</a></div>
