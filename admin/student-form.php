<?php
$pageTitle = 'Student form'; $role = 'admin'; $activePage = 'students';
require_once __DIR__ . '/../includes/bootstrap.php';
$s = isset($_GET['id']) ? student((int) $_GET['id']) : null;   // no id = add a new student
$deptOptions = array_map(fn($d) => $d['name'], $departments);
include INC . 'portal-start.php';
?>
<?php ui_page_header($s ? 'Edit student' : 'Add student', $s ? $s['name'] : 'Create a student account on their behalf.', '', ['Students' => 'students.php', $s ? 'Edit' : 'Add' => null]); ?>
<?php ui_card_open(); ?>
<!-- Phase 3: add = INSERT into users + student details; edit = UPDATE. Check the email and student ID are unique on the server. -->
<form method="post" action="student-form.php<?= $s ? '?id=' . (int) $s['id'] : '' ?>" data-validate data-demo data-demo-message="Demo mode: the form is valid but no account was saved." class="row g-3" novalidate>
  <?php ui_field(['name' => 'student_name', 'label' => 'Full name', 'value' => $s['name'] ?? '', 'required' => true]);
  ui_field(['name' => 'student_number', 'label' => 'Student ID', 'value' => $s['student_number'] ?? '', 'required' => true, 'col' => 'col-md-6', 'attrs' => 'pattern="STU[0-9]{4}"', 'error' => 'Use the format STU followed by 4 digits.']);
  ui_field(['name' => 'student_email', 'label' => 'University email', 'type' => 'email', 'value' => $s['email'] ?? '', 'required' => true, 'col' => 'col-md-6', 'error' => 'Enter a valid email address.']);
  ui_field(['name' => 'department_id', 'label' => 'Department', 'type' => 'select', 'options' => $deptOptions, 'value' => $s['department_id'] ?? '', 'required' => true, 'col' => 'col-md-6']);
  ui_field(['name' => 'programme', 'label' => 'Programme', 'value' => $s['programme'] ?? '', 'required' => true, 'col' => 'col-md-6']);
  ui_field(['name' => 'account_status', 'label' => 'Account status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'value' => $s['status'] ?? 'active', 'required' => true, 'col' => 'col-md-6']);
  if (!$s) { ui_field(['name' => 'invitation_method', 'label' => 'How should they get access?', 'type' => 'select', 'options' => ['invite' => 'Send an email invitation', 'temporary' => 'Set a temporary password'], 'required' => true, 'col' => 'col-md-6']); } ?>
  <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit"><?= $s ? 'Save changes' : 'Create account' ?></button><a class="btn btn-outline-secondary" href="students.php">Cancel</a></div>
</form>
<?php ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
