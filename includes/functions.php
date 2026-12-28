<?php
/** Small helper functions used by every page. */

/** Escape text before printing it into HTML (prevents XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Build a link to another page, relative to the current folder depth. */
function url(string $path = ''): string
{
    return BASE . $path;
}

/** Build a link to a file inside /assets. */
function asset(string $path): string
{
    return BASE . 'assets/' . $path;
}

function fmt_date(string $date, string $format = 'D, j M Y'): string
{
    return date($format, strtotime($date));
}

function fmt_time(string $time): string
{
    return date('g:i A', strtotime($time));
}

function initials(string $name): string
{
    $name = preg_replace('/^Dr\.?\s+/i', '', $name);
    $parts = preg_split('/\s+/', trim($name));
    return strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
}

/** Label, icon and CSS class for every status. Status is shown as text + icon, never colour alone. */
function status_meta(string $status): array
{
    $map = [
        'pending'     => ['Pending',     'bi-hourglass-split', 'pending'],
        'approved'    => ['Approved',    'bi-check-circle',    'approved'],
        'rejected'    => ['Rejected',    'bi-x-circle',        'rejected'],
        'completed'   => ['Completed',   'bi-check2-all',      'completed'],
        'cancelled'   => ['Cancelled',   'bi-slash-circle',    'cancelled'],
        'no_show'     => ['No-show',     'bi-person-x',        'noshow'],
        'available'   => ['Available',   'bi-circle',          'available'],
        'booked'      => ['Booked',      'bi-lock',            'booked'],
        'blocked'     => ['Unavailable', 'bi-dash-circle',     'cancelled'],
        'active'      => ['Active',      'bi-check-circle',    'approved'],
        'inactive'    => ['Inactive',    'bi-pause-circle',    'cancelled'],
        'unread'      => ['Unread',      'bi-circle-fill',     'pending'],
    ];
    return $map[$status] ?? [ucfirst($status), 'bi-info-circle', 'cancelled'];
}

function status_badge(string $status): string
{
    [$label, $icon, $class] = status_meta($status);
    return '<span class="status-badge status-' . $class . '"><i class="bi ' . $icon . '" aria-hidden="true"></i> ' . e($label) . '</span>';
}

/** Is this appointment still in the future and not finished? */
function is_upcoming(array $appointment): bool
{
    return $appointment['date'] >= DEMO_TODAY && in_array($appointment['status'], ['pending', 'approved'], true);
}

function meeting_label(string $type): string
{
    return $type === 'online' ? 'Online' : 'Face-to-face';
}
