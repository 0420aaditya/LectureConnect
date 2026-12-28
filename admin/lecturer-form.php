<?php
$pageTitle = 'Lecturer form'; $role = 'admin'; $activePage = 'lecturers';
require_once __DIR__ . '/../includes/bootstrap.php';
$l = isset($_GET['id']) ? lecturer((int) $_GET['id']) : null;   // no id = add a new lecturer
$deptOptions = array_map(fn($d) => $d['name'], $departments);
include INC . 'portal-start.php';
?>
<?php ui_page_header($l ? 'Edit lecturer' : 'Add lecturer', $l ? $l['name'] : 'Lecturer accounts are created by administrators.', '', ['Lecturers' => 'lecturers.php', $l ? 'Edit' : 'Add' => null]); ?>
<?php ui_card_open(); ?>
<!-- Phase 3: INSERT into users + lecturer details, and link the chosen subjects. -->
<form method="post" action="lecturer-form.php<?= $l ? '?id=' . (int) $l['id'] : '' ?>" data-validate data-demo data-demo-message="Demo mode: the form is valid but no account was saved." class="row g-3" novalidate>
  <?php ui_field(['name' => 'lecturer_name', 'label' => 'Full name', 'value' => $l['name'] ?? '', 'required' => true]);
  ui_field(['name' => 'lecturer_email', 'label' => 'University email', 'type' => 'email', 'value' => $l['email'] ?? '', 'required' => true, 'col' => 'col-md-6', 'error' => 'Enter a valid email address.']);
  ui_field(['name' => 'department_id', 'label' => 'Department', 'type' => 'select', 'options' => $deptOptions, 'value' => $l['department_id'] ?? '', 'required' => true, 'col' => 'col-md-6']);
  ui_field(['name' => 'office_location', 'label' => 'Office location', 'value' => $l['office'] ?? '', 'required' => true, 'col' => 'col-md-6']);
  ui_field(['name' => 'account_status', 'label' => 'Account status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive'], 'value' => $l['status'] ?? 'active', 'required' => true, 'col' => 'col-md-6']);
  ui_field(['name' => 'lecturer_bio', 'label' => 'Short biography', 'type' => 'textarea', 'rows' => 3, 'value' => $l['bio'] ?? '']); ?>
  <fieldset class="col-12"><legend class="form-label fs-6">Subjects taught</legend><div class="d-flex flex-wrap gap-3">
    <?php foreach ($subjects as $sub): ?><div class="form-check"><input class="form-check-input" type="checkbox" name="subject_id[]" id="sub<?= (int) $sub['id'] ?>" value="<?= (int) $sub['id'] ?>"<?= $l && in_array($sub['id'], $l['subject_ids'], true) ? ' checked' : '' ?>><label class="form-check-label" for="sub<?= (int) $sub['id'] ?>"><?= e($sub['name']) ?></label></div><?php endforeach; ?></div></fieldset>
  <?php if (!$l) { ui_field(['name' => 'invitation_method', 'label' => 'How should they get access?', 'type' => 'select', 'options' => ['invite' => 'Send an email invitation', 'temporary' => 'Set a temporary password'], 'required' => true, 'col' => 'col-md-6']); } ?>
  <div class="col-12 d-flex gap-2"><button class="btn btn-primary" type="submit"><?= $l ? 'Save changes' : 'Create account' ?></button><a class="btn btn-outline-secondary" href="lecturers.php">Cancel</a></div>
</form>
<?php ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
