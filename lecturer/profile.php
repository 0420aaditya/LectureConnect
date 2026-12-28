<?php
$pageTitle = 'My profile'; $role = 'lecturer'; $activePage = 'profile';
require_once __DIR__ . '/../includes/bootstrap.php';
$me = lecturer(DEMO_LECTURER);
$deptOptions = array_map(fn($d) => $d['name'], $departments);
include INC . 'portal-start.php';
?>
<?php ui_page_header('My profile', 'This is what students see on your lecturer profile.', '', ['Dashboard' => 'dashboard.php', 'Profile' => null]); ?>
<div class="row g-4">
  <div class="col-lg-4"><?php ui_card_open(); ?>
    <div class="text-center"><?= ui_avatar($me['name'], 'avatar-xl') ?><h2 class="h5 mt-3 mb-0"><?= e($me['name']) ?></h2><p class="text-muted"><?= e(department($me['department_id'])['name']) ?></p></div>
    <dl class="detail-list"><dt>Office</dt><dd><?= e($me['office']) ?></dd><dt>Subjects</dt><dd><?= e(lecturer_subject_names($me)) ?></dd></dl>
    <button class="btn btn-outline-primary w-100" disabled>Change photo (coming later)</button>
  <?php ui_card_close(); ?></div>
  <div class="col-lg-8"><?php ui_card_open('Edit profile'); ?>
    <form method="post" action="profile.php" data-validate data-demo data-demo-message="Demo mode: your changes are valid but were not saved." class="row g-3" novalidate>
      <?php ui_field(['name' => 'lecturer_name', 'label' => 'Name', 'value' => $me['name'], 'required' => true]);
      ui_field(['name' => 'lecturer_email', 'label' => 'Email', 'type' => 'email', 'value' => $me['email'], 'required' => true, 'col' => 'col-md-6']);
      ui_field(['name' => 'department_id', 'label' => 'Department', 'type' => 'select', 'options' => $deptOptions, 'value' => $me['department_id'], 'required' => true, 'col' => 'col-md-6', 'help' => 'Departments are managed by an administrator.', 'attrs' => 'disabled']);
      ui_field(['name' => 'office_location', 'label' => 'Office location', 'value' => $me['office'], 'required' => true]);
      ui_field(['name' => 'lecturer_bio', 'label' => 'Biography', 'type' => 'textarea', 'rows' => 3, 'value' => $me['bio'], 'required' => true]); ?>
      <fieldset class="col-12"><legend class="form-label fs-6">Subjects you teach</legend><p class="form-text mt-0">Assigned by an administrator.</p>
        <div class="d-flex flex-wrap gap-3"><?php foreach ($me['subject_ids'] as $sid): ?><span class="status-badge status-booked"><i class="bi bi-book" aria-hidden="true"></i> <?= e(subject($sid)['name']) ?></span><?php endforeach; ?></div></fieldset>
      <div class="col-12"><button class="btn btn-primary" type="submit">Save profile</button></div>
    </form>
  <?php ui_card_close(); ?></div>
</div>
<?php include INC . 'portal-end.php'; ?>
