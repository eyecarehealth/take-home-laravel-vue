```md
## Preparar ambiente

```bash
cd backend
cp .env.example .env
cd ..
```

## Subir containers

```bash
docker compose up -d --build
```

## Configurar Laravel

Entrar no container:
```bash
docker exec -it laravel_app bash
```

Dentro:
```bash
composer install
php artisan key:generate
php artisan migrate
```

garantir permissoes de escrita:
```
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```
## URLs

- Frontend: http://localhost:8080
- API: http://localhost:8080

## Testes

rodar os testes: 

php artisan test 

ou dentro do container

docker exec -it laravel_app php artisan test
```

O projeto foi desenvolvido utilizando Laravel 12 e Vue 2, justamente para apresentar conhecimento dos frameworks e da minha solução.

O modelo de arquitetura escolhido foi Service Layer para trabalhar neste projeto, com o objetivo de apresentar a parte de arquitetura e facilitar os testes, sem estender muito o CRUD da solução, conforme ocorre em outras arquiteturas, e sem desestruturar os arquivos do Laravel com overengineering, mantendo algo simples.

Pensei em uma solução reduzida do sistema atual para o teste, e não em um sistema completo. Portanto, optei por uma solução mais simples, com menos arquivos e com uma arquitetura mais enxuta, para facilitar a leitura e o entendimento do código.

Controller  -> Service (que contém a regra de negócio) -> Repository (camada de acesso a dados) → Model (relacionamentos e consultas)

Nota: Os grupos foram implementados como ENUM, pois o domínio define valores fixos. Em um cenário de maior escalabilidade, poderiam ser modelados como uma entidade própria.

```
