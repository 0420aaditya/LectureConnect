<?php
/**
 * DEMONSTRATION DATA ONLY (fictional people).
 * In Phase 3 every array below is replaced by the result of a MySQL query,
 * for example $lecturers = fetch_all_lecturers($pdo). Pages only READ these arrays,
 * so swapping the source later will not change the page layout.
 */

const SUPPORT_CATEGORIES = [
    'Assignment help', 'Coursework clarification', 'Project guidance',
    'Exam preparation', 'Subject clarification', 'Academic advice', 'Other',
];

$departments = [
    1 => ['id' => 1, 'code' => 'CDT', 'name' => 'Computing and Digital Technology', 'description' => 'Software, data and information systems programmes.'],
    2 => ['id' => 2, 'code' => 'BM',  'name' => 'Business and Management',          'description' => 'Management, analytics and project delivery.'],
    3 => ['id' => 3, 'code' => 'ENG', 'name' => 'Engineering',                      'description' => 'Mathematics, mechanics and engineering design.'],
    4 => ['id' => 4, 'code' => 'HLS', 'name' => 'Health and Life Sciences',         'description' => 'Public health and life science studies.'],
];

$subjects = [
    1 => ['id' => 1, 'code' => 'CDT201', 'name' => 'Database Systems',       'department_id' => 1, 'lecturer_id' => 1],
    2 => ['id' => 2, 'code' => 'CDT105', 'name' => 'Web Development',        'department_id' => 1, 'lecturer_id' => 2],
    3 => ['id' => 3, 'code' => 'CDT210', 'name' => 'Software Engineering',   'department_id' => 1, 'lecturer_id' => 2],
    4 => ['id' => 4, 'code' => 'CDT150', 'name' => 'Information Systems',    'department_id' => 1, 'lecturer_id' => 1],
    5 => ['id' => 5, 'code' => 'BM210',  'name' => 'Project Management',     'department_id' => 2, 'lecturer_id' => 3],
    6 => ['id' => 6, 'code' => 'BM220',  'name' => 'Business Analytics',     'department_id' => 2, 'lecturer_id' => 3],
    7 => ['id' => 7, 'code' => 'ENG110', 'name' => 'Engineering Mathematics', 'department_id' => 3, 'lecturer_id' => 4],
    8 => ['id' => 8, 'code' => 'HLS120', 'name' => 'Public Health',          'department_id' => 4, 'lecturer_id' => 5],
];

$lecturers = [
    1 => ['id' => 1, 'name' => 'Dr. Sunita Sharma',   'email' => 'sunita.sharma@university.example',   'department_id' => 1, 'subject_ids' => [1, 4], 'office' => 'Room B204', 'status' => 'active', 'joined' => '2022-08-15', 'bio' => 'Supports students with database design, SQL and project work.'],
    2 => ['id' => 2, 'name' => 'Dr. Bikash Adhikari', 'email' => 'bikash.adhikari@university.example', 'department_id' => 1, 'subject_ids' => [2, 3], 'office' => 'Room B210', 'status' => 'active', 'joined' => '2021-02-01', 'bio' => 'Web development and software engineering practice.'],
    3 => ['id' => 3, 'name' => 'Dr. Anjali Karki',    'email' => 'anjali.karki@university.example',    'department_id' => 2, 'subject_ids' => [5, 6], 'office' => 'Room C105', 'status' => 'active', 'joined' => '2020-09-10', 'bio' => 'Project management methods and business analytics.'],
    4 => ['id' => 4, 'name' => 'Dr. Ramesh Poudel',   'email' => 'ramesh.poudel@university.example',   'department_id' => 3, 'subject_ids' => [7],    'office' => 'Room E301', 'status' => 'active', 'joined' => '2019-01-20', 'bio' => 'Engineering mathematics and exam preparation.'],
    5 => ['id' => 5, 'name' => 'Dr. Kabita Bhandari', 'email' => 'kabita.bhandari@university.example', 'department_id' => 4, 'subject_ids' => [8],    'office' => 'Room H112', 'status' => 'inactive', 'joined' => '2023-03-05', 'bio' => 'Public health research and report writing.'],
];

