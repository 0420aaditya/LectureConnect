<?php
$pageTitle = 'Calendar'; $role = 'lecturer'; $activePage = 'calendar';
require_once __DIR__ . '/../includes/bootstrap.php';
$events = [];
foreach (appointments_by('lecturer_id', DEMO_LECTURER) as $a) {
    $events[$a['date']][] = ['time' => $a['start'], 'label' => fmt_time($a['start']) . ' ' . explode(' ', student($a['student_id'])['name'])[0], 'status' => $a['status'], 'id' => $a['id']];
}
foreach (slots_for_lecturer(DEMO_LECTURER) as $s) {
    if ($s['state'] === 'available') { $events[$s['date']][] = ['time' => $s['start'], 'label' => fmt_time($s['start']) . ' open', 'status' => 'available', 'id' => 0]; }
    if ($s['state'] === 'blocked')   { $events[$s['date']][] = ['time' => '00:00', 'label' => 'Unavailable', 'status' => 'blocked', 'id' => 0]; }
}
foreach ($events as &$list) { usort($list, fn($x, $y) => strcmp($x['time'], $y['time'])); } unset($list);
$weekDays = []; for ($i = 0; $i < 7; $i++) { $weekDays[] = date('Y-m-d', strtotime(DEMO_TODAY . " +$i day")); }
include INC . 'portal-start.php';
?>
<?php ui_page_header('Calendar', 'December 2026. Available slots and booked appointments side by side.', '<div class="btn-group" role="group" aria-label="Calendar view" data-cal-switch><button type="button" class="btn btn-outline-primary active" data-view="month" aria-pressed="true">Month</button><button type="button" class="btn btn-outline-primary" data-view="week" aria-pressed="false">Week</button><button type="button" class="btn btn-outline-primary" data-view="day" aria-pressed="false">Day</button></div>', ['Dashboard' => 'dashboard.php', 'Calendar' => null]); ?>
<div class="d-flex flex-wrap gap-2 mb-3" aria-label="Legend"><?php foreach (['available', 'approved', 'pending', 'completed', 'no_show', 'cancelled'] as $s) { echo status_badge($s); } ?><span><?= status_badge('blocked') ?></span></div>

<div class="cal-view" data-view="month"><?php ui_card_open(); ui_month_calendar(2026, 12, array_map(fn($l) => $l, $events)); ?>
  <p class="report-note mt-3 mb-0">The demo shows December 2026 only. In Phase 3 the arrows will load other months from the database.</p><?php ui_card_close(); ?></div>

<div class="cal-view" data-view="week" hidden><?php ui_card_open('Week of ' . fmt_date($weekDays[0], 'j M')); foreach ($weekDays as $d): ?>
  <div class="week-day"><h3><?= e(fmt_date($d, 'l, j M')) ?><?= $d === DEMO_TODAY ? ' <small class="text-primary">today</small>' : '' ?></h3>
    <?php if (empty($events[$d])): ?><span class="text-muted">Nothing scheduled</span><?php endif; ?>
    <div class="d-flex flex-wrap gap-2"><?php foreach ($events[$d] ?? [] as $ev): [$lab, $icon, $cls] = status_meta($ev['status']); ?>
      <?php if ($ev['id']): ?><a class="status-badge status-<?= $cls ?>" href="appointment-details.php?id=<?= (int) $ev['id'] ?>"><i class="bi <?= $icon ?>" aria-hidden="true"></i> <?= e($ev['label']) ?> (<?= e($lab) ?>)</a>
      <?php else: ?><span class="status-badge status-<?= $cls ?>"><i class="bi <?= $icon ?>" aria-hidden="true"></i> <?= e($ev['label']) ?></span><?php endif; ?><?php endforeach; ?></div></div>
<?php endforeach; ui_card_close(); ?></div>

<div class="cal-view" data-view="day" hidden><?php ui_card_open(fmt_date(DEMO_TODAY, 'l, j F') . ' (today)'); ?>
  <?php foreach ($events[DEMO_TODAY] ?? [] as $ev): [$lab, $icon, $cls] = status_meta($ev['status']); ?>
    <div class="list-row"><strong><?= e($ev['label']) ?></strong><?= status_badge($ev['status']) ?></div>
  <?php endforeach; if (empty($events[DEMO_TODAY])) { ui_empty('bi-calendar-x', 'Nothing today', 'No appointments or open slots.'); } ?>
<?php ui_card_close(); ?></div>
<?php include INC . 'portal-end.php'; ?>
