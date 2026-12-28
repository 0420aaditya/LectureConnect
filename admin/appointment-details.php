<?php
$pageTitle = 'Appointment details'; $role = 'admin'; $activePage = 'appointments';
require_once __DIR__ . '/../includes/bootstrap.php';
$a = appointment((int) ($_GET['id'] ?? 43));
include INC . 'portal-start.php';
if (!$a) { ui_empty('bi-calendar-x', 'Appointment not found', 'We could not find that appointment.', '<a class="btn btn-primary" href="appointments.php">Back to appointments</a>'); include INC . 'portal-end.php'; return; }
$st = student($a['student_id']); $lec = lecturer($a['lecturer_id']); $fb = feedback_for_appointment($a['id']);
?>
<?php ui_page_header('Appointment ' . $a['reference'], fmt_date($a['date'], 'l, j F Y') . ', ' . fmt_time($a['start']), status_badge($a['status']), ['Appointments' => 'appointments.php', $a['reference'] => null]); ?>
<div class="row g-4">
  <div class="col-lg-6"><?php ui_card_open('Student'); ui_person($st['name'], $st['student_number']); ?>
    <dl class="detail-list mt-3 mb-0"><dt>Email</dt><dd><?= e($st['email']) ?></dd><dt>Department</dt><dd><?= e(department($st['department_id'])['name']) ?></dd></dl><?php ui_card_close(); ?></div>
  <div class="col-lg-6"><?php ui_card_open('Lecturer'); ui_person($lec['name'], $lec['office']); ?>
    <dl class="detail-list mt-3 mb-0"><dt>Email</dt><dd><?= e($lec['email']) ?></dd><dt>Department</dt><dd><?= e(department($lec['department_id'])['name']) ?></dd></dl><?php ui_card_close(); ?></div>
  <div class="col-lg-7"><?php ui_card_open('Appointment'); ?>
    <dl class="detail-list mb-0"><dt>Subject</dt><dd><?= e(subject($a['subject_id'])['name']) ?></dd><dt>Time</dt><dd><?= e(fmt_time($a['start']) . ' to ' . fmt_time($a['end'])) ?></dd><dt>Meeting type</dt><dd><?= e(meeting_label($a['meeting_type'])) ?></dd><dt>Purpose</dt><dd><?= e($a['purpose']) ?></dd><dt>Description</dt><dd><?= e($a['description']) ?></dd><dt>Status</dt><dd><?= status_badge($a['status']) ?></dd>
      <?php if ($fb): ?><dt>Feedback</dt><dd><?= ui_stars($fb['rating']) ?> &ldquo;<?= e($fb['comment']) ?>&rdquo;</dd><?php endif; ?></dl><?php ui_card_close(); ?></div>
  <div class="col-lg-5"><?php ui_card_open('Booking history'); ?><ul class="timeline">
    <li>Request created<small><?= e(fmt_date($a['created'], 'j M Y')) ?> by <?= e($st['name']) ?></small></li>
    <?php if ($a['status'] !== 'pending'): ?><li>Status is now <?= e(strtolower(status_meta($a['status'])[0])) ?><small><?= $a['note'] ? e($a['note']) : 'Updated by ' . e($lec['name']) ?></small></li><?php else: ?><li>Waiting for <?= e($lec['name']) ?><small>No decision yet</small></li><?php endif; ?>
  </ul><?php ui_card_close(); ?></div>
</div>
<a class="btn btn-outline-primary" href="appointments.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to appointments</a>
<?php include INC . 'portal-end.php'; ?>
