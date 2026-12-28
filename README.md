# LecturerConnect – Student Appointment Booking and Management System
**Phase 1 (D2): Website design and implementation – front end + initial PHP structure**

LecturerConnect connects students with lecturers so academic support appointments are easy to request, approve and track.
It has three role-based portals (Student, Lecturer, Administrator) plus public and authentication pages.

> **This is a front-end demonstration.** Pages show clearly labelled fictional data. Forms are validated in the browser, but
> **nothing is saved**, there is **no real login** and **no database yet**. Those arrive in Phase 2 (MySQL) and Phase 3 (PHP + sessions).

## Technology
HTML5 · CSS3 · Bootstrap 5.3.3 · vanilla JavaScript · native PHP 8+ (tested on PHP 8.3) · Bootstrap Icons · Nunito font.
Bootstrap, icons and the font are **bundled in `assets/vendor/`**, so the site works offline in XAMPP. No Node, Composer or framework is needed.

## How to run with XAMPP
1. Copy the `lecturerconnect` folder to `C:\xampp\htdocs\` (macOS/Linux: `htdocs` inside your XAMPP folder).
2. Open the XAMPP Control Panel and start **Apache** (MySQL is not needed yet).
3. Visit **http://localhost/lecturerconnect/**.
4. From the login page choose Student, Lecturer or Administrator under *Demo only* and press **Log in** to open that portal.
   You can also switch portals from the **Demo** menu in the top bar.

Links and assets use paths relative to each page, so the folder can have any name or sit in a sub-folder.
Optional: to show the custom 404 page for unknown addresses, enable the `ErrorDocument` lines in `.htaccess` (match the folder name).
Quick test without XAMPP: `php -S localhost:8000` inside the project folder.

## Demonstration mode
* People are fictional (e.g. Aarav Shrestha, Dr. Sunita Sharma). "Today" is fixed to **21 December 2026** (`config/app.php`) so sample data always lines up.
* The demo student is `DEMO_STUDENT = 1` and the demo lecturer is `DEMO_LECTURER = 1`.
* All data lives in **`includes/data.php`**, separate from the pages. In Phase 3 each array is replaced by database query results.
* Buttons that would change data (approve, cancel, delete, save) update the screen or show a message that says *demo only*.
* Forms carry `data-demo`. Removing that attribute (and adding PHP processing) lets the browser submit the form normally.
* Hiding a menu link is **not** security. Every portal page must get a server-side role check in Phase 3.

## Folder structure
```
lecturerconnect/
├── index.php, about.php, features.php, how-it-works.php, contact.php     Public pages
├── login.php, register.php, forgot-password.php, reset-password.php      Authentication (interface only)
├── access-denied.php (403), 404.php                                      Error pages
├── config/app.php                  Demo settings (no database settings yet)
├── includes/
│   ├── bootstrap.php               Paths, helpers, demo data, URL prefix (loaded by every page)
│   ├── functions.php               e(), url(), asset(), date helpers, status badges
│   ├── data.php                    Fictional demonstration data and lookup helpers
│   ├── components.php              Reusable UI: tables, forms, charts, calendar, slot picker, cards
│   ├── head.php, header.php, footer.php, alerts.php
│   ├── portal-start/-end.php       Layout for all three portals
│   ├── public-start.php, auth-start/-end.php
│   └── student-/lecturer-/admin-sidebar.php  (role menus) + sidebar-base.php
├── student/  (11 pages)   lecturer/ (10 pages)   admin/ (14 pages)
├── assets/css/ (style, auth, dashboard, responsive)   assets/js/ (main, validation, dashboard)
├── assets/vendor/   Bootstrap, Bootstrap Icons, Nunito   assets/images, assets/icons
└── docs/   D2 evidence checklist and Phase 2 handover
```

## Page list (46 PHP pages)
**Public / authentication (11):** index, about, features, how-it-works, contact, login, register, forgot-password, reset-password, access-denied, 404
**Student (11):** dashboard, lecturers, lecturer-profile, book-appointment, appointments, appointment-details, notifications, history, feedback, profile, settings
**Lecturer (10):** dashboard, requests, appointments, appointment-details, availability, calendar, students, feedback, profile, settings
**Administrator (14):** dashboard, students, student-details, student-form (add/edit), lecturers, lecturer-details, lecturer-form (add/edit), departments, subjects, appointments, appointment-details, reports, feedback, settings
Detail pages take an id in the URL, e.g. `student/appointment-details.php?id=42`.

## Design notes
* Colours and type follow the approved Figma design: teal `#1E9FAB` / dark teal `#087E87`, orange `#FF9F43`, charcoal `#343A40`, background `#F4F5F6`, Nunito. Tokens are CSS variables at the top of `assets/css/style.css`.
* White text sits on **dark teal** (not the lighter teal) so it meets contrast guidance. Text on the light-green and light-red badges uses charcoal or a darker green for the same reason; the Figma magenta-red `#C62288` is used for borders and icons.
* Status is always shown as **text plus an icon**, never colour alone.
* On phones, tables turn into stacked cards (no sideways scrolling) and the sidebar becomes an off-canvas menu.

## Current limitations
* No login, sessions, database or email. Nothing persists after a page reload.
* Calendar shows December 2026 only; report numbers are fixed demo figures.
* Photos are initials avatars. The hero picture is a simple SVG illustration.
* `book-appointment.php` uses a small inline `onchange` to reload when the lecturer is changed; replace it with proper handling in Phase 3.
* Automated checks run so far: PHP syntax and runtime on all 46 pages (no errors or warnings), link and asset crawl (no broken links), 31 JavaScript behaviour tests in a simulated browser, and a static accessibility audit. **Visual and responsive appearance has not been checked in a real browser or on real devices** and should be reviewed by eye (see `docs/D2-evidence-checklist.md`).

## Future database integration (summary)
Phase 2 designs the MySQL schema; Phase 3 replaces `includes/data.php` with queries (PDO, prepared statements), adds sessions and role checks, and moves form handling into PHP.
The slot-booking rule (two students cannot book one slot) must be enforced by the database and a transaction. See **docs/phase2-handover.md**.
