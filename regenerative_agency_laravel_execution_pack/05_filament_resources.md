# 05 — Filament Resources

## Navigation Groups
- CRM
- Website Content
- Blog
- Products
- System

## Dashboard Widgets
- New leads this week
- Leads by status
- Orders this month
- Revenue this month
- Recent enquiries
- Upcoming follow-ups
- Recent downloads
- Popular packages

## ServiceResource
Form sections:
- Basic: title, slug, short_description, icon, featured_image, sort_order, is_featured, is_published
- Hero: hero_headline, hero_subheadline
- Messaging: problem_statement, solution_statement, body
- Deliverables: repeater for title, description, sort_order
- SEO: seo_title, seo_description

Table columns:
- title
- slug
- is_featured
- is_published
- sort_order
- updated_at

Filters:
- published
- featured

## PackageResource
Form sections:
- Basic: title, slug, short_description, best_for, outcome
- Pricing: starting_price, currency, pricing_label, timeline
- CTA: cta_text, cta_url
- Items: repeater title, description, sort_order
- Related services: relationship multiselect
- SEO

Table:
- title
- starting_price
- pricing_label
- is_featured
- is_published
- updated_at

## LeadResource
Form:
- name
- email
- phone
- organization_name
- organization_type
- service_interest
- budget_range
- timeline
- message
- source
- source_url
- status
- assigned_to
- follow_up_at
- notes

Table:
- name
- organization_name
- service_interest
- source
- status
- follow_up_at
- created_at

Actions:
- Mark contacted
- Mark qualified
- Mark proposal sent
- Mark won
- Mark lost
- Add follow-up
- Convert to customer
- Create project

## ProductResource
Form:
- category
- title
- slug
- short_description
- description
- price
- sale_price
- currency
- preview_image
- gallery
- included_files
- instructions
- related_service
- related_package
- is_featured
- is_published
- SEO

Relation manager:
- Product files

## OrderResource
Mostly read-only.

Table:
- order_number
- customer
- total
- payment_status
- fulfillment_status
- created_at

Actions:
- Mark paid
- Mark refunded
- Resend download link

## PostResource
Form:
- title
- slug
- category
- author
- excerpt
- body
- featured_image
- status
- published_at
- tags
- SEO

## FreeResourceResource
Form:
- title
- slug
- description
- resource_type
- file_path
- preview_image
- related_service
- related_package
- is_published
- SEO

Relation:
- resource downloads

## Other Resources
- CaseStudyResource
- TestimonialResource
- PageResource
- SettingResource
- BlogCategoryResource
- ProductCategoryResource
- CustomerResource
- MediaItemResource
- FormSubmissionResource
- ProjectResource
- FaqResource
