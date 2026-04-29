# 10 — Products, Orders, and Downloads

## Version 1 Rule
Use single-product checkout and manual payment confirmation first.

Do not build a full cart or payment gateway in version 1.

## Flow
```text
Product page
↓
Checkout page
↓
Customer details
↓
Pending order created
↓
Payment instructions shown
↓
Admin confirms payment
↓
Download token generated
↓
Customer downloads file
```

## Product Page
Show:
- title
- preview
- category
- price
- description
- what is included
- who it is for
- how to use
- CTA
- customization upsell

## CreateOrderAction
Responsibilities:
- Find/create customer
- Create order
- Create order item
- Mark payment pending
- Create/update product buyer lead

## MarkOrderAsPaidAction
Responsibilities:
- payment_status = paid
- paid_at = now
- fulfillment_status = fulfilled
- generate download links
- send email

## GenerateDownloadLinkAction
Responsibilities:
- Generate secure token
- Link to order, customer, product file
- Set expiry/download limit if needed

## Download Security
Store paid files privately:
```text
storage/app/private/products
```

Never expose direct URLs.

## DownloadController
Logic:
1. Find token.
2. Abort if invalid.
3. Abort if order not paid.
4. Abort if expired.
5. Abort if limit reached.
6. Increment download count.
7. Stream private file.

## Manual Payment Instructions
Store in settings:
```text
payments.manual_instructions
```

## Admin Order Actions
- Mark paid
- Mark refunded
- Resend download link
