<?php
/**
 * Reusable interface components. Each function prints HTML.
 * Pages call these instead of repeating markup, which keeps pages short and consistent.
 */

function ui_breadcrumb(array $items): void
{
    echo '<nav aria-label="Breadcrumb"><ol class="breadcrumb mb-1">';
    foreach ($items as $label => $link) {
        if ($link === null) {
            echo '<li class="breadcrumb-item active" aria-current="page">' . e($label) . '</li>';
        } else {
            echo '<li class="breadcrumb-item"><a href="' . e($link) . '">' . e($label) . '</a></li>';
        }
    }
    echo '</ol></nav>';
}

/** Page title block. $actionsHtml is trusted HTML written in the page itself. */
function ui_page_header(string $title, string $subtitle = '', string $actionsHtml = '', array $crumbs = []): void
{
    echo '<div class="page-header">';
    if ($crumbs) { ui_breadcrumb($crumbs); }
    echo '<div class="d-flex flex-wrap justify-content-between align-items-start gap-3">';
    echo '<div><h1 class="page-title">' . e($title) . '</h1>';
    if ($subtitle) { echo '<p class="page-subtitle">' . e($subtitle) . '</p>'; }
    echo '</div>';
    if ($actionsHtml) { echo '<div class="d-flex flex-wrap gap-2">' . $actionsHtml . '</div>'; }
    echo '</div></div>';
}

function ui_stat(string $label, $value, string $icon, string $note = ''): void
{
    echo '<div class="stat-card"><span class="stat-icon" aria-hidden="true"><i class="bi ' . e($icon) . '"></i></span>';
    echo '<div><div class="stat-label">' . e($label) . '</div><div class="stat-value">' . e($value) . '</div>';
    if ($note) { echo '<div class="stat-note">' . e($note) . '</div>'; }
    echo '</div></div>';
}

function ui_card_open(string $title = '', string $toolsHtml = '', string $extraClass = ''): void
{
    echo '<section class="panel ' . e($extraClass) . '">';
    if ($title !== '' || $toolsHtml !== '') {
        echo '<div class="panel-head"><h2 class="panel-title">' . e($title) . '</h2>' . ($toolsHtml ? '<div class="d-flex gap-2 flex-wrap">' . $toolsHtml . '</div>' : '') . '</div>';
    }
    echo '<div class="panel-body">';
}

function ui_card_close(): void
{
    echo '</div></section>';
}

function ui_empty(string $icon, string $title, string $text, string $ctaHtml = ''): void
{
    echo '<div class="empty-state"><i class="bi ' . e($icon) . '" aria-hidden="true"></i><h3>' . e($title) . '</h3><p>' . e($text) . '</p>' . $ctaHtml . '</div>';
}

function ui_avatar(string $name, string $size = ''): string
{
    return '<span class="avatar ' . $size . '" aria-hidden="true">' . e(initials($name)) . '</span>';
}

function ui_person(string $name, string $sub = ''): void
{
    echo '<div class="person">' . ui_avatar($name) . '<div><div class="person-name">' . e($name) . '</div>';
    if ($sub) { echo '<div class="person-sub">' . e($sub) . '</div>'; }
    echo '</div></div>';
}

/** Status tabs that filter table rows by data-status (see main.js). */
function ui_status_tabs(string $tableId, array $tabs): void
{
    echo '<ul class="nav nav-pills status-tabs mb-3" data-status-tabs="#' . e($tableId) . '" role="tablist">';
    foreach ($tabs as $i => $tab) {
        $value = $tab === 'All' ? 'all' : strtolower(str_replace(['-', ' '], '_', $tab));
        echo '<li class="nav-item" role="presentation"><button type="button" class="nav-link' . ($i === 0 ? ' active' : '') . '" data-status="' . e($value) . '">' . e($tab) . '</button></li>';
    }
    echo '</ul>';
}

