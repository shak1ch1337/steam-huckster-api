FROM php:8.4-apache

# Установка расширений PHP
RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    mariadb-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd \
    && docker-php-ext-install pdo_mysql zip

# Установка расширений intl
RUN apt-get install -y libicu-dev
RUN docker-php-ext-configure intl
RUN docker-php-ext-install intl

# Установка Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Установка Node.js и npm (если необходимо для assets)
RUN apt-get install -y nodejs npm

# Установка xdebug
RUN pecl install xdebug
RUN docker-php-ext-enable xdebug

# Настройка Apache
RUN a2enmod rewrite

# Установка рабочей директории
WORKDIR /var/www/html

# Копирование конфигурации Apache
#COPY ./docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf

# Очистка кэша apt
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

EXPOSE 80
