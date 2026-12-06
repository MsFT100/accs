# ACCS — plain PHP website

This is a lightweight, database-free replacement for the old WordPress site. It keeps the ACCS copy, branding, images, header, footer, blog and contact form.

## Local preview

PHP is not installed on this computer, so use the temporary Docker container:

```powershell
docker run --rm -p 127.0.0.1:8082:80 -v "C:/Users/lenno/repos/wordpressAccs:/var/www/html" php:8.3-apache
```

Open **http://127.0.0.1:8082** (use `127.0.0.1`, not `localhost`).

## Pages

- `index.php` — home
- `about.php` — about ACCS
- `services.php` — corporate training, tech innovation, smart tech, policy development, seminars and ISO support
- `policy-development.php` — policy development, review and implementation support
- `product.php` — professional short courses (`courses.php` redirects here)
- `blog.php` — article listing
- `blog-post.php?slug=...` — single article
- `downloads.php` — public documents, including the NITA certificate download
- `contact.php` — contact details, map and enquiry form
- `tech-hub-program.php` — Tech-HUB and African Pool Pros
- `contact-send.php` — form handler (not linked directly)

Shared header, footer and SEO output live in `includes/`. Page copy lives in `content/`.

## Editing blog posts

Each post is one small text file in `content/posts/`. Only you need to edit these.

```text
title: Your article title
date: 2026-11-20
category: Leadership
excerpt: A short summary shown on the blog listing.
image: seminar
alt: Descriptive alt text for the image
---
## Section heading

Your article text here.
```

Allowed image values: `hero`, `about`, `courses`, `seminar`, `webinar`, `conference`, `tech`.

Supported formatting: `##` and `###` headings, `-` bullet lists, **bold** and `[links](https://...)`.

To add a post, copy an existing `.md` file, give it a new filename (for example `2026-12-01-new-title.md`) and edit the fields. The blog orders posts by `date`, newest first.

## Blog admin

A lightweight password-protected editor is included at:

```text
https://accskenya.org/admin/
```

There is no database. Posts are still stored as `.md` files in `content/posts/`, but you can create, edit and delete them from a browser.

First-time setup:

1. Open `admin/.setup-token` from the original `deploy/accs-website.zip` on your computer. This is your one-time setup code; it is blocked from web access by `admin/.htaccess`.
2. Visit `https://accskenya.org/admin/setup.php`.
3. Enter the setup code and choose a password of at least 10 characters.
4. You will be signed in automatically. afterwards use `https://accskenya.org/admin/`.

To reset a forgotten password, delete `admin/.password` from the server and visit `admin/setup.php` again with the same setup code from your original zip.

The admin area is `noindex, nofollow` and is disallowed in `robots.txt`. Only you should have the password; the separate image editor only replaces image files in `uploads/site/`.

## Changing images safely

The image editor only needs to replace files in `uploads/site/`, keeping the same filename:

```text
hero.jpg        about.jpg       courses.jpg
seminar.jpg     webinar.jpg     conference.jpg
tech.jpg        logo.png        favicon.ico
```

The page code never references the original long WordPress filenames. The map is in `includes/config.php`, so swapping a photo does not require editing any page.

The homepage carousel loads supported image files from `uploads/corousel/`. The African Pool Pros logo used on the home and Tech-HUB pages is `uploads/2026/11/africanpoolpros_logo.jpg`; both are included in the deployment archive.

## NITA accreditation

ACCS is presented as a NITA-recognised training provider, registration number `NITA/TRN/924`. The accreditation details are centralised in `includes/config.php`:

```php
NITA_NAME              National Industrial Training Authority
NITA_REG_NO            NITA/TRN/924
NITA_URL               https://www.nita.go.ke/
NITA_STATEMENT         Public recognition statement
NITA_CERTIFICATE_PATH  downloads/nita-certificate.jpg
```

