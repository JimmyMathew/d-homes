(function () {
  // Static preview only: the quote form is not connected to email here.
  var form = document.getElementById('quote-form');
  if (!form) return;
  var p = new URLSearchParams(location.search);
  var svc = p.get('service');
  if (svc && form.service) { for (var i = 0; i < form.service.options.length; i++) { if (form.service.options[i].value === svc) form.service.value = svc; } }
  var type = (p.get('type') || '').toLowerCase();
  form.querySelectorAll('[name=property_type]').forEach(function (r) { if (r.value.toLowerCase() === type) r.checked = true; });
  var status = form.querySelector('.form-status');
  form.addEventListener('submit', function (e) {
    e.preventDefault(); e.stopImmediatePropagation();
    if (!form.checkValidity()) { form.classList.add('was-validated'); var bad = form.querySelector(':invalid'); if (bad) bad.focus(); return; }
    status.className = 'form-status is-success';
    status.textContent = 'Preview only: this demo site is not connected to email, so your request has not been sent.';
    status.setAttribute('tabindex', '-1'); status.focus();
  }, true);
})();
