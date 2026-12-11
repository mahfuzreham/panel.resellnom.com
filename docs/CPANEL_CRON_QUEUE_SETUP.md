# ResellNom Email Queue: cPanel Cron Setup

This is the shared-hosting/cPanel fallback for automatically processing queued campaign emails. It starts a short worker every minute, drains available jobs for up to 50 seconds, then exits. A file lock prevents overlapping cron workers. A continuously running Supervisor/systemd worker is still preferable where available.

## 1. Deploy

```bash
cd ~/public_html
git pull origin release-1
php artisan optimize:clear
php artisan migrate --force
chmod 750 bin/cron-queue-worker.sh
mkdir -p storage/framework/cache storage/logs
```

Make sure `.env` contains:

```env
QUEUE_CONNECTION=database
```

The SMTP settings must be saved and tested in Admin -> Configuration -> Company Setup.

## 2. Find PHP CLI

Run:

```bash
which php
php -v
which ea-php83
```

The script prefers `ea-php83` and falls back to `php`. If neither selects the same PHP 8.3 runtime as the website, edit the cron command to set `PHP_BIN=/full/path/to/php83`.

## 3. Add cPanel Cron Job

In cPanel -> Advanced -> Cron Jobs, add this command to run every minute:

```cron
* * * * * /bin/bash /home/billingresellnom/public_html/bin/cron-queue-worker.sh >> /home/billingresellnom/public_html/storage/logs/queue-cron.log 2>&1
```

Select **Once Per Minute** in cPanel's schedule fields. If your account home path differs, replace `/home/billingresellnom` with the real home directory. If cPanel shows a PHP 8.3 binary path, you may explicitly set it:

```cron
* * * * * PHP_BIN=/usr/local/bin/ea-php83 /bin/bash /home/billingresellnom/public_html/bin/cron-queue-worker.sh >> /home/billingresellnom/public_html/storage/logs/queue-cron.log 2>&1
```

## 4. Verify

Queue a small test campaign with opted-in test users. After a minute, inspect:

```bash
tail -n 100 storage/logs/queue-cron.log
php artisan queue:failed
```

The Email Marketing page should show queued count decreasing and sent/failed counts updating. If no output appears in the log, verify the cron entry and its absolute paths in cPanel. Do not send a large campaign until a small test is delivered successfully.

## Notes
- Cron must be enabled by the hosting provider and the account must have permission to run PHP CLI and `flock`.
- The worker runs only when cron invokes it; queued mail may wait up to about one minute before processing.
- It is intentionally limited to 50 seconds per minute to reduce overlap and shared-hosting resource pressure.
- Do not set `QUEUE_CONNECTION=sync`; queued campaigns explicitly reject sync mode.
- Do not expose the queue log or application storage directory through the public web root.
