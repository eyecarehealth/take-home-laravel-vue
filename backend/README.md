## Como Rodar o Projeto

### Backend

```bash

cd backend

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate --seed

php artisan serve

```
