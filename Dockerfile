# Image untuk hosting (Railway). PHP 8.3 + Apache, database SQLite.
FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql

# Apache hanya boleh memuat satu MPM (prefork untuk mod_php)
RUN rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.* \
    && a2enmod mpm_prefork rewrite headers

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/kost-eka.ini
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo 'Listen ${PORT}' > /etc/apache2/ports.conf

WORKDIR /var/www/html

# Install dependency dulu (lebih cepat saat build ulang jika composer.lock tidak berubah)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

COPY . .
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views \
        storage/logs storage/app/private bootstrap/cache \
    && composer dump-autoload --no-dev --optimize --no-interaction \
    && sed -i 's/\r$//' docker/start.sh \
    && chmod +x docker/start.sh

# Nilai default; bisa ditimpa lewat menu Variables di Railway
ENV PORT=8080 \
    APP_NAME="Kost Eka" \
    APP_ENV=production \
    APP_DEBUG=false \
    APP_LOCALE=id \
    APP_FALLBACK_LOCALE=id \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/www/html/storage/database.sqlite \
    SESSION_DRIVER=database \
    SESSION_LIFETIME=120 \
    SESSION_SECURE_COOKIE=true \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    FILESYSTEM_DISK=local

EXPOSE 8080
CMD ["docker/start.sh"]
