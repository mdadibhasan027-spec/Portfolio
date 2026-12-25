# Grozex website

The company site for [grozex.com](https://grozex.com). Plain PHP pages with shared includes: no build step, no database, no dependencies. It needs PHP 8.0 or newer with the `mbstring` extension.

## Run it locally

```
php -S localhost:8000
```

Then open http://localhost:8000. The built-in server doesn't read `.htaccess` and can't send email, so the contact form shows its "wasn't sent" message locally.

## Where things are

| Path | What it is |
| --- | --- |
| `index.php` | Home page |
| `services/`, `work/`, `about/`, `contact/`, `privacy/` | One folder per page |
| `includes/config.php` | Site address and contact email |
| `includes/header.php`, `footer.php` | Shared on every page |
| `includes/contact-form.php`, `steps.php` | Used on more than one page |
| `assets/` | Styles, script, fonts and images |

## Two versions

- **`main` branch:** the PHP site, for ordinary web hosting. This is the original. Make edits here.
- **`gh-pages` branch:** plain HTML exported from it, for GitHub Pages. Don't edit it by hand.

The HTML version can't send email itself, so its contact form opens a filled-in draft in the visitor's email app.

To update GitHub Pages after changing `main`:

```
git worktree add /tmp/pages gh-pages
cd /tmp/pages && git rm -rq . && cd -
php tools/export-static.php /tmp/pages https://mdadibhasan027-spec.github.io/Portfolio
cd /tmp/pages && git add -A && git commit -m "Update site" && git push && cd -
git worktree remove /tmp/pages
```

When grozex.com points at GitHub Pages, use `https://grozex.com` as the address and keep the `CNAME` file GitHub adds.

## Before putting the PHP version live

1. Create the `hello@grozex.com` mailbox, or change `CONTACT_EMAIL` in `includes/config.php`. Create `website@grozex.com` too if your host only sends from real mailboxes.
2. Back up and remove the default WordPress install on grozex.com. The site goes in the web root (`public_html`).
3. Send a test enquiry through the contact form.

## Adding a case study

Copy `work/transcript-api/` to a new folder, change `$title`, `$description`, `$path` and the text, then link it from `work/index.php` and add it to `sitemap.xml`.

Fonts: Archivo and Sometype Mono, both under the SIL Open Font License (see `assets/fonts/`).
