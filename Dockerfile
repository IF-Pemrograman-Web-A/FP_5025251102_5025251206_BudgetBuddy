FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    libzip-dev \
    unzip \
    && docker-php-ext-install mysqli zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./

RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader \
    && test -f vendor/autoload.php \
    && echo "COMPOSER AUTOLOAD SUCCESS"

COPY . /var/www/html

RUN test -f /var/www/html/vendor/autoload.php \
    && echo "VENDOR DIRECTORY VERIFIED"

COPY start-apache.sh /usr/local/bin/start-apache
RUN chmod +x /usr/local/bin/start-apache

RUN mkdir -p /var/www/html/uploads/transactions \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 777 /var/www/html/uploads \
    && ls -ld /var/www/html/uploads /var/www/html/uploads/transactions

EXPOSE 3000

CMD ["/usr/local/bin/start-apache"]