/** Search box plus optional dropdown filters. $filters = ['Department' => [value => label], ...] */
function ui_filterbar(string $tableId, string $placeholder, array $filters = [], bool $withDate = false): void
{
    $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($placeholder));
    echo '<form class="filter-bar" role="search" onsubmit="return false" data-table-filter="#' . e($tableId) . '">';
    echo '<div class="flex-grow-1 filter-search"><label class="visually-hidden" for="search-' . e($slug) . '">' . e($placeholder) . '</label>';
    echo '<div class="input-group"><span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>';
    echo '<input type="search" class="form-control" id="search-' . e($slug) . '" name="search" placeholder="' . e($placeholder) . '" data-filter-text></div></div>';
    foreach ($filters as $label => $options) {
        $id = 'filter-' . preg_replace('/[^a-z0-9]+/', '-', strtolower($label)) . '-' . $slug;
        echo '<div><label class="visually-hidden" for="' . e($id) . '">' . e($label) . '</label><select class="form-select" id="' . e($id) . '" data-filter-select="' . e(preg_replace('/[^a-z]+/', '', strtolower($label))) . '">';
        echo '<option value="">' . e($label) . ': all</option>';
        foreach ($options as $value => $text) { echo '<option value="' . e(strtolower($text)) . '">' . e($text) . '</option>'; }
        echo '</select></div>';
    }
    if ($withDate) {
        echo '<div><label class="visually-hidden" for="date-' . e($slug) . '">Filter by date</label><input type="date" class="form-control" id="date-' . e($slug) . '" data-filter-date></div>';
    }
    echo '</form>';
}

/**
 * One form field with a label and error message area.
 * $o keys: name, label, type, value, required, placeholder, help, options, rows, col, attrs, error
 */
function ui_field(array $o): void
{
    $name = $o['name'];
    $id = $o['id'] ?? $name;
    $type = $o['type'] ?? 'text';
    $required = !empty($o['required']);
    $value = $o['value'] ?? '';
    $attrs = ($required ? ' required' : '') . ' ' . ($o['attrs'] ?? '');
    $helpId = $id . '-help';
    if (!empty($o['help'])) { $attrs .= ' aria-describedby="' . $helpId . '"'; }
    if (!empty($o['autocomplete']) && $type !== 'password') { $attrs .= ' autocomplete="' . e($o['autocomplete']) . '"'; }
    $error = $o['error'] ?? 'Please fill in this field.';

    echo '<div class="' . e($o['col'] ?? 'col-12') . '">';
    echo '<label class="form-label" for="' . e($id) . '">' . e($o['label']) . ($required ? ' <span class="text-required" title="Required">*</span>' : '') . '</label>';

    if ($type === 'select') {
        echo '<select class="form-select" id="' . e($id) . '" name="' . e($name) . '"' . $attrs . '>';
        echo '<option value="">' . e($o['placeholder'] ?? 'Select an option') . '</option>';
        foreach ($o['options'] as $optValue => $optLabel) {
            $sel = ((string) $optValue === (string) $value) ? ' selected' : '';
            echo '<option value="' . e($optValue) . '"' . $sel . '>' . e($optLabel) . '</option>';
        }
        echo '</select>';
    } elseif ($type === 'textarea') {
        echo '<textarea class="form-control" id="' . e($id) . '" name="' . e($name) . '" rows="' . (int) ($o['rows'] ?? 4) . '" placeholder="' . e($o['placeholder'] ?? '') . '"' . $attrs . '>' . e($value) . '</textarea>';
    } elseif ($type === 'password') {
        echo '<div class="input-group"><input type="password" class="form-control" id="' . e($id) . '" name="' . e($name) . '" placeholder="' . e($o['placeholder'] ?? '') . '" autocomplete="' . e($o['autocomplete'] ?? 'current-password') . '"' . $attrs . '>';
        echo '<button class="btn btn-outline-secondary" type="button" data-toggle-password="#' . e($id) . '" aria-label="Show password"><i class="bi bi-eye" aria-hidden="true"></i></button>';
        echo '<div class="invalid-feedback">' . e($error) . '</div></div>';
        if (!empty($o['help'])) { echo '<div class="form-text" id="' . $helpId . '">' . e($o['help']) . '</div>'; }
        echo '</div>';
        return;
    } else {
        echo '<input type="' . e($type) . '" class="form-control" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '" placeholder="' . e($o['placeholder'] ?? '') . '"' . $attrs . '>';
    }
    echo '<div class="invalid-feedback">' . e($error) . '</div>';
    if (!empty($o['help'])) { echo '<div class="form-text" id="' . $helpId . '">' . e($o['help']) . '</div>'; }
    echo '</div>';
}

