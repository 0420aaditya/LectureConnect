    </main>
    <footer class="portal-footer">&copy; 2026 <?= APP_NAME ?> &middot; Phase 1 front-end demonstration</footer>
  </div>
</div>

<!-- One shared confirmation dialog for destructive actions (cancel, delete, deactivate) -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h2 class="modal-title fs-5" id="confirmModalLabel">Please confirm</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body" id="confirmModalText">Are you sure?</div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Go back</button><button type="button" class="btn btn-danger" id="confirmModalYes">Confirm</button></div>
  </div></div>
</div>
<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/main.js') ?>"></script>
<script src="<?= asset('js/validation.js') ?>"></script>
<script src="<?= asset('js/dashboard.js') ?>"></script>
</body>
</html>
