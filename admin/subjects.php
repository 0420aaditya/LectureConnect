<?php
$pageTitle = 'Subjects'; $role = 'admin'; $activePage = 'subjects';
require_once __DIR__ . '/../includes/bootstrap.php';
$deptNames = array_map(fn($d) => $d['name'], $departments);
$lecOptions = array_map(fn($l) => $l['name'], $lecturers);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Subjects', 'Subjects offered by each department and the lecturer who teaches them.', '<button class="btn btn-accent" data-fill="#subjectModal" data-modal-title="Add subject" data-bs-toggle="modal" data-bs-target="#subjectModal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add subject</button>', ['Dashboard' => 'dashboard.php', 'Subjects' => null]); ?>
<?php ui_filterbar('subjectsTable', 'Search by subject name or code', ['Department' => $deptNames]); ?>
<?php ui_card_open(); ?>
<div class="table-responsive"><table class="table table-stack align-middle" id="subjectsTable">
  <thead><tr><th scope="col">Subject</th><th scope="col">Code</th><th scope="col">Department</th><th scope="col">Lecturer</th><th scope="col">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($subjects as $s): $dept = department($s['department_id']); $values = ['subject_name' => $s['name'], 'subject_code' => $s['code'], 'department_id' => (string) $s['department_id'], 'lecturer_id' => (string) $s['lecturer_id']]; ?>
    <tr data-search="<?= e(strtolower($s['name'] . ' ' . $s['code'])) ?>" data-department="<?= e(strtolower($dept['name'])) ?>">
      <td data-label="Subject"><strong><?= e($s['name']) ?></strong></td><td data-label="Code"><?= e($s['code']) ?></td><td data-label="Department"><?= e($dept['name']) ?></td><td data-label="Lecturer"><?= e(lecturer($s['lecturer_id'])['name']) ?></td>
      <td data-label="Actions" class="actions-cell"><div class="d-flex gap-1 flex-wrap">
        <button class="btn btn-sm btn-outline-primary" data-fill="#subjectModal" data-modal-title="Edit subject" data-values="<?= e(json_encode($values)) ?>" data-bs-toggle="modal" data-bs-target="#subjectModal"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</button>
        <button class="btn btn-sm btn-outline-danger" data-confirm="Delete <?= e($s['name']) ?> (<?= e($s['code']) ?>)? Appointments that refer to it must be kept in Phase 3." data-confirm-button="Delete subject" data-confirm-remove="1" data-confirm-done="Subject removed from this demo list (nothing was deleted)."><i class="bi bi-trash" aria-hidden="true"></i> Delete</button></div></td></tr>
  <?php endforeach; ?>
  <tr class="no-results d-none"><td colspan="5"><?php ui_empty('bi-search', 'No subjects match', 'Try a different search or department.'); ?></td></tr></tbody></table></div>
<?php ui_card_close(); ?>
<div class="modal fade" id="subjectModal" tabindex="-1" aria-labelledby="subjectModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered">
  <form class="modal-content" method="post" action="subjects.php" data-validate data-demo data-demo-message="Demo mode: the subject is valid but was not saved." novalidate>
    <div class="modal-header"><h2 class="modal-title fs-5" id="subjectModalLabel">Add subject</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body"><div class="row g-3">
      <?php ui_field(['name' => 'subject_name', 'label' => 'Subject name', 'required' => true]);
      ui_field(['name' => 'subject_code', 'label' => 'Subject code', 'required' => true, 'col' => 'col-md-6']);
      ui_field(['name' => 'department_id', 'id' => 'subject_department_id', 'label' => 'Department', 'type' => 'select', 'options' => $deptNames, 'required' => true, 'col' => 'col-md-6']);
      ui_field(['name' => 'lecturer_id', 'id' => 'subject_lecturer_id', 'label' => 'Assigned lecturer', 'type' => 'select', 'options' => $lecOptions, 'required' => true]); ?></div></div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save subject</button></div>
  </form></div></div>
<?php include INC . 'portal-end.php'; ?>
