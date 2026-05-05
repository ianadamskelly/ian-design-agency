# 08 — Tech Stack and Architecture

## Recommended Stack

### Backend
- Laravel 13
- PHP 8.3+
- MySQL or MariaDB
- Laravel queues for emails and background tasks
- Laravel scheduler for follow-ups and maintenance tasks

### Admin Panel
- Filament 5.x
- Livewire 4 compatibility through Filament v5
- Role-based admin access

### Frontend
Recommended first version:
- Laravel Blade
- Tailwind CSS
- Alpine.js for light interactivity
- Vite build pipeline

Optional later:
- Livewire components for interactive forms, filters, and dashboards
- Inertia/Vue only if the public site needs SPA-like behavior

## Why This Stack
This stack is practical for the project because:
- It fits the user's existing Laravel experience
- It can run on cPanel/VPS
- It supports fast admin panel creation
- It is maintainable
- It works well for content, CRM, shop, and business operations
- It avoids overengineering the first version

## High-Level Architecture

```text
Browser
  ↓
Laravel Routes
  ↓
Controllers / Livewire Components
  ↓
Services / Actions
  ↓
Models / Repositories
  ↓
MySQL Database

Admin:
Filament Panel → Resources → Models → Database

Frontend:
Blade Views → Tailwind Components → Forms → Controllers → CRM/Orders
```

## Application Layers

### 1. Routes
Separate public, admin, and authenticated routes.

Suggested route files:
- `routes/web.php`
- `routes/admin.php` if needed
- `routes/auth.php`
- `routes/api.php` only when necessary

### 2. Controllers
Use controllers for public pages:
- HomeController
- ServiceController
- PackageController
- CaseStudyController
- ProductController
- BlogController
- ContactController
- ResourceController
- CheckoutController

### 3. Models
Use Eloquent models:
- User
- Lead
- LeadNote
- Service
- ServiceDeliverable
- Package
- PackageItem
- CaseStudy
- Testimonial
- Product
- ProductCategory
- ProductFile
- Customer
- Order
- OrderItem
- Download
- Post
- BlogCategory
- Tag
- FreeResource
- ResourceDownload
- Faq
- MediaItem
- Setting
- Page
- Project

### 4. Services / Actions
Use service classes or action classes for business logic:
- CreateLeadAction
- ConvertLeadToCustomerAction
- CreateOrderAction
- MarkOrderAsPaidAction
- GenerateDownloadLinkAction
- SendLeadMagnetEmailAction
- SubmitContactFormAction
- TrackConversionEventAction

### 5. Filament Resources
Create admin resources:
- LeadResource
- ServiceResource
- PackageResource
- CaseStudyResource
- ProductResource
- OrderResource
- CustomerResource
- PostResource
- TestimonialResource
- FreeResourceResource
- PageResource
- SettingResource
- MediaItemResource

## Recommended Packages

### Core Laravel
- Laravel Breeze or Laravel built-in starter for admin authentication
- Laravel Sanctum only if API/client portal becomes necessary
- Laravel Cashier only if Stripe subscription billing is needed later

### Admin
- Filament 5.x
- Spatie Laravel Permission for roles and permissions if needed

### Media
- Spatie Laravel Media Library, or a custom simple media table for version 1

### SEO
- Custom SEO fields on models
- Optional: `artesaos/seotools` or custom Blade SEO components

### Forms
- Native Laravel validation
- Filament form components in admin
- Blade components for public forms

### Payments
Version 1:
- Manual payment confirmation
- Local mobile money instructions

Later payment automation:
- Flutterwave
- Stripe if needed
- PayPal if needed
- Local gateway if available

### Email
- Laravel Mail
- SMTP provider
- Queue emails for reliability

### Analytics
- Google Analytics or privacy-friendly alternative
- Event tracking for CTAs, downloads, checkout, and form submissions

## Frontend Structure

Suggested folders:

