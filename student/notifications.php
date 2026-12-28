<?php
$pageTitle = 'Notifications'; $role = 'student'; $activePage = 'notifications';
require_once __DIR__ . '/../includes/bootstrap.php';
$icons = ['approved' => 'bi-check-circle', 'rejected' => 'bi-x-circle', 'reminder' => 'bi-alarm', 'cancelled' => 'bi-slash-circle', 'updated' => 'bi-arrow-repeat'];
$unread = count(array_filter($notifications, fn($n) => !$n['read']));
include INC . 'portal-start.php';
?>
<?php ui_page_header('Notifications', $unread . ' unread', '<button class="btn btn-outline-primary" data-mark-all-read><i class="bi bi-check2-all" aria-hidden="true"></i> Mark all as read</button>', ['Dashboard' => 'dashboard.php', 'Notifications' => null]); ?>
<section class="panel" aria-label="Notification list">
  <?php if (!$notifications): ui_empty('bi-bell-slash', 'No notifications', 'Updates about your appointments will appear here.'); endif; ?>
  <?php foreach ($notifications as $n): ?>
    <article class="notification<?= $n['read'] ? '' : ' unread' ?>">
      <span class="n-icon"><i class="bi <?= $icons[$n['type']] ?>" aria-hidden="true"></i></span>
      <div class="flex-grow-1">
        <p class="mb-1"><?php if (!$n['read']): ?><span class="status-badge status-pending unread-tag">New</span> <?php endif; ?><?= e($n['message']) ?></p>
        <small class="text-muted"><?= e(date('D j M Y, g:i A', strtotime($n['time']))) ?></small>
        <?php if ($n['appointment_id']): ?> &middot; <a href="appointment-details.php?id=<?= (int) $n['appointment_id'] ?>">View appointment</a><?php endif; ?>
      </div>
      <?php if (!$n['read']): ?><button class="btn btn-sm btn-outline-secondary align-self-start" data-mark-read>Mark as read</button><?php endif; ?>
    </article>
  <?php endforeach; ?>
</section>
<?php include INC . 'portal-end.php'; ?>
