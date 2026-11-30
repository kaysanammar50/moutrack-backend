#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Railway's dynamic $PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure runtime storage directories exist (important when mounting a Railway Volume at /var/www/html/storage/app/public)
mkdir -p /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs

# Restore Firebase Admin SDK credentials from Railway env var if provided.
# Prefer FIREBASE_CREDENTIALS_JSON (raw JSON) to avoid base64 paste issues.
if [ -n "${FIREBASE_CREDENTIALS_JSON:-}" ]; then
    printf '%s' "${FIREBASE_CREDENTIALS_JSON}" > /var/www/html/storage/firebase-adminsdk.json
    chmod 640 /var/www/html/storage/firebase-adminsdk.json
    echo "Firebase credentials restored from FIREBASE_CREDENTIALS_JSON"
elif [ -n "${FIREBASE_CREDENTIALS_BASE64:-}" ]; then
    # Strip whitespace/newlines; do not crash the container on bad input
    if printf '%s' "${FIREBASE_CREDENTIALS_BASE64}" | tr -d '[:space:]' | base64 -d > /var/www/html/storage/firebase-adminsdk.json 2>/dev/null; then
        chmod 640 /var/www/html/storage/firebase-adminsdk.json
        echo "Firebase credentials restored from FIREBASE_CREDENTIALS_BASE64"
    else
        rm -f /var/www/html/storage/firebase-adminsdk.json
        echo "Warning: FIREBASE_CREDENTIALS_BASE64 is invalid (base64 decode failed); push notifications disabled"
    fi
fi

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Create public/storage symlink if missing
if [ ! -L /var/www/html/public/storage ]; then
    php artisan storage:link || true
fi

# Cache config/views in production (route:cache skipped because web.php uses route closures)
if [ "${APP_ENV}" = "production" ]; then
    php artisan config:cache || true
    php artisan view:cache || true
fi

# Run migrations automatically unless explicitly disabled
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force || echo "Warning: migration failed or DB not ready yet"
fi

exec apache2-foreground
