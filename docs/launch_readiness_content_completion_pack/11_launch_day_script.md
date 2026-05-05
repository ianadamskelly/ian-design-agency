# 11 — Launch Day Script

## Purpose
This is a practical step-by-step script for launch day.

---

# Before Launch Day

Confirm:

- [ ] Final content uploaded.
- [ ] Real assets uploaded.
- [ ] Mail configured.
- [ ] SSL active.
- [ ] Backups configured.
- [ ] Admin account works.
- [ ] Manual QA complete.
- [ ] Product/resource downloads tested.
- [ ] Payment instructions confirmed.

---

# Step 1 — Backup

Before making production changes:

- [ ] Backup database.
- [ ] Backup uploaded files.
- [ ] Backup `.env`.
- [ ] Confirm rollback path.

---

# Step 2 — Pull Latest Code

```bash
git pull origin main
```

If not using Git deployment, upload the final build carefully.

---

# Step 3 — Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
```

If Node is available:

```bash
npm install
npm run build
```

---

# Step 4 — Environment Check

Confirm:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

---

# Step 5 — Database

```bash
php artisan migrate --force
```

If seeders are needed:

```bash
php artisan db:seed --force
```

Only seed production if you are sure it will not overwrite important content.

---

# Step 6 — Storage

```bash
php artisan storage:link
```

Check:

- public images load
- private downloads still private

---

# Step 7 — Cache

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

# Step 8 — Queue and Scheduler

Restart queue worker:

```bash
php artisan queue:restart
```

Confirm scheduler cron exists:

```bash
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

---

# Step 9 — Smoke Test

## Public

- [ ] Homepage
- [ ] Services
- [ ] Packages
- [ ] Blog
- [ ] Resources
- [ ] Shop
- [ ] Contact
- [ ] Book call

## Admin

- [ ] Login
- [ ] Dashboard
- [ ] Leads
- [ ] Products
- [ ] Orders

## Forms

- [ ] Contact form
- [ ] Book-call form
- [ ] Resource form
- [ ] Checkout form

## Downloads

- [ ] Resource download
- [ ] Product order
- [ ] Mark paid
- [ ] Product download

## SEO

- [ ] `/sitemap.xml`
- [ ] `/robots.txt`

---

# Step 10 — Announce

## WhatsApp Status

```text
We are live. Ian Design Agency now helps schools and businesses build professional brands, websites, content systems, and AI-powered workflows. Visit the website or message me to plan your next project.
```

## Direct Outreach

```text
Hello, I have launched the new Ian Design Agency website. It brings together our branding, website, school marketing, content, and AI business system services. If you are planning a campaign, website, or brand refresh, I would be happy to help you map the next step.
```

---

# Step 11 — Monitor

For the first 24 hours:

- [ ] Check error logs.
- [ ] Check form submissions.
- [ ] Check mail delivery.
- [ ] Check page loading.
- [ ] Check mobile experience.
- [ ] Check admin dashboard.
- [ ] Check server performance.

---

# Launch Day Done When

- [ ] Site is live.
- [ ] Forms work.
- [ ] Admin works.
- [ ] Mail works.
- [ ] Downloads work.
- [ ] No critical errors.
- [ ] First announcement posted.
- [ ] First outreach messages sent.
