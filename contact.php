<?php
$pageTitle = 'Contact'; $activePage = 'contact';
require_once __DIR__ . '/includes/bootstrap.php';
include INC . 'public-start.php';
?>
<section class="hero"><div class="container"><h1>Contact us</h1><p class="lead mb-0">Questions about accounts or appointments? Send us a message.</p></div></section>
<section class="section"><div class="container"><div class="row g-4">
  <div class="col-lg-7"><div class="panel"><div class="panel-body">
    <div id="liveAlerts" aria-live="polite"></div>
    <form method="post" action="contact.php" data-validate data-demo data-demo-message="Demo mode: your message is valid, but it was not sent. Email sending is added in a later phase." class="row g-3" novalidate>
      <?php ui_field(['name' => 'contact_name', 'label' => 'Name', 'required' => true, 'col' => 'col-md-6', 'autocomplete' => 'name']);
      ui_field(['name' => 'contact_email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'col' => 'col-md-6', 'error' => 'Enter a valid email address.']);
      ui_field(['name' => 'contact_subject', 'label' => 'Subject', 'required' => true]);
      ui_field(['name' => 'contact_message', 'label' => 'Message', 'type' => 'textarea', 'rows' => 5, 'required' => true, 'attrs' => 'minlength="10"', 'error' => 'Write at least 10 characters.']); ?>
      <div class="col-12"><button class="btn btn-primary" type="submit">Send message</button></div>
    </form></div></div></div>
  <div class="col-lg-5"><div class="feature-card"><h2 class="h5">Contact information</h2>
    <p><i class="bi bi-envelope" aria-hidden="true"></i> support@university.example</p><p><i class="bi bi-geo-alt" aria-hidden="true"></i> Student Services, Main Campus</p><p class="mb-0"><i class="bi bi-clock" aria-hidden="true"></i> Sunday to Friday, 9:00 AM to 4:00 PM</p></div></div>
</div></div></section>
<?php include INC . 'footer.php'; ?>