$students = [
    1 => ['id' => 1, 'student_number' => 'STU1024', 'name' => 'Aarav Shrestha', 'email' => 'aarav.shrestha@university.example', 'department_id' => 1, 'programme' => 'BSc Computing',            'status' => 'active',   'registered' => '2026-09-14'],
    2 => ['id' => 2, 'student_number' => 'STU1031', 'name' => 'Priya Thapa',    'email' => 'priya.thapa@university.example',    'department_id' => 1, 'programme' => 'BSc Computing',            'status' => 'active',   'registered' => '2026-09-14'],
    3 => ['id' => 3, 'student_number' => 'STU1040', 'name' => 'Dipesh Gurung',  'email' => 'dipesh.gurung@university.example',  'department_id' => 2, 'programme' => 'BBA Management',           'status' => 'active',   'registered' => '2026-09-15'],
    4 => ['id' => 4, 'student_number' => 'STU1047', 'name' => 'Maya Rai',       'email' => 'maya.rai@university.example',       'department_id' => 1, 'programme' => 'BSc Information Systems',  'status' => 'active',   'registered' => '2026-09-16'],
    5 => ['id' => 5, 'student_number' => 'STU1052', 'name' => 'Om Yadav',       'email' => 'om.yadav@university.example',       'department_id' => 1, 'programme' => 'BSc Computing',            'status' => 'active',   'registered' => '2026-09-18'],
    6 => ['id' => 6, 'student_number' => 'STU1060', 'name' => 'Sabina Tamang',  'email' => 'sabina.tamang@university.example',  'department_id' => 1, 'programme' => 'BSc Computing',            'status' => 'inactive', 'registered' => '2026-09-20'],
    7 => ['id' => 7, 'student_number' => 'STU1066', 'name' => 'Rohan Basnet',   'email' => 'rohan.basnet@university.example',   'department_id' => 1, 'programme' => 'BSc Information Systems',  'status' => 'active',   'registered' => '2026-10-02'],
    8 => ['id' => 8, 'student_number' => 'STU1071', 'name' => 'Nisha Maharjan', 'email' => 'nisha.maharjan@university.example', 'department_id' => 4, 'programme' => 'BSc Public Health',       'status' => 'active',   'registered' => '2026-10-05'],
];

/**
 * Availability = what a lecturer OFFERS. It is NOT an appointment.
 * state: available (open), booked (a student request/appointment uses it), blocked (lecturer unavailable).
 */
$availability = [
    ['id' => 1,  'lecturer_id' => 1, 'date' => '2026-12-22', 'start' => '10:00', 'end' => '10:30', 'meeting_type' => 'online',       'state' => 'booked',    'note' => ''],
    ['id' => 2,  'lecturer_id' => 1, 'date' => '2026-12-22', 'start' => '10:30', 'end' => '11:00', 'meeting_type' => 'online',       'state' => 'available', 'note' => ''],
    ['id' => 3,  'lecturer_id' => 1, 'date' => '2026-12-23', 'start' => '11:00', 'end' => '11:30', 'meeting_type' => 'online',       'state' => 'booked',    'note' => ''],
    ['id' => 4,  'lecturer_id' => 1, 'date' => '2026-12-23', 'start' => '14:00', 'end' => '14:30', 'meeting_type' => 'face_to_face', 'state' => 'available', 'note' => ''],
    ['id' => 5,  'lecturer_id' => 1, 'date' => '2026-12-24', 'start' => '09:00', 'end' => '09:30', 'meeting_type' => 'online',       'state' => 'available', 'note' => ''],
    ['id' => 6,  'lecturer_id' => 1, 'date' => '2026-12-24', 'start' => '09:30', 'end' => '10:00', 'meeting_type' => 'face_to_face', 'state' => 'available', 'note' => ''],
    ['id' => 7,  'lecturer_id' => 1, 'date' => '2026-12-25', 'start' => '00:00', 'end' => '23:59', 'meeting_type' => 'online',       'state' => 'blocked',   'note' => 'Public holiday'],
    ['id' => 8,  'lecturer_id' => 2, 'date' => '2026-12-23', 'start' => '10:00', 'end' => '10:30', 'meeting_type' => 'online',       'state' => 'available', 'note' => ''],
    ['id' => 9,  'lecturer_id' => 2, 'date' => '2026-12-24', 'start' => '14:00', 'end' => '14:30', 'meeting_type' => 'face_to_face', 'state' => 'booked',    'note' => ''],
    ['id' => 10, 'lecturer_id' => 2, 'date' => '2026-12-28', 'start' => '15:00', 'end' => '15:30', 'meeting_type' => 'online',       'state' => 'available', 'note' => ''],
    ['id' => 11, 'lecturer_id' => 3, 'date' => '2026-12-22', 'start' => '11:00', 'end' => '11:30', 'meeting_type' => 'online',       'state' => 'available', 'note' => ''],
    ['id' => 12, 'lecturer_id' => 3, 'date' => '2026-12-29', 'start' => '09:00', 'end' => '09:30', 'meeting_type' => 'face_to_face', 'state' => 'available', 'note' => ''],
    ['id' => 13, 'lecturer_id' => 4, 'date' => '2026-12-23', 'start' => '13:00', 'end' => '13:30', 'meeting_type' => 'online',       'state' => 'booked',    'note' => ''],
];

