<?php
$pageTitle = 'System overview'; $role = 'admin'; $activePage = 'dashboard';
require_once __DIR__ . '/../includes/bootstrap.php';
$t = $analytics['totals'];
$latest = array_slice(array_values($appointments), 0, 4);
$recentCompleted = array_values(array_filter($appointments, fn($a) => $a['status'] === 'completed'));
include INC . 'portal-start.php';
?>
<?php ui_page_header('System overview', 'Users, appointments and activity across all departments.', '<a class="btn btn-primary" href="students.php"><i class="bi bi-people" aria-hidden="true"></i> Manage users</a>'); ?>
<div class="row g-3 mb-2">
  <div class="col-6 col-xl"><?php ui_stat('Total students', $t['students'], 'bi-mortarboard'); ?></div>
  <div class="col-6 col-xl"><?php ui_stat('Total lecturers', $t['lecturers'], 'bi-person-badge'); ?></div>
  <div class="col-6 col-xl"><?php ui_stat('Total appointments', $t['appointments'], 'bi-calendar3'); ?></div>
  <div class="col-6 col-xl"><?php ui_stat('Pending requests', $t['pending'], 'bi-hourglass-split'); ?></div>
  <div class="col-6 col-xl"><?php ui_stat('Completed', $t['completed'], 'bi-check2-all'); ?></div>
</div>
<p class="report-note mb-4">Totals and charts are demonstration figures for a whole semester. The tables elsewhere show a small sample of records.</p>
<div class="row g-4">
  <div class="col-xl-7"><?php ui_card_open('Appointment trends'); ui_line_chart($analytics['months'], 'Appointments per month, July to December'); ui_card_close(); ?>
    <?php ui_card_open('Appointments by department'); ui_bar_chart($analytics['departments'], 'Appointments by department'); ui_card_close(); ?></div>
  <div class="col-xl-5"><?php ui_card_open('Status distribution'); ui_donut_chart($analytics['status']); ui_card_close(); ?>
    <?php ui_card_open('Most requested support'); ui_bar_chart(array_slice($analytics['categories'], 0, 4), 'Most requested support categories'); ui_card_close(); ?></div>
</div>
<div class="row g-4">
  <div class="col-lg-6"><?php ui_card_open('Latest appointment requests', '<a class="btn btn-sm btn-outline-primary" href="appointments.php">All appointments</a>'); ?>
    <?php foreach ($latest as $a): ?><div class="list-row"><div><strong><?= e(student($a['student_id'])['name']) ?></strong> to <?= e(lecturer($a['lecturer_id'])['name']) ?><div class="cell-sub"><?= e($a['reference'] . ' · ' . fmt_date($a['date'], 'j M')) ?></div></div><?= status_badge($a['status']) ?></div><?php endforeach; ?>
  <?php ui_card_close(); ?></div>
  <div class="col-lg-6"><?php ui_card_open('Recent activity'); ?>
    <ul class="timeline">
      <li>New student registered: <?= e($students[8]['name']) ?><small><?= e(fmt_date($students[8]['registered'], 'j M Y')) ?></small></li>
      <li>New lecturer account: <?= e($lecturers[5]['name']) ?><small><?= e(fmt_date($lecturers[5]['joined'], 'j M Y')) ?></small></li>
      <li>Completed: <?= e($recentCompleted[0]['reference']) ?> with <?= e(lecturer($recentCompleted[0]['lecturer_id'])['name']) ?><small><?= e(fmt_date($recentCompleted[0]['date'], 'j M Y')) ?></small></li>
      <li>Latest request: <?= e($appointments[1]['reference']) ?><small>20 Dec 2026</small></li>
    </ul>
  <?php ui_card_close(); ?></div>
</div>
<?php include INC . 'portal-end.php'; ?>
