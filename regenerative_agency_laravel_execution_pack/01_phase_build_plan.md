# 01 — Phase Build Plan

## Phase 0 — Planning Lock
**Goal:** freeze the first version scope.

Deliverables:
- Store docs under `/docs`
- Confirm MVP
- Confirm brand direction
- Confirm stack
- Create Git repository

Done when:
- The project has a clear version 1 scope.
- No non-essential features are included.

## Phase 1 — Laravel Foundation
**Goal:** create a working Laravel + Filament base.

Tasks:
1. Install Laravel.
2. Configure `.env`.
3. Configure database.
4. Install Filament.
5. Create admin user.
6. Set up Tailwind/Vite.
7. Create public base layout.
8. Create header/footer.
9. Create placeholder homepage.

Done when:
- Public homepage loads.
- `/admin` loads.
- Admin user can log in.
- Assets compile.

## Phase 2 — Core CMS Models
**Goal:** create the admin-manageable content engine.

Build:
- Settings
- Pages
- Services
- Service Deliverables
- Packages
- Package Items
- Case Studies
- Testimonials
- Blog Categories
- Posts
- Tags
- FAQs
- Media Items

Done when:
- Admin can create/edit/publish content.
- Public routes can later consume content.

## Phase 3 — Public Marketing Website
**Goal:** build conversion pages.

Pages:
- Homepage
- Services index/detail
- Packages index/detail
- Case studies index/detail
- Blog index/detail
- About
- Contact
- Book call
- Legal pages

Done when:
- Site is responsive.
- CTAs work.
- Dynamic content displays.

## Phase 4 — Lead Capture + CRM
**Goal:** turn visitors into trackable leads.

Build:
- Lead model
- Lead notes
- Form submissions
- Contact form
- Book call form
- Service/package enquiry forms
- Filament lead pipeline

Done when:
- Every form creates a lead.
- Leads have source, status, and follow-up fields.

## Phase 5 — Free Resources
**Goal:** create lead magnets.

Build:
- Free resources
- Resource downloads
- Download form
- Lead creation/update
- Thank-you page

Done when:
- Users can request/download free resources.
- Downloads are tracked.

## Phase 6 — Digital Products + Manual Checkout
**Goal:** sell templates/resources safely.

Build:
- Product categories
- Products
- Product files
- Customers
- Orders
- Order items
- Downloads
- Single-product checkout
- Manual payment instructions
- Admin “mark paid” action
- Secure download token

Done when:
- Products can be purchased through pending manual checkout.
- Admin can activate downloads after payment.

## Phase 7 — SEO + Analytics
**Goal:** make the site measurable and discoverable.

Build:
- SEO component
- Metadata on all major pages
- Sitemap
- Robots.txt
- Analytics setting
- CTA tracking hooks

Done when:
- Pages have SEO metadata.
- Sitemap works.
- CTAs can be tracked.

## Phase 8 — QA + Launch
**Goal:** prepare for production.

Tasks:
- Test all forms
- Test admin CRUD
- Test checkout
- Test downloads
- Test mobile
- Test email
- Test deployment
- Set `APP_DEBUG=false`

Done when:
- No critical bugs remain.
- Production site works.

## Phase 9 — Phase 2 Platform Expansion
**Goal:** turn the launched website into a logged-in client, member, and digital asset platform.

Build:
- Client portal
- Membership area
- Template library
- Course area
- Affiliate/referral system
- AI tools dashboard

Primary docs:
- `docs/PHASE_2_PLATFORM_EXPANSION_PLAN.md`

Later platform upgrades:
- Automated payment gateway subscriptions
- Automated affiliate payouts
- Proposal builder
- Advanced analytics
- Advanced LMS features
- Native/mobile app experience
- Deeper AI workflow automation
