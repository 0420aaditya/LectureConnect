<?php
/** Top bar inside the portals: mobile menu button, demo role switcher, notifications and profile menu. */
$people = ['student' => student(DEMO_STUDENT)['name'], 'lecturer' => lecturer(DEMO_LECTURER)['name'], 'admin' => 'System Administrator'];
$bell = [
    'student'  => array_slice(array_filter($notifications, fn($n) => !$n['read']), 0, 3),
    'lecturer' => [['message' => '2 appointment requests are waiting for your decision.', 'time' => '2026-12-21 08:30']],
    'admin'    => [['message' => '27 appointment requests are pending across all departments.', 'time' => '2026-12-21 08:00']],
][$role];
?>
<header class="topbar">
  <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open menu"><i class="bi bi-list fs-5" aria-hidden="true"></i></button>
  <span class="topbar-title d-none d-md-block"><?= e($pageTitle) ?></span>
  <div class="ms-auto d-flex align-items-center gap-2">
    <div class="dropdown">
      <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-eye" aria-hidden="true"></i> Demo: <?= e(ucfirst($role)) ?></button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><h6 class="dropdown-header">Switch demo view (no login yet)</h6></li>
        <li><a class="dropdown-item" href="<?= url('student/dashboard.php') ?>">Student portal</a></li>
        <li><a class="dropdown-item" href="<?= url('lecturer/dashboard.php') ?>">Lecturer portal</a></li>
        <li><a class="dropdown-item" href="<?= url('admin/dashboard.php') ?>">Administrator portal</a></li>
      </ul>
    </div>
    <div class="dropdown">
      <button class="btn btn-icon position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications, <?= count($bell) ?> new">
        <i class="bi bi-bell" aria-hidden="true"></i><?php if ($bell): ?><span class="bell-count"><?= count($bell) ?></span><?php endif; ?></button>
      <div class="dropdown-menu dropdown-menu-end notif-menu">
        <h6 class="dropdown-header">Notifications</h6>
        <?php foreach ($bell as $n): ?><div class="dropdown-item-text small"><?= e($n['message']) ?><div class="text-muted"><?= e(date('j M, g:i A', strtotime($n['time']))) ?></div></div><?php endforeach; ?>
        <?php if (!$bell): ?><div class="dropdown-item-text small text-muted">You are all caught up.</div><?php endif; ?>
        <?php if ($role === 'student'): ?><div class="dropdown-divider"></div><a class="dropdown-item" href="<?= url('student/notifications.php') ?>">View all notifications</a><?php endif; ?>
      </div>
    </div>
    <div class="dropdown">
      <button class="btn profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><?= ui_avatar($people[$role]) ?><span class="d-none d-md-inline"><?= e($people[$role]) ?></span></button>
      <ul class="dropdown-menu dropdown-menu-end">
        <?php if ($role !== 'admin'): ?><li><a class="dropdown-item" href="<?= url($role . '/profile.php') ?>">Profile</a></li><?php endif; ?>
        <li><a class="dropdown-item" href="<?= url($role . '/settings.php') ?>">Settings</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="<?= url('login.php') ?>">Log out</a></li>
      </ul>
    </div>
  </div>
</header>
