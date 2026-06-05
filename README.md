# Fone Ninja ERP — Sistema de Gestão de Estoque

ERP de estoque desenvolvido com **Laravel 12** (backend API) e **Vue 3 + TypeScript** (frontend desacoplado), containerizado com Docker.

Algumas considerações...

- Como não foi especificado no teste, tomei a liberdade de optar pela versão 12 do laravel e 3 do Vue de acordo com o rumo da 1º entrevista;
- Em relação a arquitetura tb não teve requisitos, então fiz uso nativo do Laravel apenas incluindo 2 camadas a mais, repositories e services para demonstrar uso de algumas boas práticas como SOLID e uso correto da orientação a objetos
- As imagens docker não estão otimizadas, como é apenas um teste, foi tudo usado apenas a nível de desenvolvimento;
- Como não foi especificado nenhuma regra para o uso do ORM arquitetura, foi realizado 80% das consultas direto pelo querybuilder mas deixei 20% feitas com queries nativas para demonstrar versatilidade entre ambas as abordagens;
- Casos de testes não foram solicitados, porém em um desenvolvimento de alto nível isso é inegociável, nem precisa de requisitos;
- Também como o teste foi apenas avaliativo, não foram feitas otimizações no backend nem configurações extras.
- Frontend tbém não foi usado nenhum tipo de configurações extras pelo msm motivo a cima.
- Front apenas foi usado tailwind para uma visibilidade mais amigável, porém nada de muitas configurações extras.
- Optei por Javascript para acompanhar a tipagem forte do backend e manter um padrão.

**OBS...**

<img width="770" height="344" alt="Captura de tela 2026-06-04 144100" src="https://github.com/user-attachments/assets/88e2d55b-ed19-4b2f-a25b-d3087537dc6f" />

A imagem a cima não é um erro de fato, isso vai ocorrer apenas pq o serviço do MySQL ainda n está disponível!

<img width="521" height="413" alt="Captura de tela 2026-06-04 144140" src="https://github.com/user-attachments/assets/76af2d84-2c98-4047-b96d-1851fd6b3826" />

Após toda disponibilidade dos serviços, tudo funcionará bem...

<img width="650" height="310" alt="Captura de tela 2026-06-04 144336" src="https://github.com/user-attachments/assets/3c397d38-a032-48c3-8f2d-af4b0bb6f4c7" />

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

Segue evidências...

<img width="1006" height="579" alt="Captura de tela 2026-06-04 160718" src="https://github.com/user-attachments/assets/5a6813c7-cfca-4848-8dad-4589189bb1bd" />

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
git clone https://github.com/BrianXJ6/fone-ninha-erp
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

> **Nota:** Na primeira inicialização, o backend aguarda o MySQL estar disponível e executa as migrations automaticamente, favor aguardar o processo.

---

## Requisitos (desenvolvimento local)

- PHP 8.4+
- Composer 2
- Node.js 20+
- MySQL 8.0 (ou Docker)
