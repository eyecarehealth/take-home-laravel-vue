# Eyecare Exams Request – Guia do Projeto

## Visão geral

Aplicação full-stack para gerenciamento de solicitações de exames oftalmológicos.
- **Backend:** Laravel 12 (API REST) com geração de PDF (DOMPDF) e testes feature/unit.
- **Frontend:** Vue 2 SPA consumindo a API, com state store reativo e UI inspirada nos mockups.
- **Infra:** Docker Compose (Laravel + Nginx + MySQL + build Vue estático).

Principais recursos:
1. CRUD de exames e pacotes com máscaras e validações.
2. Solicitação médica com inclusão de exames/pacotes, edição inline e agrupamento por grupo/página.
3. Exportação PDF respeitando regras de grupos/pacotes (um PDF, múltiplas páginas quando necessário).
4. Testes automatizados (Laravel feature/unit).

---

## Estrutura do repositório
```
├─ laravel/               # API Laravel 12
│  ├─ app/
│  ├─ database/           # migrations, seeders, factories
│  ├─ routes/api.php      # Rotas REST /api/v1
│  ├─ tests/              # Feature + Unit Tests
│  ├─ Dockerfile          # PHP-FPM build
│  └─ docker/             # Entrypoint + nginx config
├─ vue2/                  # SPA Vue 2
│  ├─ src/
│  │  ├─ components/
│  │  ├─ store/requestStore.js
│  │  ├─ directives/mask.js
│  │  └─ views/ExamRequestView.vue
│  └─ Dockerfile          # Build para nginx
├─ docker-compose.yml
└─ DOCS.md (este arquivo)
```

---

## Pré-requisitos manuais (opcional)
- PHP 8.2+, Composer 2+
- Node 18+, npm 9+
- MySQL 8+

### Backend
```bash
cd laravel
cp .env.example .env
# ajuste DB_* se necessário (padrão: localhost, database eyecare)
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=0.0.0.0 --port=8000
```

### Frontend
```bash
cd vue2
npm install
npm run serve
```
SPA disponível em http://localhost:5173 (por padrão) consumindo API em http://localhost:8000.

---

## Executando com Docker (recomendado)
Requisitos: Docker 24+, Docker Compose plugin.

```bash
cp laravel/.env.example laravel/.env
# (opcional) ajustar variáveis de ambiente

docker compose up -d --build
```

> ℹ️ **Aviso conhecido**: Docker Compose v2 ignora o atributo `version`. Se surgir o aviso `the attribute 'version' is obsolete`, pode ignorar ou remover a linha `version:` do `docker-compose.yml` sem impacto.

Serviços expostos:
- API Laravel via nginx: http://localhost:8000
- SPA Vue (build estático): http://localhost:8080
- MySQL: localhost:33060 (usuário e senha `eyecare` / `secret`)

Comandos úteis:
```bash
# rodar migrations/seeders (caso entrypoint não execute)
docker compose exec app php artisan migrate --seed

# rodar testes backend
docker compose exec app php artisan test

# rebuild frontend
docker compose exec frontend sh -c "npm install && npm run build"

# derrubar a stack
docker compose down
```

---

## Endpoints principais (prefixo `/api/v1`)
| Método | Rota                                      | Descrição                          |
| ------ | ----------------------------------------- | ---------------------------------- |
| GET    | `/exams`                                  | Lista exames (`?q=` busca opcional)
| POST   | `/exams`                                  | Cria exame                         |
| PUT    | `/exams/{exam}`                           | Atualiza exame                     |
| DELETE | `/exams/{exam}`                           | Remove exame                       |
| GET    | `/exam-packages`                          | Lista pacotes (com itens)          |
| POST   | `/exam-packages`                          | Cria pacote                        |
| GET    | `/exam-requests`                          | Lista solicitações                 |
| POST   | `/exam-requests`                          | Cria solicitação                   |
| PUT    | `/exam-requests/{id}`                     | Atualiza dados gerais              |
| POST   | `/exam-requests/{id}/items`               | Adiciona exame avulso              |
| POST   | `/exam-requests/{id}/packages/{package}`  | Adiciona pacote inteiro            |
| DELETE | `/exam-requests/{id}/items/{item}`        | Remove item                        |
| GET    | `/exam-requests/{id}/pdf`                 | Gera PDF agrupado                  |

Todos os endpoints retornam JSON (exceto `/pdf`, que faz download de `application/pdf`).

---

## Testes
Backend: `php artisan test` (ou `docker compose exec app php artisan test`).

Cobertura:
- `tests/Feature/ExamApiTest.php`: CRUD de exames.
- `tests/Feature/ExamPackageApiTest.php`: fluxo de pacotes.
- `tests/Feature/ExamRequestApiTest.php`: criação, adição de itens/pacotes, PDF.
- `tests/Unit/ExamRequestPrintServiceTest.php`: agrupamento por grupo/pacote.

---

## Decisões técnicas
- **DTO + Service Layer** para separar controllers de regra de negócio.
- **RequestStore (`Vue.observable`)**: estado centralizado sem Vuex, com notificações, masks e manipulação local.
- **Máscaras customizadas** (`v-mask` caseira) para CPF/CRM sem dependências externas.
- **PDF**: DOMPDF renderizando Blade (`resources/views/pdf/exam-request.blade.php`) seguindo regras de grupos/pacotes.
- **Notificações e skeletons** no frontend para UX fluida e feedbacks rápidos.
- **Docker Compose** com entrypoint automatizando `key:generate` e migrations em ambientes não-prod.

---

## Próximos passos sugeridos
- Adicionar testes de interface (Cypress/Playwright) para validar a SPA.
- Expandir máscaras (telefone, CEP) conforme necessidade real.
- Configurar pipelines CI/CD executando `composer install`, `npm build`, `php artisan test` e `docker compose build`.
