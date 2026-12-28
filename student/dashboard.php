<?php
$pageTitle = 'Dashboard'; $role = 'student'; $activePage = 'dashboard';
require_once __DIR__ . '/../includes/bootstrap.php';
$me = student(DEMO_STUDENT);
$mine = appointments_by('student_id', DEMO_STUDENT);
$upcoming = array_reverse(array_values(array_filter($mine, fn($a) => $a['status'] === 'approved' && is_upcoming($a))));
$pending = array_values(array_filter($mine, fn($a) => $a['status'] === 'pending'));
include INC . 'portal-start.php';
?>
<?php ui_page_header('Good morning, ' . explode(' ', $me['name'])[0], 'Your academic support is just an appointment away.', '<a class="btn btn-accent" href="lecturers.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Book appointment</a>'); ?>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><?php ui_stat('Total appointments', count($mine), 'bi-calendar3'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Upcoming', count($upcoming), 'bi-calendar-check', 'Approved and still to come'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Pending requests', count($pending), 'bi-hourglass-split', 'Waiting for a lecturer'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Completed', count_status($mine, 'completed'), 'bi-check2-all'); ?></div>
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <?php ui_card_open('Upcoming appointments', '<a class="btn btn-sm btn-outline-primary" href="appointments.php">View all</a>'); ?>
      <?php if (!$upcoming): ui_empty('bi-calendar-x', 'No upcoming appointments', 'Find a lecturer and book your next session.', '<a class="btn btn-accent" href="lecturers.php">Find a lecturer</a>'); endif; ?>
      <?php foreach ($upcoming as $a): $lec = lecturer($a['lecturer_id']); ?>
        <div class="list-row">
          <div><strong><?= e($lec['name']) ?></strong> <span class="text-muted">&middot; <?= e(subject($a['subject_id'])['name']) ?></span>
            <div class="cell-sub"><i class="bi bi-calendar-event" aria-hidden="true"></i> <?= e(fmt_date($a['date'], 'D j M') . ', ' . fmt_time($a['start'])) ?> &middot; <?= e(meeting_label($a['meeting_type'])) ?></div></div>
          <div class="d-flex align-items-center gap-2"><?= status_badge($a['status']) ?><a class="btn btn-sm btn-outline-primary" href="appointment-details.php?id=<?= (int) $a['id'] ?>">View details</a></div>
        </div>
      <?php endforeach; ?>
    <?php ui_card_close(); ?>

    <?php ui_card_open('Pending requests'); ?>
      <?php if (!$pending): ui_empty('bi-inbox', 'No pending requests', 'Requests you send will wait here until the lecturer responds.'); endif; ?>
      <?php foreach ($pending as $a): ?>
        <div class="list-row"><div><strong><?= e($a['reference']) ?></strong> with <?= e(lecturer($a['lecturer_id'])['name']) ?>
          <div class="cell-sub"><?= e(fmt_date($a['date'], 'D j M') . ', ' . fmt_time($a['start'])) ?> &middot; <?= e($a['purpose']) ?></div></div>
          <div class="d-flex align-items-center gap-2"><?= status_badge('pending') ?><span class="cell-sub">Not confirmed until approved</span></div></div>
      <?php endforeach; ?>
    <?php ui_card_close(); ?>
  </div>

  <div class="col-xl-4">
    <?php ui_card_open('Quick actions'); ?>
      <div class="d-grid gap-2">
        <a class="btn btn-outline-primary" href="lecturers.php"><i class="bi bi-search" aria-hidden="true"></i> Find a lecturer</a>
        <a class="btn btn-accent" href="book-appointment.php"><i class="bi bi-calendar-plus" aria-hidden="true"></i> Book appointment</a>
        <a class="btn btn-outline-primary" href="appointments.php"><i class="bi bi-calendar-check" aria-hidden="true"></i> View my appointments</a>
      </div>
    <?php ui_card_close(); ?>

    <?php ui_card_open('Recent activity'); ?>
      <ul class="timeline">
        <?php foreach (array_slice($notifications, 0, 4) as $n): ?>
          <li><?= e($n['message']) ?><small><?= e(date('j M, g:i A', strtotime($n['time']))) ?></small></li>
        <?php endforeach; ?>
      </ul>
    <?php ui_card_close(); ?>

    <?php ui_card_open('Your academic support overview'); ?>
      <p class="report-note">A count of your own appointments. It does not measure grades.</p>
      <?php ui_bar_chart(['Completed' => count_status($mine, 'completed'), 'Approved' => count_status($mine, 'approved'), 'Pending' => count_status($mine, 'pending'), 'Rejected' => count_status($mine, 'rejected')], 'Your appointments by status'); ?>
    <?php ui_card_close(); ?>
  </div>
</div>
<?php include INC . 'portal-end.php'; ?>