The reusable block is `content/partials/nita.php`. It is used as a slim strip on the homepage, Services and Courses pages, and as the full section on About Us (`about.php#accreditation`). The footer also shows the registration number.

The official NITA logo is saved at `uploads/site/nita-logo.png` and mapped as `image('nita')` in `includes/config.php`. It is displayed in the accreditation strip and on the registration details card. The file is the transparent PNG downloaded from `https://www.nita.go.ke/images/essentials/NITA-Logo.png`; replace it with an updated official copy if NITA rebrands.

To update the certificate, replace `downloads/nita-certificate.jpg` and keep the same filename. The URL is cache-busted automatically. If you later prefer a PDF, replace the file and change `NITA_CERTIFICATE_PATH` in `includes/config.php`. If the file is missing, the site shows "Available on request" with an email link instead of a broken download.

The certificate is not previewed on the About page. The download button there opens `downloads.php`, which lists the certificate with its file type, size and registration details and provides the download link. The page is also linked from the footer under **Explore** and included in the XML sitemap.

Update the NITA constants only after the exact wording, scope and registration details have been confirmed for publication.

## Smart Tech Solutions

The six Crone-Tech solutions are showcased in `content/services.php` under `services.php#smart-tech`:

- Smart Fuel Management
- Smart Meter Management
- Smart Water Management
- Smart Factory Management
- Building Management Systems
- Cold-Chain Management

Each card links to `contact.php` with the service and solution pre-selected in the enquiry form. The partner name and website are `CRONE_NAME` and `CRONE_URL` in `includes/config.php`.

## Policy Development Services

The policy service has its own page at `policy-development.php`, with content in `content/policy-development.php` and styles in the `Policy Development Services` block of `assets/site.css`.

It is linked from:

- The services directory bar and featured consultancy panel on `services.php`
- The consultancy section on the homepage (`index.php#consulting`)
- The footer under **What We Do**
- The XML sitemap

The page covers policy development, policy review and updating, policy frameworks and procedures, policy implementation support, the six-step approach, and the organisations the service is relevant to. Both calls to action open `contact.php` with **Policy Development Services** preselected; **Request a Proposal** also prefills the message. To change the copy, edit `content/policy-development.php`.

## Contact form enquiries

The form sends with PHP `mail()` to `ujumbe@accskenya.org`, with a copy to `accs.co.ke@gmail.com`. Recipients, phone numbers and the address are configured in `includes/config.php`.

No SMTP password is stored in the project. If you later want authenticated SMTP on Namecheap, the handler can be switched once the mailbox credentials are available.

## Namecheap deployment

Nothing has been uploaded to `https://accskenya.org`. A ready-to-upload package is generated at:

```text
deploy/accs-website.zip
```

Steps:

1. In cPanel, back up the current `public_html` folder first.
2. Remove or move the old WordPress files out of `public_html` (`wp-admin`, `wp-content`, `wp-includes`, `wp-config.php`, old `.htaccess`, etc.). The old database can be left in place; this site does not use it.
3. Upload the **contents** of `accs-website.zip` directly into `public_html`. Do not create an extra folder inside `public_html`.
4. In cPanel → **Select PHP Version**, choose PHP 8.1 or newer (8.3 recommended). Keep the default `mail()` support enabled for the contact form.
5. Set files to `644` and folders to `755`.
6. Test `https://accskenya.org/`, `/about.php`, `/services.php`, `/policy-development.php`, `/downloads.php`, `/product.php`, `/contact.php`, `/blog.php`, `/sitemap.php`, `/feed.php`, the NITA certificate download, and submit a contact enquiry.

The package excludes `reference/`, unrelated original long-name uploads, old theme CSS/JS, `.vscode/`, and `.git`. It includes the homepage carousel images, the African Pool Pros logo, the NITA logo in `uploads/site/`, and the NITA certificate in `downloads/`.

A full backup of the previous WordPress project is at:

```text
C:\Users\lenno\repos\wordpressAccs-backup-20261129.zip
```
