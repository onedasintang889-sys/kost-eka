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

# SQLite: pastikan file database ada. MySQL: dilewati (database disediakan Railway).
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-/var/www/html/storage/database.sqlite}"
    [ -f "$DB_FILE" ] || touch "$DB_FILE"
fi

php artisan migrate --force
# Isi akun admin, pengaturan, dan kamar contoh hanya jika database masih kosong
php artisan kost:siapkan

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

# Pastikan hanya satu MPM Apache yang aktif (mencegah error "More than one MPM loaded" di Railway)
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
[ -e /etc/apache2/mods-enabled/mpm_prefork.load ] || a2enmod -q mpm_prefork

exec apache2-foreground
