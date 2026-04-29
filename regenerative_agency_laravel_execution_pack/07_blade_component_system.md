# 07 — Blade Component System

## Component Folder
```text
resources/views/components/site/
```

## Required Components
- header
- footer
- button
- section
- service-card
- package-card
- case-study-card
- product-card
- testimonial-card
- blog-card
- cta-section
- faq
- lead-form
- input
- textarea
- select
- seo

## Layout
```text
resources/views/layouts/app.blade.php
```

Basic structure:
```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <x-site.seo />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-neutral-900 antialiased">
    <x-site.header />

    <main>
        @yield('content')
    </main>

    <x-site.footer />
</body>
</html>
```

## Design Tokens
Use the brand palette:
```css
--color-primary: #ff5f00;
--color-dark: #171717;
--color-gray-dark: #4D4D4D;
--color-light: #DEDEDE;
--color-cream: #F7F4EF;
--color-border: #E8E3DC;
```

Typography:
- Headings: Sora
- Body: Inter

## Homepage Sections
1. Dark hero
2. Problem section
3. Solution/system section
4. Service cards
5. Featured package
6. Case studies
7. Digital products
8. How it works
9. Testimonials
10. Free resource CTA
11. Final CTA

## Header
Desktop:
- Logo
- Services
- Packages
- Resources
- Case Studies
- About
- Book a Call button

Mobile:
- Logo
- Menu
- Book Call
- WhatsApp

## Button Variants
- primary
- secondary
- dark
- ghost
- whatsapp

## Card Rules
Service card:
- icon
- title
- description
- deliverables
- CTA

Package card:
- title
- best for
- price/quote label
- items
- CTA

Product card:
- preview
- category
- title
- price
- CTA

## Responsive Rules
- Mobile first
- Single column on mobile
- 2 columns on tablet
- 3 columns on desktop
- Buttons must be touch-friendly
- Forms must be easy to complete
