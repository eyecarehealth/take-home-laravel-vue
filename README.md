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
```

O projeto foi desenvolvido utilizando Laravel 12 e vue 2 justamente para apresentar conhecimento dos framework e da minha solução.
Modelo de arquitetura escolhida foi Service layer para trabalhar nesse projeto, e apresentar a parte de arquitetura e facilitar os testes, sem extender muito crud da solução, conforme outras arquitetura. Sem, sem desestruturar os arquivos do laravel overenginerring, coisa simples. 

Eu pensei em uma solução reduzida do sistema atual para o teste, e não um sistema completo, então optei por uma solução mais simples, sem muitos arquivos, e com uma arquitetura mais simples, para facilitar a leitura e entendimento do código.

Controller -> Serice (que é a regra de negocio) -> Repository (que é a camada de acesso a dados) -> model (relacionamentos e consultas)

nota: Os grupos foram implementados como ENUM pois o domínio define
valores fixos. Em um cenário de maior escalabilidade poderia
ser modelado como entidade própria.