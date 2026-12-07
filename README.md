# D-HOMES website (D-HOMESUK LTD)

Interior design and installation website for D-HOMESUK LTD (England, Scotland and Wales). A small PHP 8.1+ site built on the **Restaurantly** Bootstrap 5 template by BootstrapMade, with the template's look and feel kept as is.

Template: https://bootstrapmade.com/restaurantly-restaurant-template/ (licence: https://bootstrapmade.com/license/)

> **Licence warning:** the free BootstrapMade licence does not allow building sites for clients, and requires the footer credit to stay. Buy the **BootstrapMade Pro (Single Website)** licence before launch. The credit may only be removed after that.

Full plan and decisions: [docs/PLAN.md](docs/PLAN.md).

## Requirements

- PHP **8.1 or newer** with the `mbstring`, `fileinfo` and `openssl` extensions
- Apache or LiteSpeed (uses `.htaccess`). nginx notes are below (untested).

## Run it locally

```
php -S localhost:8080 -t .
```

Then open http://localhost:8080/index.php. The built-in server ignores `.htaccess`, so the deny rules, security headers and the 404 page for unknown URLs can only be tested on the real host (the 404 page itself is at `/404.php`).

Checks (with the server running):

```
find . -name '*.php' -not -path './_incoming/*' -exec php -l {} \; | grep -v '^No syntax errors'   # expect no output
node tools/check-links.mjs                      # crawls every page: broken links, anchors, PHP warnings
bash tools/test-quote-form.sh http://localhost:8080   # 14 form tests (uses the "log" mail driver)
```

## How the site is put together

| Path | Purpose |
|---|---|
| `index.php`, `services.php`, `commercial-interiors.php`, `projects.php`, `contact.php`, `privacy-policy.php`, `404.php` | The pages |
| `includes/bootstrap.php` | Loaded first by every page: config + helpers (`e()`, `ph()`, `contact_link()`, ...) |
| `includes/header.php`, `includes/footer.php`, `includes/cta-band.php` | Shared layout |
| `includes/site-config.php` | **Business details: fill these in here** (phone, email, address, company number, hours, social links, domain) |
| `includes/config.sample.php` → `config.local.php` | Mail settings and secrets (the real file is gitignored) |
| `forms/quote.php`, `includes/quote-form.php`, `includes/mailer.php`, `includes/phpmailer/` | The quote form |
| `assets/` | CSS, JS, vendor libraries (Bootstrap, Bootstrap Icons, AOS, GLightbox) and images |
| `tools/` | Image helper, link crawler, form tests |
| `docs/` | Plan, image credits |

Every page follows the same shape: `require includes/bootstrap.php`, set a `$page` array (title, description, slug), `require includes/header.php`, write the content, `require includes/footer.php`. Never print a value without `e()`.

## Filling in the business details

Open `includes/site-config.php`. Any empty value shows as a visible `[… TBC]` placeholder, and filling it updates the header, footer, contact page, privacy policy and structured data in one go.

To list everything still unfinished, add `?placeholders=1` to any page URL (placeholders get a red dashed outline), or run:

```
grep -rn "TBC" --include=*.php --include=*.txt --include=*.xml --include=.htaccess . --exclude-dir=phpmailer --exclude-dir=_incoming --exclude-dir=data
```

## Connecting the quote form

Until this is done the form works but only writes the email to `data/outbox/` (the `log` driver).

1. Copy `includes/config.sample.php` to `includes/config.local.php` on the server.
2. Set `mail.to` (the client's receiving address), `mail.from` (an address on the client's **own domain**), `mail.driver` (`smtp` preferred, or `mail`), the SMTP details, a random `rate_salt`, and an absolute `data_dir` **outside** the web root if the host allows it.
3. Make sure SPF, DKIM and DMARC are set up for the domain so the emails reach the inbox.
4. Send a real test enquiry with an attachment and check it arrives (not in spam) and that Reply-To works.
5. Check PHP's `upload_max_filesize` (6M or more), `post_max_size` (20M or more), `max_file_uploads` (3 or more) and `memory_limit` (128M or more). Otherwise lower the limits in `includes/quote-form.php`, the help text in `contact.php` and `assets/js/main.js` together.

