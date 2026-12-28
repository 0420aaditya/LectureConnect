<?php
$pageTitle = 'Connect with your lecturers'; $activePage = 'home';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'public-start.php';
?>
<section class="hero">
  <div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-6">
      <h1>Connect with Your Lecturers. Get the Academic Support You Need.</h1>
      <p class="lead my-3">Find a lecturer, see when they are free and request an appointment in a few clicks. Lecturers approve requests, so everyone knows what to expect.</p>
      <div class="d-flex flex-wrap gap-2"><a class="btn btn-accent btn-lg" href="<?= url('login.php') ?>">Book an appointment</a><a class="btn btn-outline-primary btn-lg" href="<?= url('how-it-works.php') ?>">Explore how it works</a></div>
    </div>
    <div class="col-lg-6"><img class="img-fluid rounded-4" src="<?= asset('images/hero-illustration.svg') ?>" width="520" height="380" alt="A student and a lecturer meeting beside a booking calendar"></div>
  </div></div>
</section>

<section class="section"><div class="container">
  <h2>Why students and lecturers use LecturerConnect</h2>
  <p class="text-muted mb-4">Less back-and-forth by email. Fewer missed or overlapping appointments.</p>
  <div class="row g-4">
    <?php foreach ([
      ['bi-search', 'Find the right lecturer', 'Search by name, subject or department and see open time slots straight away.'],
      ['bi-calendar-check', 'Clear appointment status', 'Every request is pending, approved, rejected, cancelled or completed, with a notification for each change.'],
      ['bi-clock', 'Lecturers stay in control', 'Lecturers publish their own availability, block dates and decide on every request.'],
    ] as [$icon, $title, $text]): ?>
      <div class="col-md-4"><div class="feature-card"><span class="stat-icon"><i class="bi <?= $icon ?>" aria-hidden="true"></i></span><h3 class="h5"><?= e($title) ?></h3><p class="mb-0"><?= e($text) ?></p></div></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="section section-alt"><div class="container">
  <h2>How it works</h2>
  <ol class="steps mt-3">
    <li><div><strong>Find a lecturer.</strong> Browse lecturers or search by subject.</div></li>
    <li><div><strong>Choose an available slot.</strong> Pick a date, time and meeting type (online or face-to-face).</div></li>
    <li><div><strong>Send your request.</strong> Say what you need help with. The lecturer approves or rejects it.</div></li>
    <li><div><strong>Meet and share feedback.</strong> After the session, rate it so lecturers can improve.</div></li>
  </ol>
</div></section>

<section class="section"><div class="container">
  <h2>One platform, three views</h2>
  <div class="row g-4 mt-1">
    <?php foreach ([
      ['bi-mortarboard', 'Students', 'Search lecturers, book slots, track requests and leave feedback.'],
      ['bi-person-badge', 'Lecturers', 'Manage availability, answer requests and see a calendar of meetings.'],
      ['bi-shield-check', 'Administrators', 'Manage accounts, departments and subjects, and review reports.'],
    ] as [$icon, $title, $text]): ?>
      <div class="col-md-4"><div class="feature-card"><span class="stat-icon"><i class="bi <?= $icon ?>" aria-hidden="true"></i></span><h3 class="h5"><?= e($title) ?></h3><p><?= e($text) ?></p></div></div>
    <?php endforeach; ?>
  </div>
  <div class="cta-band mt-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div><h2 class="mb-1">Ready to book your first appointment?</h2><p class="mb-0">Create a student account with your university email.</p></div>
    <a class="btn btn-accent btn-lg" href="<?= url('register.php') ?>">Create student account</a>
  </div>
</div></section>
<?php include INC . 'footer.php'; ?>
