# Email Marketing Queue Deployment

## Requirements
- Run the latest migrations.
- Configure SMTP in Admin -> Configuration -> Company Setup.
- Use a persistent database queue. Do not use the sync queue for bulk email.
- Only customers who explicitly opted in are eligible.

## Environment
Set this in the production .env file:

```env
QUEUE_CONNECTION=database
```

The application's existing core migration creates the `jobs` and `failed_jobs` tables. The email queue uses the `emails` queue name.

## Deploy
```bash
cd ~/public_html
git pull origin release-1
php artisan optimize:clear
php artisan migrate --force
php artisan queue:restart
```

## Start worker (manual smoke test)
Run this in a separate SSH terminal and keep it open:

```bash
cd ~/public_html
php artisan queue:work database --queue=emails,default --sleep=3 --tries=3 --timeout=60
```

Send a small test campaign to opted-in test accounts. Check Admin -> Email Marketing for queued, sent and failed counts. Check failed jobs with:

```bash
php artisan queue:failed
```

Retry failed jobs only after resolving SMTP or network errors:

```bash
php artisan queue:retry all
```

## Production worker
For production, configure Supervisor or a systemd service to keep the worker running and restart it after deployments. Do not rely on a manually opened SSH session. On cPanel/shared hosting without a persistent worker, use the automated cron runner documented in [CPANEL_CRON_QUEUE_SETUP.md](CPANEL_CRON_QUEUE_SETUP.md). Example Supervisor program (adjust the PHP and project paths to the hosting account):

```ini
[program:resellnom-email-worker]
process_name=%(program_name)s_%(process_num)02d
command=/usr/local/bin/php /home/billingresellnom/public_html/artisan queue:work database --queue=emails,default --sleep=3 --tries=3 --timeout=60
directory=/home/billingresellnom/public_html
autostart=true
autorestart=true
user=billingresellnom
numprocs=1
redirect_stderr=true
stdout_logfile=/home/billingresellnom/logs/email-worker.log
stopwaitsecs=70
```

Confirm the actual PHP CLI path with `which php`. On shared hosting without Supervisor/systemd access, use the hosting provider's supported daemon/cron facility; a once-per-minute cron invoking `queue:work --stop-when-empty` can be used as a limited fallback, but continuous Supervisor is preferred.

## Behaviour
- Campaign recipients are snapshotted when the campaign is queued.
- Every recipient is re-checked for active status, client/reseller role and current opt-in immediately before sending.
- Unsubscribing prevents any not-yet-sent queued message from being delivered.
- Each recipient is tracked as queued, sent, failed or skipped.
- The campaign page shows progress. Failed jobs can be retried after fixing the underlying delivery issue.
- Send test email before any real campaign. Follow applicable email marketing laws and include a valid sender identity and unsubscribe method.
