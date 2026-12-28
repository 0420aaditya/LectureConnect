<?php
$pageTitle = 'Appointment history'; $role = 'student'; $activePage = 'history';
require_once __DIR__ . '/../includes/bootstrap.php';
$past = array_values(array_filter(appointments_by('student_id', DEMO_STUDENT), fn($a) => in_array($a['status'], ['completed', 'rejected', 'cancelled', 'no_show'], true)));
include INC . 'portal-start.php';
?>
<?php ui_page_header('Appointment history', 'Past appointments and their outcomes.', '', ['Dashboard' => 'dashboard.php', 'History' => null]); ?>
<?php ui_card_open(); ?>
<?php if (!$past): ui_empty('bi-clock-history', 'No history yet', 'Completed and closed appointments will appear here.'); else: ?>
<div class="table-responsive"><table class="table table-stack align-middle">
  <thead><tr><th scope="col">Lecturer</th><th scope="col">Date</th><th scope="col">Purpose</th><th scope="col">Status</th><th scope="col">Feedback</th><th scope="col">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($past as $a): $fb = feedback_for_appointment($a['id']); ?>
    <tr>
      <td data-label="Lecturer"><?= e(lecturer($a['lecturer_id'])['name']) ?></td>
      <td data-label="Date"><?= e(fmt_date($a['date'], 'j M Y')) ?></td>
      <td data-label="Purpose"><?= e($a['purpose']) ?></td>
      <td data-label="Status"><?= status_badge($a['status']) ?></td>
      <td data-label="Feedback"><?php if ($fb): ?><?= ui_stars($fb['rating']) ?> Submitted<?php elseif ($a['status'] === 'completed'): ?><a href="feedback.php?id=<?= (int) $a['id'] ?>">Give feedback</a><?php else: ?><span class="text-muted">Not available</span><?php endif; ?></td>
      <td data-label="Actions" class="actions-cell"><a class="btn btn-sm btn-outline-primary" href="appointment-details.php?id=<?= (int) $a['id'] ?>">View details</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
<?php ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
