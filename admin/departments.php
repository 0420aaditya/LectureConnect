<?php
$pageTitle = 'Departments'; $role = 'admin'; $activePage = 'departments';
require_once __DIR__ . '/../includes/bootstrap.php';
include INC . 'portal-start.php';
?>
<?php ui_page_header('Departments', 'Academic departments used for lecturers, subjects and reports.', '<button class="btn btn-accent" data-fill="#deptModal" data-modal-title="Add department" data-bs-toggle="modal" data-bs-target="#deptModal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add department</button>', ['Dashboard' => 'dashboard.php', 'Departments' => null]); ?>
<?php ui_card_open(); ?>
<div class="table-responsive"><table class="table table-stack align-middle">
  <thead><tr><th scope="col">Department</th><th scope="col">Code</th><th scope="col">Description</th><th scope="col">Lecturers</th><th scope="col">Subjects</th><th scope="col">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($departments as $d):
      $nl = count(array_filter($lecturers, fn($l) => $l['department_id'] === $d['id']));
      $ns = count(array_filter($subjects, fn($s) => $s['department_id'] === $d['id']));
      $values = ['department_name' => $d['name'], 'department_code' => $d['code'], 'department_description' => $d['description']]; ?>
    <tr><td data-label="Department"><strong><?= e($d['name']) ?></strong></td><td data-label="Code"><?= e($d['code']) ?></td><td data-label="Description"><?= e($d['description']) ?></td><td data-label="Lecturers"><?= $nl ?></td><td data-label="Subjects"><?= $ns ?></td>
      <td data-label="Actions" class="actions-cell"><div class="d-flex gap-1 flex-wrap">
        <button class="btn btn-sm btn-outline-primary" data-fill="#deptModal" data-modal-title="Edit department" data-values="<?= e(json_encode($values)) ?>" data-bs-toggle="modal" data-bs-target="#deptModal"><i class="bi bi-pencil" aria-hidden="true"></i> Edit</button>
        <button class="btn btn-sm btn-outline-danger" data-confirm="Delete <?= e($d['name']) ?>? It has <?= $nl ?> lecturer(s) and <?= $ns ?> subject(s). In Phase 3 a department that is still in use will be blocked." data-confirm-button="Delete department" data-confirm-remove="1" data-confirm-done="Department removed from this demo list (nothing was deleted)."><i class="bi bi-trash" aria-hidden="true"></i> Delete</button></div></td></tr>
  <?php endforeach; ?></tbody></table></div>
<?php ui_card_close(); ?>
<div class="modal fade" id="deptModal" tabindex="-1" aria-labelledby="deptModalLabel" aria-hidden="true"><div class="modal-dialog modal-dialog-centered">
  <form class="modal-content" method="post" action="departments.php" data-validate data-demo data-demo-message="Demo mode: the department is valid but was not saved." novalidate>
    <div class="modal-header"><h2 class="modal-title fs-5" id="deptModalLabel">Add department</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body"><div class="row g-3">
      <?php ui_field(['name' => 'department_name', 'label' => 'Department name', 'required' => true]);
      ui_field(['name' => 'department_code', 'label' => 'Department code', 'required' => true, 'attrs' => 'maxlength="6"']);
      ui_field(['name' => 'department_description', 'label' => 'Description', 'type' => 'textarea', 'rows' => 3]); ?></div></div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save department</button></div>
  </form></div></div>
<?php include INC . 'portal-end.php'; ?>
