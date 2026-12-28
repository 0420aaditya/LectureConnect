<?php
$pageTitle = 'Feedback'; $role = 'student'; $activePage = 'feedback';
require_once __DIR__ . '/../includes/bootstrap.php';
$mine = appointments_by('student_id', DEMO_STUDENT);
$completed = array_values(array_filter($mine, fn($a) => $a['status'] === 'completed'));
$a = isset($_GET['id']) ? appointment((int) $_GET['id']) : null;
if ($a && $a['student_id'] !== DEMO_STUDENT) { $a = null; }
$existing = $a ? feedback_for_appointment($a['id']) : null;
include INC . 'portal-start.php';
?>
<?php ui_page_header('Feedback', 'Rate a completed session and help lecturers improve.', '', ['Dashboard' => 'dashboard.php', 'Feedback' => null]); ?>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if (!$a): ?>
      <?php ui_card_open('Choose a completed appointment'); ?>
        <?php if (!$completed): ui_empty('bi-star', 'Nothing to review yet', 'You can leave feedback once an appointment is completed.'); endif; ?>
        <?php foreach ($completed as $c): $fb = feedback_for_appointment($c['id']); ?>
          <div class="list-row"><div><strong><?= e(lecturer($c['lecturer_id'])['name']) ?></strong><div class="cell-sub"><?= e($c['reference'] . ', ' . fmt_date($c['date'], 'j M Y') . ', ' . $c['purpose']) ?></div></div>
            <?php if ($fb): ?><span><?= ui_stars($fb['rating']) ?> Submitted</span><?php else: ?><a class="btn btn-sm btn-accent" href="feedback.php?id=<?= (int) $c['id'] ?>">Give feedback</a><?php endif; ?></div>
        <?php endforeach; ?>
      <?php ui_card_close(); ?>
    <?php elseif ($a['status'] !== 'completed'): ?>
      <div class="alert alert-warning"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i> Feedback can only be given for completed appointments. <a href="feedback.php">Choose another appointment</a>.</div>
    <?php elseif ($existing): ?>
      <?php ui_card_open('Feedback submitted'); ?>
        <p class="mb-2"><i class="bi bi-check-circle text-success" aria-hidden="true"></i> Thank you. You rated this session <?= ui_stars($existing['rating']) ?></p>
        <blockquote class="mb-0">&ldquo;<?= e($existing['comment']) ?>&rdquo;</blockquote>
      <?php ui_card_close(); ?>
    <?php else: ?>
      <?php ui_card_open('Your feedback'); ?>
        <!-- Phase 3: POST rating and feedback_comment, check the appointment is completed and belongs to this student. -->
        <form method="post" action="feedback.php?id=<?= (int) $a['id'] ?>" data-validate data-demo data-demo-message="Thank you! Demo mode: your feedback is valid but was not saved." class="row g-3" novalidate>
          <input type="hidden" name="appointment_id" value="<?= (int) $a['id'] ?>">
          <div class="col-12"><?php ui_rating_input('rating'); ?></div>
          <?php ui_field(['name' => 'feedback_comment', 'label' => 'Comment', 'type' => 'textarea', 'rows' => 4, 'required' => true, 'attrs' => 'minlength="10"', 'error' => 'Please write at least 10 characters.', 'help' => 'What went well, and what could be better?']); ?>
          <div class="col-12"><button class="btn btn-accent" type="submit">Submit feedback</button></div>
        </form>
      <?php ui_card_close(); ?>
    <?php endif; ?>
  </div>
  <?php if ($a): $lec = lecturer($a['lecturer_id']); ?>
  <div class="col-lg-5"><?php ui_card_open('Appointment'); ?>
    <dl class="detail-list mb-0"><dt>Reference</dt><dd><?= e($a['reference']) ?></dd><dt>Lecturer</dt><dd><?= e($lec['name']) ?></dd><dt>Date</dt><dd><?= e(fmt_date($a['date'], 'j M Y')) ?></dd><dt>Purpose</dt><dd><?= e($a['purpose']) ?></dd></dl>
  <?php ui_card_close(); ?></div>
  <?php endif; ?>
</div>
<?php include INC . 'portal-end.php'; ?>
