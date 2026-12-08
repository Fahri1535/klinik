#!/bin/sh
set -e

export PORT="${PORT:-10000}"
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/http.d/default.conf

cd /var/www/html

php artisan config:cache
php artisan view:cache
php artisan migrate --force

# Isi/sinkronkan akun demo + data contoh. Set RUN_SEED=false setelah deploy pertama.
if [ "${RUN_SEED:-true}" = "true" ]; then
    php artisan db:seed --class=DemoDataSeeder --force
fi

chown -R www-data:www-data storage bootstrap/cache public/uploads

exec supervisord -c /etc/supervisord.conf
