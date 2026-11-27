#!/bin/sh
# Deploy runner for the IDCloudHost shared-hosting account.
# GitHub Actions uploads core.tar.gz, public.tar.gz and deploy.flag via FTPS.
# This script runs from cron, extracts the artifact, installs dependencies and
# warms Laravel caches without requiring SSH.
set -u

ROOT=/home/sistemja
APP=$ROOT/laravel_app
PUB=$ROOT/public_html
DEPLOY=$ROOT/deploy
FLAG=$DEPLOY/deploy.flag
STATUS=$DEPLOY/deploy.status
LOG=$DEPLOY/deploy.log
LOCK=$ROOT/.deploy-runner.lock
PHP=/opt/cpanel/ea-php84/root/usr/bin/php
COMPOSER=$ROOT/composer.phar

[ -f "$FLAG" ] || exit 0

exec 9>"$LOCK"
flock -n 9 || exit 0

SHA=$(tr -d '\r\n' < "$FLAG")
[ -n "$SHA" ] || SHA=unknown
echo "=== DEPLOY START $SHA $(date -u +%Y-%m-%dT%H:%M:%SZ) ===" >> "$LOG"

if [ ! -d "$APP" ]; then
    echo "FAILED $SHA app-missing $(date -u +%Y-%m-%dT%H:%M:%SZ)" > "$STATUS"
    rm -f "$FLAG"
    exit 1
fi

cd "$APP" || exit 1

finish() {
    code=$1
    if [ "$code" -eq 0 ]; then
        echo "SUCCESS $SHA $(date -u +%Y-%m-%dT%H:%M:%SZ)" > "$STATUS"
    else
        echo "FAILED $SHA $(date -u +%Y-%m-%dT%H:%M:%SZ)" > "$STATUS"
    fi
    "$PHP" artisan up >> "$LOG" 2>&1 || true
    # Never leave the site in maintenance mode if artisan up could not boot.
    rm -f "$APP/storage/framework/maintenance.php"
    rm -f "$FLAG"
    exit "$code"
}

"$PHP" artisan down --retry=60 >> "$LOG" 2>&1 || true

# Keep a small code snapshot of the previous release for manual rollback.
ROLLBACK="$DEPLOY/rollback-pre-$SHA-$(date -u +%Y%m%d%H%M%S).tar.gz"
if tar czf "$ROLLBACK" --exclude='bootstrap/cache/*' \
    -C "$APP" app bootstrap config database resources routes artisan composer.json composer.lock >> "$LOG" 2>&1; then
    ls -1t "$DEPLOY"/rollback-pre-*.tar.gz 2>/dev/null | tail -n +4 | xargs -r rm -f
fi

if [ ! -f "$DEPLOY/core.tar.gz" ]; then
    echo "Core archive missing" >> "$LOG"
    finish 1
fi

if ! tar xzf "$DEPLOY/core.tar.gz" -C "$APP" >> "$LOG" 2>&1; then
    echo "Core extraction failed" >> "$LOG"
    finish 1
fi

if [ ! -f "$DEPLOY/public.tar.gz" ]; then
    echo "Public archive missing" >> "$LOG"
    finish 1
fi

if ! tar xzf "$DEPLOY/public.tar.gz" -C "$PUB" >> "$LOG" 2>&1; then
    echo "Public extraction failed" >> "$LOG"
    finish 1
fi

if [ ! -f "$COMPOSER" ]; then
    echo "Composer not found at $COMPOSER" >> "$LOG"
    finish 1
fi

if ! "$PHP" "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction >> "$LOG" 2>&1; then
    echo "Composer install failed" >> "$LOG"
    finish 1
fi

# Best-effort safety snapshot; do not block a deploy if R2 is unavailable.
"$PHP" artisan db:backup-r2 --source=manual >> "$LOG" 2>&1 || echo "WARN database backup failed" >> "$LOG"

if ! "$PHP" artisan migrate --force >> "$LOG" 2>&1; then
    echo "Migration failed" >> "$LOG"
    finish 1
fi

if ! "$PHP" artisan config:cache >> "$LOG" 2>&1; then
    echo "Config cache failed" >> "$LOG"
    finish 1
fi

if ! "$PHP" artisan view:cache >> "$LOG" 2>&1; then
    echo "View cache failed" >> "$LOG"
    finish 1
fi

"$PHP" artisan queue:restart >> "$LOG" 2>&1 || true
chmod -R 775 "$APP/storage" "$APP/bootstrap/cache" >> "$LOG" 2>&1 || true

rm -f "$DEPLOY/core.tar.gz" "$DEPLOY/public.tar.gz"
echo "=== DEPLOY SUCCESS $SHA $(date -u +%Y-%m-%dT%H:%M:%SZ) ===" >> "$LOG"
finish 0
