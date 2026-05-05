# 07 — Manual Browser and Mobile QA

## Purpose
Automated tests are already passing, but launch still needs manual QA because users experience the site visually and interactively.

---

# 1. Browser Coverage

Test on:

- [ ] Chrome desktop
- [ ] Edge desktop
- [ ] Firefox desktop if available
- [ ] Chrome Android
- [ ] Safari iPhone if available
- [ ] Mobile emulator if real devices are not available

---

# 2. Screen Sizes

Test:

- [ ] 360px mobile width
- [ ] 390px mobile width
- [ ] 768px tablet width
- [ ] 1024px laptop/tablet
- [ ] 1366px desktop
- [ ] 1440px+ desktop

---

# 3. Public Page QA

## Homepage
- [ ] Loads quickly.
- [ ] Hero is clear.
- [ ] Primary CTA visible without scrolling.
- [ ] Secondary CTA works.
- [ ] Hero image does not break layout.
- [ ] Service cards display.
- [ ] Package section displays.
- [ ] Case studies display or section hidden.
- [ ] Products/resources display.
- [ ] Final CTA works.
- [ ] Footer links work.

## Services
- [ ] Services index loads.
- [ ] Service detail loads by slug.
- [ ] Unpublished services hidden.
- [ ] Deliverables display.
- [ ] Related packages display.
- [ ] CTA works.

## Packages
- [ ] Packages index loads.
- [ ] Package detail loads by slug.
- [ ] Package items display.
- [ ] Pricing labels display correctly.
- [ ] CTA links work.
- [ ] Unpublished packages hidden.

## Blog
- [ ] Blog listing loads.
- [ ] Post detail loads.
- [ ] Draft posts hidden.
- [ ] Featured images display.
- [ ] CTA appears at the end of posts.

## Resources
- [ ] Resource listing loads.
- [ ] Resource detail loads.
- [ ] Download/request form displays.
- [ ] Related service CTA works.

## Shop
- [ ] Product listing loads.
- [ ] Product detail loads.
- [ ] Product previews display.
- [ ] Included files render correctly.
- [ ] Checkout CTA works.

---

# 4. Form QA

## Contact Form
- [ ] Empty name rejected.
- [ ] Empty message rejected.
- [ ] Invalid email rejected.
- [ ] Valid form submits.
- [ ] Lead appears in admin.
- [ ] Form submission appears in admin.
- [ ] Admin email/log created.
- [ ] Thank-you page appears.

## Book Call Form
- [ ] Required fields rejected when empty.
- [ ] Valid form submits.
- [ ] Lead source is correct.
- [ ] Budget/timeline saved.
- [ ] Email/log created.

## Free Resource Form
- [ ] Empty required fields rejected.
- [ ] Valid request creates lead.
- [ ] Resource download record created.
- [ ] Tokenized delivery route works.
- [ ] Private file downloads.

## Checkout Form
- [ ] Empty required fields rejected.
- [ ] Valid checkout creates customer.
- [ ] Order created.
- [ ] Order item created.
- [ ] Pending payment page appears.
- [ ] Admin order notification works.

## Honeypot
- [ ] Normal submission works.
- [ ] Hidden honeypot field filled manually does not create lead/order/resource request.
- [ ] Spam does not trigger mail.

---

# 5. Admin QA

## Login
- [ ] Admin can log in.
- [ ] Wrong password fails.
- [ ] Inactive users blocked if implemented.
- [ ] Admin logout works.

## Dashboard
- [ ] Metrics load.
- [ ] No dashboard crash.
- [ ] Recent leads/orders display.

## Leads
- [ ] View lead.
- [ ] Filter by status.
- [ ] Mark contacted.
- [ ] Mark qualified.
- [ ] Mark proposal sent.
- [ ] Mark won.
- [ ] Follow up later.
- [ ] Mark lost.
- [ ] Convert to customer.
- [ ] Create project.

## Products and Orders
- [ ] Create product.
- [ ] Upload/attach product file.
- [ ] Create test checkout.
- [ ] Mark order paid.
- [ ] Download links generated.
- [ ] Resend download links works.
- [ ] Mark refunded works.

---

# 6. Download Security QA

## Product Downloads
- [ ] Pending order cannot download.
- [ ] Paid order can download.
- [ ] Invalid token fails.
- [ ] Expired token fails if expiry is active.
- [ ] Download count updates.
- [ ] File is not accessible directly through public URL.

## Resource Downloads
- [ ] Valid token works.
- [ ] Invalid token fails.
- [ ] Download count updates.
- [ ] File is not public.

---

# 7. Mobile UX QA

- [ ] Header does not overflow.
- [ ] Mobile menu opens/closes.
- [ ] CTA buttons are large enough.
- [ ] Cards stack properly.
- [ ] Forms are easy to fill.
- [ ] Product images fit.
- [ ] Hero section does not feel too tall.
- [ ] Footer is readable.
- [ ] No horizontal scrolling.

---

# 8. SEO QA

- [ ] Page titles correct.
- [ ] Meta descriptions correct.
- [ ] Open Graph image exists.
- [ ] Sitemap loads.
- [ ] Robots.txt loads.
- [ ] Canonical URLs correct if implemented.
- [ ] No important pages are accidentally noindexed.
- [ ] Slugs are clean.
