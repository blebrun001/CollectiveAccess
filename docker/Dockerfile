FROM composer:2 AS composer
FROM php:8.4-apache-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        ghostscript \
        graphicsmagick \
        fonts-dejavu-core \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libgmp-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        libmagickwand-dev \
        libonig-dev \
        libpng-dev \
        libxml2-dev \
        libzip-dev \
        libimage-exiftool-perl \
        mediainfo \
        poppler-utils \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        curl \
        gd \
        gmp \
        intl \
        mbstring \
        mysqli \
        opcache \
        simplexml \
        zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY providence/ /var/www/html/
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY docker/setup.php /var/www/html/setup.php
COPY docker/providence-media-security.conf /etc/apache2/conf-enabled/archiphes-media-security.conf
COPY docker/setup-access-review.php /var/www/html/support/bin/setup-access-review.php
COPY docker/seed-archiphes.php /var/www/html/support/bin/seed-archiphes.php
COPY docker/setup-scanner-field.php /var/www/html/support/bin/setup-scanner-field.php
COPY docker/migrate-keyword-fields.php /var/www/html/support/bin/migrate-keyword-fields.php
COPY docker/import-arxiu.php /var/www/html/support/bin/import-arxiu.php
COPY docker/php.ini /usr/local/etc/php/conf.d/collectiveaccess.ini

WORKDIR /var/www/html

RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader \
    && mkdir -p app/tmp app/log app/fonts media import uploads \
    && chown -R www-data:www-data \
        app/tmp \
        app/log \
        app/fonts \
        media \
        uploads \
        vendor/ezyang/htmlpurifier/library/HTMLPurifier/DefinitionCache
