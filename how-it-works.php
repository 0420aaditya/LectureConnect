<?php
$pageTitle = 'How it works'; $activePage = 'how';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'public-start.php';
?>
<section class="hero"><div class="container"><h1>How booking works</h1><p class="lead mb-0">Five steps from finding a lecturer to sharing feedback.</p></div></section>
<section class="section"><div class="container"><div class="row g-5">
  <div class="col-lg-7"><ol class="steps">
    <li><div><strong>Find a lecturer.</strong> Search by name, subject or department.</div></li>
    <li><div><strong>Check availability.</strong> Open the lecturer's profile to see slots you can book.</div></li>
    <li><div><strong>Send a request.</strong> Choose a slot, meeting type and reason, then submit.</div></li>
    <li><div><strong>Wait for approval.</strong> The request is <em>pending</em> until the lecturer approves or rejects it. You get a notification.</div></li>
    <li><div><strong>Meet and give feedback.</strong> After a completed session, rate it and add a comment.</div></li>
  </ol></div>
  <div class="col-lg-5"><div class="feature-card"><h2 class="h5">Good to know</h2>
    <ul class="mb-3"><li>A request is not confirmed until the lecturer approves it.</li><li>You can cancel a pending or approved appointment before it takes place.</li><li>Two students cannot book the same slot.</li></ul>
    <a class="btn btn-accent" href="<?= url('register.php') ?>">Create student account</a></div></div>
</div></div></section>
<?php include INC . 'footer.php'; ?>
