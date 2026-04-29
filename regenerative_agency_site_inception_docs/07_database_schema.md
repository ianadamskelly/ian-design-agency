# 07 — Database Schema

## Database Approach
Use a relational database, preferably MySQL or MariaDB for cPanel compatibility and Laravel hosting support.

The schema should support:
- Content management
- Services and packages
- Lead capture
- CRM pipeline
- Digital products
- Orders
- Blog
- Case studies
- Testimonials
- Media
- Admin settings

## Core Tables

## users
For admins, staff, and future client portal users.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| name | varchar | User name |
| email | varchar unique | Login email |
| password | varchar | Hashed |
| role | varchar | admin, editor, sales, client |
| phone | varchar nullable | Optional |
| avatar_path | varchar nullable | Optional |
| email_verified_at | timestamp nullable | Laravel default |
| is_active | boolean | Account status |
| last_login_at | timestamp nullable | Optional |
| remember_token | varchar nullable | Laravel default |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## leads
All enquiries, downloads, and interested contacts.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| name | varchar |  |
| email | varchar nullable |  |
| phone | varchar nullable | WhatsApp number |
| organization_name | varchar nullable | School/business/org |
| organization_type | varchar nullable | school, business, ngo, individual |
| service_interest | varchar nullable |  |
| budget_range | varchar nullable |  |
| timeline | varchar nullable |  |
| message | text nullable |  |
| source | varchar nullable | homepage, blog, whatsapp, resource, shop |
| source_url | varchar nullable | Page where lead came from |
| status | varchar | new, contacted, qualified, proposal_sent, won, lost, follow_up_later |
| assigned_to | bigint nullable | FK users.id |
| follow_up_at | datetime nullable |  |
| converted_at | datetime nullable |  |
| notes | text nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## lead_notes
CRM notes for lead follow-up.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| lead_id | bigint | FK leads.id |
| user_id | bigint nullable | FK users.id |
| note | text |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## services
Public service pages.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| title | varchar |  |
| slug | varchar unique |  |
| short_description | text |  |
| hero_headline | varchar nullable |  |
| hero_subheadline | text nullable |  |
| problem_statement | text nullable |  |
| solution_statement | text nullable |  |
| body | longtext nullable | Rich content |
| icon | varchar nullable |  |
| featured_image | varchar nullable |  |
| sort_order | integer |  |
| is_featured | boolean |  |
| is_published | boolean |  |
| seo_title | varchar nullable |  |
| seo_description | text nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## service_deliverables
Deliverables under a service.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| service_id | bigint | FK services.id |
| title | varchar |  |
| description | text nullable |  |
| sort_order | integer |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## packages
Sellable service packages.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| title | varchar |  |
| slug | varchar unique |  |
| short_description | text |  |
| best_for | text nullable |  |
| outcome | text nullable |  |
| starting_price | decimal nullable |  |
| currency | varchar default USD |  |
| pricing_label | varchar nullable | Starting from / Custom quote |
| timeline | varchar nullable |  |
| cta_text | varchar nullable |  |
| cta_url | varchar nullable |  |
| is_featured | boolean |  |
| is_published | boolean |  |
| sort_order | integer |  |
| seo_title | varchar nullable |  |
| seo_description | text nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## package_items
Package deliverables.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| package_id | bigint | FK packages.id |
| title | varchar |  |
| description | text nullable |  |
| sort_order | integer |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## package_service
Pivot table between packages and services.

| Column | Type | Notes |
|---|---|---|
| package_id | bigint | FK packages.id |
| service_id | bigint | FK services.id |

## case_studies
Portfolio/case study content.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| title | varchar |  |
| slug | varchar unique |  |
| client_name | varchar nullable |  |
| client_type | varchar nullable | school, business, ngo |
| industry | varchar nullable |  |
| problem | text nullable |  |
| solution | text nullable |  |
| deliverables | longtext nullable |  |
| result | text nullable |  |
| lesson | text nullable |  |
| featured_image | varchar nullable |  |
| gallery | json nullable |  |
| is_featured | boolean |  |
| is_published | boolean |  |
| sort_order | integer |  |
| seo_title | varchar nullable |  |
| seo_description | text nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## case_study_service
Pivot table.

