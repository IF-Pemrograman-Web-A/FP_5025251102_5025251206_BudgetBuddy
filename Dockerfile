FROM php:8.2-apache

RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
RUN a2enmod rewrite

WORKDIR /var/www/html

COPY . /var/www/html

COPY start-apache.sh /usr/local/bin/start-apache
RUN chmod +x /usr/local/bin/start-apache

EXPOSE 3000

CMD ["/usr/local/bin/start-apache"]