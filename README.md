# Sistema de Gestão de Posto de Combustível "Los Hermanos"

Sistema web completo para gestão de posto de combustível desenvolvido com Laravel (backend) e React (frontend).

## Estrutura do Projeto

```
los-hermanos/
├── backend/          # API Laravel
└── frontend/         # Aplicação React
```

## Backend (Laravel)

### Tecnologias
- Laravel 12
- Laravel Sanctum (Autenticação)
- SQLite (Desenvolvimento)

### Arquitetura
O backend segue o padrão **Request, Controller, Actions, Repository, Model**:

- **Models**: Entidades do banco de dados com relacionamentos
- **Repositories**: Camada de acesso a dados
- **Actions**: Lógica de negócio
- **Controllers**: Endpoints da API
- **Requests**: Validação de dados de entrada
- **Services**: Serviços compartilhados (StockService, AuditLogService, SaleService)

### Migrations Criadas
- ✅ users (com role e status)
- ✅ audit_logs
- ✅ fuels
- ✅ fuel_prices
- ✅ stocks
- ✅ stock_movements
- ✅ pumps
- ✅ customers
- ✅ suppliers
- ✅ sales
- ✅ purchases
- ✅ cash_registers
- ✅ financial_movements

### Models Implementados
- ✅ User (com HasApiTokens)
- ✅ Fuel
- ✅ FuelPrice
- ✅ Pump
- ✅ Sale
- ✅ Stock
- ✅ StockMovement
- ✅ Customer
- ✅ Supplier
- ✅ Purchase
- ✅ CashRegister
- ✅ FinancialMovement
- ✅ AuditLog

### Controllers Implementados
- ✅ AuthController (login, logout, register, me)
- ✅ UserController (CRUD completo)
- ✅ FuelController (CRUD básico)
- ✅ PumpController (CRUD básico)
- ✅ SaleController (CRUD básico)

### Services Implementados
- ✅ AuditLogService (registro de auditoria)
- ✅ StockService (gestão de estoque)
- ✅ SaleService (lógica de vendas)

### Rotas da API

#### Autenticação
- `POST /api/auth/login` - Login
- `POST /api/auth/register` - Registro
- `POST /api/auth/logout` - Logout (protegida)
- `GET /api/auth/me` - Usuário atual (protegida)

#### Usuários
- `GET /api/users` - Listar usuários
- `POST /api/users` - Criar usuário
- `GET /api/users/{id}` - Detalhes do usuário
- `PUT /api/users/{id}` - Atualizar usuário
- `DELETE /api/users/{id}` - Deletar usuário

#### Combustíveis
- `GET /api/fuels` - Listar combustíveis
- `POST /api/fuels` - Criar combustível
- `GET /api/fuels/{id}` - Detalhes do combustível
- `PUT /api/fuels/{id}` - Atualizar combustível
- `DELETE /api/fuels/{id}` - Deletar combustível

#### Bombas
- `GET /api/pumps` - Listar bombas
- `POST /api/pumps` - Criar bomba
- `GET /api/pumps/{id}` - Detalhes da bomba
- `PUT /api/pumps/{id}` - Atualizar bomba
- `DELETE /api/pumps/{id}` - Deletar bomba

#### Vendas
- `GET /api/sales` - Listar vendas (com filtros)
- `POST /api/sales` - Registrar venda
- `GET /api/sales/{id}` - Detalhes da venda

### Usuário Admin Padrão
- Email: `admin@loshermanos.com`
- Senha: `password123`
- Role: `admin`

## Frontend (React)

### Status
Estrutura básica criada. Implementação pendente.

### Próximos Passos
1. Configurar React Router
2. Configurar Axios para comunicação com API
3. Configurar Redux Toolkit para gerenciamento de estado
4. Configurar Tailwind CSS
5. Criar componentes de autenticação
6. Criar componentes dos módulos principais

## Como Executar

### Backend
```bash
cd backend
composer install
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
php artisan serve
```

### Frontend
```bash
cd frontend
npm install
npm start
```

## Padrão de Desenvolvimento

### Backend
1. **Request**: Validação de dados de entrada
2. **Controller**: Recebe requisição e chama Action
3. **Action**: Executa lógica de negócio usando Repository
4. **Repository**: Acessa dados através do Model
5. **Model**: Define estrutura e relacionamentos

### Exemplo de Fluxo
```
Request → Controller → Action → Repository → Model
                              ↓
                          Service (se necessário)
```

## Funcionalidades Implementadas

### ✅ Completas
- Sistema de autenticação (login, logout, register)
- Gestão de usuários (CRUD completo)
- Gestão de combustíveis (CRUD básico)
- Gestão de bombas (CRUD básico)
- Gestão de vendas (criação com cálculo automático)
- Sistema de auditoria (logs de ações)
- Gestão de estoque (atualização automática)

### 🚧 Parciais
- Gestão financeira (estrutura criada, endpoints pendentes)
- Gestão de clientes (model criado, endpoints pendentes)
- Gestão de fornecedores (model criado, endpoints pendentes)
- Relatórios (estrutura criada, implementação pendente)

### ⏳ Pendentes
- Frontend completo
- Exportação PDF/Excel
- Dashboard com gráficos
- Testes automatizados
- Documentação completa da API

## Notas de Desenvolvimento

- O sistema está configurado para SQLite em desenvolvimento
- Para produção, alterar para MySQL/PostgreSQL no `.env`
- Todas as rotas de API (exceto login/register) requerem autenticação via Sanctum
- O middleware de permissões está criado mas não totalmente implementado em todas as rotas
- Os relacionamentos polimórficos estão configurados para StockMovement e FinancialMovement

