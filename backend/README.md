# Backend - Los Hermanos

API REST desenvolvida com Laravel 12.

## Configuração Inicial

1. Instalar dependências:
```bash
composer install
```

2. Configurar ambiente:
```bash
cp .env.example .env
php artisan key:generate
```

3. Executar migrations:
```bash
php artisan migrate
```

4. Criar usuário admin:
```bash
php artisan db:seed --class=AdminUserSeeder
```

5. Iniciar servidor:
```bash
php artisan serve
```

## Estrutura de Diretórios

```
app/
├── Actions/          # Lógica de negócio
│   ├── Auth/
│   └── User/
├── Http/
│   ├── Controllers/  # Endpoints da API
│   ├── Middleware/   # Middlewares customizados
│   └── Requests/     # Validação de dados
├── Models/           # Modelos Eloquent
├── Repositories/     # Camada de acesso a dados
└── Services/         # Serviços compartilhados
```

## Padrão de Arquitetura

O projeto segue o padrão **Request → Controller → Action → Repository → Model**:

- **Request**: Valida dados de entrada
- **Controller**: Recebe requisição HTTP e retorna resposta
- **Action**: Contém lógica de negócio específica
- **Repository**: Abstrai acesso ao banco de dados
- **Model**: Define estrutura e relacionamentos

## Endpoints Principais

### Autenticação
- `POST /api/auth/login` - Login
- `POST /api/auth/register` - Registro
- `POST /api/auth/logout` - Logout
- `GET /api/auth/me` - Usuário atual

### Recursos
- `/api/users` - Usuários
- `/api/fuels` - Combustíveis
- `/api/pumps` - Bombas
- `/api/sales` - Vendas

## Credenciais Padrão

- Email: `admin@loshermanos.com`
- Senha: `password123`
