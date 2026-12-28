<?php
$pageTitle = 'Student feedback'; $role = 'lecturer'; $activePage = 'feedback';
require_once __DIR__ . '/../includes/bootstrap.php';
$mine = array_values(array_filter($feedback, fn($f) => $f['lecturer_id'] === DEMO_LECTURER));
$avg = $mine ? array_sum(array_column($mine, 'rating')) / count($mine) : 0;
include INC . 'portal-start.php';
?>
<?php ui_page_header('Student feedback', 'Ratings and comments from completed appointments.', '', ['Dashboard' => 'dashboard.php', 'Feedback' => null]); ?>
<div class="row g-4">
  <div class="col-lg-4"><?php ui_card_open('Average rating'); ?>
    <p class="display-5 fw-bold mb-0"><?= $mine ? number_format($avg, 1) : '-' ?><small class="fs-5 text-muted"> / 5</small></p>
    <p><?= ui_stars((int) round($avg)) ?> from <?= count($mine) ?> review<?= count($mine) === 1 ? '' : 's' ?></p>
    <?php $dist = []; for ($i = 5; $i >= 1; $i--) { $dist[$i . ' stars'] = count(array_filter($mine, fn($f) => $f['rating'] === $i)); } ui_bar_chart($dist, 'Ratings by number of stars'); ?>
  <?php ui_card_close(); ?></div>
  <div class="col-lg-8"><?php ui_card_open('Feedback history'); ?>
    <?php if (!$mine): ui_empty('bi-star', 'No feedback yet', 'Feedback appears after students rate completed appointments.'); endif; ?>
    <?php foreach ($mine as $f): $a = appointment($f['appointment_id']); ?>
      <div class="list-row align-items-start"><div><?= ui_stars($f['rating']) ?><p class="mb-1 mt-1">&ldquo;<?= e($f['comment']) ?>&rdquo;</p>
        <div class="cell-sub">Anonymous student &middot; <?= e($a['reference']) ?> &middot; <?= e($a['purpose']) ?></div></div><span class="cell-sub"><?= e(fmt_date($f['date'], 'j M Y')) ?></span></div>
    <?php endforeach; ?>
    <p class="report-note mt-3 mb-0">Student names are hidden to protect privacy.</p>
  <?php ui_card_close(); ?></div>
</div>
<?php include INC . 'portal-end.php'; ?>
