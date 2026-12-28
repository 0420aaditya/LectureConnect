<?php
$pageTitle = 'Reports and analytics'; $role = 'admin'; $activePage = 'reports';
require_once __DIR__ . '/../includes/bootstrap.php';
$s = $analytics['status']; $total = array_sum($s);
$rate = fn($n) => number_format($n / $total * 100, 1) . '%';
include INC . 'portal-start.php';
?>
<?php ui_page_header('Reports and analytics', 'Demonstration figures for a whole semester.', '<button class="btn btn-outline-primary" disabled>Export (later phase)</button>', ['Dashboard' => 'dashboard.php', 'Reports' => null]); ?>
<form class="filter-bar" data-validate data-demo data-demo-message="Demo mode: report figures do not change yet. In Phase 3 they will use SQL queries for this date range." novalidate>
  <div><label class="form-label mb-1" for="date_from">From</label><input class="form-control" type="date" id="date_from" name="date_from" value="2026-07-01"></div>
  <div><label class="form-label mb-1" for="date_to">To</label><input class="form-control" type="date" id="date_to" name="date_to" value="2026-12-21"></div>
  <div class="align-self-end"><button class="btn btn-primary" type="submit">Apply dates</button></div>
</form>
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><?php ui_stat('Total appointments', $total, 'bi-calendar3'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Completion rate', $rate($s['completed']), 'bi-check2-all', $s['completed'] . ' completed'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('Cancellation rate', $rate($s['cancelled']), 'bi-slash-circle', $s['cancelled'] . ' cancelled'); ?></div>
  <div class="col-6 col-xl-3"><?php ui_stat('No-show rate', $rate($s['no_show']), 'bi-person-x', $s['no_show'] . ' no-shows'); ?></div>
</div>
<div class="row g-4">
  <div class="col-xl-7"><?php ui_card_open('Appointment trends'); ui_line_chart($analytics['months'], 'Appointments per month'); ui_card_close(); ?>
    <?php ui_card_open('Popular academic support categories'); ui_bar_chart($analytics['categories'], 'Appointments by support category'); ui_card_close(); ?>
    <?php ui_card_open('Department activity'); ui_bar_chart($analytics['departments'], 'Appointments by department'); ui_card_close(); ?></div>
  <div class="col-xl-5"><?php ui_card_open('Status distribution'); ui_donut_chart($s); ui_card_close(); ?>
    <?php ui_card_open('Lecturer workload'); ?>
      <div class="table-responsive"><table class="table table-stack align-middle mb-0"><thead><tr><th scope="col">Lecturer</th><th scope="col">Appointments</th><th scope="col">Completed</th></tr></thead><tbody>
      <?php foreach ([[1, 96, 61], [2, 78, 52], [3, 64, 41], [4, 51, 34], [5, 29, 18]] as [$id, $n, $c]): ?><tr><td data-label="Lecturer"><?= e(lecturer($id)['name']) ?></td><td data-label="Appointments"><?= $n ?></td><td data-label="Completed"><?= $c ?></td></tr><?php endforeach; ?></tbody></table></div>
    <?php ui_card_close(); ?>
    <?php ui_card_open('Student engagement'); ?><p class="mb-1"><strong>412</strong> of 640 students booked at least one appointment this semester.</p><p class="report-note mb-0">A count of booking activity only. It does not measure grades or academic performance.</p><?php ui_card_close(); ?></div>
</div>
<?php include INC . 'portal-end.php'; ?>
