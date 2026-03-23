#!/bin/bash
set -e

[ ! -f .env ] && cp .env.example .env

sed -i 's/DB_HOST=127.0.0.1/DB_HOST=db/g' .env
sed -i 's/DB_USERNAME=root/DB_USERNAME=sail/g' .env
sed -i 's/DB_PASSWORD=/DB_PASSWORD=password/g' .env
sed -i 's/DB_DATABASE=laravel/DB_DATABASE=eyecarehealth/g' .env

sudo docker compose up -d --build

sudo chmod -R 777 storage bootstrap/cache
sudo chown -R $USER:$USER .

sudo docker compose exec -T app composer install

sudo docker compose exec -T app php artisan key:generate

sudo docker compose exec -T app npm install
sudo docker compose exec -T app npm run dev
