<?php
$pageTitle = 'Book appointment'; $role = 'student'; $activePage = 'lecturers';
require_once __DIR__ . '/../includes/bootstrap.php';
$lec = lecturer((int) ($_GET['lecturer_id'] ?? 1));
$selectedSlot = (int) ($_GET['slot'] ?? 0);
$lecturerOptions = [];
foreach ($lecturers as $l) { if ($l['status'] === 'active') { $lecturerOptions[$l['id']] = $l['name']; } }
$slots = $lec ? slots_for_lecturer($lec['id']) : [];
$dates = array_unique(array_column($slots, 'date'));
include INC . 'portal-start.php';
?>
<?php ui_page_header('Book appointment', 'Choose an available slot and tell the lecturer how they can help.', '', ['Find lecturers' => 'lecturers.php', 'Book appointment' => null]); ?>
<div class="alert alert-warning" role="note"><i class="bi bi-info-circle" aria-hidden="true"></i> <strong>Your request is not confirmed yet.</strong> The lecturer must approve it first. You will see the decision under My appointments.</div>

<?php if (!$lec): ui_empty('bi-person-x', 'Choose a lecturer first', 'Pick a lecturer to see their available slots.', '<a class="btn btn-primary" href="lecturers.php">Find a lecturer</a>'); include INC . 'portal-end.php'; return; endif; ?>
<form method="post" action="book-appointment.php" data-validate data-demo data-custom-success data-success-modal="#bookingDone" novalidate>
  <!-- Phase 3: POST to this page, check the slot is still free inside a database transaction, then insert into appointments. -->
  <div class="row g-4">
    <div class="col-lg-8">
      <?php ui_card_open('1. Lecturer and time'); ?>
        <div class="row g-3 mb-3">
          <?php ui_field(['name' => 'lecturer_id', 'label' => 'Lecturer', 'type' => 'select', 'options' => $lecturerOptions, 'value' => $lec['id'], 'required' => true, 'col' => 'col-md-6', 'attrs' => 'onchange="window.location=\'book-appointment.php?lecturer_id=\'+this.value"']); ?>
          <?php if ($dates): ?><div class="col-md-6"><label class="form-label" for="slot_date_filter">Show slots for</label><select class="form-select" id="slot_date_filter" data-slot-date-filter><option value="">All dates</option><?php foreach ($dates as $d): ?><option value="<?= e($d) ?>"><?= e(fmt_date($d, 'D j M')) ?></option><?php endforeach; ?></select></div><?php endif; ?>
        </div>
        <p class="form-label mb-2">Available time slot <span class="text-required" title="Required">*</span></p>
        <?php ui_slot_picker($lec['id'], $selectedSlot); ?>
        <p class="report-note mt-3 mb-0">Slots that are booked or unavailable are greyed out. If a slot is taken while you fill in this form, you will be asked to choose another.</p>
      <?php ui_card_close(); ?>

      <?php ui_card_open('2. Your request'); ?>
        <div class="row g-3">
          <?php ui_radio_group('meeting_type', 'Meeting type', ['online' => 'Online', 'face_to_face' => 'Face-to-face'], '', true, 'col-12');
          ?><div class="col-12" id="meetingTypeNote" hidden><div class="form-text mt-0">The lecturer set the meeting type for this slot.</div></div><?php
          ui_field(['name' => 'appointment_purpose', 'label' => 'Academic support category', 'type' => 'select', 'options' => array_combine(SUPPORT_CATEGORIES, SUPPORT_CATEGORIES), 'required' => true, 'error' => 'Choose a category.']);
          ui_field(['name' => 'appointment_description', 'label' => 'What would you like help with?', 'type' => 'textarea', 'rows' => 4, 'required' => true, 'attrs' => 'minlength="10"', 'error' => 'Describe your request in at least 10 characters.', 'help' => 'Share the assignment, topic or question so the lecturer can prepare.']);
          ?>
        </div>
      <?php ui_card_close(); ?>
    </div>
    <div class="col-lg-4">
      <?php ui_card_open('Summary'); ?>
        <div class="person mb-3"><?= ui_avatar($lec['name']) ?><div><div class="person-name"><?= e($lec['name']) ?></div><div class="person-sub"><?= e(lecturer_subject_names($lec)) ?></div></div></div>
        <p class="mb-1"><i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e($lec['office']) ?></p>
        <p class="fw-bold" data-slot-summary aria-live="polite">No slot chosen yet.</p>
        <button type="submit" class="btn btn-accent w-100">Send appointment request</button>
        <p class="demo-form-note mt-2 mb-0">Demo mode: checks your form but does not save it.</p>
      <?php ui_card_close(); ?>
    </div>
  </div>
</form>

<div class="modal fade" id="bookingDone" tabindex="-1" aria-labelledby="bookingDoneLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content text-center p-3">
    <div class="modal-body"><i class="bi bi-check-circle display-4 text-success" aria-hidden="true"></i><h2 class="h4 mt-2" id="bookingDoneLabel">Request sent</h2>
      <p>Your request is <strong>pending</strong> until <?= e($lec['name']) ?> approves it. (Demo: nothing was saved.)</p>
      <div class="d-flex justify-content-center gap-2 flex-wrap"><a class="btn btn-primary" href="appointments.php">View my appointments</a><button class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button></div></div>
  </div></div>
</div>
<?php include INC . 'portal-end.php'; ?>
