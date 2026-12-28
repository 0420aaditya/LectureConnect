<?php
$pageTitle = 'Student details'; $role = 'admin'; $activePage = 'students';
require_once __DIR__ . '/../includes/bootstrap.php';
$s = student((int) ($_GET['id'] ?? 1));
include INC . 'portal-start.php';
if (!$s) { ui_empty('bi-person-x', 'Student not found', 'This account does not exist.', '<a class="btn btn-primary" href="students.php">Back to students</a>'); include INC . 'portal-end.php'; return; }
$dept = department($s['department_id']); $rows = appointments_by('student_id', $s['id']);
?>
<?php ui_page_header($s['name'], $s['student_number'], '<a class="btn btn-outline-primary" href="student-form.php?id=' . (int) $s['id'] . '"><i class="bi bi-pencil" aria-hidden="true"></i> Edit student</a>', ['Students' => 'students.php', $s['name'] => null]); ?>
<div class="row g-4"><div class="col-lg-4"><?php ui_card_open('Profile'); ?>
  <div class="text-center mb-3"><?= ui_avatar($s['name'], 'avatar-xl') ?></div>
  <dl class="detail-list mb-0"><dt>Role</dt><dd>Student</dd><dt>Email</dt><dd><?= e($s['email']) ?></dd><dt>Department</dt><dd><?= e($dept['name']) ?></dd><dt>Programme</dt><dd><?= e($s['programme']) ?></dd><dt>Registered</dt><dd><?= e(fmt_date($s['registered'], 'j M Y')) ?></dd><dt>Status</dt><dd><?= status_badge($s['status']) ?></dd></dl>
<?php ui_card_close(); ?></div>
<div class="col-lg-8"><?php ui_card_open('Appointment activity (' . count($rows) . ')'); ui_appointment_table($rows, 'admin', 'studentAppointments'); ui_card_close(); ?></div></div>
<?php include INC . 'portal-end.php'; ?>