| Column | Type |
|---|---|
| case_study_id | bigint |
| service_id | bigint |

## testimonials
Client proof.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| name | varchar |  |
| role | varchar nullable |  |
| organization | varchar nullable |  |
| quote | text |  |
| rating | tinyint nullable | 1–5 |
| image | varchar nullable |  |
| service_id | bigint nullable | FK services.id |
| case_study_id | bigint nullable | FK case_studies.id |
| is_featured | boolean |  |
| is_published | boolean |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## product_categories
Digital product categories.

| Column | Type |
|---|---|
| id | bigint unsigned |
| name | varchar |
| slug | varchar unique |
| description | text nullable |
| sort_order | integer |
| is_published | boolean |
| created_at | timestamp |
| updated_at | timestamp |

## products
Digital products/templates.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| product_category_id | bigint nullable | FK product_categories.id |
| title | varchar |  |
| slug | varchar unique |  |
| short_description | text |  |
| description | longtext nullable |  |
| price | decimal |  |
| sale_price | decimal nullable |  |
| currency | varchar default USD |  |
| preview_image | varchar nullable |  |
| gallery | json nullable |  |
| included_files | json nullable |  |
| instructions | longtext nullable |  |
| related_service_id | bigint nullable | FK services.id |
| related_package_id | bigint nullable | FK packages.id |
| is_featured | boolean |  |
| is_published | boolean |  |
| seo_title | varchar nullable |  |
| seo_description | text nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## product_files
Secure downloadable files.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| product_id | bigint | FK products.id |
| file_name | varchar |  |
| file_path | varchar | Private storage path |
| file_size | bigint nullable |  |
| mime_type | varchar nullable |  |
| download_limit | integer nullable | Optional |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## customers
Product buyers and future client portal users.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| name | varchar |  |
| email | varchar nullable |  |
| phone | varchar nullable |  |
| organization_name | varchar nullable |  |
| user_id | bigint nullable | Future account relation |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## orders
Digital product orders.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| order_number | varchar unique | Human-readable |
| customer_id | bigint nullable | FK customers.id |
| lead_id | bigint nullable | FK leads.id if known |
| subtotal | decimal |  |
| discount_total | decimal default 0 |  |
| total | decimal |  |
| currency | varchar default USD |  |
| payment_method | varchar nullable | manual, flutterwave, stripe, mobile_money |
| payment_status | varchar | pending, paid, failed, refunded |
| fulfillment_status | varchar | pending, fulfilled |
| notes | text nullable |  |
| paid_at | datetime nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## order_items

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| order_id | bigint | FK orders.id |
| product_id | bigint nullable | FK products.id |
| title | varchar | Snapshot |
| quantity | integer |  |
| unit_price | decimal |  |
| total | decimal |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## downloads
Track product downloads.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| order_id | bigint | FK orders.id |
| product_file_id | bigint | FK product_files.id |
| customer_id | bigint nullable | FK customers.id |
| token | varchar unique | Secure download token |
| download_count | integer default 0 |  |
| expires_at | datetime nullable |  |
| last_downloaded_at | datetime nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## blog_categories

| Column | Type |
|---|---|
| id | bigint unsigned |
| name | varchar |
| slug | varchar unique |
| description | text nullable |
| sort_order | integer |
| is_published | boolean |
| created_at | timestamp |
| updated_at | timestamp |

## posts

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| blog_category_id | bigint nullable | FK blog_categories.id |
| user_id | bigint nullable | Author |
| title | varchar |  |
| slug | varchar unique |  |
| excerpt | text nullable |  |
| body | longtext |  |
| featured_image | varchar nullable |  |
| status | varchar | draft, published |
| published_at | datetime nullable |  |
| seo_title | varchar nullable |  |
| seo_description | text nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## tags

| Column | Type |
|---|---|
| id | bigint unsigned |
| name | varchar |
| slug | varchar unique |
| created_at | timestamp |
| updated_at | timestamp |

## post_tag

| Column | Type |
|---|---|
| post_id | bigint |
| tag_id | bigint |

