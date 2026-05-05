# 06 — Feature Specification

## Version 1 Objective
Build a conversion-first agency website with admin-managed content, lead capture, packages, blog, case studies, digital products, and basic CRM.

## Public Website Features

### 1. Homepage
Must include:
- Hero
- Problem section
- Service systems
- Featured package
- Case studies
- Digital product preview
- How it works
- Testimonials
- Free resource CTA
- Final CTA

### 2. Services
Public service pages for:
- Branding
- Web design
- School marketing
- Social media design
- AI business systems
- Photography/videography

Each service page must include:
- Hero
- Problem
- Solution
- Deliverables
- Process
- Related packages
- Related case studies
- FAQ
- CTA

### 3. Packages
Package pages for:
- Brand Starter Kit
- Website Launch Kit
- School Admissions Campaign Kit
- Monthly Design Support
- AI Business System

Each package must include:
- Package name
- Best for
- Outcome
- Deliverables
- Add-ons
- Timeline
- Starting price or custom quote label
- CTA
- FAQ

### 4. Case Studies
Case study listing and detail pages.

Each case study should include:
- Title
- Client type
- Industry
- Problem
- Solution
- Deliverables
- Result
- Images/mockups
- Related service/package
- CTA

### 5. Blog
Blog listing and detail pages.

Features:
- Categories
- Tags
- Featured image
- SEO title
- Meta description
- Related posts
- CTA at end of post

### 6. Shop / Resources
Digital product listing and detail pages.

Product features:
- Category
- Price
- Preview images
- Description
- Included files
- Download after purchase
- Related service upsell
- FAQ
- Reviews/testimonials later

### 7. Free Resources
Lead magnet pages.

Features:
- Resource landing page
- Form capture
- Download delivery
- Thank-you page
- Lead source tracking

### 8. Contact
Contact page must include:
- Contact form
- WhatsApp button
- Email
- Location/service area
- Service selection
- Expected response note

### 9. Book a Call
Can begin as a form and later integrate Calendly or custom scheduling.

Fields:
- Name
- Email
- WhatsApp
- Organization
- Service interest
- Budget range
- Timeline
- Project description

## Admin Features

### 1. Admin Dashboard
Show:
- New leads
- Total leads
- Product orders
- Revenue summary
- Recent enquiries
- Popular lead sources
- Draft blog posts
- Recent downloads
- Pending follow-ups

### 2. Lead Management
Admin can:
- View leads
- Filter by status
- Filter by source
- Assign lead status
- Add notes
- Mark follow-up date
- Convert lead to client
- Export leads

Lead statuses:
- New
- Contacted
- Qualified
- Proposal Sent
- Won
- Lost
- Follow Up Later
- Product Buyer
- Retainer Client

### 3. Services Management
Admin can manage:
- Service title
- Slug
- Description
- Hero copy
- Deliverables
- Process steps
- FAQs
- Related packages
- Related case studies
- SEO metadata
- Published status

### 4. Packages Management
Admin can manage:
- Package title
- Slug
- Short description
- Best for
- Deliverables
- Add-ons
- Timeline
- Starting price
- Quote label
- CTA text
- FAQs
- Published status

### 5. Case Studies Management
Admin can manage:
- Title
- Client type
- Industry
- Problem
- Solution
- Deliverables
- Result
- Images
- Related services
- Related packages
- Published status

### 6. Blog Management
Admin can manage:
- Posts
- Categories
- Tags
- Featured images
- SEO data
- Author
- Status
- Publish date

### 7. Product Management
Admin can manage:
- Product title
- Category
- Price
- Sale price
- Description
- Preview images
- Download files
- Related service upsell
- Published status

### 8. Orders
Admin can:
- View orders
- View payment status
- View customer details
- Resend download link
- Refund status manual note
- Export orders

### 9. Testimonials
Admin can manage:
- Client name
- Client role
- Company/school
- Testimonial
- Rating optional
- Image optional
- Related service
- Published status

### 10. Form Submissions
Admin can:
- View submissions
- Reply status
- Attach notes
- Convert to lead
- Export

### 11. Media Library
Admin can:
- Upload images
- Upload documents
- Manage product downloads
- Add alt text
- Categorize media

### 12. Settings
Admin can manage:
- Site name
- Logo
- Contact email
- WhatsApp number
- Social links
- Footer copy
- SEO defaults
- Payment settings
- Analytics IDs

## Payment Features

### Version 1
At minimum:
- Manual payment instructions
- M-Pesa/Zaad/Sahal note field if needed
- Order marked pending until confirmed

### Version 2
Integrate:
- Flutterwave
- Stripe if available
- PayPal if needed
- Local mobile money gateway if available

## Email/Notification Features

### Version 1
- Contact form notification to admin
- Lead magnet delivery email
- Product purchase confirmation
- Order notification to admin

### Version 2
- Email sequences
- Follow-up reminders
- Abandoned checkout reminders
- Retainer renewal reminders

## Search and Filters

### Public
- Blog search
- Product category filter
- Resource category filter
- Case study filter by industry/service

### Admin
- Search leads
- Search orders
- Search products
- Search blog posts
- Search form submissions

## Analytics Events
Track:
- CTA clicks
- WhatsApp clicks
- Form submissions
- Resource downloads
- Product purchases
- Package page visits
- Case study visits
- Blog-to-lead conversions

## Phase 2 Platform Expansion Features

Phase 2 should focus on the logged-in platform layer that builds recurring value after the public website launch.

### Client Portal
- Customer login and account dashboard
- Orders and secure downloads
- Project status and delivery links
- Support/contact requests
- Customer profile and organization details

### Membership Area
- Membership plans
- Manual access grants for the first version
- Member dashboard
- Gated resources, templates, and courses
- Access expiry/renewal fields

### Template Library
- Template collections and categories
- Search/filter experience
- Preview images
- Versioned files
- Access rules for free, purchased, and member-only templates

### Course Area
- Courses, modules, and lessons
- Lesson content, embeds, and files
- Course access rules
- Lesson progress tracking
- Admin course management

### Affiliate/Referral System
- Referral profiles
- Referral codes and share links
- Attribution on leads, orders, customers, and membership signups
- Reward/commission status tracking
- Manual payout/reward workflow for version 1

### AI Tools Dashboard
- Protected user dashboard for practical AI tools
- Tool definitions and prompt templates
- Saved user outputs
- Usage quotas/rate limits
- Admin-managed AI tool settings

See `docs/PHASE_2_PLATFORM_EXPANSION_PLAN.md` for the implementation plan.
