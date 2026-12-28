</main>
<footer class="public-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5"><div class="footer-brand"><img src="<?= asset('icons/favicon.svg') ?>" width="34" height="34" alt=""> <?= APP_NAME ?></div>
        <p class="mt-2 mb-0">Academic support appointments, made simple for students, lecturers and administrators.</p></div>
      <div class="col-6 col-md-3"><h2 class="h6">Explore</h2><ul class="list-unstyled mb-0">
        <li><a href="<?= url('about.php') ?>">About</a></li><li><a href="<?= url('features.php') ?>">Features</a></li><li><a href="<?= url('how-it-works.php') ?>">How it works</a></li><li><a href="<?= url('contact.php') ?>">Contact</a></li></ul></div>
      <div class="col-6 col-md-4"><h2 class="h6">Contact</h2><ul class="list-unstyled mb-0">
        <li><i class="bi bi-envelope" aria-hidden="true"></i> support@university.example</li><li><i class="bi bi-geo-alt" aria-hidden="true"></i> Student Services, Main Campus</li></ul></div>
    </div>
    <p class="footer-note">&copy; 2026 <?= APP_NAME ?>. Coursework project: all people and data shown are fictional.</p>
  </div>
</footer>
<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/main.js') ?>"></script>
<script src="<?= asset('js/validation.js') ?>"></script>
</body>
</html>
