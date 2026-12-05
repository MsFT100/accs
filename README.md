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
- `services.php` — corporate training, tech innovation, smart tech, seminars and ISO support
- `product.php` — professional short courses (`courses.php` redirects here)
- `blog.php` — article listing
- `blog-post.php?slug=...` — single article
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
6. Test `https://accskenya.org/`, `/about.php`, `/contact.php`, `/blog.php`, `/sitemap.php`, `/feed.php`, and submit a contact enquiry.

The package excludes `reference/`, unrelated original long-name uploads, old theme CSS/JS, `.vscode/`, and `.git`. It includes the homepage carousel images and African Pool Pros logo referenced by the live pages.

A full backup of the previous WordPress project is at:

```text
C:\Users\lenno\repos\wordpressAccs-backup-20261129.zip
```
