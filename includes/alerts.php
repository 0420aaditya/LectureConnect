<?php /** Demo-mode notice and the live region where JavaScript shows messages. */ ?>
<?php if (DEMO_MODE): ?>
<div class="alert alert-info alert-dismissible fade show demo-banner" role="note">
  <i class="bi bi-info-circle" aria-hidden="true"></i>
  <strong>Demo mode.</strong> This page shows fictional sample data. Forms are checked in the browser but nothing is saved yet. Login and the database arrive in later phases.
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss demo notice"></button>
</div>
<?php endif; ?>
<div id="liveAlerts" aria-live="polite" aria-atomic="false"></div>