function ui_checkbox(string $name, string $labelHtml, bool $required = false, bool $checked = false): void
{
    echo '<div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="' . e($name) . '" name="' . e($name) . '" value="1"' . ($required ? ' required' : '') . ($checked ? ' checked' : '') . '>';
    echo '<label class="form-check-label" for="' . e($name) . '">' . $labelHtml . '</label><div class="invalid-feedback">This box must be ticked to continue.</div></div></div>';
}

/** Radio group such as Online / Face-to-face. */
function ui_radio_group(string $name, string $legend, array $options, string $selected = '', bool $required = true, string $col = 'col-12'): void
{
    echo '<fieldset class="' . e($col) . '"><legend class="form-label fs-6">' . e($legend) . ($required ? ' <span class="text-required" title="Required">*</span>' : '') . '</legend><div class="d-flex flex-wrap gap-3">';
    foreach ($options as $value => $label) {
        $id = $name . '-' . $value;
        echo '<div class="form-check"><input class="form-check-input" type="radio" name="' . e($name) . '" id="' . e($id) . '" value="' . e($value) . '"' . ($required ? ' required' : '') . ((string) $value === $selected ? ' checked' : '') . '>';
        echo '<label class="form-check-label" for="' . e($id) . '">' . e($label) . '</label></div>';
    }
    echo '</div></fieldset>';
}

/** Five-star rating made from radio buttons (keyboard accessible). */
function ui_rating_input(string $name = 'rating'): void
{
    echo '<fieldset class="rating-input"><legend class="form-label fs-6">Rating <span class="text-required" title="Required">*</span></legend><div class="stars">';
    for ($i = 5; $i >= 1; $i--) {
        echo '<input type="radio" id="' . $name . $i . '" name="' . $name . '" value="' . $i . '" required><label for="' . $name . $i . '" title="' . $i . ' out of 5"><i class="bi bi-star-fill" aria-hidden="true"></i><span class="visually-hidden">' . $i . ' out of 5 stars</span></label>';
    }
    echo '</div><div class="form-text" data-rating-text aria-live="polite">Choose 1 to 5 stars.</div></fieldset>';
}

function ui_stars(int $rating): string
{
    $out = '<span class="stars-static" role="img" aria-label="' . $rating . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) { $out .= '<i class="bi ' . ($i <= $rating ? 'bi-star-fill' : 'bi-star') . '" aria-hidden="true"></i>'; }
    return $out . '</span>';
}

