#!/usr/bin/env node
// Builds a STATIC PREVIEW of the site (for GitHub Pages), because Pages cannot run PHP.
// It renders every page from the running local PHP server and rewrites .php links to .html.
// The quote form cannot send email in this version: a small script shows a "preview only" message instead.
//
//   php -S localhost:8080 -t .                      (in another terminal)
//   node tools/build-static.mjs --out <dir> [--base http://localhost:8080] [--base-path /d-homes]
import { cpSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { join, resolve, basename } from 'node:path';

const argv = process.argv.slice(2);
const opt = (n, d) => { const i = argv.indexOf(n); return i >= 0 && argv[i + 1] ? argv[i + 1] : d; };
const base = opt('--base', 'http://localhost:8080').replace(/\/$/, '');
const out = resolve(opt('--out', ''));
const basePath = opt('--base-path', '').replace(/\/$/, '');   // e.g. /d-homes for a GitHub project site
if (!opt('--out', '')) { console.error('usage: node tools/build-static.mjs --out <dir> [--base-path /d-homes]'); process.exit(2); }

const pages = ['index', 'services', 'commercial-interiors', 'projects', 'contact', 'privacy-policy', '404'];
const root = resolve(import.meta.dirname, '..');

// Only remove files this script generates, so an existing folder (e.g. docs/ with the project notes) is left alone.
mkdirSync(out, { recursive: true });
for (const name of [...pages.map(p => p + '.html'), 'assets', 'robots.txt', '.nojekyll']) {
  rmSync(join(out, name), { recursive: true, force: true });
}

// Vendor files the pages never load (maps, RTL, grid/reboot/utilities, bootstrap JS, module builds, scss/json)
const UNUSED = /(\.map$|\.rtl\.|bootstrap-(grid|reboot|utilities)|bootstrap\.css$|bootstrap\.(esm|bundle)?\.?(min\.)?js$|bootstrap-icons\.(scss|json|min\.css)$|aos\.(cjs|esm)\.js$|glightbox\.(css|js)$|prb\.txt$)/;

const DEMO_JS = `(function () {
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
`;

for (const name of pages) {
  const res = await fetch(`${base}/${name}.php`, { redirect: 'manual' });
  let html = await res.text();
  if (/<b>(Warning|Notice|Fatal error)<\/b>/.test(html)) throw new Error(`PHP error in ${name}.php`);

  // internal links: foo.php[#x|?y] -> foo.html[#x|?y]; the form action goes back to the contact page
  html = html.replace(/(href|action)="forms\/quote\.php"/g, '$1="contact.html"');
  html = html.replace(/(href|action)="((?:\/)?[a-z0-9-]+)\.php((?:[#?][^"]*)?)"/gi, '$1="$2.html$3"');
  // stale per-session tokens are meaningless in a static page
  html = html.replace(/\s*<input type="hidden" name="(csrf|ts)"[^>]*>/g, '');

  const prefix = name === '404' ? basePath : '';
  if (name === '404' && basePath) {
    // 404 uses root-relative URLs; a project site lives under /<repo>/
    html = html.replace(/(href|src)="\/(?!\/)/g, `$1="${basePath}/`);
  }
  html = html.replace('</body>', `  <script src="${prefix}${name === '404' ? '/' : ''}assets/js/demo.js"></script>\n\n</body>`.replace('//', '/'));
  writeFileSync(join(out, `${name}.html`), html);
  console.log(`${name}.html  (${res.status})`);
}

cpSync(join(root, 'assets'), join(out, 'assets'), {
  recursive: true,
  filter: (src) => !UNUSED.test(basename(src)) || basename(src) === 'main.css',
});
writeFileSync(join(out, 'assets', 'js', 'demo.js'), DEMO_JS);
cpSync(join(root, 'robots.txt'), join(out, 'robots.txt'));
writeFileSync(join(out, '.nojekyll'), '');
console.log('done ->', out);
