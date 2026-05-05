# Queue and Scheduler Runbook

Last updated: 2026-05-01

## What Is Queued

The app uses the database queue by default:

```env
QUEUE_CONNECTION=database
```

Queued work includes:

- Admin lead emails.
- Customer resource delivery emails.
- Customer manual payment instruction emails.
- Customer product download emails.
- Newsletter campaign emails.
- CRM follow-up reminder digests.
- Filament database notifications.

The required queue tables already exist in the migrations: `jobs`, `job_batches`, and `failed_jobs`.

## Scheduled Commands

The scheduler is configured in `bootstrap/app.php`.

Current schedule:

- `payments:verify-sifalopay`: every 5 minutes.
- `crm:send-due-call-notifications --minutes=60`: every 15 minutes.
- `crm:send-follow-up-reminders`: daily at 08:00.
- `newsletter:send-due-campaigns`: every 5 minutes.

## Production Cron

Add one cron entry on the server:

```bash
* * * * * cd /path/to/regenerative-agency && php artisan schedule:run >> /dev/null 2>&1
```

Laravel will decide which scheduled tasks are due.

## Queue Worker

Run a persistent queue worker in production:

```bash
php artisan queue:work database --queue=default --sleep=3 --tries=3 --timeout=90
```

Recommended process manager setup:

- Supervisor on Linux VPS.
- Systemd service if Supervisor is unavailable.
- Hosting provider background worker if using managed hosting.

After deployment, restart workers so they load the new code:

```bash
php artisan queue:restart
```

## Local Development

For local testing, run these in two terminals:

```bash
php artisan schedule:work
php artisan queue:work
```

Or run scheduled commands manually:

```bash
php artisan crm:send-follow-up-reminders
php artisan crm:send-due-call-notifications
php artisan payments:verify-sifalopay
php artisan newsletter:send-due-campaigns
```

## Monitoring

Check failed jobs:

```bash
php artisan queue:failed
```

Retry failed jobs:

```bash
php artisan queue:retry all
```

Clear failed jobs only after review:

```bash
php artisan queue:flush
```

## Launch Checklist

- Confirm `QUEUE_CONNECTION=database` in production.
- Run all migrations.
- Add the cron entry.
- Start a queue worker under a process manager.
- Send a test email with `php artisan mail:test you@example.com`.
- Create a test lead and confirm the admin notification appears.
- Create a test manual order and confirm proof submission creates an admin notification.
- Start a Sifalopay test order and confirm pending verification clears through the scheduled command.
- Create a draft newsletter campaign, send it to a test segment, and confirm the unsubscribe link works.
