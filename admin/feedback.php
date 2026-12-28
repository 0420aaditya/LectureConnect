<?php
$pageTitle = 'Feedback'; $role = 'admin'; $activePage = 'feedback';
require_once __DIR__ . '/../includes/bootstrap.php';
$avg = array_sum(array_column($feedback, 'rating')) / count($feedback);
$lecNames = array_map(fn($l) => $l['name'], $lecturers);
include INC . 'portal-start.php';
?>
<?php ui_page_header('Feedback', 'Review ratings and comments from completed appointments.', '', ['Dashboard' => 'dashboard.php', 'Feedback' => null]); ?>
<div class="row g-3 mb-3"><div class="col-sm-6 col-xl-3"><?php ui_stat('Average rating', number_format($avg, 1) . ' / 5', 'bi-star'); ?></div><div class="col-sm-6 col-xl-3"><?php ui_stat('Feedback records', count($feedback), 'bi-chat-text'); ?></div></div>
<?php ui_filterbar('feedbackTable', 'Search comments', ['Lecturer' => $lecNames, 'Rating' => ['5' => '5 stars', '4' => '4 stars', '3' => '3 stars']]); ?>
<?php ui_card_open(); ?>
<div class="table-responsive"><table class="table table-stack align-middle" id="feedbackTable">
  <thead><tr><th scope="col">Reference</th><th scope="col">Student</th><th scope="col">Lecturer</th><th scope="col">Rating</th><th scope="col">Comment</th><th scope="col">Date</th></tr></thead><tbody>
  <?php foreach ($feedback as $f): $a = appointment($f['appointment_id']); ?>
    <tr data-search="<?= e(strtolower($f['comment'])) ?>" data-lecturer="<?= e(strtolower(lecturer($f['lecturer_id'])['name'])) ?>" data-rating="<?= (int) $f['rating'] ?> stars">
      <td data-label="Reference"><a href="appointment-details.php?id=<?= (int) $a['id'] ?>"><?= e($a['reference']) ?></a></td><td data-label="Student"><?= e(student($f['student_id'])['name']) ?></td><td data-label="Lecturer"><?= e(lecturer($f['lecturer_id'])['name']) ?></td>
      <td data-label="Rating"><?= ui_stars($f['rating']) ?></td><td data-label="Comment"><?= e($f['comment']) ?></td><td data-label="Date"><?= e(fmt_date($f['date'], 'j M Y')) ?></td></tr>
  <?php endforeach; ?>
  <tr class="no-results d-none"><td colspan="6"><?php ui_empty('bi-search', 'No feedback matches', 'Try a different search or filter.'); ?></td></tr></tbody></table></div>
<?php ui_card_close(); ?>
<?php include INC . 'portal-end.php'; ?>
