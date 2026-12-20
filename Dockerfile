FROM php:8.2-apache

RUN docker-php-ext-install mysqli
RUN a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./

RUN composer install --no-dev --optimize-autoloader \
    && test -f vendor/autoload.php \
    && echo "COMPOSER AUTOLOAD SUCCESS"

COPY . /var/www/html

RUN test -f /var/www/html/vendor/autoload.php \
    && echo "VENDOR DIRECTORY VERIFIED"

COPY start-apache.sh /usr/local/bin/start-apache
RUN chmod +x /usr/local/bin/start-apache

EXPOSE 3000

CMD ["/usr/local/bin/start-apache"]