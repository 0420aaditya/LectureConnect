# Phase 2 and 3 handover – database and PHP backend

This is a **planning aid**, not a database design. The final structure must be designed and justified in D3.

## 1. Likely entities (planning references only)
Users · Departments · Subjects · LecturerDetails · StudentDetails · Availability · Appointments · Notifications · Feedback

## 2. Key design points the interface already assumes
* **Availability is not an appointment.** A lecturer *offers* slots (`state`: available / booked / blocked). A student *requests* an appointment that points at one slot.
* An appointment moves through: `pending → approved | rejected`, then `approved → completed | no_show | cancelled`. Rejected and cancelled slots should become available again.
* **No double booking.** Two students must never get the same slot. Use a UNIQUE rule on the slot for active requests, or lock the slot row inside a transaction.
* Lecturer and administrator accounts are created by administrators only. Student registration creates students only.
* A student can only give feedback once, for their own completed appointment.

## 3. Forms that need database integration
| Page | Field names used in the HTML | Likely action |
|---|---|---|
| `login.php` | email, password, remember_me | Check hash, start session, redirect by role |
| `register.php` | student_name, student_number, student_email, password, confirm_password, department_id, programme, terms | INSERT user + student details |
| `forgot-password.php` / `reset-password.php` | email · new_password, confirm_password | Create/check reset token, UPDATE password hash |
| `contact.php` | contact_name, contact_email, contact_subject, contact_message | Email or INSERT message |
| `student/book-appointment.php` | lecturer_id, availability_id, appointment_date, start_time, end_time, meeting_type, appointment_purpose, appointment_description | INSERT appointment (pending) in a transaction |
| `student/appointments.php` (cancel) | appointment id | UPDATE status = cancelled, free the slot |
| `student/feedback.php` | appointment_id, rating, feedback_comment | INSERT feedback |
| `student/profile.php`, `settings.php` | student_name, student_email, department_id, programme · current/new/confirm password · notify_* | UPDATE |
| `lecturer/requests.php`, dashboard | approve, reject (rejection_reason) | UPDATE status, add decision note, notify student |
| `lecturer/appointment-details.php` | complete, no-show, cancel | UPDATE status |
| `lecturer/availability.php` | available_date, start_time, end_time, slot_duration, meeting_type · blocked_date, block_reason | INSERT/UPDATE/DELETE availability (reject overlaps) |
| `lecturer/profile.php`, `settings.php` | lecturer_name, lecturer_email, office_location, lecturer_bio | UPDATE |
| `admin/student-form.php`, `lecturer-form.php` | student_*/lecturer_* fields, department_id, subject_id[], account_status, invitation_method | INSERT/UPDATE users and details |
| `admin/students.php`, `lecturers.php` | activate / deactivate | UPDATE account status |
| `admin/departments.php` | department_name, department_code, department_description | INSERT/UPDATE/DELETE |
| `admin/subjects.php` | subject_name, subject_code, department_id, lecturer_id | INSERT/UPDATE/DELETE |
| `admin/reports.php` | date_from, date_to | Filter aggregate queries |
| `admin/settings.php` | admin_name, admin_email, password fields | UPDATE |

## 4. Fields each page expects from the database
(Currently provided by `includes/data.php`; the array keys match the planned column names.)
* **Appointment:** id, reference, student_id, lecturer_id, subject_id, date, start, end, meeting_type, purpose, description, status, created, note
* **Lecturer:** id, name, email, department_id, subject_ids (via a link table), office, bio, status, joined
* **Student:** id, student_number, name, email, department_id, programme, status, registered
* **Availability:** id, lecturer_id, date, start, end, meeting_type, state, note
* **Notification:** id, type, message, time, read, appointment_id (and user_id)
* **Feedback:** id, appointment_id, student_id, lecturer_id, rating, comment, date
* **Department:** id, code, name, description · **Subject:** id, code, name, department_id, lecturer_id

## 5. Pages that need SQL JOINs
* Every appointment table (student, lecturer, admin): appointments ⨝ students ⨝ lecturers ⨝ subjects ⨝ departments.
* `student/lecturers.php` and `lecturer-profile.php`: lecturers ⨝ departments ⨝ subjects ⨝ next open availability.
* `lecturer/students.php`: appointments grouped by student.
* `lecturer/feedback.php`, `admin/feedback.php`, `admin/lecturer-details.php`: feedback ⨝ appointments ⨝ lecturers (AVG rating).
* `admin/departments.php`: counts of lecturers and subjects per department (COUNT with GROUP BY).
* `admin/dashboard.php` and `reports.php`: aggregates (COUNT / GROUP BY by status, month, department, purpose, lecturer).

## 6. Pages needing full CRUD
Departments · Subjects · Students (admin) · Lecturers (admin) · Availability (lecturer). Appointments need create, update-status and read, but not delete.

## 7. Server-side validation and access control (must be added)
* **Every portal page** starts with a session check and a role check (`student/`, `lecturer/`, `admin/`). Send others to `access-denied.php`.
* **Ownership checks:** a student may only read or cancel their own appointments; a lecturer only their own; the demo pages already show where (`appointment-details.php`).
* Repeat all browser validation in PHP: required fields, email format, `STUxxxx` pattern, password length and match, date/time order, slot still available, rating 1 to 5, allowed status changes only.
* Use PDO prepared statements, `password_hash()` / `password_verify()`, CSRF tokens on every POST form, and `htmlspecialchars` output (already done through `e()`).
* Do not trust hidden fields (`availability_id`, `appointment_id`): look them up again on the server.
* Handle the case where a slot is taken between page load and submit (the booking page already has the wording for this).
