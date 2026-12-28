<?php
$pageTitle = 'Lecturer details'; $role = 'admin'; $activePage = 'lecturers';
require_once __DIR__ . '/../includes/bootstrap.php';
$l = lecturer((int) ($_GET['id'] ?? 1));
include INC . 'portal-start.php';
if (!$l) { ui_empty('bi-person-x', 'Lecturer not found', 'This account does not exist.', '<a class="btn btn-primary" href="lecturers.php">Back to lecturers</a>'); include INC . 'portal-end.php'; return; }
$dept = department($l['department_id']); $rows = appointments_by('lecturer_id', $l['id']);
$ratings = array_column(array_filter($feedback, fn($f) => $f['lecturer_id'] === $l['id']), 'rating');
?>
<?php ui_page_header($l['name'], $dept['name'], '<a class="btn btn-outline-primary" href="lecturer-form.php?id=' . (int) $l['id'] . '"><i class="bi bi-pencil" aria-hidden="true"></i> Edit lecturer</a>', ['Lecturers' => 'lecturers.php', $l['name'] => null]); ?>
<div class="row g-4"><div class="col-lg-4"><?php ui_card_open('Profile'); ?>
  <div class="text-center mb-3"><?= ui_avatar($l['name'], 'avatar-xl') ?></div>
  <dl class="detail-list mb-0"><dt>Role</dt><dd>Lecturer</dd><dt>Email</dt><dd><?= e($l['email']) ?></dd><dt>Office</dt><dd><?= e($l['office']) ?></dd><dt>Subjects</dt><dd><?= e(lecturer_subject_names($l)) ?></dd><dt>Joined</dt><dd><?= e(fmt_date($l['joined'], 'j M Y')) ?></dd><dt>Rating</dt><dd><?= $ratings ? number_format(array_sum($ratings) / count($ratings), 1) . ' / 5 (' . count($ratings) . ')' : 'No ratings yet' ?></dd><dt>Status</dt><dd><?= status_badge($l['status']) ?></dd></dl>
<?php ui_card_close(); ?></div>
<div class="col-lg-8"><?php ui_card_open('Appointments (' . count($rows) . ')'); ui_appointment_table($rows, 'admin', 'lecturerAppointments'); ui_card_close(); ?></div></div>
<?php include INC . 'portal-end.php'; ?>
