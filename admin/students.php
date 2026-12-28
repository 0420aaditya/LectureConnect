<?php
$pageTitle = 'Students'; $role = 'admin'; $activePage = 'students';
require_once __DIR__ . '/../includes/bootstrap.php';
$deptNames = array_map(fn($d) => $d['name'], $departments);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Students', 'Student accounts. Students register themselves; you can also add or edit them here.', '<a class="btn btn-accent" href="student-form.php"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add student</a>', ['Dashboard' => 'dashboard.php', 'Students' => null]); ?>
<?php ui_filterbar('studentsTable', 'Search by name, ID or email', ['Department' => $deptNames, 'Status' => ['active' => 'Active', 'inactive' => 'Inactive']]); ?>
<?php ui_card_open(); ?>
<div class="table-responsive"><table class="table table-stack align-middle" id="studentsTable">
  <thead><tr><th scope="col">Student ID</th><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Department</th><th scope="col">Registered</th><th scope="col">Status</th><th scope="col">Actions</th></tr></thead>
  <tbody>
  <?php foreach ($students as $s): $dept = department($s['department_id']); ?>
    <tr data-search="<?= e(strtolower($s['name'] . ' ' . $s['student_number'] . ' ' . $s['email'])) ?>" data-department="<?= e(strtolower($dept['name'])) ?>" data-status="<?= e($s['status']) ?>">
      <td data-label="Student ID"><strong><?= e($s['student_number']) ?></strong></td>
      <td data-label="Name"><?= e($s['name']) ?></td><td data-label="Email"><?= e($s['email']) ?></td>
      <td data-label="Department"><?= e($dept['code']) ?></td><td data-label="Registered"><?= e(fmt_date($s['registered'], 'j M Y')) ?></td>
      <td data-label="Status" class="status-cell"><?= status_badge($s['status']) ?></td>
      <td data-label="Actions" class="actions-cell"><div class="d-flex flex-wrap gap-1">
        <a class="btn btn-sm btn-outline-primary" href="student-details.php?id=<?= (int) $s['id'] ?>">View</a>
        <a class="btn btn-sm btn-outline-secondary" href="student-form.php?id=<?= (int) $s['id'] ?>">Edit</a>
        <?php if ($s['status'] === 'active'): ?><button class="btn btn-sm btn-outline-danger" data-confirm="Deactivate <?= e($s['name']) ?>? They will not be able to log in." data-confirm-button="Deactivate" data-confirm-status="inactive" data-confirm-done="Account deactivated (demo only)."><i class="bi bi-pause-circle" aria-hidden="true"></i> Deactivate</button>
        <?php else: ?><button class="btn btn-sm btn-outline-success" data-confirm="Activate <?= e($s['name']) ?>?" data-confirm-button="Activate" data-confirm-status="active" data-confirm-done="Account activated (demo only)."><i class="bi bi-play-circle" aria-hidden="true"></i> Activate</button><?php endif; ?>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <tr class="no-results d-none"><td colspan="7"><?php ui_empty('bi-search', 'No students match', 'Try a different search or clear the filters.'); ?></td></tr>
  </tbody></table></div>
<?php ui_pagination(1, 3); ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
