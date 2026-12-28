<?php
$pageTitle = 'Features'; $activePage = 'features';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'public-start.php';
$features = [
  ['bi-calendar-plus', 'Appointment booking', 'Choose a lecturer, an open slot, a meeting type and a reason for the visit.'],
  ['bi-clock', 'Lecturer availability', 'Lecturers add, edit and block time slots. Students only see slots that can be booked.'],
  ['bi-list-check', 'Appointment management', 'Approve, reject, cancel, complete or mark a no-show, all in one list.'],
  ['bi-bell', 'Notifications', 'Updates and reminders when a request is approved, rejected, changed or cancelled.'],
  ['bi-star', 'Feedback', 'Students rate completed sessions. Lecturers and administrators can review the ratings.'],
  ['bi-graph-up', 'Administrative monitoring', 'Reports show appointment trends, completion, cancellations and popular topics.'],
];
?>
<section class="hero"><div class="container"><h1>Features</h1><p class="lead mb-0">Everything needed to arrange and track academic support appointments.</p></div></section>
<section class="section"><div class="container"><div class="row g-4">
  <?php foreach ($features as [$icon, $title, $text]): ?>
    <div class="col-md-6 col-lg-4"><div class="feature-card"><span class="stat-icon"><i class="bi <?= $icon ?>" aria-hidden="true"></i></span><h2 class="h5"><?= e($title) ?></h2><p class="mb-0"><?= e($text) ?></p></div></div>
  <?php endforeach; ?>
</div></div></section>
<?php include INC . 'footer.php'; ?>
