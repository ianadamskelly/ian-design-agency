# Admin SOPs

Last updated: 2026-05-01

## Daily Lead Review

Do this at the start of each workday and once again near close of business.

1. Open Admin > CRM > Leads.
2. Check the navigation badge and filter by Due follow-up.
3. Assign unowned promising leads to yourself or the right team member.
4. Open each new or due lead and review the timeline.
5. Use the quick actions in this order:
   - Assign to me.
   - Mark contacted after the first WhatsApp/email/call.
   - Mark qualified if the client has a real need, budget, and timeline.
   - Schedule follow-up if the client needs more time.
   - Mark proposal sent after sending pricing/scope.
   - Mark won only after the client confirms they are proceeding.
   - Create customer/project when work should be tracked beyond the enquiry.
6. Add a timeline note for every meaningful conversation.

## Payment Clearing

Use this when a customer buys a digital product.

1. Open Admin > Products > Orders.
2. Use Manual proof submitted for manual payments or Sifalopay needs verification for hosted checkout orders.
3. For manual payments:
   - Open the proof file.
   - Compare order total, payment reference, customer name/email, and receipt details.
   - If valid, use Confirm manual payment.
   - If unclear, contact the customer before marking paid.
4. For Sifalopay:
   - Use Verify Sifalopay if the order is still pending.
   - The scheduled `payments:verify-sifalopay` command should also retry pending orders.
5. After payment is marked paid, confirm the order has download records and the customer email was sent.
6. Use Resend downloads only for paid orders when the customer cannot find the email.

## Refunds

Digital product refunds should be reviewed case by case.

1. Open the order and inspect Audit History.
2. Check whether download links were created and whether files were downloaded.
3. Review the customer’s reason and any support notes.
4. If the refund is approved, process the money outside the app using the original payment channel.
5. Return to the order and use Mark refunded.
6. Add an internal note in the order or customer record describing why the refund was approved.

## Order Support

Use this when a customer says they cannot access a product.

1. Ask for the order number and customer email.
2. Open Admin > Products > Orders and search the order number.
3. If payment is pending, explain that downloads unlock after payment confirmation.
4. If payment is paid:
   - Check whether product files exist.
   - Check download count and expiry.
   - Use Resend downloads if the order has active download records.
5. If files are missing, upload the product file in Admin > Products > Products, then regenerate or resend delivery as needed.
6. If a link expired or hit its limit, review the case before manually issuing a replacement.

## Scheduled Operations

These commands should run in production:

```bash
php artisan crm:send-follow-up-reminders
php artisan crm:send-due-call-notifications
php artisan payments:verify-sifalopay
```

Recommended schedule:

- Follow-up reminders: every morning.
- Due call notifications: every 15 minutes during working hours.
- Sifalopay verification: every 5 minutes.
- Newsletter due campaigns: every 5 minutes.

The app schedule is configured in `bootstrap/app.php`. See `docs/QUEUE_AND_SCHEDULER_RUNBOOK.md` for the production cron and queue worker setup.

## Newsletter Campaigns

Use newsletters only for subscribers who opted in.

1. Open Admin > Marketing > Newsletter Campaigns.
2. Create a draft with a clear subject, preview text, body, and optional CTA.
3. Choose a segment source if the campaign should only go to a specific audience, such as resource downloads or checkout opt-ins.
4. Leave the segment empty only when the message is relevant to all subscribers.
5. Schedule the campaign or use Send now.
6. Every campaign email includes an unsubscribe footer. Do not remove it.
7. After sending, check recipient and sent counts.

## Notification Handling

Filament database notifications appear in the admin panel.

- New lead received: review and assign.
- Manual payment proof submitted: inspect the order and receipt.
- Strategy call due soon: prepare notes and join/contact the client.
- Sifalopay verification needs attention: review the order before releasing downloads.
