# 08 — Production Environment and Deployment Checklist

## 1. Production `.env`

```env
APP_NAME="Ian Design Agency"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

## Database

```env
DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
```

## Mail

```env
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"
```

## Queue

```env
QUEUE_CONNECTION=database
```

## Filesystem

```env
FILESYSTEM_DISK=local
```

---

# 2. Mail Provider

Choose one:

- SMTP from domain host
- Zoho Mail SMTP
- Google Workspace SMTP
- Mailgun
- Postmark
- Brevo
- SendGrid

## Mail Test Checklist

- [ ] Contact form notification.
- [ ] Book-call notification.
- [ ] Admin order-created email.
- [ ] Customer pending-payment email.
- [ ] Customer download-ready email.
- [ ] Resource request email.

---

# 3. Deployment Commands

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
npm install
npm run build
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

If Node is not available in production, build locally and upload built assets.

---

# 4. File Permissions

Ensure writable:

```text
storage/
bootstrap/cache/
```

Example:

```bash
chmod -R ug+rwx storage bootstrap/cache
```

---

# 5. Queue Worker

If using database queue:

```bash
php artisan queue:table
php artisan migrate
```

Start worker:

```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

Production should use Supervisor, Coolify worker process, or hosting-supported background worker.

---

# 6. Scheduler

Add cron:

```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

---

# 7. SSL and Domain

- [ ] Domain points to server.
- [ ] SSL certificate active.
- [ ] HTTPS loads.
- [ ] HTTP redirects to HTTPS.
- [ ] No mixed content warnings.
- [ ] `APP_URL` uses HTTPS.

---

# 8. Storage and Private Files

- [ ] `php artisan storage:link` works.
- [ ] Public images load.
- [ ] Private product/resource files are not accessible directly.
- [ ] Tokenized downloads work.

---

# 9. Admin Setup

- [ ] Create production admin user.
- [ ] Use strong password.
- [ ] Confirm admin can log in.
- [ ] Confirm admin email correct.
- [ ] Remove or secure test users.
- [ ] Confirm active-user checks work.

---

# 10. Backups

Minimum backup strategy:

- [ ] Daily database backup.
- [ ] Weekly file backup.
- [ ] Backup before deployment.
- [ ] Store backup away from server where possible.
- [ ] Know restore process.

Backup:

- Database
- Uploaded media
- Product files
- Resource files
- `.env`
- Storage files if needed

---

# 11. Security

- [ ] `APP_DEBUG=false`
- [ ] `.env` not public.
- [ ] Admin protected.
- [ ] File uploads restricted.
- [ ] HTTPS active.
- [ ] Forms throttled.
- [ ] Honeypot active.
- [ ] Product downloads tokenized.
- [ ] Resource downloads tokenized.
- [ ] No test payment instructions visible unless intentional.
- [ ] No fake client data visible.

---

# 12. Post-Deployment Smoke Test

Test:

- [ ] Homepage
- [ ] Admin login
- [ ] Contact form
- [ ] Book-call form
- [ ] Resource request
- [ ] Product checkout
- [ ] Admin mark-paid
- [ ] Product download
- [ ] Sitemap
- [ ] Robots.txt
- [ ] Mail delivery
- [ ] Mobile layout
