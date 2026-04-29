# 09 — Leads and CRM Workflow

## Lead Sources
- homepage
- contact_page
- book_call
- service_page
- package_page
- free_resource
- product_page
- checkout
- blog
- case_study
- whatsapp
- manual

## Lead Statuses
- new
- contacted
- qualified
- proposal_sent
- won
- lost
- follow_up_later
- product_buyer
- retainer_client

## Contact Form Fields
- name required
- email optional
- phone optional
- organization_name optional
- service_interest optional
- message required

## Book Call Form Fields
- name required
- email required
- phone optional
- organization_name optional
- service_interest required
- budget_range optional
- timeline optional
- message required

## Validation Example
```php
$request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['nullable', 'email', 'max:255'],
    'phone' => ['nullable', 'string', 'max:50'],
    'organization_name' => ['nullable', 'string', 'max:255'],
    'service_interest' => ['nullable', 'string', 'max:255'],
    'message' => ['required', 'string', 'max:5000'],
]);
```

## CreateLeadAction
Create:
```text
app/Actions/CreateLeadAction.php
```

Responsibilities:
- Validate/normalize payload
- Store lead
- Store source
- Store source URL
- Return lead

## Admin Workflow
1. Lead arrives with status `new`.
2. Admin reviews.
3. Admin changes to `contacted`.
4. Admin qualifies.
5. Admin sends proposal.
6. Admin marks `won` or `lost`.
7. If won, create customer/project.
8. Offer retainer after delivery.

## Lead Notes
Every lead should support notes:
- Contacted via WhatsApp.
- Asked for admissions campaign.
- Follow up next week.
- Proposal sent.
- Not ready now.

## Follow-Up
Fields:
- assigned_to
- follow_up_at
- status
- notes

Dashboard should surface upcoming follow-ups.