```text
resources/
├── views/
│   ├── layouts/
│   ├── components/
│   ├── pages/
│   ├── services/
│   ├── packages/
│   ├── case-studies/
│   ├── products/
│   ├── blog/
│   ├── resources/
│   └── legal/
│
├── css/
│   └── app.css
│
└── js/
    └── app.js
```

## Component System

Create Blade components:
- `x-layout`
- `x-header`
- `x-footer`
- `x-button`
- `x-section`
- `x-card`
- `x-service-card`
- `x-package-card`
- `x-case-study-card`
- `x-product-card`
- `x-testimonial-card`
- `x-faq`
- `x-cta-section`
- `x-lead-form`
- `x-seo`

## Admin URL
Use:
```text
/admin
```

or:
```text
/panel
```

Recommended:
```text
/admin
```

## Authentication
Version 1:
- Admin login only
- No public user accounts unless needed for product download access

Phase 2 platform expansion:
- Customer/member accounts
- Client portal
- Saved orders and downloads
- Project status and delivery files
- Support requests
- Membership access
- Template library access
- Course progress
- Referral attribution
- AI tool outputs

## File Storage

### Public Files
Use:
- `storage/app/public`
- symbolic link with `php artisan storage:link`

### Private Product Files
Use private disk:
- `storage/app/private/products`

Downloads should be served through signed URLs or token-based download routes.

## Security Principles
- Validate all public forms
- Protect admin routes
- Use CSRF protection
- Use signed URLs for downloads
- Avoid storing plain payment data
- Hash passwords
- Limit file upload types
- Use role permissions in admin
- Log important business actions

## Performance Principles
- Cache settings
- Cache navigation
- Optimize images
- Use pagination
- Use eager loading
- Queue emails
- Avoid loading all products/posts at once
- Use indexes on searchable fields

## Deployment Options

### Option 1: cPanel
Good for first version if hosting supports:
- PHP 8.3+
- Composer
- MySQL
- Node/Vite build locally or on server
- Storage link
- Queue cron

### Option 2: VPS / Coolify
Better for long-term control:
- Nginx
- PHP-FPM
- MySQL/PostgreSQL
- Redis
- Queue worker
- Scheduled tasks
- Backups
- Deploy from Git

## Recommended First Deployment
Use VPS/Coolify if available. Use cPanel only if speed and simplicity matter more than control.

## Environment Variables

Required:
```env
APP_NAME="Ian Design Agency"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=

DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"

FILESYSTEM_DISK=local

ADMIN_EMAIL=
WHATSAPP_NUMBER=
GOOGLE_ANALYTICS_ID=
```

Future:
```env
FLUTTERWAVE_PUBLIC_KEY=
FLUTTERWAVE_SECRET_KEY=
STRIPE_KEY=
STRIPE_SECRET=
MPESA_CONSUMER_KEY=
MPESA_CONSUMER_SECRET=
```

## Development Workflow

### Branches
- `main` — production
- `develop` — active development
- `feature/...` — specific features
- `fix/...` — bug fixes

### Commit Style
Use clear commits:
- `feat: add lead capture form`
- `fix: correct product download token`
- `refactor: simplify service card component`
- `docs: update database schema`

## Testing
Use:
- PHPUnit/Pest for backend logic
- Feature tests for forms and checkout
- Browser/manual testing for UI
- Admin CRUD tests for important resources

Test flows:
- Contact form submission
- Lead magnet download
- Product purchase
- Admin creates package
- Admin publishes blog post
- Download token works
- Invalid download token fails
- Form validation works

## Version 1 Build Recommendation
Build in this order:
1. Laravel installation and auth
2. Filament admin
3. Core models/migrations
4. Public layout/components
5. Homepage
6. Services/packages
7. Leads/contact forms
8. Case studies/testimonials
9. Blog
10. Products/orders/downloads
11. Free resources
12. SEO and analytics
13. Testing and deployment
