FROM composer:2 AS composer_bin

FROM php:8.3-apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
ARG BUILD_ENV=production
RUN cp $PHP_INI_DIR/php.ini-$BUILD_ENV $PHP_INI_DIR/php.ini
RUN docker-php-ext-install pdo_mysql
COPY --from=composer_bin /usr/bin/composer /usr/bin/composer
COPY php/php_config.ini $PHP_INI_DIR/conf.d/

WORKDIR /var/www/html

COPY composer.json composer.lock* ./
RUN composer install --no-interaction --no-dev

COPY . .