/** The big table used for appointments in every portal. $role = student | lecturer | admin */
function ui_appointment_table(array $rows, string $role, string $tableId = 'appointmentTable'): void
{
    if (!$rows) {
        ui_empty('bi-calendar-x', 'No appointments yet', 'When appointments exist they will appear here.');
        return;
    }
    $heads = [
        'student'  => ['Reference', 'Lecturer', 'Date and time', 'Purpose', 'Meeting', 'Status', 'Actions'],
        'lecturer' => ['Reference', 'Student', 'Date and time', 'Purpose', 'Meeting', 'Status', 'Actions'],
        'admin'    => ['Reference', 'Student', 'Lecturer', 'Department', 'Date and time', 'Status', 'Actions'],
    ][$role];

    echo '<div class="table-responsive"><table class="table table-stack align-middle" id="' . e($tableId) . '"><thead><tr>';
    foreach ($heads as $h) { echo '<th scope="col">' . e($h) . '</th>'; }
    echo '</tr></thead><tbody>';
    foreach ($rows as $a) {
        $st = student($a['student_id']);
        $lec = lecturer($a['lecturer_id']);
        $dept = department($lec['department_id']);
        $when = fmt_date($a['date'], 'D j M') . ', ' . fmt_time($a['start']) . ' to ' . fmt_time($a['end']);
        $search = strtolower($a['reference'] . ' ' . $st['name'] . ' ' . $lec['name'] . ' ' . $a['purpose'] . ' ' . $dept['name'] . ' ' . $a['date']);
        $when_tag = $a['date'] === DEMO_TODAY && in_array($a['status'], ['approved', 'pending'], true) ? 'today' : (is_upcoming($a) && $a['date'] > DEMO_TODAY ? 'upcoming' : 'past');
        echo '<tr data-when="' . $when_tag . '" data-status="' . e($a['status']) . '" data-search="' . e($search) . '" data-lecturer="' . e(strtolower($lec['name'])) . '" data-student="' . e(strtolower($st['name'])) . '" data-department="' . e(strtolower($dept['name'])) . '" data-date="' . e($a['date']) . '">';
        echo '<td data-label="Reference"><strong>' . e($a['reference']) . '</strong></td>';
        if ($role === 'student')  { echo '<td data-label="Lecturer">' . e($lec['name']) . '<div class="cell-sub">' . e(subject($a['subject_id'])['name']) . '</div></td>'; }
        if ($role === 'lecturer') { echo '<td data-label="Student">' . e($st['name']) . '<div class="cell-sub">' . e($st['student_number']) . '</div></td>'; }
        if ($role === 'admin')    { echo '<td data-label="Student">' . e($st['name']) . '</td><td data-label="Lecturer">' . e($lec['name']) . '</td><td data-label="Department">' . e($dept['code']) . '</td>'; }
        echo '<td data-label="Date and time">' . e($when) . '</td>';
        if ($role !== 'admin') { echo '<td data-label="Purpose">' . e($a['purpose']) . '</td><td data-label="Meeting">' . e(meeting_label($a['meeting_type'])) . '</td>'; }
        echo '<td data-label="Status" class="status-cell">' . status_badge($a['status']) . '</td><td data-label="Actions" class="actions-cell"><div class="d-flex flex-wrap gap-1">';
        echo '<a class="btn btn-sm btn-outline-primary" href="appointment-details.php?id=' . (int) $a['id'] . '"><i class="bi bi-eye" aria-hidden="true"></i> View<span class="visually-hidden"> ' . e($a['reference']) . '</span></a>';
        if ($role === 'student' && is_upcoming($a)) {
            echo '<button type="button" class="btn btn-sm btn-outline-danger" data-confirm="Cancel appointment ' . e($a['reference']) . ' with ' . e($lec['name']) . '?" data-confirm-button="Cancel appointment" data-confirm-done="Demo only: the appointment would be cancelled here." data-form-action="process/cancel-appointment.php"><i class="bi bi-x-lg" aria-hidden="true"></i> Cancel</button>';
        }
        if ($role === 'lecturer' && $a['status'] === 'pending') {
            echo '<button type="button" class="btn btn-sm btn-success js-approve" data-ref="' . e($a['reference']) . '"><i class="bi bi-check-lg" aria-hidden="true"></i> Approve</button>';
            echo '<button type="button" class="btn btn-sm btn-outline-danger js-reject" data-ref="' . e($a['reference']) . '" data-bs-toggle="modal" data-bs-target="#rejectModal"><i class="bi bi-x-lg" aria-hidden="true"></i> Reject</button>';
        }
        echo '</div></td></tr>';
    }
    echo '<tr class="no-results d-none"><td colspan="' . count($heads) . '">';
    ui_empty('bi-search', 'No matching appointments', 'Try a different search or choose another status tab.');
    echo '</td></tr></tbody></table></div>';
}

/** Modal used by lecturers to reject a request (reason is required). */
function ui_reject_modal(): void
{ ?>
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><form class="modal-content" data-validate data-demo data-custom-success data-reject-form novalidate>
    <div class="modal-header"><h2 class="modal-title fs-5" id="rejectModalLabel">Reject appointment request</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body"><p>The student will see your reason. <strong id="rejectRef"></strong></p>
      <div class="row g-3"><?php ui_field(['name' => 'rejection_reason', 'label' => 'Reason for rejecting', 'type' => 'textarea', 'rows' => 3, 'required' => true, 'error' => 'Please give the student a short reason.']); ?></div></div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Keep request</button><button type="submit" class="btn btn-danger">Reject request</button></div>
  </form></div>
</div>
<?php }

/** Simple CSS bar chart. Values are printed next to each bar, so colour is never the only signal. */
function ui_bar_chart(array $data, string $label = 'Bar chart'): void
{
    $max = max($data) ?: 1;
    echo '<div class="bar-chart" role="img" aria-label="' . e($label) . '">';
    foreach ($data as $name => $value) {
        echo '<div class="bar-row"><span class="bar-label">' . e($name) . '</span><span class="bar-track"><span class="bar-fill" style="width:' . round($value / $max * 100) . '%"></span></span><strong class="bar-value">' . e($value) . '</strong></div>';
    }
    echo '</div>';
}

