FROM php:8.5-apache

# Install PHP extensions & tools
RUN apt-get update && apt-get install -y \
    git unzip zip curl \
    libonig-dev libzip-dev \
    nodejs npm \
    && docker-php-ext-install pdo pdo_mysql mbstring zip \
    && a2enmod rewrite

# Buat user non-root laravel
ARG UID=1000
ARG GID=1000
RUN groupadd -g ${GID} laravel \
    && useradd -u ${UID} -g laravel -m laravel

# Set working directory
WORKDIR /var/www/html

# Install Composer di home user laravel
USER laravel
RUN mkdir -p /home/laravel/bin /home/laravel/.composer/cache
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/home/laravel/bin --filename=composer
ENV PATH="/home/laravel/bin:${PATH}"
