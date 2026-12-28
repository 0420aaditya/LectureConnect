<?php
$pageTitle = 'Lecturer profile'; $role = 'student'; $activePage = 'lecturers';
require_once __DIR__ . '/../includes/bootstrap.php';
$lec = lecturer((int) ($_GET['id'] ?? 1));
include INC . 'portal-start.php';
if (!$lec) { ui_empty('bi-person-x', 'Lecturer not found', 'This profile does not exist.', '<a class="btn btn-primary" href="lecturers.php">Back to lecturers</a>'); include INC . 'portal-end.php'; return; }
$dept = department($lec['department_id']);
$slots = slots_for_lecturer($lec['id']);
?>
<?php ui_page_header($lec['name'], $dept['name'], '<a class="btn btn-accent" href="book-appointment.php?lecturer_id=' . (int) $lec['id'] . '"><i class="bi bi-calendar-plus" aria-hidden="true"></i> Book appointment</a>', ['Find lecturers' => 'lecturers.php', $lec['name'] => null]); ?>
<div class="row g-4">
  <div class="col-lg-4">
    <?php ui_card_open(); ?>
      <div class="text-center"><?= ui_avatar($lec['name'], 'avatar-xl') ?><h2 class="h5 mt-3 mb-0"><?= e($lec['name']) ?></h2><p class="text-muted"><?= e($dept['name']) ?></p></div>
      <dl class="detail-list mt-3">
        <dt>Subjects</dt><dd><?= e(lecturer_subject_names($lec)) ?></dd>
        <dt>Office</dt><dd><?= e($lec['office']) ?></dd>
        <dt>Email</dt><dd><a href="mailto:<?= e($lec['email']) ?>"><?= e($lec['email']) ?></a></dd>
        <dt>Meetings</dt><dd>Online or face-to-face, set per slot</dd>
      </dl>
    <?php ui_card_close(); ?>
  </div>
  <div class="col-lg-8">
    <?php ui_card_open('About'); ?><p class="mb-0"><?= e($lec['bio']) ?></p><?php ui_card_close(); ?>
    <?php ui_card_open('Availability'); ?>
      <?php if (!$slots): ui_empty('bi-calendar-x', 'No slots published', 'This lecturer has not added any availability yet.'); endif; ?>
      <?php foreach ($slots as $s): $open = $s['state'] === 'available' && $s['date'] >= DEMO_TODAY; ?>
        <div class="list-row">
          <div><strong><?= e(fmt_date($s['date'], 'D j M')) ?></strong>, <?= e(fmt_time($s['start']) . ' to ' . fmt_time($s['end'])) ?>
            <div class="cell-sub"><?= e(meeting_label($s['meeting_type'])) ?><?= $s['note'] ? ' &middot; ' . e($s['note']) : '' ?></div></div>
          <div class="d-flex align-items-center gap-2"><?= status_badge($open ? 'available' : $s['state']) ?>
            <?php if ($open): ?><a class="btn btn-sm btn-accent" href="book-appointment.php?lecturer_id=<?= (int) $lec['id'] ?>&amp;slot=<?= (int) $s['id'] ?>">Book this slot</a><?php endif; ?></div>
        </div>
      <?php endforeach; ?>
      <p class="report-note mt-3 mb-0">You can only choose slots marked Available. Requests need the lecturer's approval.</p>
    <?php ui_card_close(); ?>
  </div>
</div>
<?php include INC . 'portal-end.php'; ?>