## free_resources
Lead magnets.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| title | varchar |  |
| slug | varchar unique |  |
| description | text |  |
| resource_type | varchar | checklist, guide, template, calendar |
| file_path | varchar nullable | Private file |
| preview_image | varchar nullable |  |
| related_service_id | bigint nullable |  |
| related_package_id | bigint nullable |  |
| is_published | boolean |  |
| seo_title | varchar nullable |  |
| seo_description | text nullable |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## resource_downloads
Track lead magnet downloads.

| Column | Type |
|---|---|
| id | bigint unsigned |
| free_resource_id | bigint |
| lead_id | bigint nullable |
| name | varchar |
| email | varchar |
| phone | varchar nullable |
| ip_address | varchar nullable |
| user_agent | text nullable |
| created_at | timestamp |
| updated_at | timestamp |

## faqs
Reusable FAQs.

| Column | Type | Notes |
|---|---|---|
| id | bigint unsigned | Primary key |
| faqable_type | varchar nullable | Polymorphic |
| faqable_id | bigint nullable | Polymorphic |
| question | varchar |  |
| answer | text |  |
| sort_order | integer |  |
| is_published | boolean |  |
| created_at | timestamp |  |
| updated_at | timestamp |  |

## media_items
Media library.

| Column | Type |
|---|---|
| id | bigint unsigned |
| uploaded_by | bigint nullable |
| disk | varchar |
| file_path | varchar |
| file_name | varchar |
| mime_type | varchar nullable |
| file_size | bigint nullable |
| alt_text | varchar nullable |
| caption | text nullable |
| category | varchar nullable |
| created_at | timestamp |
| updated_at | timestamp |

## settings
Key-value site settings.

| Column | Type |
|---|---|
| id | bigint unsigned |
| key | varchar unique |
| value | longtext nullable |
| type | varchar default string |
| group | varchar nullable |
| created_at | timestamp |
| updated_at | timestamp |

## pages
Editable basic pages.

| Column | Type |
|---|---|
| id | bigint unsigned |
| title | varchar |
| slug | varchar unique |
| body | longtext |
| status | varchar |
| seo_title | varchar nullable |
| seo_description | text nullable |
| created_at | timestamp |
| updated_at | timestamp |

## form_submissions
Generic form capture.

| Column | Type |
|---|---|
| id | bigint unsigned |
| form_name | varchar |
| name | varchar nullable |
| email | varchar nullable |
| phone | varchar nullable |
| payload | json |
| source_url | varchar nullable |
| status | varchar default new |
| created_at | timestamp |
| updated_at | timestamp |

## projects
Future client project tracking.

| Column | Type |
|---|---|
| id | bigint unsigned |
| client_id | bigint nullable |
| lead_id | bigint nullable |
| title | varchar |
| project_type | varchar |
| status | varchar |
| start_date | date nullable |
| due_date | date nullable |
| budget | decimal nullable |
| notes | text nullable |
| created_at | timestamp |
| updated_at | timestamp |

## Recommended Indexes
Add indexes on:
- leads.status
- leads.source
- leads.created_at
- orders.payment_status
- orders.created_at
- products.slug
- posts.slug
- posts.status
- services.slug
- packages.slug
- case_studies.slug
- resource_downloads.email

## Relationship Summary
- Service has many deliverables
- Package has many package items
- Package belongs to many services
- Case study belongs to many services
- Product belongs to category
- Product has many files
- Order belongs to customer
- Order has many order items
- Lead has many notes
- Free resource has many downloads
- Post belongs to category and has many tags
- Testimonial can relate to service or case study

## Version 1 Migration Priority
Build in this order:

1. users
2. settings
3. services
4. service_deliverables
5. packages
6. package_items
7. package_service
8. leads
9. lead_notes
10. testimonials
11. case_studies
12. product_categories
13. products
14. product_files
15. customers
16. orders
17. order_items
18. downloads
19. blog_categories
20. posts
21. tags
22. post_tag
23. free_resources
24. resource_downloads
25. faqs
26. media_items
27. form_submissions
28. pages
29. projects
