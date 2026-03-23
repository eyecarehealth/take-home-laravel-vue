FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql && \
    docker-php-ext-enable pdo_mysql

RUN a2enmod rewrite
