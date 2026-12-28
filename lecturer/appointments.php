<?php
$pageTitle = 'Appointments'; $role = 'lecturer'; $activePage = 'appointments';
require_once __DIR__ . '/../includes/bootstrap.php';
$mine = appointments_by('lecturer_id', DEMO_LECTURER);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Appointments', 'Your upcoming and past meetings.', '<a class="btn btn-outline-primary" href="calendar.php"><i class="bi bi-calendar3" aria-hidden="true"></i> Calendar view</a>', ['Dashboard' => 'dashboard.php', 'Appointments' => null]); ?>
<?php ui_status_tabs('lecturerAppointments', ['Upcoming', 'Today', 'Completed', 'Cancelled', 'No-show', 'All']); ?>
<?php ui_filterbar('lecturerAppointments', 'Search appointments', [], true); ?>
<?php ui_card_open(); ?>
  <?php ui_appointment_table($mine, 'lecturer', 'lecturerAppointments'); ?>
<?php ui_card_close(); ?>
<?php ui_reject_modal(); include INC . 'portal-end.php'; ?>
