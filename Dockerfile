FROM php:8.2-apache

RUN docker-php-ext-install mysqli
RUN a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html

RUN echo "=== ROOT DIRECTORY ===" \
    && ls -la /var/www/html \
    && echo "=== INDEX FILES ===" \
    && find /var/www/html -name "index.php" -o -name "index.html"

COPY start-apache.sh /usr/local/bin/start-apache
RUN chmod +x /usr/local/bin/start-apache

EXPOSE 3000

CMD ["/usr/local/bin/start-apache"]