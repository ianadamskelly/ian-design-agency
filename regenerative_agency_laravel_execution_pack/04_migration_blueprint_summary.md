# 04 — Migration Blueprint Summary

## Migration Order
1. users adjustments
2. settings
3. pages
4. services
5. service_deliverables
6. packages
7. package_items
8. package_service
9. case_studies
10. case_study_service
11. testimonials
12. leads
13. lead_notes
14. product_categories
15. products
16. product_files
17. customers
18. orders
19. order_items
20. downloads
21. blog_categories
22. posts
23. tags
24. post_tag
25. free_resources
26. resource_downloads
27. faqs
28. media_items
29. form_submissions
30. projects

## Required Indexes
Add indexes to:
- `slug` fields
- `status` fields
- `is_published`
- `is_featured`
- `created_at` where heavily listed
- `leads.email`
- `leads.phone`
- `leads.source`
- `leads.service_interest`
- `orders.payment_status`
- `downloads.token`

## Critical Fields by Table

### services
- title
- slug unique
- short_description
- hero_headline
- hero_subheadline
- problem_statement
- solution_statement
- body
- icon
- featured_image
- sort_order
- is_featured
- is_published
- seo_title
- seo_description

### packages
- title
- slug unique
- short_description
- best_for
- outcome
- starting_price nullable
- currency default USD
- pricing_label
- timeline
- cta_text
- cta_url
- is_featured
- is_published
- sort_order
- seo_title
- seo_description

### leads
- name
- email nullable indexed
- phone nullable indexed
- organization_name
- organization_type
- service_interest
- budget_range
- timeline
- message
- source
- source_url
- status default new
- assigned_to nullable
- follow_up_at nullable
- converted_at nullable
- notes

### products
- product_category_id nullable
- title
- slug unique
- short_description
- description
- price
- sale_price nullable
- currency default USD
- preview_image
- gallery json
- included_files json
- instructions
- related_service_id nullable
- related_package_id nullable
- is_featured
- is_published
- seo_title
- seo_description

### orders
- order_number unique
- customer_id nullable
- lead_id nullable
- subtotal
- discount_total
- total
- currency
- payment_method
- payment_status default pending
- fulfillment_status default pending
- notes
- paid_at

### downloads
- order_id
- product_file_id
- customer_id nullable
- token unique
- download_count default 0
- expires_at nullable
- last_downloaded_at nullable

## Deletion Rules
- Content child rows can cascade: service deliverables, package items.
- Orders should preserve history; use `nullOnDelete` for customer/lead relationships where needed.
- Product files can cascade when product is deleted.
- Product downloads should not expose direct file paths.
