# 13 — Codex / AI Agent Prompts

## Global Instruction
Use this before every prompt:

```text
You are working on a Laravel project for Ian Design Agency, a conversion-first agency website with services, packages, leads, case studies, blog, digital products, and manual checkout.

Follow the docs in /docs. Do not delete working code. Modify only files needed for the task. Keep changes small, explain changes, and preserve existing behavior.
```

## Prompt 1 — Setup Review
```text
Review the current Laravel project structure and confirm Laravel, Vite, Tailwind, and Filament are installed correctly. Do not make major changes. Report issues and fixes.
```

## Prompt 2 — Core Models and Migrations
```text
Create migrations and Eloquent models for Setting, Page, Service, ServiceDeliverable, Package, PackageItem, CaseStudy, Testimonial, BlogCategory, Post, Tag, MediaItem, and Faq. Follow /docs/03_models_relationships.md and /docs/04_migration_blueprint_summary.md.
```

## Prompt 3 — Filament Core Resources
```text
Create Filament resources for services, packages, case studies, testimonials, blog categories, posts, pages, settings, media items, and FAQs. Follow /docs/05_filament_resources.md.
```

## Prompt 4 — Public Components
```text
Create public Blade layout and reusable components: header, footer, button, section, service-card, package-card, case-study-card, product-card, testimonial-card, blog-card, cta-section, faq, lead-form, input, textarea, select, and seo.
```

## Prompt 5 — Homepage
```text
Build the homepage using dynamic content from services, packages, case studies, testimonials, products, posts, and free resources. Follow the conversion structure in the docs.
```

## Prompt 6 — Services and Packages Pages
```text
Build routes, controllers, and views for services and packages. Only show published records. Include deliverables/items, related content, FAQs, and CTAs.
```

## Prompt 7 — Blog and Case Studies
```text
Build routes, controllers, and views for blog posts and case studies. Only show published records. Add related content and CTAs.
```

## Prompt 8 — Leads CRM
```text
Create Lead, LeadNote, and FormSubmission migrations/models/resources. Build contact and book-call forms. Every form should create a lead with source and source_url.
```

## Prompt 9 — Free Resources
```text
Build FreeResource and ResourceDownload models/resources/routes/views. Submitting a download form should create/update a lead and record the download.
```

## Prompt 10 — Digital Products
```text
Build ProductCategory, Product, ProductFile, Customer, Order, OrderItem, and Download. Add product pages, single-product checkout, manual payment order creation, admin mark-paid action, and secure token downloads.
```

## Prompt 11 — SEO
```text
Add SEO metadata support, SEO Blade component, sitemap.xml route, robots.txt, and basic CTA tracking attributes.
```

## Prompt 12 — Seeders
```text
Create seeders for settings, services, packages, blog categories, product categories, free resources, pages, and sample draft posts.
```

## Prompt 13 — QA
```text
Run a QA pass using /docs/12_testing_deployment.md. Fix broken routes, validation errors, missing relationships, admin issues, and mobile layout problems. Do not add unrelated features.
```
