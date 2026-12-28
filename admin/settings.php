<?php
$pageTitle = 'Settings'; $role = 'admin'; $activePage = 'settings';
require_once __DIR__ . '/../includes/bootstrap.php';
include INC . 'portal-start.php';
?>
<?php ui_page_header('Settings', 'Administrator profile, password and notifications.', '', ['Dashboard' => 'dashboard.php', 'Settings' => null]); ?>
<div class="row g-4">
  <div class="col-12"><?php ui_card_open('Administrator profile'); ?>
    <form method="post" action="settings.php" data-validate data-demo data-demo-message="Demo mode: profile changes were not saved." class="row g-3" novalidate>
      <?php ui_field(['name' => 'admin_name', 'label' => 'Name', 'value' => 'System Administrator', 'required' => true, 'col' => 'col-md-6']);
      ui_field(['name' => 'admin_email', 'label' => 'Email', 'type' => 'email', 'value' => 'admin@university.example', 'required' => true, 'col' => 'col-md-6']); ?>
      <div class="col-12"><button class="btn btn-primary" type="submit">Save profile</button></div>
    </form>
  <?php ui_card_close(); ?></div>
  <div class="col-lg-6"><?php ui_card_open('Change password'); ?>
    <!-- Phase 3: verify current_password against the stored hash before saving a new hash. -->
    <form method="post" action="settings.php" data-validate data-demo data-demo-message="Demo mode: the new password is valid but was not changed." class="row g-3" novalidate>
      <?php ui_field(['name' => 'current_password', 'label' => 'Current password', 'type' => 'password', 'required' => true]);
      ui_field(['name' => 'new_password', 'label' => 'New password', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'attrs' => 'minlength="8"', 'error' => 'Use at least 8 characters.', 'help' => 'At least 8 characters.']);
      ui_field(['name' => 'confirm_password', 'label' => 'Confirm new password', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'attrs' => 'data-match="#new_password"', 'error' => 'Confirm your new password.']); ?>
      <div class="col-12"><button class="btn btn-primary" type="submit">Update password</button></div>
    </form>
  <?php ui_card_close(); ?></div>
  <div class="col-lg-6"><?php ui_card_open('Notification preferences'); ?>
    <form method="post" action="settings.php" data-validate data-demo data-demo-message="Demo mode: preferences were not saved." class="row g-3" novalidate>
      <?php ui_checkbox('notify_status', 'Tell me when a new lecturer or student account is created', false, true);
      ui_checkbox('notify_reminder', 'Send me a weekly summary of appointment activity', false, true);
      ui_checkbox('notify_email', 'Also send notifications to my email', false, false); ?>
      <div class="col-12"><button class="btn btn-primary" type="submit">Save preferences</button></div>
    </form>
  <?php ui_card_close(); ?></div>
</div>
<?php include INC . 'portal-end.php'; ?>
