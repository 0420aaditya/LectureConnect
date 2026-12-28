<?php
$pageTitle = 'Find lecturers'; $role = 'student'; $activePage = 'lecturers';
require_once __DIR__ . '/../includes/bootstrap.php';
$deptNames = array_map(fn($d) => $d['name'], $departments);
$subjectNames = array_map(fn($s) => $s['name'], $subjects);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Find lecturers', 'Search by name or subject, then book an open slot.', '', ['Dashboard' => 'dashboard.php', 'Find lecturers' => null]); ?>
<?php ui_filterbar('lecturerGrid', 'Search by lecturer name', ['Department' => $deptNames, 'Subject' => $subjectNames, 'Availability' => ['available' => 'Available']]); ?>

<div data-skeleton="#lecturerGrid" class="row g-4" aria-hidden="true"><?php for ($i = 0; $i < 3; $i++): ?><div class="col-md-6 col-xl-4"><div class="skeleton" style="height:260px"></div></div><?php endfor; ?></div>
<div class="row g-4" id="lecturerGrid">
  <?php foreach ($lecturers as $lec): if ($lec['status'] !== 'active') { continue; } ?>
    <div class="col-md-6 col-xl-4" data-filter-wrap><?php ui_lecturer_card($lec); ?></div>
  <?php endforeach; ?>
  <div class="col-12 d-none" data-no-results="#lecturerGrid"><?php ui_empty('bi-search', 'No lecturers found', 'Try a different name, subject or department.'); ?></div>
</div>
<?php ui_pagination(1, 1); ?>
<?php include INC . 'portal-end.php'; ?>
