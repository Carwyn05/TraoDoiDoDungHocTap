
FROM php:8.2-apache

# 1. Cài đặt thư viện hệ thống và PHP extensions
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
    && rm -rf /var/lib/apt/lists/*

# 2. Cấu hình Apache MPM
# Chỉ sử dụng mpm_prefork để tránh lỗi More than one MPM loaded
RUN a2dismod mpm_event mpm_worker || true

RUN a2enmod mpm_prefork rewrite

# 3. Cấu hình Document Root
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf "<Directory %s>\n\tOptions Indexes FollowSymLinks\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n" "$APACHE_DOCUMENT_ROOT" > /etc/apache2/conf-available/override.conf \
    && a2enconf override

# 4. Thiết lập thư mục làm việc
WORKDIR /var/www/html

# 5. Sao chép mã nguồn
COPY . /var/www/html

# 6. Khởi tạo cấu hình ứng dụng
RUN if [ ! -f /var/www/html/app/config/config.php ] && [ -f /var/www/html/app/config/config.example.php ]; then \
        cp /var/www/html/app/config/config.example.php /var/www/html/app/config/config.php; \
    fi

# 7. Tạo thư mục uploads và backups
RUN mkdir -p /var/www/html/public/uploads /var/www/html/backups \
    && chown -R www-data:www-data \
        /var/www/html/public/uploads \
        /var/www/html/backups

# 8. Kiểm tra cấu hình Apache khi build
RUN apache2ctl configtest

# 9. Mở cổng HTTP
EXPOSE 80
