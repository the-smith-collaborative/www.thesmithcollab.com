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

## Deploy to Hostinger

Before the first deploy:

- Use a web hosting plan with SSH, PHP **8.4.1 or newer** and MySQL. PHP 8.5 is tested in CI. Set the site's PHP version in Hostinger; use the matching PHP binary for Composer and Artisan over SSH.
- Create a dedicated empty MySQL database and user. Keep remote database access disabled.
- Use the Microsoft 365 shared mailbox `hello@thesmithcollab.com` (with `privacy@` and `accessibility@` aliases). Do not create duplicate Hostinger mailboxes or alter the Microsoft 365 DNS records.
- Keep the Laravel application, `.env`, `vendor/`, `storage/` and source outside Hostinger's `public_html` document root. Serve only the contents of Laravel's `public/` folder. On shared hosting with a fixed document root, use an `index.php` entry point in `public_html` that resolves the sibling private Laravel directory and sets the application's public path to `public_html`. Preserve Laravel's public `.htaccess` and back up the previous website outside the web root before cutover.

Each deploy:

1. Build frontend assets locally: `npm ci --ignore-scripts && npm run build`.
2. Transfer tracked app files and `public/build/` to the private application directory over SSH or SFTP. Never include the local `.env`, database, logs, `node_modules` or development `vendor/`.
3. In the private application directory on Hostinger, using the appropriate CLI PHP version:

   ```bash
   export PATH=/opt/alt/php85/usr/bin:$PATH
   php /usr/local/bin/composer2 install --no-dev --optimize-autoloader
   php artisan migrate --force
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

Create the server's `.env` once, generate a new `APP_KEY` with `php artisan key:generate --force`, and restrict access to the file. Never commit credentials. The production settings include:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.thesmithcollab.com
APP_KEY=

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

SESSION_SECURE_COOKIE=true
MAIL_MAILER=graph
MAIL_FROM_ADDRESS=hello@thesmithcollab.com
SITE_INBOX=hello@thesmithcollab.com
MICROSOFT_MAILBOX=hello@thesmithcollab.com
ADMIN_DEV_LOGIN=false
ADMIN_ADMIN_EMAILS=r.smith@thesmithcollab.com,brooke.ford@thesmithcollab.com
```

Fill in the Microsoft tenant, application and client secret settings described below. The `graph` mailer sends the contact and internship Mailables using Microsoft Graph with the submitter's Reply-To; staff replies already use Graph directly. `storage/` and `bootstrap/cache/` must be writable by the web server. Test both public forms, sign-in and outbound/inbound mail before marking the release ready.

## Staff backend

The little crab at the bottom right of every page opens the staff sign-in at `/admin`. The crab only hides the door. Two things keep it locked: Microsoft sign-in, which only accepts accounts in our own Microsoft tenant, and the approved list in `ADMIN_ALLOWED_EMAILS`. That list is checked again on every page, so taking someone off it locks them out right away. Right now it holds r.smith@ and brooke.ford@.

What it does:

- **Public website preview.** Approved signed-in staff can use View the website from the dashboard, then return to the staff inbox with a persistent shortcut on public pages. Ordinary visitors never see the shortcut.

- **Inbox.** Every contact message and internship application becomes a conversation. Filter by type, program/project, status or disposition, or search. Mark unwanted conversations Spam or Trash and restore them when needed. Quarantined conversations are hidden from the active inbox; Outlook stays unchanged.
- **Replies.** Answers go out from hello@thesmithcollab.com through Microsoft Graph, and thread in the person's email. When the person writes back, `php artisan admin:sync-mail` brings the reply into the conversation and marks it "Waiting on us". The scheduler runs every five minutes. Replies are matched by the Outlook thread and sender, or by a unique subject reference (legacy numeric references remain supported). Unmatched mail stays in Outlook. An incoming reply does not restore a quarantined conversation.
- **Internal notes, status and internship stages.** Moving an applicant to Hired saves them in People as a current intern. Conversation history records changes.
- **People.** A person may be both a customer and an intern, with independent statuses. Email next to a person opens a new thread in their program/project. Administrators can export scoped CSVs.
- **Programs and projects.** General is always available and contains all existing records and the two default public forms. Administrators create programs/projects and manage their approved staff and public form availability. Program-specific form links are `/programs/{slug}/contact` and `/programs/{slug}/internship`. Regular staff only see assigned scopes. An archived program retains its records but no longer accepts public submissions. This is one organization's dashboard and shared mailbox, not a multi-tenant platform.
- **Administrator permissions.** `ADMIN_ADMIN_EMAILS` is separate from the sign-in allowlist. Both Ralston and Brooke are administrators by default; every administrator must also be an approved staff member. Changes to permissions, exports and permanent deletion are recorded in the administrator audit log.
- **Permanent deletion.** Administrators first move a conversation to Trash, then explicitly type DELETE to confirm. This removes the conversation, its messages, notes, history, and linked original form (unless shared by another conversation). The person record and minimal administrator audit event remain. Outlook messages and backup copies are not deleted. This is not a comprehensive privacy-erasure or retention system.
- **Notifications.** Public submissions and notification records are saved together. The scheduler attempts pending intake emails each minute and administrators can review delivery uncertainty rather than blindly resending. A successful mail submission means Microsoft accepted the message; it is not a delivery receipt.
- **Reply templates** live in `config/admin.php`.

