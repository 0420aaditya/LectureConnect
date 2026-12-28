<?php
$pageTitle = 'Student registration';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'auth-start.php';
$deptOptions = array_map(fn($d) => $d['name'], $departments);
?>
<h1>Create student account</h1><p class="auth-sub">Registration is for students. Lecturer and administrator accounts are created by an administrator.</p>
<div id="liveAlerts" aria-live="polite"></div>
<!-- Phase 3: POST to register.php, validate on the server, hash the password and insert into the users table. -->
<form method="post" action="register.php" data-validate data-demo data-demo-message="Demo mode: your registration is valid, but no account was created. Accounts are saved in Phase 3." class="row g-3" novalidate>
  <?php
  ui_field(['name' => 'student_name', 'label' => 'Full name', 'required' => true, 'autocomplete' => 'name']);
  ui_field(['name' => 'student_number', 'label' => 'Student ID', 'required' => true, 'col' => 'col-md-6', 'placeholder' => 'STU1234', 'attrs' => 'pattern="STU[0-9]{4}"', 'error' => 'Use the format STU followed by 4 digits, for example STU1024.']);
  ui_field(['name' => 'student_email', 'label' => 'University email', 'type' => 'email', 'required' => true, 'col' => 'col-md-6', 'error' => 'Enter your university email address.']);
  ui_field(['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'attrs' => 'minlength="8"', 'help' => 'At least 8 characters.', 'error' => 'Use at least 8 characters.', 'col' => 'col-md-6']);
  ui_field(['name' => 'confirm_password', 'label' => 'Confirm password', 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password', 'attrs' => 'data-match="#password"', 'error' => 'Confirm your password.', 'col' => 'col-md-6']);
  ui_field(['name' => 'department_id', 'label' => 'Department', 'type' => 'select', 'options' => $deptOptions, 'required' => true, 'col' => 'col-md-6', 'error' => 'Choose your department.']);
  ui_field(['name' => 'programme', 'label' => 'Programme or course', 'required' => true, 'col' => 'col-md-6', 'placeholder' => 'e.g. BSc Computing']);
  ui_checkbox('terms', 'I accept the <a href="#">terms and conditions</a>', true);
  ?>
  <div class="col-12"><button class="btn btn-primary w-100" type="submit">Create account</button></div>
  <p class="col-12 text-center mb-0">Already registered? <a href="<?= url('login.php') ?>">Log in</a></p>
</form>
<?php include INC . 'auth-end.php'; ?>
