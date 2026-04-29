# 09 — Admin and Business Workflows

## Purpose
This document explains how the website should support daily business operations.

The goal is to avoid building a pretty website that does not help manage leads, sales, clients, content, and products.

## Workflow 1: New Lead

### Trigger
A visitor submits:
- Contact form
- Book a call form
- Free resource form
- Product enquiry form
- WhatsApp CTA event manually logged later

### System Action
Create lead record with:
- Name
- Email
- Phone
- Source
- Service interest
- Message
- Status: New
- Source URL
- Created date

### Admin Action
1. Review lead
2. Change status to Contacted
3. Add note
4. Qualify lead
5. Send quote/proposal
6. Mark Won or Lost
7. If won, create project or customer

## Workflow 2: Free Resource Download

### Trigger
Visitor downloads a checklist/guide.

### System Action
1. Create or update lead
2. Create resource download record
3. Send download email
4. Redirect to thank-you page
5. Show related service CTA

### Follow-up
Manual or automated sequence:
- Day 1: Deliver resource
- Day 2: Explain common mistakes
- Day 3: Share case study
- Day 4: Offer template/product
- Day 7: Invite strategy call

## Workflow 3: Digital Product Purchase

### Trigger
Visitor buys a digital product.

### System Action
1. Create customer
2. Create order
3. Create order items
4. Mark payment status
5. Generate download tokens
6. Send confirmation email
7. Show thank-you page

### Upsell
After purchase:
- Offer customization
- Offer related service
- Offer monthly support
- Offer bundle

## Workflow 4: Service Package Enquiry

### Trigger
Visitor clicks Request Quote or Book a Call from a package page.

### System Action
Create lead with:
- Source: package page
- Interested package
- Service category

### Admin Action
1. Review package interest
2. Contact client
3. Clarify project scope
4. Send proposal
5. Convert to project if accepted

## Workflow 5: Case Study Creation

### Trigger
A client project is completed.

### Admin Action
Create case study:
- Client type
- Problem
- Solution
- Deliverables
- Result
- Images/mockups
- Related service
- Related package

### Repurpose Into
- Blog post
- Social media post
- Before/after graphic
- Testimonial request
- Product/template idea
- Sales page proof section

## Workflow 6: Retainer Conversion

### Trigger
After project delivery.

### Admin Action
Offer monthly support:
- Design retainer
- Website maintenance
- School marketing support
- AI workflow support

### Retainer Status
Client can be marked:
- One-time client
- Active retainer
- Retainer paused
- Retainer ended

## Workflow 7: Content Publishing

### Blog Post Flow
1. Draft post
2. Assign category
3. Add SEO title and meta description
4. Add featured image
5. Add internal links
6. Add CTA
7. Publish
8. Share on social media

### Content Rule
Every blog post must connect to:
- One service
- One package
- One product
- One lead magnet

## Workflow 8: Product Creation

### Product Source
Products should come from:
- Repeated client work
- Common requests
- Templates used internally
- Frequently asked questions
- School marketing assets
- Brand guidelines
- Campaign calendars

### Product Creation Steps
1. Identify repeated need
2. Create reusable template/resource
3. Prepare preview images
4. Write product description
5. Upload files
6. Add usage instructions
7. Add service upsell
8. Publish
9. Promote through blog/social/email

## Workflow 9: Monthly Review

Every month, review:
- Number of leads
- Best lead sources
- Most visited pages
- Best converting CTAs
- Product sales
- Service enquiries
- Retainer clients
- Blog performance
- Free resource downloads
- Lost lead reasons

## Workflow 10: Lead Status Definitions

### New
Lead submitted but not reviewed.

### Contacted
Admin has reached out.

### Qualified
Lead has a real need, budget, and timeline.

### Proposal Sent
A quote or proposal has been sent.

### Won
Lead became a paying client.

### Lost
Lead did not convert.

### Follow Up Later
Lead is not ready now.

### Product Buyer
Lead bought a digital product.

### Retainer Client
Lead/client moved into recurring support.

## Workflow 11: Admin Dashboard Priority Metrics

Show:
- New leads this week
- Leads by status
- Leads by source
- Orders this month
- Revenue this month
- Top products
- Top package enquiries
- Upcoming follow-ups
- Recent resource downloads

## Workflow 12: Manual Payment Workflow

If using manual payment first:

1. Customer places order.
2. Order status becomes pending.
3. Customer receives payment instructions.
4. Admin confirms payment.
5. Admin marks order as paid.
6. System sends download link.

## Workflow 13: Support Workflow

For version 1:
- Support through email/WhatsApp

For version 2:
- Add support tickets
- Add client portal
- Add project communication

## Workflow 14: Project Delivery Workflow

For each won client:
1. Create project
2. Record package/service
3. Add deadline
4. Add notes
5. Upload final files or delivery links
6. Request testimonial
7. Create case study
8. Offer retainer

## Workflow 15: Regeneration Workflow

Every completed project must produce:

1. Client result
2. Testimonial request
3. Case study
4. Social media post
5. Blog post idea
6. Template/product idea
7. Retainer offer
8. Referral request

This is the core business regeneration system.
