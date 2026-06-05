# Fone Ninja ERP — Sistema de Gestão de Estoque

ERP de estoque desenvolvido com **Laravel 12** (backend API) e **Vue 3 + TypeScript** (frontend desacoplado), containerizado com Docker.

---

## Estrutura do Projeto

```
fone-ninja/
├── docker-compose.yml
├── backend/              ← API REST (Laravel 12 + PHP 8.4)
│   ├── Dockerfile
│   ├── app/
│   │   ├── Enums/
│   │   ├── Exceptions/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/
│   │   │   ├── Requests/Api/
│   │   │   └── Resources/
│   │   ├── Models/
│   │   ├── Providers/
│   │   ├── Repositories/
│   │   │   └── Contracts/
│   │   └── Services/
│   └── tests/
│       └── Feature/Api/
└── frontend/             ← SPA (Vue 3 + TypeScript + Tailwind CSS)
    ├── Dockerfile
    └── src/
        ├── composables/
        ├── router/
        ├── services/
        ├── types/
        ├── components/
        └── views/
```

---

## Backend — Destaques Arquiteturais

- **Repository Pattern** com interfaces (`Contracts`) e implementações concretas, vinculadas via injeção de dependência no `AppServiceProvider`
- **80% Eloquent ORM** para operações padrão + **20% SQL nativo** (via `DB::select`) em queries agregadas — demonstrando versatilidade em ambas as abordagens
- **Tipagem estrita** em todos os arquivos PHP com `declare(strict_types=1)`
- **Enums PHP 8.1+** para status de venda (`SaleStatusEnum`)
- **Form Requests** para validação e autorização por endpoint
- **API Resources** com `@mixin` para tipagem dos objetos
- **Semântica REST** completa: `201 Created`, `200 OK`, `204 No Content`, `422 Unprocessable Entity`, `404 Not Found`
- **Transações de banco** (`DB::transaction`) para garantir consistência em compras e vendas
- **Cálculo de custo médio ponderado** encapsulado diretamente no Model `Product`
- **Snapshot de custo** armazenado por item de venda para histórico fiel de lucro

### Endpoints disponíveis

| Método | Endpoint                        | Descrição                               |
|--------|---------------------------------|-----------------------------------------|
| GET    | `/api/produtos`                 | Lista todos os produtos                 |
| POST   | `/api/produtos`                 | Cadastra novo produto                   |
| GET    | `/api/compras`                  | Lista histórico de compras              |
| POST   | `/api/compras`                  | Registra compra (atualiza custo médio)  |
| GET    | `/api/vendas`                   | Lista histórico de vendas               |
| POST   | `/api/vendas`                   | Registra venda (valida estoque)         |
| PATCH  | `/api/vendas/{id}/cancelar`     | Cancela venda e reverte estoque         |

---

## Testes Automatizados

Cobertura com **29 testes de feature** (PHPUnit), todos passando com SQLite in-memory:

```
Tests\Feature\Api\ProductTest     — 7 testes
Tests\Feature\Api\PurchaseTest    — 8 testes
Tests\Feature\Api\SaleTest        — 12 testes
```

Para rodar os testes:

```bash
cd backend
php artisan test
```

---

## Frontend

- **Vue 3** com Composition API e `<script setup>`
- **TypeScript** strict em todos os arquivos
- **Tailwind CSS v4** para estilização
- **Vue Router 4** com lazy-loading por rota
- **Axios** com interceptors e camada de serviço isolada
- Composables `useNotification` e `useApiError` para feedback ao usuário
- Prévia de **total e lucro estimado** em tempo real antes de confirmar vendas
- Listagem completa de compras e vendas com histórico detalhado por item

---

## Como subir com Docker

```bash
# Clone o repositório
git clone <url-do-repositorio>
cd fone-ninja

# Sobe todos os serviços
docker compose up --build
```

Após o build:

| Serviço   | URL                          |
|-----------|------------------------------|
| Frontend  | http://localhost:3000        |
| Backend   | http://localhost:8000/api    |
| MySQL     | localhost:3306               |

> **Nota:** Na primeira inicialização, o backend aguarda o MySQL estar disponível e executa as migrations automaticamente.

---

## Requisitos (desenvolvimento local)

- PHP 8.4+
- Composer 2
- Node.js 20+
- MySQL 8.0 (ou Docker)
