#!/bin/bash

# Criar banco e usuário do Laravel antes de iniciar tudo
service mariadb start
mysql -u root -e "CREATE DATABASE IF NOT EXISTS laravel;"
mysql -u root -e "CREATE USER IF NOT EXISTS 'laravel'@'%' IDENTIFIED BY 'laravel';"
mysql -u root -e "GRANT ALL PRIVILEGES ON laravel.* TO 'laravel'@'%'; FLUSH PRIVILEGES;"

# Rodar migrations
php artisan migrate --force || true

# Iniciar Supervisor (que mantém nginx + php-fpm + mariadb rodando)
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
