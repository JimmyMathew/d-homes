#!/usr/bin/env node
// Crawls the RUNNING local server and reports broken local references, missing #anchors,
// PHP warnings/errors in rendered pages and wrong status codes. No dependencies (Node 22+).
//
//   node tools/check-links.mjs [--base http://localhost:8080] [--seeds a.php,b.php] [--dump <dir>]
//
// Exit code 1 if any problem is found.
import { mkdirSync, writeFileSync } from 'node:fs';
import { join } from 'node:path';

const argv = process.argv.slice(2);
const opt = (name, fallback) => {
  const i = argv.indexOf(name);
  return i >= 0 && argv[i + 1] ? argv[i + 1] : fallback;
};
const base = opt('--base', 'http://localhost:8080').replace(/\/$/, '');
const dumpDir = opt('--dump', '');
const customSeeds = opt('--seeds', '');
const defaultSeeds = ['index.php', 'services.php', 'commercial-interiors.php', 'projects.php', 'contact.php', 'privacy-policy.php', '404.php'];
const seeds = customSeeds ? customSeeds.split(',') : defaultSeeds;
const expectedStatus = { '404.php': 404 };
const PHP_ERROR = /<b>(Warning|Notice|Deprecated|Fatal error|Parse error)<\/b>:|\b(Warning|Notice|Deprecated|Fatal error|Parse error): .{0,300} on line \d+|Uncaught /;

const problems = [];
const problem = (where, what, why) => problems.push(`${where} -> ${what}: ${why}`);
const pages = new Map();      // pathname -> { status, html }
const checkedRefs = new Map(); // pathname -> status
const queue = [];

if (dumpDir) mkdirSync(dumpDir, { recursive: true });

async function fetchPage(pathname) {
  if (pages.has(pathname)) return pages.get(pathname);
  const res = await fetch(base + pathname, { redirect: 'manual' });
  const html = await res.text();
  const entry = { status: res.status, html };
  pages.set(pathname, entry);
  if (dumpDir) writeFileSync(join(dumpDir, pathname.replace(/^\//, '').replace(/\//g, '_') + '.html'), html);
  return entry;
}

function extractRefs(html) {
  const refs = new Set();
  for (const m of html.matchAll(/\b(?:href|src|data-src|poster)\s*=\s*(?:"([^"]*)"|'([^']*)')/gi)) refs.add((m[1] ?? m[2]).trim());
  for (const m of html.matchAll(/\b(?:srcset|imagesrcset)\s*=\s*(?:"([^"]*)"|'([^']*)')/gi)) {
    for (const part of (m[1] ?? m[2]).split(',')) { const u = part.trim().split(/\s+/)[0]; if (u) refs.add(u); }
  }
  for (const m of html.matchAll(/url\(\s*['"]?([^'")]+?)['"]?\s*\)/gi)) refs.add(m[1].trim());
  return [...refs];
}

function skip(ref) {
  return !ref || ref === '#' || /^(mailto:|tel:|data:|javascript:)/i.test(ref);
}

async function checkRef(from, ref) {
  let url;
  try { url = new URL(ref, base + from); } catch { return problem(from, ref, 'invalid URL'); }
  if (url.origin !== new URL(base).origin) return;           // external
  const path = url.pathname;
  if (url.hash && (path === from || path.endsWith('.php'))) await checkAnchor(from, path, url.hash.slice(1), ref);
  if (path.endsWith('.php')) {
    if (!queue.includes(path) && !pages.has(path) && path !== '/forms/quote.php') queue.push(path);
    return;
  }
  if (path.endsWith('/') ) return;
  if (!checkedRefs.has(path)) {
    let res = await fetch(base + path, { method: 'HEAD', redirect: 'manual' });
    if (res.status === 405) res = await fetch(base + path, { redirect: 'manual' });
    checkedRefs.set(path, res.status);
    if (path.endsWith('.css') && res.status === 200) await scanCss(path);
  }
  if (checkedRefs.get(path) !== 200) problem(from, ref, `HTTP ${checkedRefs.get(path)}`);
}

async function scanCss(cssPath) {
  const css = await (await fetch(base + cssPath)).text();
  for (const m of css.matchAll(/url\(\s*['"]?([^'")]+?)['"]?\s*\)/gi)) {
    const ref = m[1].trim();
    if (skip(ref)) continue;
    const u = new URL(ref, base + cssPath);
    if (u.origin !== new URL(base).origin) continue;
    const p = u.pathname;
    if (!checkedRefs.has(p)) {
      let res = await fetch(base + p, { method: 'HEAD', redirect: 'manual' });
      if (res.status === 405) res = await fetch(base + p, { redirect: 'manual' });
      checkedRefs.set(p, res.status);
    }
    if (checkedRefs.get(p) !== 200) problem(cssPath, ref, `HTTP ${checkedRefs.get(p)}`);
  }
}

async function checkAnchor(from, targetPath, id, ref) {
  if (!id) return;
  const entry = await fetchPage(targetPath);
  const esc = id.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  if (!new RegExp(`\\bid\\s*=\\s*["']${esc}["']`).test(entry.html)) problem(from, ref, `no element with id="${id}" on ${targetPath}`);
}

async function crawl(pathname) {
  const entry = await fetchPage(pathname);
  const want = expectedStatus[pathname.replace(/^\//, '')] ?? 200;
  if (entry.status !== want) problem(pathname, 'page', `HTTP ${entry.status}, expected ${want}`);
  if (PHP_ERROR.test(entry.html)) problem(pathname, 'page', 'PHP warning/error text found in output');
  for (const ref of extractRefs(entry.html)) {
    if (skip(ref)) continue;
    await checkRef(pathname, ref);
  }
}

for (const s of seeds) queue.push('/' + s.replace(/^\//, ''));
const seen = new Set();
while (queue.length) {
  const p = queue.shift();
  if (seen.has(p)) continue;
  seen.add(p);
  try { await crawl(p); } catch (e) { problem(p, 'page', `fetch failed (${e.cause?.code ?? e.message}) - is the server running?`); }
}

// The form endpoint must refuse a plain GET with a redirect.
if (!customSeeds) {
  try {
    const r = await fetch(base + '/forms/quote.php', { redirect: 'manual' });
    if (r.status !== 303) problem('/forms/quote.php', 'GET', `HTTP ${r.status}, expected 303`);
  } catch (e) { problem('/forms/quote.php', 'GET', e.message); }
}

console.log(`Checked ${seen.size} pages and ${checkedRefs.size} local files against ${base}`);
if (problems.length) {
  console.log(`\n${problems.length} problem(s):`);
  for (const p of problems) console.log('  ' + p);
  process.exit(1);
}
console.log('No problems found.');
