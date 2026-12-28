<?php
$pageTitle = 'Dashboard'; $role = 'lecturer'; $activePage = 'dashboard';
require_once __DIR__ . '/../includes/bootstrap.php';
$me = lecturer(DEMO_LECTURER);
$mine = appointments_by('lecturer_id', DEMO_LECTURER);
$today = array_values(array_filter($mine, fn($a) => $a['date'] === DEMO_TODAY && $a['status'] === 'approved'));
usort($today, fn($a, $b) => strcmp($a['start'], $b['start']));
$pending = array_values(array_filter($mine, fn($a) => $a['status'] === 'pending'));
$upcoming = array_filter($mine, fn($a) => is_upcoming($a) && $a['date'] > DEMO_TODAY);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Welcome back, ' . preg_replace('/^(Dr\.) (\w+) (\w+)/', '$1 $3', $me['name']), 'Here is your schedule and the requests waiting for you.', '<a class="btn btn-accent" href="availability.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add availability</a>'); ?>
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><?php ui_stat("Today's appointments", count($today), 'bi-calendar-day'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Pending requests', count($pending), 'bi-inbox', 'Need your decision'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Upcoming', count($upcoming), 'bi-calendar-check'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Completed', count_status($mine, 'completed'), 'bi-check2-all'); ?></div>
</div>
<div class="row g-4">
  <div class="col-xl-7">
    <?php ui_card_open("Today's schedule", '<span class="text-muted">' . e(fmt_date(DEMO_TODAY, 'l j F')) . '</span>'); ?>
      <?php if (!$today): ui_empty('bi-calendar-x', 'No appointments today', 'Enjoy the quiet day.'); endif; ?>
      <?php foreach ($today as $a): $st = student($a['student_id']); ?>
        <div class="list-row"><div><strong><?= e(fmt_time($a['start'])) ?></strong> &middot; <?= e($st['name']) ?>
          <div class="cell-sub"><?= e($a['purpose']) ?> &middot; <?= e(meeting_label($a['meeting_type'])) ?></div></div>
          <div class="d-flex align-items-center gap-2"><?= status_badge($a['status']) ?><a class="btn btn-sm btn-outline-primary" href="appointment-details.php?id=<?= (int) $a['id'] ?>">Details</a></div></div>
      <?php endforeach; ?>
    <?php ui_card_close(); ?>

    <?php ui_card_open('Pending requests', '<a class="btn btn-sm btn-outline-primary" href="requests.php">View all requests</a>'); ?>
      <?php if (!$pending): ui_empty('bi-inbox', 'No pending requests', 'New student requests will appear here.'); endif; ?>
      <?php foreach ($pending as $a): $st = student($a['student_id']); ?>
        <div class="list-row" data-status="pending"><div><strong><?= e($st['name']) ?></strong> <span class="text-muted">(<?= e($st['student_number']) ?>)</span>
          <div class="cell-sub"><?= e($a['purpose'] . ' · ' . fmt_date($a['date'], 'D j M') . ', ' . fmt_time($a['start'])) ?> &middot; <?= e(meeting_label($a['meeting_type'])) ?></div></div>
          <div class="d-flex flex-wrap align-items-center gap-2"><span class="status-cell"><?= status_badge('pending') ?></span>
            <button class="btn btn-sm btn-success js-approve" data-ref="<?= e($a['reference']) ?>"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>
            <button class="btn btn-sm btn-outline-danger js-reject" data-ref="<?= e($a['reference']) ?>" data-bs-toggle="modal" data-bs-target="#rejectModal"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject</button>
            <a class="btn btn-sm btn-outline-primary" href="appointment-details.php?id=<?= (int) $a['id'] ?>">View details</a></div></div>
      <?php endforeach; ?>
    <?php ui_card_close(); ?>
  </div>
  <div class="col-xl-5">
    <?php ui_card_open('Appointment statistics'); ?>
      <?php ui_bar_chart(['Mon' => 3, 'Tue' => 5, 'Wed' => 4, 'Thu' => 2, 'Fri' => 1], 'Appointments this week (demo numbers)'); ?>
      <hr><div class="row text-center g-2">
        <div class="col-4"><strong class="fs-4"><?= count_status($mine, 'completed') ?></strong><div class="cell-sub">Completed</div></div>
        <div class="col-4"><strong class="fs-4"><?= count_status($mine, 'cancelled') ?></strong><div class="cell-sub">Cancelled</div></div>
        <div class="col-4"><strong class="fs-4"><?= count_status($mine, 'no_show') ?></strong><div class="cell-sub">No-show</div></div>
      </div>
    <?php ui_card_close(); ?>
    <?php ui_card_open('Quick availability'); ?>
      <p>Open more time for students, or block a day you are away.</p>
      <div class="d-flex gap-2 flex-wrap"><a class="btn btn-primary" href="availability.php">Manage availability</a><a class="btn btn-outline-primary" href="calendar.php">Open calendar</a></div>
    <?php ui_card_close(); ?>
    <?php ui_card_open('Recent activity'); ?>
      <ul class="timeline"><li>Aarav Shrestha requested LC-1043<small>20 Dec, 11:05 AM</small></li><li>Priya Thapa requested LC-1049<small>20 Dec, 9:40 AM</small></li><li>Maya Rai left 5-star feedback<small>17 Dec</small></li></ul>
    <?php ui_card_close(); ?>
  </div>
</div>
<?php ui_reject_modal(); include INC . 'portal-end.php'; ?>
