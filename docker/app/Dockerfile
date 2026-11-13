
FROM php:8.4-fpm-bookworm

# تنظیم مخزن Debian

FROM php:8.4-fpm-bookworm

# تنظیم کامل Mirror لیارا
RUN rm -f /etc/apt/sources.list.d/* \
    /etc/apt/sources.list && \
    echo "deb http://nexus.ir:8081/repository/debian-arvan/ bookworm main non-free-firmware" > /etc/apt/sources.list && \
    echo "deb http://nexus.ir:8081/repository/debian-arvan/ bookworm-updates main non-free-firmware" >> /etc/apt/sources.list && \
    echo "deb http://nexus.ir:8081/repository/debian-security/ bookworm-security main non-free-firmware" >> /etc/apt/sources.list

# آپدیت و نصب وابستگی‌ها
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
    bash \
    curl \
    git \
    unzip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libpq-dev \
    default-mysql-client && \
    rm -rf /var/lib/apt/lists/*
# Install Node.js 22
RUN apt-get update && apt-get install -y curl ca-certificates \
    && curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && node --version \
    && npm --version \
    && rm -rf /var/lib/apt/lists/*
# تنظیم GD
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

# نصب اکستنشن‌های PHP

RUN docker-php-ext-install -j"$(nproc)" \
    pdo_pgsql \
    pgsql \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip \
    intl \
    opcache


# نصب Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# تنظیم مخزن Composer
RUN composer config --global repo.packagist composer \
    http://nexus.ir:8081/repository/composer_runf/ && \
    composer config --global secure-http false

WORKDIR /var/www/public

CMD ["php-fpm"]
