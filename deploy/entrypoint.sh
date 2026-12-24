#!/bin/sh
set -eu
case "${APP_KEY}" in
    base64:*) ;;
    *) export APP_KEY="base64:${APP_KEY}" ;;
esac
PORT="${PORT:-8080}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p "$(dirname "$DB_DATABASE")"
    touch "$DB_DATABASE"
    chown www-data:www-data "$(dirname "$DB_DATABASE")" "$DB_DATABASE"
fi
su -s /bin/sh www-data -c "php artisan migrate --force"
if [ "${DEMO_SEED:-false}" = "true" ]; then
    su -s /bin/sh www-data -c "php artisan db:seed --class=DemoSeeder --force"
fi
exec apache2-foreground