/** Shortcut so each appointment below fits on one line. */
function appt(int $id, int $student, int $lecturer, int $subject, string $date, string $start, string $end,
              string $type, string $purpose, string $status, string $created, string $description = '', string $note = ''): array
{
    return [
        'id' => $id, 'reference' => 'LC-' . (1000 + $id), 'student_id' => $student, 'lecturer_id' => $lecturer,
        'subject_id' => $subject, 'date' => $date, 'start' => $start, 'end' => $end, 'meeting_type' => $type,
        'purpose' => $purpose, 'description' => $description, 'status' => $status, 'created' => $created, 'note' => $note,
    ];
}

$appointments = [
    appt(42, 1, 1, 1, '2026-12-22', '10:00', '10:30', 'online',       'Project guidance',         'approved',  '2026-12-18', 'Feedback on my ER diagram before submission.'),
    appt(43, 1, 1, 1, '2026-12-23', '11:00', '11:30', 'online',       'Project guidance',         'pending',   '2026-12-20', 'Follow-up on normalisation of my tables.'),
    appt(44, 1, 2, 2, '2026-12-24', '14:00', '14:30', 'face_to_face', 'Coursework clarification', 'approved',  '2026-12-19', 'Questions about the responsive layout requirements.'),
    appt(30, 1, 3, 5, '2026-12-14', '09:00', '09:30', 'online',       'Academic advice',          'rejected',  '2026-12-10', 'Advice on module choices for next semester.', 'Unavailable at this time. Please choose another slot.'),
    appt(21, 1, 2, 2, '2026-12-10', '15:00', '15:30', 'online',       'Coursework clarification', 'completed', '2026-12-05', 'Clarify the marking criteria for Assignment 1.'),
    appt(12, 1, 3, 5, '2026-12-02', '11:00', '11:30', 'face_to_face', 'Academic advice',          'completed', '2026-11-28', 'Planning my project timeline.'),
    appt(45, 2, 2, 2, '2026-12-22', '15:00', '15:30', 'online',       'Exam preparation',         'approved',  '2026-12-17', 'Revision plan for the web development exam.'),
    appt(46, 3, 1, 1, '2026-12-21', '09:30', '10:00', 'online',       'Coursework clarification', 'approved',  '2026-12-16', 'Questions on the SQL joins task.'),
    appt(47, 4, 1, 4, '2026-12-21', '11:00', '11:30', 'face_to_face', 'Academic advice',          'approved',  '2026-12-17', 'Choosing an elective module.'),
    appt(48, 5, 1, 1, '2026-12-21', '14:30', '15:00', 'online',       'Assignment help',          'approved',  '2026-12-18', 'Stuck on the stored procedures section.'),
    appt(49, 2, 1, 1, '2026-12-23', '15:00', '15:30', 'face_to_face', 'Exam preparation',         'pending',   '2026-12-20', 'Past paper walkthrough.'),
    appt(15, 6, 1, 1, '2026-12-15', '10:00', '10:30', 'online',       'Project guidance',         'no_show',   '2026-12-11', 'Project proposal review.'),
    appt(16, 7, 1, 4, '2026-12-16', '11:00', '11:30', 'online',       'Subject clarification',    'cancelled', '2026-12-12', 'Information systems case study.', 'Cancelled by the student.'),
    appt(17, 4, 1, 4, '2026-12-17', '10:00', '10:30', 'online',       'Assignment help',          'completed', '2026-12-13', 'Draft review for Assignment 2.'),
    appt(31, 3, 3, 5, '2026-12-14', '09:00', '09:30', 'online',       'Academic advice',          'rejected',  '2026-12-10', 'Switching modules.', 'Fully booked on that day.'),
    appt(50, 8, 4, 7, '2026-12-23', '13:00', '13:30', 'online',       'Exam preparation',         'pending',   '2026-12-20', 'Calculus revision questions.'),
    appt(51, 8, 5, 8, '2026-12-11', '10:00', '10:30', 'online',       'Project guidance',         'completed', '2026-12-07', 'Structure of my health report.'),
];

$feedback = [
    ['id' => 1, 'appointment_id' => 12, 'student_id' => 1, 'lecturer_id' => 3, 'rating' => 4, 'comment' => 'Clear and practical advice on my project plan.', 'date' => '2026-12-03'],
    ['id' => 2, 'appointment_id' => 17, 'student_id' => 4, 'lecturer_id' => 1, 'rating' => 5, 'comment' => 'Very clear explanation of normalisation.',        'date' => '2026-12-17'],
    ['id' => 3, 'appointment_id' => 51, 'student_id' => 8, 'lecturer_id' => 5, 'rating' => 4, 'comment' => 'Helpful guidance for structuring my report.',     'date' => '2026-12-12'],
];

