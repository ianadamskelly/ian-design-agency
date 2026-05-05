# Phase 2 Platform Expansion Plan

Last updated: 2026-05-01

## Implementation Status

Started:

- Client portal foundation: portal auth, customer account linking, dashboard, orders, downloads, projects.
- Membership foundation: plans and manual customer membership grants.
- Template library foundation: categories, templates, public/member/purchase access rules, admin management, browsing, detail, and secure downloads.
- Testimonial/review foundation: portal service/project feedback, product reviews, contextual visibility, admin moderation, and admin-controlled homepage publishing.
- Course area foundation: courses, modules, lessons, free/member/purchase access rules, lesson files, progress tracking, enrollments, admin management, and portal course links.
- Referral foundation: referral profiles/codes/links, session attribution, lead/order tracking, paid-order reward creation, self-referral protection, portal referral dashboard, and admin reward management.
- AI tools foundation: admin-managed tool definitions and prompt templates, portal dashboard, saved outputs, daily limits, membership gating, and a local brand brief/content draft generator ready to swap for an external AI provider later.

Seeded/polished:

- Default AI tools seeded: Brand Brief Generator and member-only School Campaign Planner.
- Membership plans seeded: Template Member and Growth Member.
- Template library starter content seeded across school campaigns, business launch, and AI workflow categories.
- Course starter content seeded for school admissions campaigns, template customization, and content calendar implementation.
- Starter private download files added for launch resources, digital products, and seeded template library items.

## Target Environment Polish Commands

Run these on the deployed server after pulling the latest code:

```bash
php artisan down
php artisan migrate --force
php artisan storage:link
php artisan db:seed --class=AgencyContentSeeder --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
php artisan up
```

Notes:

- `AgencyContentSeeder` is idempotent and uses `updateOrCreate`, so it can refresh default platform content without duplicating records.
- Keep a database backup before running production migrations or seed refreshes.
- Replace starter private download files with final polished product/resource/template files from the admin before paid promotion.

## Phase Goal

Phase 2 turns the launched agency website into a logged-in client and recurring-revenue platform.

The current live platform proves the public website, lead capture, admin CMS, product checkout, download delivery, and basic CRM. The next major phase should build the owned platform layer around that foundation:

- Client portal
- Membership area
- Template library
- Course area
- Affiliate/referral system
- AI tools dashboard
(In the client portal and the membership area can we have a testimonial module where clients can be able to rate and give their experience on the services they got [this should also be available in the products], all of the ratings and feedback will appear in their respective areas as soon as the client submits them but the admin can then choose ones that appear on the front page as client testimonials, also the admin has the right to remove comments that are abusive/ vulgar etc.)

## Strategic Outcome

Phase 2 should help the business move from one-off service/project income toward repeat engagement, self-serve product value, and scalable digital assets.

Success means:

- Clients can log in and manage their relationship with the agency.
- Members can access gated templates, resources, and courses.
- Buyers have a reason to return after the first purchase.
- Referrals can be tracked and rewarded.
- AI-assisted tools create practical value inside the platform instead of only being sold as services.

## Current Foundation To Reuse

Phase 2 should build on the existing:

- User model and role access.
- Customers, orders, products, downloads, and product files.
- Projects and lead/customer conversion workflows.
- Newsletter subscriptions and campaigns.
- Admin resources in Filament.
- Private/tokenized download delivery.
- Settings system.
- Email notification patterns.

Do not rebuild these from scratch. Extend them carefully.

## Workstream 1: Client Portal

### Purpose

Give service clients and product buyers a private account area.

### Core Features

- Customer login and registration flow.
- Client dashboard.
- Profile and organization details.
- Linked orders and downloadable purchases.
- Linked projects.
- Project status view.
- Project files/delivery links.
- Support/contact request form.
- Account security basics.

### Data Needs

- Customer-to-user account link.
- Client-visible project fields.
- Project files or deliverables.
- Support requests or client messages.
- Client notification preferences.

### Done When

- A customer can log in and see their own orders, downloads, and projects.
- Customers cannot access other customers' records.
- Admin can invite or connect a customer to a portal account.
- Portal routes are protected and tested.

## Workstream 2: Membership Area

### Purpose

Create a gated recurring-value area for template/resource subscribers.

### Core Features

- Membership plans.
- Member access status.
- Member dashboard.
- Gated resources and template collections.
- Manual membership activation for the first version.
- Optional expiry/renewal date.
- Upgrade prompts from product/resource pages.

### Data Needs

- Membership plans.
- Membership subscriptions or access grants.
- Member-only content visibility.
- Access logs/download tracking.

### Done When

- Admin can create membership plans.
- Admin can grant/revoke member access.
- Members can access gated content.
- Non-members are blocked from gated content and shown a conversion path.

## Workstream 3: Template Library

### Purpose

Turn digital products and repeated client assets into an organized, searchable library.

### Core Features

