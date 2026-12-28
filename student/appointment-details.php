<?php
$pageTitle = 'Appointment details'; $role = 'student'; $activePage = 'appointments';
require_once __DIR__ . '/../includes/bootstrap.php';
$a = appointment((int) ($_GET['id'] ?? 42));
if ($a && $a['student_id'] !== DEMO_STUDENT) { $a = null; }   // students may only see their own appointments (server check in Phase 3)
include INC . 'portal-start.php';
if (!$a) { ui_empty('bi-calendar-x', 'Appointment not found', 'We could not find that appointment.', '<a class="btn btn-primary" href="appointments.php">Back to my appointments</a>'); include INC . 'portal-end.php'; return; }
$lec = lecturer($a['lecturer_id']); $sub = subject($a['subject_id']); $fb = feedback_for_appointment($a['id']);
$instructions = [
  'pending'   => 'This request is not confirmed yet. The lecturer will approve or reject it. You will get a notification.',
  'approved'  => $a['meeting_type'] === 'online' ? 'Join online at the agreed time. The lecturer will share the meeting link by email.' : 'Meet at ' . $lec['office'] . '. Arrive five minutes early.',
  'rejected'  => 'The lecturer could not accept this request. ' . ($a['note'] ? 'Reason: ' . $a['note'] : '') . ' You can book another slot.',
  'completed' => 'This session is complete. Feedback helps lecturers improve their support.',
  'cancelled' => 'This appointment was cancelled.', 'no_show' => 'You did not attend this appointment.',
][$a['status']];
?>
<?php ui_page_header('Appointment ' . $a['reference'], 'Requested on ' . fmt_date($a['created']), status_badge($a['status']), ['My appointments' => 'appointments.php', $a['reference'] => null]); ?>
<div class="row g-4">
  <div class="col-lg-8">
    <?php ui_card_open('Details'); ?>
      <dl class="detail-list">
        <dt>Lecturer</dt><dd><?= e($lec['name']) ?>, <?= e($sub['name']) ?></dd>
        <dt>Date</dt><dd><?= e(fmt_date($a['date'], 'l, j F Y')) ?></dd>
        <dt>Time</dt><dd><?= e(fmt_time($a['start']) . ' to ' . fmt_time($a['end'])) ?></dd>
        <dt>Meeting type</dt><dd><?= e(meeting_label($a['meeting_type'])) ?></dd>
        <dt>Purpose</dt><dd><?= e($a['purpose']) ?></dd>
        <dt>Description</dt><dd><?= e($a['description']) ?></dd>
        <dt>Status</dt><dd><?= status_badge($a['status']) ?></dd>
      </dl>
    <?php ui_card_close(); ?>
    <div class="alert alert-info" role="note"><i class="bi bi-info-circle" aria-hidden="true"></i> <?= e($instructions) ?></div>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-outline-primary" href="appointments.php"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back</a>
      <?php if (is_upcoming($a)): ?><button class="btn btn-outline-danger" data-confirm="Cancel appointment <?= e($a['reference']) ?> with <?= e($lec['name']) ?>?" data-confirm-button="Cancel appointment" data-confirm-done="Demo only: the appointment would be cancelled here.">Cancel appointment</button><?php endif; ?>
      <?php if ($a['status'] === 'completed' && !$fb): ?><a class="btn btn-accent" href="feedback.php?id=<?= (int) $a['id'] ?>">Give feedback</a><?php endif; ?>
    </div>
  </div>
  <div class="col-lg-4">
    <?php ui_card_open('Status history'); ?>
      <ul class="timeline">
        <li>Request sent<small><?= e(fmt_date($a['created'], 'j M Y')) ?></small></li>
        <?php if (in_array($a['status'], ['approved', 'completed', 'no_show'], true)): ?><li>Approved by <?= e($lec['name']) ?><small>Before the appointment</small></li><?php endif; ?>
        <?php if ($a['status'] === 'rejected'): ?><li>Rejected<small><?= e($a['note']) ?></small></li><?php endif; ?>
        <?php if ($a['status'] === 'completed'): ?><li>Completed<small><?= e(fmt_date($a['date'], 'j M Y')) ?></small></li><?php endif; ?>
        <?php if ($a['status'] === 'cancelled'): ?><li>Cancelled<small><?= e($a['note']) ?></small></li><?php endif; ?>
        <?php if ($a['status'] === 'pending'): ?><li>Waiting for lecturer<small>No decision yet</small></li><?php endif; ?>
      </ul>
    <?php ui_card_close(); ?>
  </div>
</div>
<?php include INC . 'portal-end.php'; ?>
