<?php
$pageTitle = 'My appointments'; $role = 'student'; $activePage = 'appointments';
require_once __DIR__ . '/../includes/bootstrap.php';
$mine = appointments_by('student_id', DEMO_STUDENT);
$lecNames = array_unique(array_map(fn($a) => lecturer($a['lecturer_id'])['name'], $mine));
include INC . 'portal-start.php';
?>
<?php ui_page_header('My appointments', 'Track every request and see the lecturer\'s decision.', '<a class="btn btn-accent" href="lecturers.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Book appointment</a>', ['Dashboard' => 'dashboard.php', 'My appointments' => null]); ?>
<?php ui_status_tabs('myAppointments', ['All', 'Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled']); ?>
<div class="d-flex flex-wrap gap-3 align-items-start">
  <div class="flex-grow-1"><?php ui_filterbar('myAppointments', 'Search appointments', ['Lecturer' => array_combine($lecNames, $lecNames)]); ?></div>
  <div><label class="visually-hidden" for="sort">Sort appointments</label><select class="form-select" id="sort" data-sort-table="#myAppointments"><option value="newest">Newest first</option><option value="oldest">Oldest first</option></select></div>
</div>
<?php ui_card_open(); ?>
  <?php ui_appointment_table($mine, 'student', 'myAppointments'); ?>
<?php ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
