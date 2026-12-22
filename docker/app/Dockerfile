
# ==========================================
# Node.js Stage
# ==========================================
FROM node:22-bookworm-slim AS node

# ==========================================
# PHP Stage
# ==========================================
FROM php:8.5-fpm-bookworm

# Mirrors
ARG APT_MIRROR_MAIN="http://linux-mirror.liara.ir/repository/debian/ "
ARG APT_MIRROR_SECURITY="http://linux-mirror.liara.ir/repository/debian-security/"
ARG COMPOSER_REPO_URL="https://package-mirror.liara.ir/repository/composer/"

# Configure APT repositories
RUN rm -f /etc/apt/sources.list.d/* /etc/apt/sources.list && \
    echo "deb ${APT_MIRROR_MAIN}/ bookworm main non-free-firmware" > /etc/apt/sources.list && \
    echo "deb ${APT_MIRROR_MAIN}/ bookworm-updates main non-free-firmware" >> /etc/apt/sources.list && \
    echo "deb ${APT_MIRROR_SECURITY}/ bookworm-security main non-free-firmware" >> /etc/apt/sources.list

# Install system dependencies
RUN apt-get update \
    -o Acquire::Retries=5 \
    -o Acquire::http::Timeout=30 \
    -o Acquire::https::Timeout=30 && \
    apt-get install -y --no-install-recommends \
    -o Acquire::Retries=5 \
    bash \
    curl \
    ca-certificates \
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

# ==========================================
# Node.js 22 from official image
# ==========================================
COPY --from=node /usr/local/ /usr/local/

RUN node --version && npm --version

# ==========================================
# PHP Extensions
# ==========================================

# GD configuration
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

# Install only the extensions that need to be compiled
RUN docker-php-ext-install -j"$(nproc)" \
    pdo_pgsql \
    pgsql \
    pdo_mysql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    zip



# ==========================================
# Composer
# ==========================================

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configure Composer repository
RUN composer config --global repo.packagist composer "${COMPOSER_REPO_URL}" && \
    composer config --global secure-http false

# ==========================================
# Application
# ==========================================

WORKDIR /var/www/public

CMD ["php-fpm"]