/** SVG line chart with a value label on every point. */
function ui_line_chart(array $data, string $label = 'Line chart'): void
{
    $w = 560; $h = 220; $pad = 34;
    $max = max($data) * 1.15; $count = count($data); $i = 0; $points = ''; $dots = '';
    foreach ($data as $name => $value) {
        $x = $pad + ($w - 2 * $pad) * ($count > 1 ? $i / ($count - 1) : 0.5);
        $y = $h - $pad - ($h - 2 * $pad) * ($value / $max);
        $points .= round($x) . ',' . round($y) . ' ';
        $dots .= '<circle cx="' . round($x) . '" cy="' . round($y) . '" r="4"/><text x="' . round($x) . '" y="' . round($y - 10) . '" text-anchor="middle" class="v">' . e($value) . '</text><text x="' . round($x) . '" y="' . ($h - 10) . '" text-anchor="middle">' . e($name) . '</text>';
        $i++;
    }
    echo '<svg class="line-chart" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="' . e($label) . '"><line x1="' . $pad . '" y1="' . ($h - $pad) . '" x2="' . ($w - $pad) . '" y2="' . ($h - $pad) . '"/><polyline points="' . trim($points) . '"/>' . $dots . '</svg>';
}

/** Donut chart (CSS conic-gradient) with a legend that lists names, counts and percentages. */
function ui_donut_chart(array $data, string $label = 'Status distribution'): void
{
    $colors = ['completed' => '#2E7D32', 'approved' => '#1E9FAB', 'pending' => '#FF9F43', 'rejected' => '#C62288', 'cancelled' => '#868E96', 'no_show' => '#343A40'];
    $total = array_sum($data); $start = 0; $stops = [];
    foreach ($data as $k => $v) { $end = $start + $v / $total * 100; $stops[] = ($colors[$k] ?? '#999') . ' ' . round($start, 2) . '% ' . round($end, 2) . '%'; $start = $end; }
    echo '<div class="donut-wrap"><div class="donut" style="background:conic-gradient(' . implode(',', $stops) . ')" role="img" aria-label="' . e($label) . '"><span><strong>' . $total . '</strong>total</span></div><ul class="donut-legend">';
    foreach ($data as $k => $v) {
        echo '<li><span class="swatch" style="background:' . ($colors[$k] ?? '#999') . '" aria-hidden="true"></span>' . e(status_meta($k)[0]) . ' <strong>' . $v . '</strong> <span class="text-muted">(' . round($v / $total * 100) . '%)</span></li>';
    }
    echo '</ul></div>';
}

function ui_pagination(int $current = 1, int $pages = 3): void
{
    echo '<nav aria-label="Pagination" class="mt-3"><ul class="pagination justify-content-center mb-0">';
    echo '<li class="page-item' . ($current === 1 ? ' disabled' : '') . '"><a class="page-link" href="#" aria-label="Previous page">Previous</a></li>';
    for ($i = 1; $i <= $pages; $i++) { echo '<li class="page-item' . ($i === $current ? ' active" aria-current="page' : '') . '"><a class="page-link" href="#">' . $i . '</a></li>'; }
    echo '<li class="page-item' . ($current === $pages ? ' disabled' : '') . '"><a class="page-link" href="#" aria-label="Next page">Next</a></li></ul></nav>';
}

/** Lecturer card used on the student "Find lecturers" page. */
function ui_lecturer_card(array $lec): void
{
    $dept = department($lec['department_id']);
    $slot = next_available_slot($lec['id']);
    echo '<article class="lecturer-card" data-search="' . e(strtolower($lec['name'] . ' ' . lecturer_subject_names($lec) . ' ' . $dept['name'])) . '" data-department="' . e(strtolower($dept['name'])) . '" data-subject="' . e(strtolower(lecturer_subject_names($lec))) . '" data-availability="' . ($slot ? 'available' : 'none') . '">';
    echo ui_avatar($lec['name'], 'avatar-lg') . '<h3 class="h5 mb-0">' . e($lec['name']) . '</h3><p class="text-muted mb-2">' . e($dept['name']) . '</p>';
    echo '<p class="mb-1"><i class="bi bi-book" aria-hidden="true"></i> ' . e(lecturer_subject_names($lec)) . '</p>';
    echo '<p class="mb-1"><i class="bi bi-geo-alt" aria-hidden="true"></i> ' . e($lec['office']) . '</p><p class="small text-muted">' . e($lec['bio']) . '</p>';
    echo '<p class="slot-line">' . ($slot ? '<i class="bi bi-calendar-check" aria-hidden="true"></i> Next slot: ' . e(fmt_date($slot['date'], 'D j M') . ', ' . fmt_time($slot['start'])) : '<i class="bi bi-calendar-x" aria-hidden="true"></i> No open slots right now') . '</p>';
    echo '<div class="d-flex gap-2 mt-auto"><a class="btn btn-outline-primary btn-sm" href="lecturer-profile.php?id=' . (int) $lec['id'] . '">View profile</a>';
    echo $slot ? '<a class="btn btn-accent btn-sm" href="book-appointment.php?lecturer_id=' . (int) $lec['id'] . '">Book appointment</a>' : '<button class="btn btn-accent btn-sm" disabled>Book appointment</button>';
    echo '</div></article>';
}

