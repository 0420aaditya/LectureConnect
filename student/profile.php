<?php
$pageTitle = 'My profile'; $role = 'student'; $activePage = 'profile';
require_once __DIR__ . '/../includes/bootstrap.php';
$me = student(DEMO_STUDENT);
$deptOptions = array_map(fn($d) => $d['name'], $departments);
include INC . 'portal-start.php';
?>
<?php ui_page_header('My profile', 'Your student details.', '', ['Dashboard' => 'dashboard.php', 'Profile' => null]); ?>
<div class="row g-4">
  <div class="col-lg-4"><?php ui_card_open(); ?>
    <div class="text-center"><?= ui_avatar($me['name'], 'avatar-xl') ?><h2 class="h5 mt-3 mb-0"><?= e($me['name']) ?></h2><p class="text-muted mb-1"><?= e($me['student_number']) ?></p><?= status_badge($me['status']) ?></div>
    <button class="btn btn-outline-primary w-100 mt-3" disabled>Change photo (coming later)</button>
  <?php ui_card_close(); ?></div>
  <div class="col-lg-8"><?php ui_card_open('Personal information'); ?>
    <!-- Phase 3: POST to this page, then UPDATE the students row for the logged-in user only. -->
    <form method="post" action="profile.php" data-validate data-demo data-demo-message="Demo mode: your changes are valid but were not saved." class="row g-3" novalidate>
      <?php ui_field(['name' => 'student_name', 'label' => 'Full name', 'value' => $me['name'], 'required' => true]);
      ui_field(['name' => 'student_number', 'label' => 'Student ID', 'value' => $me['student_number'], 'col' => 'col-md-6', 'attrs' => 'readonly', 'help' => 'Ask an administrator to change your student ID.']);
      ui_field(['name' => 'student_email', 'label' => 'University email', 'type' => 'email', 'value' => $me['email'], 'required' => true, 'col' => 'col-md-6']);
      ui_field(['name' => 'department_id', 'label' => 'Department', 'type' => 'select', 'options' => $deptOptions, 'value' => $me['department_id'], 'required' => true, 'col' => 'col-md-6']);
      ui_field(['name' => 'programme', 'label' => 'Programme', 'value' => $me['programme'], 'required' => true, 'col' => 'col-md-6']); ?>
      <div class="col-12"><button class="btn btn-primary" type="submit">Save changes</button></div>
    </form>
  <?php ui_card_close(); ?></div>
</div>
<?php include INC . 'portal-end.php'; ?>
