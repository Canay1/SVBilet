FROM php:8.1-apache

RUN apt-get update && \
    apt-get install -y libsqlite3-dev && \
    docker-php-ext-install pdo pdo_sqlite

WORKDIR /var/www/html

COPY public/ /var/www/html/
COPY assets/ /var/www/html/assets/
COPY vendor/ /var/www/html/vendor/
COPY db/ /var/www/db/
COPY uploads/ /var/www/html/uploads/


RUN chown -R www-data:www-data /var/www/db/database.sqlite && \
    chown -R www-data:www-data /var/www/html/uploads && \
    a2enmod rewrite

EXPOSE 80