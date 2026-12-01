FROM composer:2 AS composer
FROM php:8.3-apache
WORKDIR /var/www/app
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install pdo_mysql
COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY docker/site.conf /etc/apache2/sites-available/000-default.conf
RUN sed -i "s/^Listen 80$/# Port configuré dans le site/" /etc/apache2/ports.conf
COPY --chown=www-data:www-data . .
ENV APACHE_RUN_DIR=/tmp APACHE_LOCK_DIR=/tmp APACHE_PID_FILE=/tmp/apache2.pid
RUN chown www-data:www-data /var/www/app
ENV COMPOSER_HOME=/tmp/composer
USER www-data
RUN composer install --no-interaction --prefer-dist
EXPOSE 8080