No auto-reply is sent to enquirers (it would let anyone use the form to send unsolicited email from the client's domain).

### Updating PHPMailer

PHPMailer is vendored (v7.3.0, see `includes/phpmailer/VERSION`), with no Composer. To update: download the latest 7.x release from https://github.com/PHPMailer/PHPMailer/releases, copy `src/Exception.php`, `src/PHPMailer.php`, `src/SMTP.php` and `LICENSE` into `includes/phpmailer/`, and update `VERSION`. Do not edit the vendored files.

## Images

All images are **placeholders** (Unsplash licence, free for commercial use without attribution). Every file, its source page and photographer are listed in [docs/IMAGE-CREDITS.md](docs/IMAGE-CREDITS.md). The Projects page and the home "Featured work" strip carry a visible "example imagery" notice.

To swap in a client photo (keep the same filename, size and format):

1. Put the original in `_incoming/`.
2. `python -I tools/optimise-images.py _incoming/<file> assets/img/<same path/filename> <width> <height>` (add `--focus 0.5,0.4` to nudge the crop; use `--thumb` for the project photo pairs).
3. In the page, remove `data-placeholder="image"` and the "(example image)" text from the alt text, and write a proper alt text.
4. Update the row in `docs/IMAGE-CREDITS.md` (Source: Client, Placeholder? No).
5. Adding a project: duplicate an entry in the `$projects` list at the top of `projects.php`.

## Deployment

Upload everything except `_incoming/`, `docs/`, `tools/`, `data/` and `.git`, then create `includes/config.local.php` on the server. Requests to `includes/`, `data/`, `tools/` and `docs/` are blocked by `.htaccess`.

**On the real host, verify** (after upload) that these return 404 or 403, never 200: `/includes/config.sample.php`, `/includes/`, `/data/`, `/tools/check-links.mjs`, `/docs/PLAN.md`, `/.htaccess`; that `/assets/` has no directory listing; that the security headers are present; that a missing URL shows the 404 page with a 404 status; and that `forms/quote.php` sends real mail.

### If the server is nginx (UNTESTED)

```nginx
index index.php;
error_page 404 /404.php;
location ~ ^/(includes|data|tools|docs|_incoming)(/|$) { return 404; }
location ~ /\.(?!well-known/) { return 404; }
location ~* \.(md|eml|py|mjs|ini|log|bak|sample)$ { return 404; }
location ~ \.php$ {
  try_files $uri =404;
  include fastcgi_params;
  fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
  fastcgi_pass unix:/run/php/php-fpm.sock;   # TBC: host-specific socket
  fastcgi_intercept_errors on;
}
location /assets/ { expires 30d; }
add_header X-Content-Type-Options "nosniff" always;
add_header Referrer-Policy "strict-origin-when-cross-origin" always;
add_header X-Frame-Options "SAMEORIGIN" always;
add_header Permissions-Policy "camera=(), microphone=(), geolocation=(), payment=(), usb=()" always;
```

On OpenLiteSpeed only the rewrite rules in `.htaccess` apply: set the headers, expiry and 404 page in its WebAdmin console.

## Launch checklist

- [ ] BootstrapMade Pro licence bought (then the footer credit may be removed)
- [ ] All `TBC` placeholders replaced (grep above returns nothing; `?placeholders=1` shows no outlines)
- [ ] Real project photos in place; "example imagery" notices removed
- [ ] The **sample testimonials** on the home page replaced with real reviews that customers agreed to publish (or the section removed). Fake reviews are banned by the UK DMCC Act 2024.
- [ ] `SITE['base_url']` set to the live domain; `DOMAIN-TBC` replaced in `sitemap.xml` and `robots.txt`
- [ ] `SITE_NOINDEX` set to `false` in `includes/site-config.php`, `robots.txt` changed from `Disallow: /`, and the `Sitemap:` line enabled
- [ ] HTTPS redirect block in `.htaccess` enabled once the certificate works
- [ ] Mail driver is **not** `log` and a real test enquiry arrived
- [ ] Privacy policy reviewed by the client's adviser
- [ ] The repo `LICENSE` (MIT) reviewed: it cannot relicense the BootstrapMade template code