- Template collections.
- Template categories.
- Search and filters.
- Preview images.
- File/version management.
- Access rules: free, purchased, member-only, admin-only draft.
- Download tracking.
- Related course/product/service CTA.

### Data Needs

- Template/library item model or an extension of products.
- Access type.
- Version fields.
- Preview gallery.
- Category/tags.

### Done When

- Visitors can browse public/free templates.
- Buyers can access purchased templates.
- Members can access member-only templates.
- Admin can add, update, retire, and categorize templates.

## Workstream 4: Course Area

### Purpose

Support practical learning products such as school marketing training, Canva template use, branding basics, AI workflow setup, and website content planning.

### Core Features

- Courses.
- Modules.
- Lessons.
- Lesson video/embed/content fields.
- Downloads per lesson.
- Progress tracking.
- Completion state.
- Access rules: free, purchased, member-only.

### Data Needs

- Course model.
- Module model.
- Lesson model.
- Course enrollment/access grant.
- Lesson progress records.

### Done When

- Admin can create a course, modules, and lessons.
- A logged-in user can access courses they are allowed to view.
- Progress is saved per user.
- Course access obeys purchase/member permissions.

## Workstream 5: Affiliate And Referral System

### Purpose

Track referrals from clients, partners, and content promoters without building a complex marketplace.

### Core Features

- Referral codes/links.
- Referrer profiles.
- Referral attribution on lead, order, and membership signup.
- Admin referral dashboard.
- Reward status tracking.
- Manual payout/reward workflow for version 1.
- Fraud/abuse guardrails.

### Data Needs

- Referral profile.
- Referral code.
- Referral event.
- Reward/commission ledger.
- Attribution fields on leads/orders/customers.

### Done When

- A referrer can share a tracked link/code.
- Leads and orders can store referral source.
- Admin can review referral performance.
- Admin can mark rewards pending, approved, paid, rejected, or void.

## Workstream 6: AI Tools Dashboard

### Purpose

Create practical AI-assisted tools that support the agency's brand promise and drive repeated platform use.

### Candidate Tools

- Brand brief generator.
- Website page copy planner.
- School admissions campaign planner.
- Social content idea generator.
- AI prompt pack builder.
- FAQ/response draft generator.
- Project discovery questionnaire summarizer.

### Guardrails

- Start with form-driven tools and saved outputs.
- Use clear disclaimers for AI-generated drafts.
- Never make income, legal, medical, or guaranteed-performance claims.
- Store user prompts and outputs only when useful and disclosed.
- Add rate limits and usage limits before exposing paid/member tools.

### Data Needs

- AI tool definitions.
- User tool runs.
- Saved outputs.
- Usage quotas.
- Prompt templates.

### Done When

- Logged-in users can run at least one useful AI tool.
- Outputs are saved to the user's dashboard.
- Admin can manage tool prompt templates/settings.
- Usage is rate-limited and tested.

## Recommended Build Order

1. Authentication and account model cleanup.
2. Client portal dashboard with orders/downloads/projects.
3. Template library access model.
4. Membership plans and access grants.
5. Course structure and progress tracking.
6. Referral attribution and admin reward workflow.
7. AI tools dashboard MVP.
8. Reporting, polish, and launch QA.

## Phase 2 Technical Decisions To Confirm

- Whether client accounts use the existing `users` table or a separate portal guard. (Use the users table)
- Whether membership starts with manual activation or paid subscription billing. (Start with manual activation but we have already implemented sifalopay)
- Whether templates extend products or become a new library item type. (A new library item)
- Whether courses are sold as products, included in memberships, or both. (Both)
- Which payment provider will support recurring payments when automation becomes necessary. (Let us start with Sifalopay but we should plan to intergrate Flutterwave as another payment method accross)
- Which AI provider/model will power dashboard tools. (we will utilize OpenAI)
- What referral reward policy is acceptable and compliant. (When a referral is successful and the referred client buys a product or a membership, both clients get a % discount on their next purchase)

## Phase 2 Definition Of Done

Phase 2 is done when:

1. A client/member can log in securely.
2. Account users can only access their own records.
3. Orders, downloads, projects, templates, courses, referrals, and AI outputs are visible in the right places.
4. Admin can manage all new platform objects.
5. Access rules are enforced in controllers, policies, and tests.
6. Email notifications are in place for key account events.
7. Mobile UX is usable.
8. Seed/demo data exists for the full platform flow.
9. The full test suite passes.
10. Deployment notes and admin SOPs are updated.

## Out Of Scope For The First Phase 2 Release

Keep these for later unless they become necessary:

- Multi-vendor marketplace.
- Fully automated commission payouts.
- Complex SaaS tenant isolation.
- Real-time team chat.
- Advanced LMS features like certificates, quizzes, cohorts, and assignments.
- Deep AI agent automation that acts on behalf of the user without review.
- Native mobile apps.
