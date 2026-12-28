<?php
$pageTitle = 'About'; $activePage = 'about';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'public-start.php';
?>
<section class="hero"><div class="container"><h1>About LecturerConnect</h1><p class="lead mb-0">A simple way for students and lecturers to arrange academic support.</p></div></section>
<section class="section"><div class="container"><div class="row g-4">
  <div class="col-lg-6"><h2>Purpose</h2><p>Many students find it hard to know when a lecturer is free, and lecturers receive requests by email, chat and in person. LecturerConnect brings appointment booking into one place so support is easier to ask for and easier to manage.</p>
    <h2 class="mt-4">Objectives</h2>
    <ul><li>Simplify the student and lecturer appointment process.</li><li>Make lecturer availability easy to see and manage.</li><li>Reduce scheduling conflicts and missed appointments.</li><li>Track appointments and share feedback.</li></ul></div>
  <div class="col-lg-6"><div class="row g-3">
    <?php foreach ([['Students', 'Find lecturers, book support and follow each request.'], ['Lecturers', 'Control time, answer requests and avoid double bookings.'], ['The university', 'See how academic support is used across departments.']] as [$t, $d]): ?>
      <div class="col-12"><div class="feature-card"><h3 class="h5">Benefits for <?= e(strtolower($t)) ?></h3><p class="mb-0"><?= e($d) ?></p></div></div>
    <?php endforeach; ?>
  </div></div>
</div></div></section>
<?php include INC . 'footer.php'; ?>
