# Admin Lifecycle Audit

Last reviewed: 2026-05-01

## Path Reviewed

1. Dashboard overview and urgent-work signals.
2. Lead intake from contact, booking, resource, and checkout flows.
3. Lead ownership, notes, status changes, follow-up scheduling, and reminders.
4. Call booking handling.
5. Customer and project creation from qualified/won leads.
6. Product order review, manual proof confirmation, Sifalopay verification, downloads, and audit history.
7. Content/product/resource management.
8. User roles and resource-level permissions.
9. Settings, email, analytics, and operational readiness.

## Fixed During This Pass

- Added navigation badges for urgent admin work:
  - due lead follow-ups,
  - today’s scheduled calls,
  - overdue projects,
  - payment orders needing action.
- Moved Customers into the CRM navigation group so client records live with leads and projects.
- Added customer record relation managers for Orders and Projects, so admins can see a client’s commercial/delivery history without jumping between index pages.
- Call booking completion now updates the lead as contacted and writes a timeline note.
- Cancelled calls and no-shows now create timeline notes; no-shows also schedule a WhatsApp follow-up for the next day.
- Project lists now sort by due date, include open/overdue filters, and have quick actions for start, waiting on client, delivered, and complete.
- Lead and order lists now default to newest-first sorting.

## Strong Enough For This Phase

- Admins can manage leads from intake through contact, qualification, proposal, won/lost, follow-up, customer conversion, and project creation.
- Lead timeline exists and records important CRM actions.
- Manual payment proof/reference is visible in Orders and can be confirmed by admin.
- Sifalopay can be verified from the order table and by the `payments:verify-sifalopay` command.
- Paid orders create tokenized downloads and email the customer.
- Order status/payment changes are audited.
- Roles separate content, CRM/sales, orders, system settings, and user management.
- User management exists for admins.

## Still Important Before Launch

- Add a production scheduler entry for:
  - `crm:send-follow-up-reminders`,
  - `payments:verify-sifalopay`.
- Configure queues/workers so follow-up emails, download emails, and future newsletter sends are reliable.
- Add real admin operating docs: daily routine, order-clearing checklist, lead follow-up script, and refund/support process.
- Add a richer project delivery workflow if services become a major part of the business: tasks, milestones, files, and client approvals.
- Add admin notifications inside Filament for new leads, submitted manual proofs, due calls, and failed Sifalopay verifications.
- Add export/reporting for orders, leads, newsletter subscribers, and revenue.
- Consider stronger admin security before production: 2FA, password policy, and least-privilege account setup.

## Next Major Phase: Platform Expansion

After the deployed Phase 1 site, the next major phase should add the logged-in platform layer:

- Client portal for orders, downloads, project status, delivery files, and support requests.
- Membership area for gated recurring-value resources.
- Template library with free, purchased, and member-only access rules.
- Course area with courses, modules, lessons, files, and progress tracking.
- Affiliate/referral system with tracked codes, attribution, and manual reward status.
- AI tools dashboard with saved outputs, usage limits, and admin-managed prompt templates.

The detailed plan is in `docs/PHASE_2_PLATFORM_EXPANSION_PLAN.md`.

## Admin Experience Notes

- The admin lifecycle is now workable for a lean launch: leads become customers/projects, orders can be cleared, and downloads can be delivered.
- The dashboard and navigation badges should help admins know what needs attention first.
- The next operational improvement should be scheduler, queue, notifications, and written SOPs.
- The next product/platform improvement should be the Phase 2 expansion layer.
