FROM php:8.2-fpm-bookworm

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates \
        curl \
        libgmp-dev \
        libonig-dev \
        libxml2-dev \
        libyaml-dev \
        libzip-dev \
        nginx \
        supervisor \
        unzip \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        gmp \
        mbstring \
        pdo_mysql \
        xml \
        zip \
    && pecl install redis yaml \
    && docker-php-ext-enable redis yaml opcache \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
COPY app ./app
COPY config ./config
COPY db ./db
COPY public ./public
COPY resources ./resources
COPY src ./src
COPY storage ./storage
COPY xcat ./xcat
COPY deploy/la-preview/render-config.php \
     deploy/la-preview/wait-for-db.php \
     deploy/la-preview/database-initialized.php \
     deploy/la-preview/admin-exists.php \
     ./deploy/la-preview/

RUN composer install \
        --no-dev \
        --prefer-dist \
        --no-interaction \
        --no-progress \
        --optimize-autoloader \
    && rm -rf /root/.composer/cache

COPY deploy/la-preview/nginx/default.conf /etc/nginx/conf.d/default.conf
RUN rm -f /etc/nginx/sites-enabled/default
COPY deploy/la-preview/php.ini /usr/local/etc/php/conf.d/99-sspanel.ini
COPY deploy/la-preview/supervisord.conf /etc/supervisor/conf.d/sspanel.conf
COPY deploy/la-preview/entrypoint.sh /usr/local/bin/sspanel-entrypoint
COPY deploy/la-preview/render-config.php /usr/local/bin/sspanel-render-config.php

RUN chmod +x /usr/local/bin/sspanel-entrypoint \
    && chown -R www-data:www-data /var/www/html/storage

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/sspanel-entrypoint"]
