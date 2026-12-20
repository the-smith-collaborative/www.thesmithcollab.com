# The Smith Collaborative website

The Laravel 13 site for [thesmithcollab.com](https://www.thesmithcollab.com): 13 pages, a contact form and an internship interest form. Both forms save each submission to the database and email it to `hello@thesmithcollab.com`.

- **Stack:** Laravel 13 (PHP 8.3 or newer), Blade views, Vite, plain CSS built on the Smith Collaborative design system.
- **No tracking:** no analytics, ad scripts or tracking cookies, and the forms store only what people type (no IP addresses). If you add anything that tracks visitors, update the privacy policy first.

## Run it on your Mac

1. Install [Laravel Herd](https://herd.laravel.com) (the free version). It includes PHP, Composer and Node.
2. In Terminal, from this folder:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   php artisan migrate
   npm install
   npm run dev
   ```

3. In a second Terminal tab, run `php artisan serve` and open <http://localhost:8000>. (Or add this folder to Herd and open `http://thesmithcollab-laravel.test`.)

Locally, emails are written to `storage/logs/laravel.log` instead of being sent (`MAIL_MAILER=log`).

Run the tests with `php artisan test`.

## Where things are

| What | Where |
| --- | --- |
| Pages and their URLs | `routes/web.php` |
| Page content | `resources/views/pages/*.blade.php` |
| Header, footer, back-to-top | `resources/views/partials/` |
| Page shell (head, fonts, skip link) | `resources/views/layouts/app.blade.php` |
| Phone, address, hours, emails, social links, form choices | `config/site.php` |
| Form handling | `app/Http/Controllers/ContactController.php`, `InternshipController.php` |
| Form validation | `app/Http/Requests/` |
| Saved submissions | `contact_submissions` and `intern_interests` tables |
| Notification emails | `app/Mail/` and `resources/views/mail/` |
| Images | `public/img/` |

### CSS

`resources/css/app.css` imports everything in this order, and Vite bundles it into one minified file:

1. `design-system/`: tokens, theme surfaces and components. These carry the locked design decisions (palette, type scale, spacing, 6px radius, AA contrast). Change them deliberately.
2. `site/layout/`: page shell, header, footer, back-to-top.
3. `site/shared/`: utilities and form pieces used on more than one page.
4. `site/pages/`: one file per page, scoped to `body.page-<name>`, so a class name on one page can't affect another.

Each page view sets its body class with `@section('body_class', 'page-about')`. To add a page: create the view, add a route, add a `site/pages/<name>.css` file if it needs its own styles, import it in `app.css`, and add it to `SitemapController` and the sitemap page.

## Spam protection

- A hidden honeypot field (`website`) that people never see. Bots that fill it in are rejected.
- Rate limiting: 5 submissions per minute per visitor on each form.
- Laravel's CSRF protection on every form.

## Deploy to Bluehost

Before the first deploy:

- **PHP version:** in cPanel, set the site's PHP version to **8.3 or newer**. Laravel 13 doesn't run on 8.2.
- **Database:** create a MySQL database and user in cPanel.
- **Mailboxes:** create `hello@`, `privacy@` and `accessibility@thesmithcollab.com` (aliases to one inbox are fine). Note the SMTP settings for `hello@`.
- **Document root:** Laravel serves from `public/`. Point the domain's document root at this app's `public` folder, so the rest of the app stays outside the web root.

Each deploy:

1. On your Mac, build the CSS and JS: `npm run build` (creates `public/build/`).
2. Upload the app to the server, for example with `rsync` over SSH, leaving out `node_modules`, `.env` and `storage/logs`.
3. On the server, over SSH:

   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

The server's `.env` (create it once, never commit it) needs at least:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.thesmithcollab.com
APP_KEY=            # php artisan key:generate --show

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

MAIL_MAILER=smtp
MAIL_HOST=...       # from the Bluehost email settings for hello@
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=hello@thesmithcollab.com
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=hello@thesmithcollab.com

SITE_INBOX=hello@thesmithcollab.com
```

`storage/` and `bootstrap/cache/` must be writable by the web server.

## Still to do

- Leadership headshots (the pages use initials for now).
- Attorney review of the privacy, terms and accessibility pages.
- A simple admin screen for reading saved submissions. Until then, they arrive by email and are in the database.

## Archive

`archive/static-site/` holds the earlier static site (coming-soon page, design tokens, component library and its reference pages) for reference. The live app doesn't use it.
