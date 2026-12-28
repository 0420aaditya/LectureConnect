<?php
$pageTitle = 'Appointment details'; $role = 'lecturer'; $activePage = 'appointments';
require_once __DIR__ . '/../includes/bootstrap.php';
$a = appointment((int) ($_GET['id'] ?? 43));
if ($a && $a['lecturer_id'] !== DEMO_LECTURER) { $a = null; }   // lecturers may only see their own appointments (server check in Phase 3)
include INC . 'portal-start.php';
if (!$a) { ui_empty('bi-calendar-x', 'Appointment not found', 'We could not find that appointment.', '<a class="btn btn-primary" href="appointments.php">Back to appointments</a>'); include INC . 'portal-end.php'; return; }
$st = student($a['student_id']); $dept = department($st['department_id']);
$past = $a['date'] <= DEMO_TODAY;
?>
<?php ui_page_header('Appointment ' . $a['reference'], $st['name'] . ', ' . fmt_date($a['date'], 'D j M Y'), '<span id="statusBadge">' . status_badge($a['status']) . '</span>', ['Appointments' => 'appointments.php', $a['reference'] => null]); ?>
<div class="row g-4">
  <div class="col-lg-6"><?php ui_card_open('Student'); ?>
    <?php ui_person($st['name'], $st['student_number']); ?>
    <dl class="detail-list mt-3 mb-0"><dt>Email</dt><dd><?= e($st['email']) ?></dd><dt>Department</dt><dd><?= e($dept['name']) ?></dd><dt>Programme</dt><dd><?= e($st['programme']) ?></dd></dl>
  <?php ui_card_close(); ?></div>
  <div class="col-lg-6"><?php ui_card_open('Appointment'); ?>
    <dl class="detail-list mb-0"><dt>Date</dt><dd><?= e(fmt_date($a['date'], 'l, j F Y')) ?></dd><dt>Time</dt><dd><?= e(fmt_time($a['start']) . ' to ' . fmt_time($a['end'])) ?></dd><dt>Meeting</dt><dd><?= e(meeting_label($a['meeting_type'])) ?></dd><dt>Purpose</dt><dd><?= e($a['purpose']) ?></dd><dt>Subject</dt><dd><?= e(subject($a['subject_id'])['name']) ?></dd></dl>
  <?php ui_card_close(); ?></div>
</div>
<?php ui_card_open('What the student wrote'); ?><p class="mb-0"><?= e($a['description']) ?></p><?php ui_card_close(); ?>
<?php ui_card_open('Actions'); ?>
  <div class="d-flex flex-wrap gap-2" data-confirm-actions>
    <?php if ($a['status'] === 'pending'): ?>
      <button class="btn btn-success js-approve" data-ref="<?= e($a['reference']) ?>"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve request</button>
      <button class="btn btn-outline-danger js-reject" data-ref="<?= e($a['reference']) ?>" data-bs-toggle="modal" data-bs-target="#rejectModal"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject request</button>
    <?php elseif ($a['status'] === 'approved'): ?>
      <?php if ($past): ?>
        <button class="btn btn-primary" data-confirm="Mark <?= e($a['reference']) ?> as completed?" data-confirm-button="Mark completed" data-confirm-status="completed" data-confirm-target="#statusBadge" data-confirm-hide data-confirm-done="Marked completed (demo only)."><i class="bi bi-check2-all" aria-hidden="true"></i> Mark completed</button>
        <button class="btn btn-outline-secondary" data-confirm="Mark <?= e($st['name']) ?> as a no-show?" data-confirm-button="Mark no-show" data-confirm-status="no_show" data-confirm-target="#statusBadge" data-confirm-hide data-confirm-done="Marked as no-show (demo only)."><i class="bi bi-person-x" aria-hidden="true"></i> Mark no-show</button>
      <?php endif; ?>
      <button class="btn btn-outline-danger" data-confirm="Cancel <?= e($a['reference']) ?>? The student will be notified." data-confirm-button="Cancel appointment" data-confirm-status="cancelled" data-confirm-target="#statusBadge" data-confirm-hide data-confirm-done="Appointment cancelled (demo only)."><i class="bi bi-slash-circle" aria-hidden="true"></i> Cancel appointment</button>
    <?php else: ?><p class="mb-0 text-muted">No actions are available for a <?= e(strtolower(status_meta($a['status'])[0])) ?> appointment.</p><?php endif; ?>
    <a class="btn btn-outline-primary ms-lg-auto" href="appointments.php">Back to appointments</a>
  </div>
  <?php if ($a['status'] === 'approved' && !$past): ?><p class="report-note mt-2 mb-0">Completed and no-show actions become available on the day of the appointment.</p><?php endif; ?>
<?php ui_card_close(); ?>
<?php ui_reject_modal(); include INC . 'portal-end.php'; ?>
