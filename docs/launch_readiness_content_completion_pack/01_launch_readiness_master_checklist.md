# 01 — Launch Readiness Master Checklist

## Launch Goal

Launch a clean, conversion-focused agency platform that can:

- Explain the brand clearly
- Capture leads
- Sell digital products
- Deliver free resources
- Manage CRM activity
- Support admin workflows
- Present professional services and packages
- Build trust through proof, case studies, and testimonials

---

# 1. Content Readiness

## Homepage

- [ ] Replace placeholder hero headline with final conversion headline.
- [ ] Replace hero subheadline.
- [ ] Confirm primary CTA: `Book a Free Strategy Call`.
- [ ] Confirm secondary CTA: `View Our Work`.
- [ ] Add real hero visual or polished mockup stack.
- [ ] Finalize problem section.
- [ ] Finalize solution section.
- [ ] Confirm featured services.
- [ ] Confirm featured package.
- [ ] Add real testimonials or hide section until ready.
- [ ] Add real case study previews or honest project showcases.
- [ ] Add free resource CTA.
- [ ] Confirm final CTA section.

## Services

- [ ] Branding page final copy.
- [ ] Website design page final copy.
- [ ] School marketing page final copy.
- [ ] Social media design page final copy.
- [ ] AI business systems page final copy.
- [ ] Photography/videography page final copy.
- [ ] Confirm each service has deliverables.
- [ ] Confirm each service has CTA.
- [ ] Confirm related packages are attached.
- [ ] Confirm SEO title and meta description.

## Packages

- [ ] Brand Starter Kit final copy.
- [ ] Website Launch Kit final copy.
- [ ] School Admissions Campaign Kit final copy.
- [ ] Monthly Design Support final copy.
- [ ] AI Business System final copy.
- [ ] Confirm deliverables.
- [ ] Confirm starting price or custom quote label.
- [ ] Confirm timeline.
- [ ] Confirm CTA.
- [ ] Confirm FAQ.

## Blog

- [ ] Publish at least 3 strong launch posts.
- [ ] Keep incomplete posts as drafts.
- [ ] Add featured images.
- [ ] Add SEO metadata.
- [ ] Add CTA to each post.
- [ ] Link each post to a service, package, or resource.

Recommended first 3 posts:
1. How Schools Can Increase Admission Enquiries
2. Why Your Website Is Not Bringing Enquiries
3. 7 Signs Your Business Needs a Stronger Brand Identity

## Case Studies

- [ ] Add at least 2–3 real case studies or honest project showcases.
- [ ] Do not fake numbers.
- [ ] Use qualitative results if measurable results are not available.
- [ ] Add before/after visuals where possible.
- [ ] Add related service/package.

## Legal Pages

- [ ] Privacy policy.
- [ ] Terms of service.
- [ ] Refund policy for digital products.
- [ ] Manual payment instructions.
- [ ] Contact details.

---

# 2. Visual and Asset Readiness

## Brand Assets

- [ ] Main logo.
- [ ] Light logo version.
- [ ] Dark logo version.
- [ ] Favicon.
- [ ] App/icon mark.
- [ ] Social profile image.
- [ ] Open Graph/social sharing image.
- [ ] Brand color consistency.

## Website Images

- [ ] Homepage hero mockup.
- [ ] Service card visuals/icons.
- [ ] Package visuals.
- [ ] Case study images.
- [ ] Product preview images.
- [ ] Blog featured images.
- [ ] Free resource preview images.

## Product/Resource Files

- [ ] Upload real downloadable files.
- [ ] Confirm product files are stored privately.
- [ ] Confirm resource files are stored privately.
- [ ] Confirm filenames are clean.
- [ ] Confirm file descriptions are clear.
- [ ] Test download links.

---

# 3. Business Readiness

## Offers

- [ ] Confirm service list.
- [ ] Confirm package list.
- [ ] Confirm package deliverables.
- [ ] Confirm pricing labels.
- [ ] Confirm quote process.
- [ ] Confirm payment instructions.
- [ ] Confirm WhatsApp number.
- [ ] Confirm response process.

## First Launch Offers

- [ ] Brand Starter Kit
- [ ] Website Launch Kit
- [ ] School Admissions Campaign Kit
- [ ] Monthly Design Support
- [ ] AI Business System

## First Digital Products

- [ ] School Admissions Campaign Checklist
- [ ] School Admissions Canva Template Kit
- [ ] 30-Day School Content Calendar
- [ ] Brand Audit Checklist
- [ ] Business Launch Social Media Kit

---

# 4. Technical Launch Readiness

## Environment

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://yourdomain.com`
- [ ] Production database configured.
- [ ] Production mail configured.
- [ ] Queue connection configured.
- [ ] Storage configured.
- [ ] Admin user created.
- [ ] Strong admin password.

## Laravel Commands

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
npm run build
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Mail

- [ ] Contact notification works.
- [ ] Book-call notification works.
- [ ] Order-created notification works.
- [ ] Pending payment email works.
- [ ] Download-ready email works.
- [ ] Resource request email works.

## Queue and Scheduler

- [ ] Queue worker configured.
- [ ] Scheduler configured.
- [ ] Failed jobs table exists if needed.
- [ ] Queue worker restarts after deployment.

## SSL and Domain

- [ ] SSL active.
- [ ] HTTP redirects to HTTPS.
- [ ] Domain points correctly.
- [ ] No mixed-content warnings.

## Backups

- [ ] Database backup configured.
- [ ] File backup configured.
- [ ] Backup restore plan known.
- [ ] Backup tested or manually verified.

---

# 5. QA Readiness

## Public Pages

- [ ] Homepage.
- [ ] Services index.
- [ ] Service detail.
- [ ] Packages index.
- [ ] Package detail.
- [ ] Case studies.
- [ ] Blog.
- [ ] Resources.
- [ ] Shop.
- [ ] Contact.
- [ ] Book call.
- [ ] Legal pages.

## Forms

- [ ] Contact form.
- [ ] Book-call form.
- [ ] Resource download form.
- [ ] Checkout form.
- [ ] Honeypot works.
- [ ] Throttling does not block normal use.

## Admin

- [ ] Admin login.
- [ ] Create/edit services.
- [ ] Create/edit packages.
- [ ] Create/edit products.
- [ ] Mark order paid.
- [ ] Resend download.
- [ ] Mark refunded.
- [ ] Convert lead to customer.
- [ ] Create project from lead.
- [ ] View dashboard metrics.

## Downloads

- [ ] Pending order cannot download.
- [ ] Paid order can download.
- [ ] Invalid token fails.
- [ ] Download count updates.
- [ ] Resource download works.

---

# 6. Launch Decision

Launch only when:

- [ ] Core pages have final copy.
- [ ] Forms work.
- [ ] Mail works.
- [ ] Downloads work.
- [ ] Admin works.
- [ ] Production environment is secure.
- [ ] At least one lead magnet is live.
- [ ] At least one product or service conversion path is live.
- [ ] Manual QA is complete.
