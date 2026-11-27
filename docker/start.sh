#!/bin/sh
# Dijalankan setiap container start di Railway.
set -e
cd /var/www/html

# Folder storage berada di Volume Railway (data permanen), jadi struktur folder dibuat di sini
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views \
    storage/logs storage/app/private

# APP_KEY: pakai variabel Railway jika diisi, kalau tidak buat sekali lalu simpan di volume
if [ -z "$APP_KEY" ]; then
    if [ ! -s storage/.app_key ]; then
        php -r 'echo "base64:".base64_encode(random_bytes(32));' > storage/.app_key
    fi
    APP_KEY="$(cat storage/.app_key)"
    export APP_KEY
fi

# Database SQLite: buat file + isi data awal hanya saat pertama kali
DB_FILE="${DB_DATABASE:-/var/www/html/storage/database.sqlite}"
BARU=0
if [ ! -f "$DB_FILE" ]; then
    touch "$DB_FILE"
    BARU=1
fi

php artisan migrate --force
if [ "$BARU" = "1" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

# Pastikan hanya satu MPM Apache yang aktif (mencegah error "More than one MPM loaded" di Railway)
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
[ -e /etc/apache2/mods-enabled/mpm_prefork.load ] || a2enmod -q mpm_prefork

exec apache2-foreground
