# 11 — SEO and Analytics

## SEO Fields
Add to:
- services
- packages
- case studies
- products
- posts
- free resources
- pages

Fields:
- seo_title
- seo_description

## SEO Component
Create:
```text
resources/views/components/site/seo.blade.php
```

Props:
- title
- description
- image
- canonical

Fallback settings:
- seo.default_title
- seo.default_description

## Sitemap
Route:
```php
Route::get('/sitemap.xml', SitemapController::class);
```

Include:
- homepage
- services
- packages
- case studies
- products
- posts
- pages
- free resources

## Robots.txt
```text
User-agent: *
Allow: /

Sitemap: https://example.com/sitemap.xml
```

## Analytics Events
Track:
- cta_click
- whatsapp_click
- contact_form_submit
- book_call_submit
- resource_download
- product_view
- checkout_start
- order_created
- download_click

## CTA Data Attributes
```blade
<a data-event="cta_click" data-label="hero_book_call">
    Book a Free Strategy Call
</a>
```

## SEO Rules
- Use clean slugs.
- Avoid duplicate titles.
- Add image alt text.
- Link related services/packages/posts.
- Compress images.
- Use pagination.
