/* LecturerConnect – portal-only interactions (requests, availability, settings) */
(function () {
  'use strict';
  var approvedBadge = '<span class="status-badge status-approved"><i class="bi bi-check-circle" aria-hidden="true"></i> Approved</span>';
  var rejectedBadge = '<span class="status-badge status-rejected"><i class="bi bi-x-circle" aria-hidden="true"></i> Rejected</span>';

  /* Lecturer: approve a request (demo: updates the row only) */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-approve');
    if (!btn) { return; }
    setRowStatus(btn.closest('tr, .list-row'), 'approved', approvedBadge);
    LC.showAlert('success', 'Request ' + btn.dataset.ref + ' approved (demo only, the student is not notified yet).');
  });

  /* Lecturer: remember which request is being rejected, then update it when the reason is valid */
  var rejectRow = null;
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-reject');
    if (!btn) { return; }
    rejectRow = btn.closest('tr, .list-row');
    var ref = document.getElementById('rejectRef'); if (ref) { ref.textContent = btn.dataset.ref; }
    var field = document.getElementById('rejection_reason'); if (field) { field.value = ''; field.classList.remove('is-invalid'); }
  });
  document.addEventListener('lc:valid', function (e) {
    if (!e.target.hasAttribute('data-reject-form')) { return; }
    setRowStatus(rejectRow, 'rejected', rejectedBadge);
    bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
    LC.showAlert('success', 'Request rejected with your reason (demo only, nothing was saved).');
  });
  function setRowStatus(row, status, badge) {
    if (!row) {                                     // details page: no table row, update the status badge instead
      var target = document.getElementById('statusBadge'); if (target) { target.innerHTML = badge; }
      document.querySelectorAll('.js-approve, .js-reject').forEach(function (b) { b.remove(); });
      return;
    }
    row.dataset.status = status;
    var cell = row.querySelector('.status-cell'); if (cell) { cell.innerHTML = badge; }
    row.querySelectorAll('.js-approve, .js-reject').forEach(function (b) { b.remove(); });
  }

  /* Availability: fill the modal when editing a slot */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-edit-slot]');
    var modalEl = document.getElementById('slotModal');
    if (!modalEl) { return; }
    var isAdd = e.target.closest('[data-add-slot]');
    if (!btn && !isAdd) { return; }
    var title = document.getElementById('slotModalLabel');
    var data = btn ? btn.dataset : { date: '', start: '', end: '', type: '' };
    title.textContent = btn ? 'Edit time slot' : 'Add time slot';
    ['available_date', 'start_time', 'end_time'].forEach(function (id, i) { document.getElementById(id).value = [data.date, data.start, data.end][i] || ''; });
    var radio = document.querySelector('#slotModal input[name="meeting_type"][value="' + (data.type || 'online') + '"]'); if (radio) { radio.checked = true; }
  });
  /* Admin: fill an add/edit modal from a JSON blob on the button (data-values). No data-values means "add": clear the form. */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-fill]');
    if (!btn) { return; }
    var modal = document.querySelector(btn.dataset.fill);
    var values = btn.dataset.values ? JSON.parse(btn.dataset.values) : {};
    var title = modal.querySelector('.modal-title'); if (title && btn.dataset.modalTitle) { title.textContent = btn.dataset.modalTitle; }
    modal.querySelectorAll('input:not([type="hidden"]), select, textarea').forEach(function (f) {
      f.classList.remove('is-invalid');
      f.value = values[f.name] !== undefined ? values[f.name] : '';
    });
  });
})();
