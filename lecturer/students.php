<?php
$pageTitle = 'My students'; $role = 'lecturer'; $activePage = 'students';
require_once __DIR__ . '/../includes/bootstrap.php';
$mine = appointments_by('lecturer_id', DEMO_LECTURER);
$seen = [];
foreach ($mine as $a) { $seen[$a['student_id']][] = $a; }   // appointments are already newest first
include INC . 'portal-start.php';
?>
<?php ui_page_header('My students', 'Students who have requested appointments with you.', '', ['Dashboard' => 'dashboard.php', 'My students' => null]); ?>
<?php ui_filterbar('studentTable', 'Search students'); ?>
<?php ui_card_open(); ?>
<div class="table-responsive"><table class="table table-stack align-middle" id="studentTable">
  <thead><tr><th scope="col">Student</th><th scope="col">Department</th><th scope="col">Appointments</th><th scope="col">Latest</th><th scope="col">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($seen as $sid => $list): $st = student($sid); ?>
    <tr data-search="<?= e(strtolower($st['name'] . ' ' . $st['student_number'])) ?>">
      <td data-label="Student"><?php ui_person($st['name'], $st['student_number']); ?></td>
      <td data-label="Department"><?= e(department($st['department_id'])['code']) ?></td>
      <td data-label="Appointments"><?= count($list) ?></td>
      <td data-label="Latest"><?= e(fmt_date($list[0]['date'], 'j M Y')) ?> <?= status_badge($list[0]['status']) ?></td>
      <td data-label="Actions" class="actions-cell"><a class="btn btn-sm btn-outline-primary" href="appointment-details.php?id=<?= (int) $list[0]['id'] ?>">Latest appointment</a></td>
    </tr>
  <?php endforeach; ?>
  <tr class="no-results d-none"><td colspan="5"><?php ui_empty('bi-search', 'No students found', 'Try a different name or ID.'); ?></td></tr>
  </tbody></table></div>
<?php ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
