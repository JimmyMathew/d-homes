# Placeholder inventory (generated 2 Dec 2026)

Everything still marked TBC on the rendered pages, for client hand-off. Add `?placeholders=1` to any page URL to see them outlined in red.

## 404.php
- Company number: 1
- Email address: 2
- Placeholder logo (replace with client artwork): 1
- Phone number: 2
- Place of registration: 1
- Registered office: 1

## commercial-interiors.php
- Company number: 1
- Draft copy (client to approve): 11
- Email address: 2
- Stock placeholder image (replace with client photo): 6
- Placeholder logo (replace with client artwork): 1
- Phone number: 3
- Place of registration: 1
- Registered office: 1

## contact.php
- Company number: 1
- Email address: 3
- Placeholder logo (replace with client artwork): 1
- Opening hours: 1
- Phone number: 3
- Place of registration: 1
- Registered office: 2

## index.php
- Company number: 1
- Draft copy (client to approve): 16
- Email address: 2
- Stock placeholder image (replace with client photo): 13
- Placeholder logo (replace with client artwork): 1
- Example-imagery notice (remove when real photos are in): 1
- Phone number: 3
- Place of registration: 1
- Registered office: 1

## privacy-policy.php
- Company number: 2
- Email address: 3
- Legal wording (client / adviser to complete): 6
- Placeholder logo (replace with client artwork): 1
- Phone number: 2
- Place of registration: 1
- Registered office: 2

## projects.php
- Company number: 1
- Draft copy (client to approve): 21
- Email address: 2
- Stock placeholder image (replace with client photo): 14
- Placeholder logo (replace with client artwork): 1
- Example-imagery notice (remove when real photos are in): 2
- Phone number: 3
- Place of registration: 1
- Registered office: 1

## services.php
- Company number: 1
- Draft copy (client to approve): 7
- Email address: 2
- Stock placeholder image (replace with client photo): 6
- Placeholder logo (replace with client artwork): 1
- Phone number: 3
- Place of registration: 1
- Registered office: 1

## Fill in `includes/site-config.php`

- `phone`: TBC: ask client, e.g. '07700 900123'
- `email`: TBC: ask client for the public enquiries email
- `address`: TBC: trading address ('' = not shown)
- `company_number`: TBC: Companies House number (required on the website by UK law)
- `registered_in`: TBC: e.g. 'England & Wales'
- `registered_office`: TBC: registered office address
- `opening_hours`: TBC: ask client
- `social`: TBC: social account links, e.g. Instagram, Facebook, LinkedIn (none are shown until filled in)
- `base_url`: live domain (currently `DOMAIN-TBC`)
- `SITE_NOINDEX`: set to `false` at launch

Also: `includes/config.local.php` needs the mail recipient, sender and SMTP settings (see README, "Connecting the quote form").
