/* LecturerConnect – client-side form validation.
   IMPORTANT: this only improves the user experience. Phase 3 must repeat every check in PHP on the server. */
(function () {
  'use strict';

  function fieldMessage(field) {
    if (field.validity.valueMissing) { return null; }               // uses the default message already in the page
    if (field.validity.typeMismatch && field.type === 'email') { return 'Enter an email address like name@university.example.'; }
    if (field.validity.tooShort) { return 'Use at least ' + field.minLength + ' characters.'; }
    if (field.validity.patternMismatch) { return field.dataset.patternMessage || 'Please match the requested format.'; }
    return null;
  }

  function validateField(field) {
    var ok = field.checkValidity();
    if (ok && field.dataset.match) {                                  // password confirmation
      var other = document.querySelector(field.dataset.match);
      if (other && other.value !== field.value) { ok = false; field.setCustomValidity('mismatch'); } else { field.setCustomValidity(''); }
    }
    var feedback = field.closest('.col-12, [class*="col-"], .form-check, div')?.querySelector('.invalid-feedback');
    if (!ok && feedback) {
      if (field.dataset.match && field.value !== '' && field.validity.customError) { feedback.textContent = 'The passwords do not match.'; }
      else { var msg = fieldMessage(field); if (msg) { feedback.textContent = msg; } }
    }
    field.classList.toggle('is-invalid', !ok);
    field.setAttribute('aria-invalid', ok ? 'false' : 'true');
    return ok;
  }

  document.querySelectorAll('form[data-validate]').forEach(function (form) {
    form.noValidate = true;
    form.addEventListener('input', function (e) { if (e.target.classList.contains('is-invalid') || form.dataset.touched) { validateField(e.target); } });
    form.addEventListener('submit', function (e) {
      form.dataset.touched = '1';
      var firstBad = null;
      form.querySelectorAll('input, select, textarea').forEach(function (field) {
        if (field.type === 'hidden' && field.id !== 'availability_id') { return; }
        if (field.type === 'hidden') {                               // slot picker: a slot must be chosen
          var picker = field.closest('[data-slot-picker]');
          if (!field.value) { picker.classList.add('is-invalid'); firstBad = firstBad || picker.querySelector('.slot-btn:not(:disabled)'); }
          return;
        }
        if (!validateField(field) && !firstBad) { firstBad = field; }
      });
      if (firstBad) {
        e.preventDefault();
        firstBad.focus();
        if (window.LC) { LC.showAlert('danger', 'Please fix the highlighted fields and try again.'); }
        return;
      }
      if (form.hasAttribute('data-demo')) {                           // front-end demo: nothing is sent or saved
        e.preventDefault();
        form.dispatchEvent(new CustomEvent('lc:valid', { bubbles: true }));
        if (!form.hasAttribute('data-custom-success') && window.LC) {
          LC.showAlert('success', form.dataset.demoMessage || 'Demo mode: the form is valid, but nothing was saved. The database arrives in Phase 3.');
        }
        var redirect = form.querySelector('input[name="demo_role"]:checked');
        if (form.hasAttribute('data-demo-redirect') && redirect) { setTimeout(function () { window.location.href = redirect.value; }, 900); }
      }
    });
  });
})();
