FROM php:8.4-cli-alpine

WORKDIR /var/www/html

# Instala as dependências necessárias
RUN apk add --no-cache \
    mariadb-client \
    mariadb-dev

# Instala as extensões PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Limpa o cache
RUN rm -rf /tmp/* /var/cache/apk/*
