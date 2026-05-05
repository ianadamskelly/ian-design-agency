# 12 — Project Roadmap and Lifecycle

## Project Philosophy
Build the project in manageable phases. Do not try to build every future feature in version 1.

Version 1 should prove:
- The brand position
- The service conversion funnel
- Lead capture
- Admin content management
- Product selling basics
- Case study and blog publishing

## Phase 0 — Inception and Planning

### Deliverables
- Project brief
- Brand strategy
- Style guide
- Brand voice
- Site architecture
- Feature spec
- Database schema
- Tech stack
- Roadmap

### Success Criteria
- Project is clearly defined
- Scope is controlled
- Build priorities are known
- Design direction is set

## Phase 1 — Foundation Setup

### Tasks
- Install Laravel
- Configure environment
- Set up database
- Set up Git
- Install Filament
- Set up admin auth
- Configure Tailwind/Vite
- Create base layout
- Create design tokens

### Success Criteria
- App runs locally
- Admin panel works
- Base frontend layout works
- Git repository is clean

## Phase 2 — Core Content Models

### Build
- Services
- Packages
- Case studies
- Testimonials
- Blog categories
- Posts
- Pages
- Settings
- Media

### Success Criteria
- Admin can create and edit main website content
- Public pages can render dynamic content

## Phase 3 — Public Website

### Build
- Homepage
- Services listing
- Service detail
- Packages listing
- Package detail
- Case studies listing/detail
- Blog listing/detail
- About
- Contact
- Footer/navigation

### Success Criteria
- Public site looks professional
- Mobile layout works
- Main CTAs are visible
- Dynamic content is connected

## Phase 4 — Lead Capture and CRM

### Build
- Contact form
- Book a call form
- Lead model
- Lead admin resource
- Lead notes
- Lead statuses
- Email notifications
- Thank-you page

### Success Criteria
- Visitors can submit enquiries
- Leads appear in admin
- Admin can update lead status
- Admin receives notification

## Phase 5 — Free Resources

### Build
- Free resource model
- Resource landing page
- Download form
- Resource download tracking
- Email delivery
- Thank-you page
- Related service CTA

### Success Criteria
- Visitors can download free resources
- Leads are captured
- Downloads are tracked

## Phase 6 — Digital Products

### Build
- Product categories
- Product pages
- Product files
- Cart or simple checkout
- Manual payment flow
- Orders
- Download tokens
- Order emails

### Success Criteria
- Admin can create products
- Visitors can place product orders
- Paid orders can receive secure downloads

## Phase 7 — SEO and Analytics

### Build
- SEO fields
- Sitemap
- Robots.txt
- Meta tags
- Open Graph tags
- Analytics events
- CTA click tracking

### Success Criteria
- Pages have SEO metadata
- Social sharing previews work
- Basic analytics events are tracked

## Phase 8 — Testing and QA

### Test
- Mobile responsiveness
- Form validation
- Admin CRUD
- Lead creation
- Product purchase
- Download tokens
- Blog rendering
- SEO metadata
- Broken links
- Page speed
- Security basics

### Success Criteria
- No critical bugs
- Forms work
- Admin works
- Public pages work
- Site is ready for launch

## Phase 9 — Launch

### Tasks
- Deploy to hosting
- Configure production environment
- Run migrations
- Link storage
- Set up SSL
- Configure mail
- Test forms
- Test downloads
- Submit sitemap
- Set up backups
- Go live

### Success Criteria
- Site is live
- HTTPS works
- Admin works
- Forms work
- Emails work
- Backups are configured

## Phase 10 — Phase 2 Platform Expansion

### Build
- Client portal
- Membership area
- Template library
- Course area
- Affiliate/referral system
- AI tools dashboard

### Success Criteria
- Clients can log in and access their own orders, downloads, and project status.
- Members can access gated templates, resources, and courses.
- Product buyers have a return dashboard instead of a one-time download experience.
- Referral links/codes can attribute leads, orders, and member signups.
- At least one practical AI tool is available inside a protected dashboard.
- Admin can manage portal users, memberships, templates, courses, referrals, and AI tool settings.
- Access control is enforced and tested.

### Reference
- See `docs/PHASE_2_PLATFORM_EXPANSION_PLAN.md` for the detailed scope.

## Phase 11 — Post-Launch Growth

### Improve
- Add more case studies
- Publish blog posts
- Create lead magnets
- Expand template and course inventory
- Build email follow-up
- Improve membership retention
- Add automated subscription billing when the manual membership flow proves demand

## MVP Scope

### Must Have
- Homepage
- Services
- Packages
- Case studies
- Contact/book call forms
- Admin panel
- Lead management
- Blog
- Basic SEO
- Settings

### Should Have
- Free resources
- Testimonials
- Product shop
- Manual payment flow

### Could Have
- Client portal
- Automated email sequences
- Subscription library
- Payment gateway integration
- Advanced analytics

### Not Yet
- Full multi-tenant SaaS system
- Multi-vendor affiliate marketplace
- Advanced autonomous AI agent
- Complex scheduling system
- Multi-tenant architecture

## Definition of Done

A feature is done when:
1. It works on desktop and mobile.
2. It has validation.
3. It has admin management if required.
4. It has basic error handling.
5. It follows the style guide.
6. It does not break existing features.
7. It has been tested manually.
8. It has clear empty states where needed.

## Launch Checklist

### Technical
- APP_DEBUG=false
- HTTPS active
- Database migrated
- Storage linked
- Mail tested
- Forms tested
- Backups configured
- Admin password strong
- Sitemap generated
- Analytics installed

### Content
- Homepage final
- Services final
- Packages final
- Contact info correct
- About page final
- At least 3 case studies or sample project showcases
- At least 3 blog posts
- At least 1 lead magnet

### Conversion
- CTA buttons work
- WhatsApp button works
- Forms create leads
- Thank-you pages exist
- Lead source tracking works
- Package pages have CTAs

### Design
- Mobile tested
- Typography consistent
- Colors consistent
- Images optimized
- Footer complete
- Navigation clear

## Long-Term Lifecycle
Every quarter:
- Review analytics
- Improve highest traffic pages
- Add case studies
- Update packages
- Add products
- Add templates and course lessons
- Review memberships and referral performance
- Improve AI tool usefulness and safety
- Review SEO rankings
- Improve forms
- Remove weak content
- Add stronger proof
