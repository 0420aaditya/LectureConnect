<?php
$pageTitle = 'Availability'; $role = 'lecturer'; $activePage = 'availability';
require_once __DIR__ . '/../includes/bootstrap.php';
$slots = array_values(array_filter(slots_for_lecturer(DEMO_LECTURER), fn($s) => $s['state'] !== 'blocked'));
$blocked = array_values(array_filter(slots_for_lecturer(DEMO_LECTURER), fn($s) => $s['state'] === 'blocked'));
$byDate = [];
foreach ($slots as $s) { $byDate[$s['date']][] = $s; }
include INC . 'portal-start.php';
?>
<?php ui_page_header('Availability', 'Time slots you offer. Students can only request slots marked Available.', '<button class="btn btn-accent" data-add-slot data-bs-toggle="modal" data-bs-target="#slotModal"><i class="bi bi-plus-lg" aria-hidden="true"></i> Add availability</button>', ['Dashboard' => 'dashboard.php', 'Availability' => null]); ?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="mb-3"><label class="form-label" for="dayFilter">View by date</label>
      <select class="form-select" id="dayFilter" data-day-filter style="max-width:260px"><option value="">All dates</option><?php foreach (array_keys($byDate) as $d): ?><option value="<?= e($d) ?>"><?= e(fmt_date($d, 'D j M')) ?></option><?php endforeach; ?></select></div>
    <?php if (!$byDate): ui_card_open(); ui_empty('bi-calendar-plus', 'No availability yet', 'Add time slots so students can request appointments.'); ui_card_close(); endif; ?>
    <?php foreach ($byDate as $date => $list): ?>
      <div data-day="<?= e($date) ?>"><?php ui_card_open(fmt_date($date, 'l, j F')); ?>
        <?php foreach ($list as $s): $isBooked = $s['state'] === 'booked'; ?>
          <div class="list-row">
            <div><strong><?= e(fmt_time($s['start']) . ' to ' . fmt_time($s['end'])) ?></strong><div class="cell-sub"><?= e(meeting_label($s['meeting_type'])) ?></div></div>
            <div class="d-flex flex-wrap align-items-center gap-2"><?= status_badge($s['state']) ?>
              <?php if ($isBooked): ?><span class="cell-sub">Cancel the appointment to change this slot</span>
              <?php else: ?>
                <button class="btn btn-sm btn-outline-primary" data-edit-slot data-bs-toggle="modal" data-bs-target="#slotModal" data-date="<?= e($s['date']) ?>" data-start="<?= e($s['start']) ?>" data-end="<?= e($s['end']) ?>" data-type="<?= e($s['meeting_type']) ?>"><i class="bi bi-pencil" aria-hidden="true"></i> Edit<span class="visually-hidden"> slot</span></button>
                <button class="btn btn-sm btn-outline-danger" data-confirm="Remove the <?= e(fmt_time($s['start'])) ?> slot on <?= e(fmt_date($s['date'], 'D j M')) ?>?" data-confirm-button="Remove slot" data-confirm-remove="1" data-confirm-done="Slot removed (demo only)."><i class="bi bi-trash" aria-hidden="true"></i> Remove<span class="visually-hidden"> slot</span></button>
              <?php endif; ?></div>
          </div>
        <?php endforeach; ?>
      <?php ui_card_close(); ?></div>
    <?php endforeach; ?>
  </div>
  <div class="col-lg-4">
    <?php ui_card_open('Blocked dates'); ?>
      <?php foreach ($blocked as $b): ?><div class="list-row"><div><strong><?= e(fmt_date($b['date'], 'D j M')) ?></strong><div class="cell-sub"><?= e($b['note']) ?></div></div><?= status_badge('blocked') ?></div><?php endforeach; ?>
      <form method="post" action="availability.php" data-validate data-demo data-demo-message="Demo mode: the date is valid but was not blocked." class="row g-3 mt-1" novalidate>
        <?php ui_field(['name' => 'blocked_date', 'label' => 'Block a date', 'type' => 'date', 'required' => true, 'attrs' => 'min="' . DEMO_TODAY . '"', 'error' => 'Choose a date.']);
        ui_field(['name' => 'block_reason', 'label' => 'Reason (optional)']); ?>
        <div class="col-12"><button class="btn btn-outline-primary w-100" type="submit">Block date</button></div>
      </form>
    <?php ui_card_close(); ?>
  </div>
</div>

<div class="modal fade" id="slotModal" tabindex="-1" aria-labelledby="slotModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="availability.php" data-validate data-demo data-custom-success novalidate>
    <!-- Phase 3: INSERT or UPDATE the availability table, and reject slots that overlap an existing one. -->
    <div class="modal-header"><h2 class="modal-title fs-5" id="slotModalLabel">Add time slot</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body"><div class="row g-3">
      <?php ui_field(['name' => 'available_date', 'label' => 'Date', 'type' => 'date', 'required' => true, 'attrs' => 'min="' . DEMO_TODAY . '"', 'error' => 'Choose a date.']);
      ui_field(['name' => 'start_time', 'label' => 'Start time', 'type' => 'time', 'required' => true, 'col' => 'col-6', 'error' => 'Choose a start time.']);
      ui_field(['name' => 'end_time', 'label' => 'End time', 'type' => 'time', 'required' => true, 'col' => 'col-6', 'error' => 'Choose an end time.']);
      ui_field(['name' => 'slot_duration', 'label' => 'Slot length', 'type' => 'select', 'options' => ['15' => '15 minutes', '30' => '30 minutes', '45' => '45 minutes', '60' => '60 minutes'], 'value' => '30', 'required' => true]);
      ui_radio_group('meeting_type', 'Meeting type', ['online' => 'Online', 'face_to_face' => 'Face-to-face'], 'online'); ?>
    </div></div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save slot</button></div>
  </form></div>
</div>
<?php include INC . 'portal-end.php'; ?>