/**
 * Slot picker for the booking form. Only "available" slots can be chosen.
 * Booked or blocked slots are shown but disabled, with a text label.
 */
function ui_slot_picker(int $lecturerId, int $selectedId = 0): void
{
    $slots = slots_for_lecturer($lecturerId);
    if (!$slots) { ui_empty('bi-calendar-x', 'No available slots', 'This lecturer has not published any time slots yet. Please check again later.'); return; }
    $byDate = [];
    foreach ($slots as $s) { $byDate[$s['date']][] = $s; }
    echo '<div class="slot-picker" data-slot-picker>';
    foreach ($byDate as $date => $list) {
        echo '<div class="slot-day"><h3 class="slot-date">' . e(fmt_date($date, 'l, j F')) . '</h3><div class="d-flex flex-wrap gap-2">';
        foreach ($list as $s) {
            $open = $s['state'] === 'available' && $date >= DEMO_TODAY;
            $label = fmt_time($s['start']) . ' to ' . fmt_time($s['end']);
            echo '<button type="button" class="slot-btn' . ($s['id'] === $selectedId ? ' selected' : '') . '"' . ($open ? '' : ' disabled') . ' data-id="' . (int) $s['id'] . '" data-date="' . e($date) . '" data-start="' . e($s['start']) . '" data-end="' . e($s['end']) . '" data-type="' . e($s['meeting_type']) . '" aria-pressed="' . ($s['id'] === $selectedId ? 'true' : 'false') . '">';
            echo '<span>' . e($label) . '</span><small>' . ($open ? e(meeting_label($s['meeting_type'])) : ($s['state'] === 'booked' ? 'Booked' : 'Unavailable')) . '</small></button>';
        }
        echo '</div></div>';
    }
    echo '<input type="hidden" name="availability_id" id="availability_id" required><input type="hidden" name="appointment_date" id="appointment_date"><input type="hidden" name="start_time" id="start_time"><input type="hidden" name="end_time" id="end_time">';
    echo '<div class="invalid-feedback d-block-if-invalid" id="slot-error">Please choose an available time slot.</div></div>';
}

/** Month calendar. $events = ['2026-12-21' => [['label' => '9:30 AM Dipesh', 'status' => 'approved'], ...]] */
function ui_month_calendar(int $year, int $month, array $events): void
{
    $first = mktime(0, 0, 0, $month, 1, $year);
    $days = (int) date('t', $first);
    $offset = ((int) date('N', $first)) - 1;
    echo '<div class="month-cal" role="table" aria-label="' . e(date('F Y', $first)) . '"><div class="cal-row cal-head" role="row">';
    foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $d) { echo '<div role="columnheader">' . $d . '</div>'; }
    echo '</div><div class="cal-grid">';
    for ($i = 0; $i < $offset; $i++) { echo '<div class="cal-cell cal-empty" aria-hidden="true"></div>'; }
    for ($d = 1; $d <= $days; $d++) {
        $date = sprintf('%04d-%02d-%02d', $year, $month, $d);
        echo '<div class="cal-cell' . ($date === DEMO_TODAY ? ' cal-today' : '') . '" role="cell"><span class="cal-day">' . $d . ($date === DEMO_TODAY ? ' <small>today</small>' : '') . '</span>';
        foreach ($events[$date] ?? [] as $ev) {
            [$lab, $icon, $cls] = status_meta($ev['status']);
            echo '<span class="cal-event status-' . $cls . '" title="' . e($lab) . '"><i class="bi ' . $icon . '" aria-hidden="true"></i> ' . e($ev['label']) . '<span class="visually-hidden">, ' . e($lab) . '</span></span>';
        }
        echo '</div>';
    }
    echo '</div></div>';
}
