# 11 — Security, Roles, and Permissions

## Security Goal
Protect the website, admin panel, customer data, downloads, forms, and payment/order information.

## User Roles

### Super Admin
Can access everything:
- Settings
- Users
- Leads
- Orders
- Products
- Pages
- Services
- Blog
- Case studies
- Media
- Reports

### Admin
Can manage business content and leads:
- Leads
- Services
- Packages
- Products
- Orders
- Blog
- Case studies
- Testimonials
- Media

Cannot:
- Delete super admin
- Change critical system settings unless allowed

### Editor
Can manage content:
- Blog posts
- Pages
- Case studies
- Testimonials
- Media

Cannot:
- Manage orders
- Manage leads
- Change settings
- Manage users

### Sales / CRM
Can manage:
- Leads
- Lead notes
- Follow-ups
- Customers

Cannot:
- Edit site content
- Change products
- Manage settings

### Client / Customer / Member
Phase 2 portal role.

Can:
- View downloads
- View project files
- View project status
- View support requests
- View membership resources if access is active
- View purchased/member templates
- View enrolled courses and lesson progress
- View saved AI tool outputs
- Use referral links/codes if approved

Cannot:
- Access admin panel
- Access another customer's records
- Manage other members, referrals, courses, templates, or AI tools

## Permission Groups

### Content Permissions
- view content
- create content
- edit content
- delete content
- publish content

### Lead Permissions
- view leads
- create leads
- edit leads
- delete leads
- export leads
- assign leads

### Product Permissions
- view products
- create products
- edit products
- delete products
- manage product files

### Order Permissions
- view orders
- edit orders
- mark orders paid
- resend downloads
- export orders

### Settings Permissions
- view settings
- edit settings
- manage users
- manage roles

## Admin Security Rules
1. Admin routes must require authentication.
2. Only active users can log in.
3. Use strong passwords.
4. Add 2FA in a later phase.
5. Log important admin actions.
6. Restrict file uploads.
7. Never expose private product files directly.
8. Use signed/tokenized download links.
9. Do not show debug errors in production.
10. Use HTTPS in production.

## Form Security
All public forms must:
- Use CSRF protection
- Validate required fields
- Validate email format
- Sanitize input
- Rate limit submissions
- Protect against spam
- Store source URL
- Avoid accepting dangerous file uploads

## File Upload Rules
Allowed image types:
- jpg
- jpeg
- png
- webp
- svg only if sanitized

Allowed document types:
- pdf
- docx
- zip for product downloads only

Blocked:
- php
- js
- exe
- sh
- bat
- unknown executable files

## Product Download Security
Product files should be stored privately.

Download process:
1. Customer buys product.
2. System generates secure token.
3. Customer accesses download route.
4. Route checks token, expiry, and order status.
5. File is streamed from private storage.

Do not expose direct storage URLs for paid files.

## Payment Security
Version 1 manual payments:
- Do not store sensitive payment credentials.
- Only store payment reference and status.

Future payment gateway:
- Use official SDKs/APIs.
- Do not store card details.
- Verify payment server-side.
- Use webhook signature validation where available.

## Data Privacy
The site may collect:
- Names
- Emails
- Phone numbers
- Organization names
- Enquiry messages
- Purchase information

Privacy policy must explain:
- What data is collected
- Why it is collected
- How it is used
- Who can access it
- How users can request deletion
- How long data is retained

## Data Retention
Suggested:
- Leads: keep unless deleted manually
- Lost leads: review after 12 months
- Orders: keep for accounting
- Form submissions: archive/delete after conversion to lead
- Download tokens: expire after set period or download limit

## Backup Policy
Minimum:
- Daily database backup
- Weekly full file backup
- Backup before major deployment
- Store backups off-server where possible

## Production Settings
Production must have:
```env
APP_ENV=production
APP_DEBUG=false
```

## Audit Log Events
Track:
- User login
- Failed login
- Lead status change
- Order marked paid
- Product file uploaded
- User created/deleted
- Settings changed
- Page published/unpublished

## Common Risks and Mitigation

| Risk | Mitigation |
|---|---|
| Spam form submissions | Rate limiting, honeypot, captcha if needed |
| Product file leakage | Private storage and tokenized downloads |
| Weak admin password | Password policy and future 2FA |
| Accidental content deletion | Soft deletes and backups |
| Payment fraud | Manual verification or webhook verification |
| Broken deployment | Git workflow and staging environment |
| SEO damage | Redirects and clean slugs |
| Data loss | Automated backups |
