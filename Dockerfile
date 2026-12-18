FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev \
        zip \
        unzip \
        libpng-dev \
        libjpeg62-turbo-dev \
        libonig-dev \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_mysql \
        mysqli \
        mbstring \
        exif \
        gd \
    && a2enmod rewrite \
    && rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf \
    && ln -sf /etc/apache2/mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load \
    && ln -sf /etc/apache2/mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf \
    && rm -rf /var/lib/apt/lists/*

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf "<Directory %s>\n\tOptions Indexes FollowSymLinks\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n" "$APACHE_DOCUMENT_ROOT" > /etc/apache2/conf-available/override.conf \
    && a2enconf override

WORKDIR /var/www/html

COPY . /var/www/html

RUN if [ ! -f /var/www/html/app/config/config.php ] && [ -f /var/www/html/app/config/config.example.php ]; then \
        cp /var/www/html/app/config/config.example.php /var/www/html/app/config/config.php; \
    fi \
    && mkdir -p /var/www/html/public/uploads /var/www/html/backups \
    && chown -R www-data:www-data /var/www/html/public/uploads /var/www/html/backups

EXPOSE 80

CMD rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf \
    && ln -sf /etc/apache2/mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load \
    && ln -sf /etc/apache2/mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf \
    && chown -R www-data:www-data /var/www/html/public/uploads /var/www/html/backups 2>/dev/null || true \
    && exec apache2-foreground