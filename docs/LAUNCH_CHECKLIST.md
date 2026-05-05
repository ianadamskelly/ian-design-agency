# Launch Checklist

Generated: 2026-04-29

## Environment

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Set the real `APP_URL`.
- Configure the real production database credentials.
- Configure the production mail provider.
- Confirm `MAIL_FROM_ADDRESS` and `MAIL_FROM_NAME`.
- Confirm `QUEUE_CONNECTION` and run a queue worker if using queued jobs.
- Run `php artisan storage:link` if public media needs web access.

## Content

- Replace placeholder About page copy.
- Replace placeholder Privacy Policy, Terms, and Refund Policy content.
- Finalize homepage copy and proof sections.
- Publish final service pages.
- Publish final package pages.
- Add at least three polished case studies or project showcases.
- Add at least three useful blog posts.
- Upload real preview images for products and resources.
- Upload real downloadable files for products and free resources.
- Confirm manual payment instructions in Settings.
- Confirm site email, WhatsApp, and social links in Settings.

## QA

- Test homepage on desktop and mobile.
- Confirm large generated visuals are served from `.webp` paths and below-the-fold card/gallery images lazy-load.
- Confirm public empty states are honest if services, packages, products, resources, blog posts, or case studies are unpublished.
- Confirm keyboard users can see focus on header menu, buttons, forms, and FAQ summaries.
- Confirm form validation errors are visible and announced by field.
- Test services index and detail pages.
- Test packages index and detail pages.
- Test case studies index and detail pages.
- Test blog index and detail pages.
- Test resource request and file delivery.
- Test shop, checkout, manual order, mark paid, and download.
- Test contact form and book-call form.
- Test admin login with an active admin user.
- Test admin resources for create, edit, publish, and delete flows.
- Test sitemap and robots.txt.
- Test emails using the production mail provider.

## Manual Browser Matrix

- Chrome desktop.
- Edge desktop.
- Firefox desktop if available.
- Chrome Android.
- Safari iPhone if available.
- Mobile emulator if real devices are not available.

## Screen Sizes

- 360px mobile.
- 390px mobile.
- 768px tablet.
- 1024px laptop/tablet.
- 1366px desktop.
- 1440px+ desktop.

## Admin QA

- Dashboard metrics load without errors.
- Leads can be filtered by status.
- Leads can be marked contacted, qualified, proposal sent, won, follow-up later, and lost.
- Leads can be converted to customers.
- Projects can be created from leads.
- Products can be created and edited.
- Product files can be attached.
- Orders can be marked paid.
- Download links can be resent.
- Orders can be marked refunded.

## Download QA

- Pending product order cannot download.
- Paid product order can download.
- Invalid product token fails.
- Resource delivery token works.
- Invalid resource token fails.
- Product and resource download counts update.
- Private files are not directly accessible through public URLs.

## Security

- Use a strong admin password.
- Confirm only active users can access Filament.
- Review user roles before launch.
- Keep product files and private resource files off public URLs.
- Confirm public forms have CSRF, throttling, validation, and honeypot protection.
- Confirm backups are configured.
- Confirm HTTPS is active.

## Deployment Commands

```bash
composer install --no-dev --optimize-autoloader
php artisan optimize:clear
npm run build
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Launch Day Script

- Backup database, uploaded files, and `.env`.
- Pull or upload latest code.
- Install production dependencies.
- Confirm production `.env`.
- Run migrations.
- Link storage.
- Rebuild caches.
- Restart queue workers.
- Run public/admin/form/download smoke tests.
- Announce launch on WhatsApp, social channels, and direct outreach.
- Monitor logs, forms, mail, page loading, and mobile experience for the first 24 hours.

## Post-Launch

- Submit sitemap to search engines.
- Confirm analytics are receiving events.
- Review form submissions and order emails.
- Review logs for errors.
- Schedule regular database and file backups.
- Review lead sources weekly during the first month.

## 30-Day Growth Routine

- Week 1: launch announcement, problem awareness, service spotlights, free resource push.
- Week 2: publish education posts about branding, websites, AI systems, products, and school marketing.
- Week 3: promote Brand Starter Kit, Website Launch Kit, School Admissions Campaign Kit, Monthly Design Support, and AI Business System.
- Week 4: publish conversion posts, FAQs, reminders, before/after proof, and direct strategy call CTAs.
- Weekly admin routine: review leads, publish or draft content, promote one offer, improve one resource/product, and review metrics.
