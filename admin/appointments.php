<?php
$pageTitle = 'Appointments'; $role = 'admin'; $activePage = 'appointments';
require_once __DIR__ . '/../includes/bootstrap.php';
$stNames = array_map(fn($s) => $s['name'], $students);
$lecNames = array_map(fn($l) => $l['name'], $lecturers);
$deptNames = array_map(fn($d) => $d['name'], $departments);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Appointments', 'All appointment records across the university.', '', ['Dashboard' => 'dashboard.php', 'Appointments' => null]); ?>
<?php ui_status_tabs('adminAppointments', ['All', 'Pending', 'Approved', 'Rejected', 'Completed', 'Cancelled', 'No-show']); ?>
<div class="d-flex flex-wrap gap-3 align-items-start">
  <div class="flex-grow-1"><?php ui_filterbar('adminAppointments', 'Search reference, student or purpose', ['Student' => $stNames, 'Lecturer' => $lecNames, 'Department' => $deptNames], true); ?></div>
  <div><label class="visually-hidden" for="sort">Sort appointments</label><select class="form-select" id="sort" data-sort-table="#adminAppointments"><option value="newest">Newest first</option><option value="oldest">Oldest first</option></select></div>
</div>
<?php ui_card_open(); ui_appointment_table(appointments_by_all(), 'admin', 'adminAppointments'); ui_pagination(1, 4); ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
