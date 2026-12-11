#!/usr/bin/env bash
set -Eeuo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$APP_DIR"

# Override PHP_BIN in the cron environment if your host uses a different PHP 8.3 CLI.
PHP_BIN="${PHP_BIN:-}"
if [[ -z "$PHP_BIN" ]]; then
    if command -v ea-php83 >/dev/null 2>&1; then
        PHP_BIN="$(command -v ea-php83)"
    elif command -v php >/dev/null 2>&1; then
        PHP_BIN="$(command -v php)"
    else
        echo "PHP CLI not found. Set PHP_BIN to your PHP 8.3 executable." >&2
        exit 1
    fi
fi

if ! command -v flock >/dev/null 2>&1; then
    echo "flock is required to prevent overlapping cron workers." >&2
    exit 1
fi

mkdir -p storage/framework/cache storage/logs
LOCK_FILE="$APP_DIR/storage/framework/cache/email-queue-cron.lock"

# Cron runs once per minute. Process queued mail for at most 50 seconds,
# leaving time for this process to exit before the next scheduled run.
flock -n "$LOCK_FILE" "$PHP_BIN" artisan queue:work database \
    --queue=emails,default \
    --stop-when-empty \
    --max-time=50 \
    --sleep=2 \
    --tries=3 \
    --timeout=45