/** Notifications for the demo student (student_id 1). type: approved, rejected, reminder, cancelled, updated */
$notifications = [
    ['id' => 1, 'type' => 'approved',  'message' => 'Dr. Sunita Sharma approved your appointment LC-1042 on Tue 22 Dec at 10:00 AM.', 'time' => '2026-12-19 09:12', 'read' => false, 'appointment_id' => 42],
    ['id' => 2, 'type' => 'reminder',  'message' => 'Reminder: you have an online appointment with Dr. Sunita Sharma tomorrow at 10:00 AM.', 'time' => '2026-12-21 08:00', 'read' => false, 'appointment_id' => 42],
    ['id' => 3, 'type' => 'approved',  'message' => 'Dr. Bikash Adhikari approved your appointment LC-1044 on Thu 24 Dec at 2:00 PM.', 'time' => '2026-12-20 16:40', 'read' => false, 'appointment_id' => 44],
    ['id' => 4, 'type' => 'updated',   'message' => 'Your request LC-1043 was sent and is waiting for the lecturer to respond.', 'time' => '2026-12-20 11:05', 'read' => true,  'appointment_id' => 43],
    ['id' => 5, 'type' => 'rejected',  'message' => 'Dr. Anjali Karki could not accept LC-1030. Reason: unavailable at this time.', 'time' => '2026-12-12 13:30', 'read' => true,  'appointment_id' => 30],
    ['id' => 6, 'type' => 'cancelled', 'message' => 'Dr. Ramesh Poudel cancelled his office hours on 18 Dec. No action is needed.', 'time' => '2026-12-17 17:20', 'read' => true,  'appointment_id' => null],
];

/** Numbers behind the admin reports (demonstration values). */
$analytics = [
    'totals'     => ['students' => 640, 'lecturers' => 42, 'appointments' => 318, 'pending' => 27, 'completed' => 184],
    'months'     => ['Jul' => 38, 'Aug' => 46, 'Sep' => 52, 'Oct' => 61, 'Nov' => 58, 'Dec' => 63],
    'categories' => ['Assignment help' => 82, 'Coursework clarification' => 64, 'Project guidance' => 58, 'Exam preparation' => 51, 'Subject clarification' => 37, 'Academic advice' => 26],
    'departments' => ['Computing and Digital Technology' => 142, 'Business and Management' => 88, 'Engineering' => 52, 'Health and Life Sciences' => 36],
    'status'     => ['completed' => 184, 'approved' => 61, 'pending' => 27, 'rejected' => 19, 'cancelled' => 18, 'no_show' => 9],
];

/* ---- Lookup helpers (they read the arrays above; Phase 3 will use SQL JOINs instead) ---- */
function lecturer(int $id): ?array   { global $lecturers;   return $lecturers[$id] ?? null; }
function student(int $id): ?array    { global $students;    return $students[$id] ?? null; }
function department(int $id): ?array { global $departments; return $departments[$id] ?? null; }
function subject(int $id): ?array    { global $subjects;    return $subjects[$id] ?? null; }

function appointment(int $id): ?array
{
    global $appointments;
    foreach ($appointments as $a) {
        if ($a['id'] === $id) { return $a; }
    }
    return null;
}

/** Appointments matching a column value, newest first. e.g. appointments_by('student_id', 1) */
function appointments_by(string $field, int $value): array
{
    global $appointments;
    $rows = array_values(array_filter($appointments, fn($a) => $a[$field] === $value));
    usort($rows, fn($a, $b) => strcmp($b['date'] . $b['start'], $a['date'] . $a['start']));
    return $rows;
}

function feedback_for_appointment(int $appointmentId): ?array
{
    global $feedback;
    foreach ($feedback as $f) {
        if ($f['appointment_id'] === $appointmentId) { return $f; }
    }
    return null;
}

function lecturer_subject_names(array $lecturer): string
{
    return implode(', ', array_map(fn($id) => subject($id)['name'], $lecturer['subject_ids']));
}

/** Open slots for a lecturer (only 'available' ones can be booked). */
function slots_for_lecturer(int $lecturerId): array
{
    global $availability;
    return array_values(array_filter($availability, fn($s) => $s['lecturer_id'] === $lecturerId));
}

function next_available_slot(int $lecturerId): ?array
{
    foreach (slots_for_lecturer($lecturerId) as $slot) {
        if ($slot['state'] === 'available' && $slot['date'] >= DEMO_TODAY) { return $slot; }
    }
    return null;
}

/** Counts appointments by status for a list of appointments. */
function count_status(array $rows, string $status): int
{
    return count(array_filter($rows, fn($a) => $a['status'] === $status));
}

/** All appointments, newest first (admin view). */
function appointments_by_all(): array
{
    global $appointments;
    $rows = $appointments;
    usort($rows, fn($a, $b) => strcmp($b['date'] . $b['start'], $a['date'] . $a['start']));
    return $rows;
}
