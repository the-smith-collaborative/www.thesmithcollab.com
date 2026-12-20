# The Smith Collaborative website

The Laravel 13 site for [thesmithcollab.com](https://www.thesmithcollab.com): 13 pages, a contact form and an internship interest form. Both forms save each submission to the database and email it to `hello@thesmithcollab.com`.

- **Stack:** Laravel 13 (PHP 8.4 or newer), Blade views, Vite, plain CSS built on the Smith Collaborative design system.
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

- **PHP version:** in cPanel, set the site's PHP version to **8.4 or newer**. The locked packages (Symfony 8, which Laravel 13 uses) need PHP 8.4.1 or later, so 8.3 won't work.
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

## Staff backend

The little crab at the bottom right of every page opens the staff sign-in at `/admin`. The crab only hides the door. Two things keep it locked: Microsoft sign-in, which only accepts accounts in our own Microsoft tenant, and the approved list in `ADMIN_ALLOWED_EMAILS`. That list is checked again on every page, so taking someone off it locks them out right away. Right now it holds r.smith@ and brooke.ford@.

What it does:

- **Inbox.** Every contact message and internship application becomes a conversation. Filter by type or "Needs a reply", or search.
- **Replies.** Answers go out from hello@thesmithcollab.com through Microsoft Graph, and they thread in the person's email. When the person writes back, `php artisan admin:sync-mail` brings the reply into the conversation and marks it "Waiting on us". The scheduler runs that every five minutes. Replies are matched by their Outlook thread, or by the `[SC-123]` tag in the subject. Other mail to hello@ is left alone in Outlook.
- **Internal notes, status and internship stages.** Moving an applicant to Hired saves them in People as a current intern.
- **People.** Customers and interns the team saves, with their status. Export to CSV, or choose Email next to anyone to compose a new message from hello@. New emails have their own inbox thread and replies sync back into it.
- **Reply templates** live in `config/admin.php`.

### Testing it on your Mac before Microsoft is set up

Run `php artisan migrate`, then set `ADMIN_DEV_LOGIN=true` in `.env`. The sign-in page then shows a "Sign in without Microsoft" box for the two approved accounts. This only works when `APP_ENV=local`. Replies are written to `storage/logs/laravel.log` and not sent. Leave `ADMIN_DEV_LOGIN=false` everywhere else.

### Register the Microsoft app (once)

In the Microsoft Entra admin center for thesmithcollab.com:

1. **App registrations → New registration.** Name it "SC Admin". Choose "Accounts in this organizational directory only". Add redirect URIs (Web) `https://www.thesmithcollab.com/admin/auth/callback` and `http://localhost:8000/admin/auth/callback`.
2. Copy the **Directory (tenant) ID** and **Application (client) ID** into `MICROSOFT_TENANT_ID` and `MICROSOFT_CLIENT_ID`.
3. **Certificates & secrets → New client secret.** Put the value in `MICROSOFT_CLIENT_SECRET`, in `.env` only. Note when it expires.
4. **API permissions.** Add Microsoft Graph *delegated* `User.Read`, and *application* `Mail.Send` and `Mail.ReadWrite`. Then **Grant admin consent**.
5. **Limit mail access to hello@.** Application mail permissions reach every mailbox until you limit them. In Exchange Online PowerShell, put hello@ in a mail-enabled security group (for example `sc-admin-mailbox@thesmithcollab.com`), then run:
   `New-ApplicationAccessPolicy -AppId <client id> -PolicyScopeGroupId sc-admin-mailbox@thesmithcollab.com -AccessRight RestrictAccess -Description "SC Admin: hello@ only"`
6. **Enterprise applications → SC Admin → Properties.** Set "Assignment required" to Yes. Under **Users and groups**, assign Ralston and Brooke.
7. hello@ works best as a **shared mailbox**, so both of you can also see it in Outlook.

### On Bluehost

Run `php artisan migrate --force` after deploying. Add one cron job in cPanel, every minute:

```
cd /home/USERNAME/thesmithcollab && php artisan schedule:run >> /dev/null 2>&1
```

## Still to do

- Leadership headshots (the pages use initials for now).
- Attorney review of the privacy, terms and accessibility pages.
- Register the Microsoft Entra app for the staff backend (steps above).

## Archive

`archive/static-site/` holds the earlier static site (coming-soon page, design tokens, component library and its reference pages) for reference. The live app doesn't use it.
