// Home page example: switch sources, and point at a field to see it in both places.
(() => {
  const demo = document.querySelector('.demo');
  if (!demo) return;
  const list = demo.querySelector('[role=tablist]');
  const tabs = [...list.children];
  const panels = tabs.map(t => document.getElementById(t.getAttribute('aria-controls')));
  list.hidden = false;
  panels.forEach((p, i) => { p.setAttribute('role', 'tabpanel'); p.setAttribute('aria-labelledby', tabs[i].id); });

  const select = i => tabs.forEach((t, j) => {
    t.setAttribute('aria-selected', i === j);
    t.tabIndex = i === j ? 0 : -1;
    panels[j].hidden = i !== j;
  });
  tabs.forEach((t, i) => t.addEventListener('click', () => select(i)));
  list.addEventListener('keydown', ev => {
    const step = { ArrowRight: 1, ArrowLeft: -1 }[ev.key];
    if (!step) return;
    const i = (tabs.indexOf(document.activeElement) + step + tabs.length) % tabs.length;
    select(i); tabs[i].focus();
  });

  const point = ev => {
    const f = ev.target.closest('mark')?.dataset.f;
    panels.forEach(p => f ? p.dataset.on = f : delete p.dataset.on);
  };
  demo.addEventListener('pointerover', point);
  demo.addEventListener('pointerleave', () => panels.forEach(p => delete p.dataset.on));
})();

// Static version: there is no server to send mail, so the form opens a filled-in email draft.
document.querySelectorAll('form[data-mailto]').forEach(form => form.addEventListener('submit', ev => {
  ev.preventDefault();
  const v = name => form.elements[name].value.trim();
  const body = [v('message'), '', v('name'), v('company')].join('\n').trimEnd();
  location.href = `mailto:${form.dataset.mailto}?subject=${encodeURIComponent('New enquiry for Grozex')}&body=${encodeURIComponent(body.replace(/\n/g, '\r\n'))}`;
}));