Microsoft sign-in validates the signed ID token against the tenant's signing keys, issuer, audience, nonce and expiry; it also checks the tenant and Graph profile before approving the account. Keep the existing Entra application, client secret and mailbox scope; no additional permissions are required.

### Testing it on your Mac before Microsoft is set up

Run `php artisan migrate`, then set `ADMIN_DEV_LOGIN=true` in `.env`. The sign-in page then shows a "Sign in without Microsoft" box for the two approved accounts. This only works when `APP_ENV=local`. Replies are written to `storage/logs/laravel.log` and not sent. Leave `ADMIN_DEV_LOGIN=false` everywhere else.

### Register the Microsoft app (once)

In the Microsoft Entra admin center for thesmithcollab.com:

1. **App registrations → New registration.** Name it "SC Admin". Choose "Accounts in this organizational directory only". Add redirect URIs (Web) `https://www.thesmithcollab.com/admin/auth/callback` and `http://localhost:8000/admin/auth/callback`.
2. Copy the **Directory (tenant) ID** and **Application (client) ID** into `MICROSOFT_TENANT_ID` and `MICROSOFT_CLIENT_ID`.
3. **Certificates & secrets → New client secret.** Put the value in `MICROSOFT_CLIENT_SECRET`, in `.env` only. Note when it expires.
4. **API permissions.** Add Microsoft Graph *delegated* `User.Read` and grant admin consent. Do not grant unscoped Entra application permissions for mail.
5. **Limit app mail access to hello@ using Exchange application RBAC.** In Exchange Online PowerShell, register the enterprise application's service principal (the enterprise app Object ID, not the app registration Object ID). Create a recipient scope matching the shared mailbox's `ExternalDirectoryObjectId`; assign `Application Mail.ReadWrite` and `Application Mail.Send` to that service principal in that custom resource scope only. Use `Test-ServicePrincipalAuthorization` to confirm both roles are in scope for hello@ and out of scope for a personal mailbox. Entra mail application grants would be additive, so leave them absent. Enable organization customization once if Exchange requires it. See [Exchange application RBAC](https://learn.microsoft.com/en-us/exchange/permissions-exo/application-rbac).
6. **Enterprise applications → SC Admin → Properties.** Set "Assignment required" to Yes. Under **Users and groups**, assign Ralston and Brooke.
7. hello@ works best as a **shared mailbox**, so both of you can also see it in Outlook.

### On Hostinger

Run `php artisan migrate --force` after deploying. Add a custom cron job in Hostinger for every minute using the actual private app path and PHP version:

```
/opt/alt/php85/usr/bin/php /home/USERNAME/domains/thesmithcollab.com/laravel/artisan schedule:run
```

The mail synchronization task runs every five minutes and intake notifications run every minute. Before the first production sync, initialize the sync cursor to launch time so old local test messages are not imported; the upgraded database-backed cursor inherits the previous cache cursor. Stop local scheduled sync when using the shared production mailbox.

### Updating an existing production installation

Back up the private application files and MySQL database outside the web root before updating. Enter maintenance mode, install the locked Composer dependencies, run `php artisan migrate --force`, rebuild or upload the matching Vite assets (including the manifest in the private Laravel public folder and public web root), refresh caches, and return the site to service. Do not regenerate APP_KEY, replace .env, or overwrite the Hostinger public index shim. Preserve the existing mail sync cursor. Confirm the new migrations ran, real Entra sign-in works, existing records are present in General, both forms and replies work, the cron runs, and test spam/trash/restore and deletion on disposable test records only. If an upgrade fails, stop before opening the site; preserve the backup and inspect the failing migration. Do not blindly roll back MySQL DDL or restore a database after new user activity.

## Still to do

- Attorney review of the privacy, terms and accessibility pages.
- Complete production acceptance tests and configure enterprise app staff assignments.

## Archive

`archive/static-site/` holds the earlier static site (coming-soon page, design tokens, component library and its reference pages) for reference. The live app doesn't use it.
