# 13 — AI Developer Instructions

## Purpose
These instructions guide Codex, AI agents, or developers working on the project.

## Main Rule
Do not delete or replace working code unless explicitly instructed or unless the change is necessary and clearly explained.

## Project Goal
Build a Laravel-based conversion website and business management system for an agency selling services, digital products, and recurring support.

## Stack
- Laravel 13
- PHP 8.3+
- MySQL/MariaDB
- Filament 5.x
- Tailwind CSS
- Blade
- Alpine.js
- Vite

## Development Principles
1. Work in small, manageable phases.
2. Modify only files required for the current task.
3. Preserve existing working code.
4. Prefer simple, maintainable solutions.
5. Follow the style guide.
6. Follow the database schema unless there is a strong reason to adjust it.
7. Keep business logic out of Blade where possible.
8. Use validation for all public form inputs.
9. Use private storage for paid product files.
10. Make admin features manageable through Filament.

## Before Making Changes
Always inspect:
- Existing routes
- Existing models
- Existing migrations
- Existing views/components
- Existing Filament resources
- Existing config
- Existing CSS/design tokens

## Coding Style
- Use clear names.
- Keep controllers thin.
- Use Form Requests or inline validation for simple forms.
- Use action/service classes for business workflows.
- Use Eloquent relationships.
- Avoid duplicated query logic.
- Use Blade components for repeated UI.
- Use route model binding where appropriate.
- Use slugs for public content pages.

## File Organization
Recommended structure:

```text
app/
├── Actions/
├── Filament/
│   └── Resources/
├── Http/
│   ├── Controllers/
│   └── Requests/
├── Models/
└── Services/

resources/
├── views/
│   ├── components/
│   ├── layouts/
│   ├── pages/
│   ├── services/
│   ├── packages/
│   ├── products/
│   ├── case-studies/
│   └── blog/
└── css/
```

## UI Rules
Follow `03_style_guide.md`.

Use:
- Premium dark/light hybrid
- Orange primary CTA
- Clean cards
- Strong spacing
- Mobile-first responsive design
- Clear CTAs

Avoid:
- Random colors
- Clutter
- Tiny text
- Weak CTA labels
- Unstyled default forms
- Large walls of text

## Copy Rules
Follow `04_brand_voice.md`.

Use:
- Clear outcomes
- Practical language
- Trust-building copy
- Specific deliverables

Avoid:
- Hype
- Fake guarantees
- Vague creative phrases
- Overpromising

## Database Rules
Follow `07_database_schema.md`.

Important:
- Use migrations.
- Add indexes where needed.
- Use soft deletes for important business records where appropriate.
- Avoid storing sensitive payment data.
- Store paid product files privately.
- Track lead source.

## Admin Rules
Admin must allow the owner to manage:
- Services
- Packages
- Case studies
- Testimonials
- Blog posts
- Products
- Orders
- Leads
- Free resources
- Settings

## Public Website Rules
Public site must prioritize:
- Speed
- Clarity
- Mobile UX
- Conversion
- SEO
- Trust

Every major page should have:
- Hero
- Problem/solution
- Proof
- CTA
- Related content or next step

## Lead Capture Rules
Every form submission should:
1. Validate data.
2. Create a lead or form submission.
3. Store source page.
4. Notify admin.
5. Redirect to thank-you page.
6. Avoid losing user input when validation fails.

## Product Download Rules
Never expose direct paid file URLs.

Use:
- Private storage
- Signed routes or download tokens
- Expiry and download count if needed

## Testing Checklist After Each Feature
Test:
- Desktop
- Mobile
- Form validation
- Empty states
- Admin create/edit/delete
- Public page rendering
- Navigation
- CTA links
- Error handling

## Git Rules
Use small commits.

Commit examples:
- `feat: add services model and admin resource`
- `feat: build homepage hero section`
- `fix: validate contact form phone field`
- `refactor: extract package card component`
- `docs: update project roadmap`

## Phase Rules

### Phase 1
Set up Laravel, Filament, Tailwind, auth, base layout.

### Phase 2
Build content models and admin CRUD.

### Phase 3
Build public site pages.

### Phase 4
Build leads and forms.

### Phase 5
Build free resources.

### Phase 6
Build product shop and downloads.

### Phase 7
SEO, analytics, QA, deployment.

### Phase 2 Platform Expansion
After the launched Phase 1 site, the next major product phase is the platform expansion layer. Follow `docs/PHASE_2_PLATFORM_EXPANSION_PLAN.md`.

Build:
- Client portal
- Membership area
- Template library
- Course area
- Affiliate/referral system
- AI tools dashboard

Rules:
- Reuse the existing customers, users, orders, downloads, projects, products, settings, and Filament patterns where possible.
- Enforce account-level authorization before exposing portal, membership, course, template, referral, or AI output data.
- Start membership and referral workflows with manual admin controls before adding payment automation or automated payouts.
- Keep AI tools practical, rate-limited, and clear that outputs are drafts.

## Critical Warnings
- Do not build a pyramid scheme system.
- Do not build recruitment-based compensation.
- Do not add unrealistic income claims.
- Keep the model based on real products, real services, and real customers.
- Protect user/customer data.
- Do not overengineer version 1.
