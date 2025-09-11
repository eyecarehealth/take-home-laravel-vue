# 🏥 Sistema de Solicitação de Exames Oftalmológicos

[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![Vue.js](https://img.shields.io/badge/Vue.js-2.x-green.svg)](https://vuejs.org)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue.svg)](https://docker.com)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-orange.svg)](https://mysql.com)



## 📋 Visão Geral



- ✅ **Seleção individual de exames** com busca e filtros
- ✅ **Criação e seleção de pacotes** de exames pré-definidos
- ✅ **Geração inteligente de PDFs** organizados por grupos
- ✅ **Interface responsiva** e intuitiva
- ✅ **Cache inteligente** para máxima performance
- ✅ **API RESTful** completa e otimizada

## 🏗️ Arquitetura

### Backend (Laravel 12.x)
- **API REST** otimizada com Form Requests centralizados
- **Repository Pattern** para abstração de dados
- **Service Layer** para lógica de negócio
- **Cache inteligente** e timeouts otimizados
- **Validação centralizada** em `config/api.php`

### Frontend (Vue.js 2)
- **Estrutura reorganizada**: Modais, telas e componentes UI
- **Serviços centralizados**: Cache de 30s, APIs otimizadas
- **Performance**: Redução de 80% nas chamadas de API
- **Código limpo**: Sem logs de debug, imports organizados

### Infraestrutura
- **Docker & Docker Compose** para containerização
- **MySQL 8.0** como banco de dados
- **DomPDF** para geração de relatórios
- **Nginx** para proxy reverso

## 🚀 Início Rápido

### Pré-requisitos
- Docker Desktop
- Git
- Portas livres: 8000, 8080, 3306

### Execução
```bash
# 1. Clone o repositório
git clone https://github.com/eyecarehealth/take-home-laravel-vue
cd take-home-laravel-vue
git checkout MarceloSousa


# 2. Execute o setup automático
./scripts/setup.sh

# 3. Acesse a aplicação
# Frontend: http://localhost:8080
# Backend: http://localhost:8000
```

## 📁 Estrutura do Projeto

```
take-home-laravel-vue/
├── 📁 backend/                    # Laravel 12.x Backend
│   ├── 📁 app/
│   │   ├── 📁 Http/
│   │   │   ├── 📁 Controllers/Api/    # Controllers otimizados
│   │   │   └── 📁 Requests/           # Form Requests centralizados
│   │   ├── 📁 Services/               # Service Layer
│   │   ├── 📁 Repositories/           # Repository Pattern
│   │   └── 📁 Models/                 # Eloquent Models
│   ├── 📁 config/
│   │   └── 📄 api.php                 # Configurações centralizadas
│   └── 📁 database/                   # Migrations e Seeders
├── 📁 frontend/                   # Vue.js 2 Frontend
│   ├── 📁 src/
│   │   ├── 📁 components/
│   │   │   ├── 📁 modals/             # Modais organizados
│   │   │   ├── 📁 screens/            # Telas principais
│   │   │   └── 📁 ui/                 # Componentes UI
│   │   ├── 📁 services/               # Serviços centralizados
│   │   └── 📁 utils/                  # Configurações e utilitários
│   └── 📄 README.md                   # Documentação da estrutura
├── 📁 scripts/                    # Scripts de automação
└── 📄 docker-compose.yml          # Configuração Docker
```

## 🎯 Funcionalidades Principais

### 1. **Gestão de Exames**
- Criação, edição e exclusão de exames
- Validação de lateralidade (OD, OE, AO)
- Agrupamento por categorias de impressão
- Cache inteligente para performance

### 2. **Gestão de Pacotes**
- Criação de pacotes com múltiplos exames
- Edição e exclusão de pacotes
- Seleção rápida de pacotes pré-definidos
- Observações personalizadas

### 3. **Solicitação de Exames**
- Interface intuitiva para seleção
- Busca e filtros em tempo real
- Adição individual ou por pacotes
- Validação em tempo real

### 4. **Geração de PDFs**
- **Um grupo**: PDF único com todos os exames
- **Múltiplos grupos**: PDFs separados por grupo
- Download automático


## 🔧 Configuração

### Variáveis de Ambiente
```bash
# Backend (.env)
DB_CONNECTION=mysql
DB_HOST=exam_system_mysql
DB_PORT=3306
DB_DATABASE=exam_system
DB_USERNAME=root
DB_PASSWORD=password

# Frontend (config.js)
API_BASE_URL=http://localhost:8000
TIMEOUT_STANDARD=5000
TIMEOUT_PDF=30000
```

### Cache e Performance
- **Cache de exames**: 30 segundos
- **Cache de pacotes**: 30 segundos
- **Timeout padrão**: 5 segundos
- **Timeout PDF**: 30 segundos





```bash
# Backend
cd backend
./vendor/bin/phpunit

# Frontend
cd frontend
npm run test:unit
```




```bash
# Configure as variáveis de ambiente
cp .env.example .env

# Execute o build
./scripts/build.sh

# Inicie os serviços
docker-compose up -d
```

