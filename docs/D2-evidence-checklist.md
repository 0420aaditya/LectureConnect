# D2 evidence checklist – LecturerConnect front end

Tick each item once you have checked it yourself. "Built" means it exists in the project. Please verify in a browser before you claim it in your report.

| # | D2 requirement | Where it is | Built | You checked |
|---|---|---|---|---|
| 1 | Website overview and purpose | `README.md`, `about.php`, `index.php` | Yes | ☐ |
| 2 | Target users identified | `index.php` (three roles), `about.php` | Yes | ☐ |
| 3 | Functional requirements | Your project documentation (not included). Pages implement the requirement list in the build brief | Partly | ☐ |
| 4 | User journeys | Your Figma file, page *04 User Journeys* (not part of this code zip) | In Figma | ☐ |
| 5 | Sitemap and navigation | Figma *03 Sitemap*; sidebars in `includes/*-sidebar.php` | Yes | ☐ |
| 6 | Figma wireframes and mockups | Figma file (not part of this code zip) | In Figma | ☐ |
| 7 | Implemented website pages | 46 PHP pages, see README | Yes | ☐ |
| 8 | Consistent, meaningful navigation | Role sidebars, top bar, breadcrumbs, public header/footer | Yes | ☐ |
| 9 | Forms and user input interfaces | login, register, booking, availability, feedback, profile, settings, admin forms | Yes | ☐ |
| 10 | Responsive design | `assets/css/responsive.css`, Bootstrap grid, off-canvas menu, stacked tables | Built, **review by eye** | ☐ |
| 11 | Accessible design | Labels, skip link, focus styles, icon + text status, `aria-live` messages | Built, **review by eye** | ☐ |

## What was tested automatically (be accurate in your report)
* Every page loads without PHP errors or warnings (46 pages + 74 URL variants).
* No broken internal links or missing assets (127 unique links and files crawled).
* 31 JavaScript behaviour checks: validation, password toggle, filters and tabs, slot picker, confirm dialogs, approve/reject, notifications, rating.
* Static audit: one `h1` per page, no duplicate ids, every field labelled, every image has alt text.
Not done: testing in real browsers, on real phones, with a screen reader, or a colour-contrast tool. Do these yourself before submitting.

## Manual test plan
1. Open each page at **1440, 1024, 768, 390 and 360 px** wide (browser dev tools → device toolbar). Look for sideways scrolling, overlapping text and cut-off buttons.
2. Press **Tab** through the login page and the booking page. Focus must always be visible and in a logical order.
3. Submit each form empty, then with a bad email, then with mismatched passwords, then correctly.
4. Open the mobile menu on a portal page. Check Escape closes it.
5. Zoom the browser to 200 % on the student dashboard.

## Recommended screenshots for the report
**Public / authentication:** homepage (desktop and mobile), how it works, login (with an error), registration (with password mismatch), forgot password, 404.
**Student:** dashboard, find lecturers (with a search), lecturer profile, booking form with a slot chosen, booking confirmation dialog, my appointments (Pending tab), appointment details, notifications (unread), feedback, profile.
**Lecturer:** dashboard, requests, reject dialog, availability (with the add-slot dialog), calendar (month and week), appointment details, feedback.
**Administrator:** dashboard, students list, add student form, departments (with edit dialog), subjects, appointments (filtered), reports, feedback.
**Responsive:** the student dashboard and appointments list at 1440, 768 and 390 px; the mobile menu open.
**Code evidence:** `includes/components.php` (reusable components), `includes/data.php` (demo data separated from pages), a short page such as `student/history.php` (shows how little page code is left).
