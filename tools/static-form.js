
// Static version: there is no server to send mail, so the form opens a filled-in email draft.
document.querySelectorAll('form[data-mailto]').forEach(form => form.addEventListener('submit', ev => {
  ev.preventDefault();
  const v = name => form.elements[name].value.trim();
  const body = [v('message'), '', v('name'), v('company')].join('\n').trimEnd();
  location.href = `mailto:${form.dataset.mailto}?subject=${encodeURIComponent('New enquiry for Grozex')}&body=${encodeURIComponent(body.replace(/\n/g, '\r\n'))}`;
}));
