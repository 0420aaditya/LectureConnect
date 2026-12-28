<?php
$pageTitle = 'Appointment requests'; $role = 'lecturer'; $activePage = 'requests';
require_once __DIR__ . '/../includes/bootstrap.php';
$mine = appointments_by('lecturer_id', DEMO_LECTURER);
$names = array_unique(array_map(fn($a) => student($a['student_id'])['name'], $mine));
include INC . 'portal-start.php';
?>
<?php ui_page_header('Appointment requests', 'Approve or reject requests from students. Students are notified of your decision.', '', ['Dashboard' => 'dashboard.php', 'Requests' => null]); ?>
<?php ui_status_tabs('requestsTable', ['Pending', 'Approved', 'Rejected', 'All']); ?>
<?php ui_filterbar('requestsTable', 'Search students or purpose', ['Student' => array_combine($names, $names)], true); ?>
<?php ui_card_open(); ?>
  <?php ui_appointment_table($mine, 'lecturer', 'requestsTable'); ?>
<?php ui_card_close(); ?>
<?php ui_reject_modal(); include INC . 'portal-end.php'; ?>
