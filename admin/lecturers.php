<?php
$pageTitle = 'Lecturers'; $role = 'admin'; $activePage = 'lecturers';
require_once __DIR__ . '/../includes/bootstrap.php';
$deptNames = array_map(fn($d) => $d['name'], $departments);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Lecturers', 'Lecturer accounts are created by administrators.', '<a class="btn btn-accent" href="lecturer-form.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add lecturer</a>', ['Dashboard' => 'dashboard.php', 'Lecturers' => null]); ?>
<?php ui_filterbar('lecturersTable', 'Search by name or email', ['Department' => $deptNames, 'Status' => ['active' => 'Active', 'inactive' => 'Inactive']]); ?>
<?php ui_card_open(); ?>
<div class="table-responsive"><table class="table table-stack align-middle" id="lecturersTable">
  <thead><tr><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Department</th><th scope="col">Subjects</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($lecturers as $l): $dept = department($l['department_id']); ?>
    <tr data-search="<?= e(strtolower($l['name'] . ' ' . $l['email'])) ?>" data-department="<?= e(strtolower($dept['name'])) ?>" data-status="<?= e($l['status']) ?>">
      <td data-label="Name"><?php ui_person($l['name'], $l['office']); ?></td><td data-label="Email"><?= e($l['email']) ?></td>
      <td data-label="Department"><?= e($dept['code']) ?></td><td data-label="Subjects"><?= e(lecturer_subject_names($l)) ?></td>
      <td data-label="Status" class="status-cell"><?= status_badge($l['status']) ?></td>
      <td data-label="Actions" class="actions-cell"><div class="d-flex flex-wrap gap-1">
        <a class="btn btn-sm btn-outline-primary" href="lecturer-details.php?id=<?= (int) $l['id'] ?>">View</a>
        <a class="btn btn-sm btn-outline-secondary" href="lecturer-form.php?id=<?= (int) $l['id'] ?>">Edit</a>
        <?php if ($l['status'] === 'active'): ?><button class="btn btn-sm btn-outline-danger" data-confirm="Deactivate <?= e($l['name']) ?>? Students will no longer see their slots." data-confirm-button="Deactivate" data-confirm-status="inactive" data-confirm-done="Account deactivated (demo only)."><i class="bi bi-pause-circle" aria-hidden="true"></i> Deactivate</button>
        <?php else: ?><button class="btn btn-sm btn-outline-success" data-confirm="Activate <?= e($l['name']) ?>?" data-confirm-button="Activate" data-confirm-status="active" data-confirm-done="Account activated (demo only)."><i class="bi bi-play-circle" aria-hidden="true"></i> Activate</button><?php endif; ?>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <tr class="no-results d-none"><td colspan="6"><?php ui_empty('bi-search', 'No lecturers match', 'Try a different search or clear the filters.'); ?></td></tr>
  </tbody></table></div>
<?php ui_pagination(1, 1); ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
