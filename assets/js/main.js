/* LecturerConnect – shared interactions (vanilla JavaScript + Bootstrap components) */
(function () {
  'use strict';

  /** Show a message in the page's live region. type: success | danger | info | warning */
  function showAlert(type, message) {
    var box = document.getElementById('liveAlerts');
    if (!box) { return; }
    var icons = { success: 'bi-check-circle', danger: 'bi-exclamation-triangle', info: 'bi-info-circle', warning: 'bi-exclamation-circle' };
    var div = document.createElement('div');
    div.className = 'alert alert-' + type + ' alert-dismissible fade show';
    div.setAttribute('role', type === 'danger' ? 'alert' : 'status');
    div.innerHTML = '<i class="bi ' + icons[type] + '" aria-hidden="true"></i> <span></span><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss message"></button>';
    div.querySelector('span').textContent = message;
    box.appendChild(div);
    div.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }
  window.LC = { showAlert: showAlert };

  /* Password show / hide */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-toggle-password]');
    if (!btn) { return; }
    var input = document.querySelector(btn.dataset.togglePassword);
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    btn.querySelector('i').className = 'bi ' + (show ? 'bi-eye-slash' : 'bi-eye');
  });

  /* Search, dropdown filters and status tabs for tables and card grids */
  function applyFilters(target) {
    var form = document.querySelector('[data-table-filter="#' + target.id + '"]');
    var tabs = document.querySelector('[data-status-tabs="#' + target.id + '"]');
    var text = form && form.querySelector('[data-filter-text]') ? form.querySelector('[data-filter-text]').value.trim().toLowerCase() : '';
    var selects = form ? form.querySelectorAll('[data-filter-select]') : [];
    var dateInput = form ? form.querySelector('[data-filter-date]') : null;
    var status = tabs ? tabs.querySelector('.active').dataset.status : 'all';
    var shown = 0;
    target.querySelectorAll('[data-search]').forEach(function (item) {
      var ok = (!text || item.dataset.search.indexOf(text) > -1) && (status === 'all' || item.dataset.status === status || item.dataset.when === status);
      if (dateInput && dateInput.value && item.dataset.date !== dateInput.value) { ok = false; }
      selects.forEach(function (sel) {
        var wanted = sel.value;
        if (wanted && (item.dataset[sel.dataset.filterSelect] || '').indexOf(wanted) === -1) { ok = false; }
      });
      (item.closest('[data-filter-wrap]') || item).classList.toggle('d-none', !ok);
      if (ok) { shown++; }
    });
    var empty = target.querySelector('.no-results') || document.querySelector('[data-no-results="#' + target.id + '"]');
    if (empty) { empty.classList.toggle('d-none', shown > 0); }
  }
  document.querySelectorAll('[data-table-filter]').forEach(function (form) {
    var target = document.querySelector(form.dataset.tableFilter);
    form.addEventListener('input', function () { applyFilters(target); });
    form.addEventListener('change', function () { applyFilters(target); });
  });
  document.querySelectorAll('[data-status-tabs]').forEach(function (tabs) {
    var target = document.querySelector(tabs.dataset.statusTabs);
    tabs.addEventListener('click', function (e) {
      var btn = e.target.closest('button[data-status]');
      if (!btn) { return; }
      tabs.querySelectorAll('.nav-link').forEach(function (b) { b.classList.remove('active'); b.removeAttribute('aria-current'); });
      btn.classList.add('active'); btn.setAttribute('aria-current', 'true');
      applyFilters(target);
    });
    applyFilters(target);   // apply the first tab straight away
  });

  /* Confirmation dialog for destructive actions (cancel, delete, deactivate) */
  var confirmEl = document.getElementById('confirmModal');
  if (confirmEl) {
    var confirmModal = new bootstrap.Modal(confirmEl), pending = null;
    var badges = {
      approved: '<span class="status-badge status-approved"><i class="bi bi-check-circle" aria-hidden="true"></i> Approved</span>',
      completed: '<span class="status-badge status-completed"><i class="bi bi-check2-all" aria-hidden="true"></i> Completed</span>',
      no_show: '<span class="status-badge status-noshow"><i class="bi bi-person-x" aria-hidden="true"></i> No-show</span>',
      cancelled: '<span class="status-badge status-cancelled"><i class="bi bi-slash-circle" aria-hidden="true"></i> Cancelled</span>',
      inactive: '<span class="status-badge status-cancelled"><i class="bi bi-pause-circle" aria-hidden="true"></i> Inactive</span>',
      active: '<span class="status-badge status-approved"><i class="bi bi-check-circle" aria-hidden="true"></i> Active</span>'
    };
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-confirm]');
      if (!btn) { return; }
      pending = btn;
      document.getElementById('confirmModalText').textContent = btn.dataset.confirm;
      document.getElementById('confirmModalYes').textContent = btn.dataset.confirmButton || 'Confirm';
      confirmModal.show();
    });
    document.getElementById('confirmModalYes').addEventListener('click', function () {
      if (!pending) { return; }
      var row = pending.closest('tr, .list-row'), newStatus = pending.dataset.confirmStatus;
      if (newStatus && pending.dataset.confirmTarget) { document.querySelector(pending.dataset.confirmTarget).innerHTML = badges[newStatus]; document.querySelectorAll('[data-confirm-hide]').forEach(function (b) { b.hidden = true; }); }
      if (row && newStatus && badges[newStatus]) {
        row.dataset.status = newStatus;
        var cell = row.querySelector('.status-cell'); if (cell) { cell.innerHTML = badges[newStatus]; }
        if (newStatus === 'cancelled') { pending.remove(); }
      }
      if (pending.dataset.confirmRemove && row) { row.remove(); }
      confirmModal.hide();
      showAlert('success', pending.dataset.confirmDone || 'Done (demo only, nothing was saved).');
      pending = null;
    });
  }

  /* Star rating helper text */
  document.querySelectorAll('.rating-input').forEach(function (box) {
    box.addEventListener('change', function (e) {
      box.querySelector('[data-rating-text]').textContent = 'You chose ' + e.target.value + ' out of 5 stars.';
    });
  });

  /* Slot picker on the booking page: only available slots can be chosen */
  document.querySelectorAll('[data-slot-picker]').forEach(function (picker) {
    var summary = document.querySelector('[data-slot-summary]');
    picker.addEventListener('click', function (e) {
      var btn = e.target.closest('.slot-btn');
      if (!btn || btn.disabled) { return; }
      picker.querySelectorAll('.slot-btn').forEach(function (b) { b.classList.remove('selected'); b.setAttribute('aria-pressed', 'false'); });
      btn.classList.add('selected'); btn.setAttribute('aria-pressed', 'true');
      document.getElementById('availability_id').value = btn.dataset.id;
      document.getElementById('appointment_date').value = btn.dataset.date;
      document.getElementById('start_time').value = btn.dataset.start;
      document.getElementById('end_time').value = btn.dataset.end;
      picker.classList.remove('is-invalid');
      if (summary) { summary.innerHTML = '<i class="bi bi-calendar-check" aria-hidden="true"></i> ' + btn.parentElement.parentElement.querySelector('.slot-date').textContent + ', ' + btn.querySelector('span').textContent; }
      var radio = document.querySelector('input[name="meeting_type"][value="' + btn.dataset.type + '"]');
      if (radio) {
        document.querySelectorAll('input[name="meeting_type"]').forEach(function (r) { r.disabled = (r !== radio); });
        radio.checked = true;
        var note = document.getElementById('meetingTypeNote'); if (note) { note.hidden = false; }
      }
    });
  });
  var dateFilter = document.querySelector('[data-slot-date-filter]');
  if (dateFilter) {
    dateFilter.addEventListener('change', function () {
      document.querySelectorAll('.slot-day').forEach(function (day) {
        var date = day.querySelector('.slot-btn').dataset.date;
        day.hidden = dateFilter.value !== '' && dateFilter.value !== date;
      });
    });
  }

  /* Notifications: mark one or all as read */
  document.addEventListener('click', function (e) {
    var one = e.target.closest('[data-mark-read]'), all = e.target.closest('[data-mark-all-read]');
    if (one) { markRead(one.closest('.notification')); one.remove(); }
    if (all) { document.querySelectorAll('.notification.unread').forEach(markRead); showAlert('success', 'All notifications marked as read (demo only).'); }
  });
  function markRead(item) {
    if (!item) { return; }
    item.classList.remove('unread');
    var tag = item.querySelector('.unread-tag'); if (tag) { tag.remove(); }
    var btn = item.querySelector('[data-mark-read]'); if (btn) { btn.remove(); }
  }

  /* Calendar view switch (month / week / day) */
  document.querySelectorAll('[data-cal-switch]').forEach(function (group) {
    group.addEventListener('click', function (e) {
      var btn = e.target.closest('button[data-view]');
      if (!btn) { return; }
      group.querySelectorAll('button').forEach(function (b) { b.classList.remove('active'); b.setAttribute('aria-pressed', 'false'); });
      btn.classList.add('active'); btn.setAttribute('aria-pressed', 'true');
      document.querySelectorAll('.cal-view').forEach(function (v) { v.hidden = v.dataset.view !== btn.dataset.view; });
    });
  });
  /* Show one day at a time (availability page) */
  var dayFilter = document.querySelector('[data-day-filter]');
  if (dayFilter) {
    dayFilter.addEventListener('change', function () {
      document.querySelectorAll('[data-day]').forEach(function (d) { d.hidden = dayFilter.value !== '' && d.dataset.day !== dayFilter.value; });
    });
  }

  /* Sort table rows by date (appointments pages) */
  document.querySelectorAll('[data-sort-table]').forEach(function (select) {
    select.addEventListener('change', function () {
      var body = document.querySelector(select.dataset.sortTable + ' tbody');
      var rows = Array.prototype.slice.call(body.querySelectorAll('tr[data-date]'));
      var dir = select.value === 'oldest' ? 1 : -1;
      rows.sort(function (a, b) { return a.dataset.date < b.dataset.date ? -dir : a.dataset.date > b.dataset.date ? dir : 0; });
      var last = body.querySelector('.no-results');
      rows.forEach(function (r) { body.insertBefore(r, last); });
    });
  });

  /* Forms can open a success dialog once they pass validation */
  document.addEventListener('lc:valid', function (e) {
    var sel = e.target.dataset.successModal;
    if (sel) { new bootstrap.Modal(document.querySelector(sel)).show(); }
  });

  /* Loading state demo: skeleton placeholders disappear after a short moment */
  document.querySelectorAll('[data-skeleton]').forEach(function (sk) {
    var content = document.querySelector(sk.dataset.skeleton);
    if (content) { content.hidden = true; }
    setTimeout(function () { sk.remove(); if (content) { content.hidden = false; } }, 700);
  });
})();
