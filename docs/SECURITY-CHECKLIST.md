# Security checklist (Phase 1 review, 2 Dec 2026)

Reviewed locally with PHP's built-in server. Items marked **VERIFY ON HOST** cannot be tested there (it ignores `.htaccess`) and must be run by the user after upload.

| # | Check | Result |
|---|---|---|
| 1 | **Output escaping.** Every `<?= … ?>` and `echo` in pages, includes and the endpoint goes through `e()`, `ph()`, `contact_link()`, `json_ld()` or a closure that calls `e()` (`$fb`, `$val`, `$cls`, `$aria`); `nav_attrs()` returns fixed strings. No `$_GET`/`$_POST`/`$_SERVER`/`$_FILES` value is printed raw. JSON-LD uses `JSON_HEX_TAG`. | PASS |
| 2 | **CSRF.** Per-session token (`random_bytes`), compared with `hash_equals`; mismatch returns 403 (form test 2). | PASS |
| 3 | **Session cookie.** `HttpOnly; SameSite=Lax` set on `contact.php`; `Secure` is added automatically under HTTPS. No `Set-Cookie` on pages other than `contact.php` and `forms/quote.php` (checked `index`, `services`, `projects`, `privacy-policy`). | PASS (Secure flag: VERIFY ON HOST once HTTPS is on) |
| 4 | **Header injection.** CR/LF stripped from single-line fields; the only user data in a header is Reply-To, passed through `addReplyTo()` after `FILTER_VALIDATE_EMAIL`; the subject uses whitelisted values only. | PASS |
| 5 | **Uploads.** `finfo` MIME whitelist (jpg/png/webp/pdf), 5 MB and 3-file limits, `is_uploaded_file()`, generated attachment names, nothing written into the web root (form tests 8–11). | PASS |
| 6 | **Errors.** Visitors only ever see fixed messages; exception and PHPMailer text goes to `error_log()`. | PASS |
| 7 | **Secrets.** `includes/config.local.php`, `data/` and `_incoming/` are gitignored (`git check-ignore` confirms); `config.sample.php` has no credentials; no password literals in `includes/`. | PASS |
| 8 | **Direct access to includes.** A request for any `includes/*.php` returns an empty 404 body locally (guard works even without `.htaccess`). | PASS |
| 9 | **Spam defences.** Honeypot, minimum-time token (4 s), expired token handling, per-IP rate limit of 5 per 30 minutes using a hashed IP (form tests 5, 6, 12). | PASS |
| 10 | **Privacy.** No IP address or user agent in the email body (checked in a real `.eml`); policy text matches the 24 h hashed-IP rate limit. | PASS |

## Verify on the real host (user, after upload)

- [ ] `curl -sI https://<host>/includes/config.sample.php`, `/includes/`, `/data/`, `/data/outbox/`, `/tools/check-links.mjs`, `/docs/PLAN.md`, `/.htaccess` and `/.gitignore` all return **404 or 403**, never 200
- [ ] `/assets/` shows no directory listing
- [ ] the security headers from `.htaccess` are present (`curl -sI`)
- [ ] a missing URL serves `404.php` with status 404
- [ ] `forms/quote.php` sends real mail with the production driver (not `log`), and the email arrives in the inbox
- [ ] `data_dir` in `config.local.php` is outside the web root, or denied
- [ ] the session cookie has the `Secure` flag once HTTPS is enabled
