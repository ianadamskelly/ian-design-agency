# 12 — Testing and Deployment

## QA Checklist

### Public Site
- Homepage loads.
- Navigation works.
- Mobile menu works.
- Services display.
- Packages display.
- Case studies display.
- Blog displays.
- Products display.
- CTAs work.
- Footer links work.

### Forms
- Contact form validates.
- Contact form creates lead.
- Book call form validates.
- Book call form creates lead.
- Resource download creates lead and download record.
- Checkout creates order.

### Admin
- Login works.
- Services CRUD works.
- Packages CRUD works.
- Leads CRUD/status works.
- Products CRUD works.
- Orders can be marked paid.
- Blog CRUD works.

### Downloads
- Invalid token fails.
- Pending order cannot download.
- Paid order can download.
- Download count increments.
- Private files are not publicly accessible.

### Mobile
Test:
- 360px
- 390px
- 768px
- 1366px

## Production Checklist
Set:
```env
APP_ENV=production
APP_DEBUG=false
```

Run:
```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Queue Worker
Use Supervisor or hosting worker:
```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

## Scheduler
Cron:
```bash
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

## Post-Deployment
Test:
- HTTPS
- Admin login
- Forms
- Emails
- Product checkout
- Download links
- Sitemap
- Robots.txt
- Backups
