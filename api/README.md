# Carrinho Compra Simples - API

API REST desenvolvida em Laravel para processamento de checkout com diferentes métodos de pagamento (PIX e Cartão de Crédito), aplicando regras de negócio específicas para cada método.

## 📋 Índice

- [Sobre o Projeto](#sobre-o-projeto)
- [Requisitos](#requisitos)
- [Instalação](#instalação)
- [Estrutura do Projeto](#estrutura-do-projeto)
- [Arquitetura e SOLID](#arquitetura-e-solid)
- [API Endpoints](#api-endpoints)
- [Regras de Negócio](#regras-de-negócio)
- [Testes](#testes)
- [Cobertura de Código](#cobertura-de-código)

## 🎯 Sobre o Projeto

Sistema de checkout desenvolvido em Laravel que processa pagamentos via PIX e Cartão de Crédito, aplicando descontos e juros conforme as regras de negócio estabelecidas. A API segue princípios SOLID e arquitetura em camadas para facilitar manutenção e extensibilidade.

## 📦 Requisitos

- PHP 8.2+
- Composer 2.0+
- Docker e Docker Compose (opcional, mas recomendado)

## 🚀 Instalação

### Com Docker (Recomendado)

```bash
# Construir e iniciar os containers
docker-compose up -d --build

# Instalar dependências
docker exec carrinho-compra-simples-backend composer install

# Executar migrations (se necessário)
docker exec carrinho-compra-simples-backend php artisan migrate
```

### Sem Docker

```bash
# Instalar dependências
composer install

# Configurar ambiente
cp .env.example .env
php artisan key:generate

# Executar migrations
php artisan migrate

# Iniciar servidor de desenvolvimento
php artisan serve
```

A API estará disponível em: `http://localhost:8000`

## 📁 Estrutura do Projeto

```
api/
├── app/
│   ├── Enums/
│   │   └── PaymentMethod.php          # Enum para métodos de pagamento
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php        # Controller base
│   │   │   └── CheckoutController.php # Controller do checkout
│   │   └── Requests/
│   │       └── CheckoutRequest.php    # Validação de requisições
│   ├── Repositories/
│   │   ├── CheckoutRepositoryInterface.php
│   │   └── CheckoutRepository.php     # Camada de persistência
│   └── Services/
│       ├── CheckoutService.php        # Lógica de negócio
│       ├── PaymentCalculatorInterface.php
│       └── PaymentCalculators/
│           ├── PixCalculator.php      # Calculadora PIX
│           └── CreditCardCalculator.php # Calculadora Cartão
├── routes/
│   └── api.php                        # Rotas da API
├── tests/
│   ├── Unit/                          # Testes unitários
│   │   ├── Enums/
│   │   ├── PaymentCalculators/
│   │   └── Services/
│   └── Feature/                       # Testes de integração
│       └── CheckoutControllerTest.php
└── config/
    └── ...                            # Arquivos de configuração
```

## 🏗️ Arquitetura e SOLID

O projeto segue os princípios SOLID com uma arquitetura em camadas:

### Camadas

1. **Controller**: Coordena requisições HTTP (Request/Response)
2. **FormRequest**: Validação de dados de entrada
3. **Service**: Lógica de negócio e orquestração
4. **Repository**: Abstração de persistência de dados
5. **Payment Calculators**: Implementação do Strategy Pattern

### Princípios SOLID Aplicados

#### 1. Single Responsibility Principle (SRP)
- Cada classe tem uma única responsabilidade
- `CheckoutController`: apenas coordena HTTP
- `CheckoutService`: orquestra lógica de negócio
- `PixCalculator` / `CreditCardCalculator`: calculam apenas seus métodos específicos
- `CheckoutRepository`: apenas persistência de dados

#### 2. Open/Closed Principle (OCP)
- Aberto para extensão, fechado para modificação
- Novos métodos de pagamento podem ser adicionados criando novas calculadoras que implementam `PaymentCalculatorInterface`
- Sem necessidade de alterar código existente
- Novas regras de negócio podem ser adicionadas sem modificar calculadoras existentes

#### 3. Liskov Substitution Principle (LSP)
- Qualquer implementação de `PaymentCalculatorInterface` pode substituir outra
- Qualquer implementação de `CheckoutRepositoryInterface` pode substituir outra
- Garante que as substituições não quebram o comportamento esperado

#### 4. Interface Segregation Principle (ISP)
- Interfaces específicas e focadas
- `PaymentCalculatorInterface`: apenas método `calculate()`
- `CheckoutRepositoryInterface`: apenas método `save()`
- Classes não são forçadas a implementar métodos que não usam

#### 5. Dependency Inversion Principle (DIP)
- Dependências de abstrações, não de concretizações
- `CheckoutService` depende de `CheckoutRepositoryInterface`, não de `CheckoutRepository`
- `CheckoutService` depende de `PaymentCalculatorInterface`, não de implementações específicas
- Binding configurado no `AppServiceProvider`

## 🔌 API Endpoints

### Autenticação

#### POST /api/auth/register

Registra um novo usuário.

**Body:**
```json
{
  "name": "João Silva",
  "email": "joao@example.com",
  "password": "senha123",
  "password_confirmation": "senha123"
}
```

**Response (201):**
```json
{
  "message": "Usuário registrado com sucesso.",
  "user": {
    "id": 1,
    "name": "João Silva",
    "email": "joao@example.com"
  },
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
}
```

#### POST /api/auth/login

Realiza login e retorna token de autenticação.

**Body:**
```json
{
  "email": "joao@example.com",
  "password": "senha123"
}
```

**Response (200):**
```json
{
  "message": "Login realizado com sucesso.",
  "user": {
    "id": 1,
    "name": "João Silva",
    "email": "joao@example.com"
  },
  "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
}
```

#### POST /api/auth/logout

Realiza logout do usuário autenticado (requer autenticação).

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "message": "Logout realizado com sucesso."
}
```

#### GET /api/auth/me

Retorna informações do usuário autenticado (requer autenticação).

**Headers:**
```
Authorization: Bearer {token}
```

**Response (200):**
```json
{
  "user": {
    "id": 1,
    "name": "João Silva",
    "email": "joao@example.com"
  }
}
```

### Checkout

#### POST /api/checkout/calculate

Calcula o valor total do checkout aplicando descontos e juros conforme o método de pagamento. **Requer autenticação.**

**URL**: `/api/checkout/calculate`

**Método**: `POST`

**Headers**:
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {token}
```

**Body**:
```json
{
  "produtos": [
    {
      "nome": "Notebook Dell Inspiron 15",
      "valor": 2999.99,
      "quantidade": 1
    },
    {
      "nome": "Mouse Logitech MX Master 3",
      "valor": 89.90,
      "quantidade": 2
    }
  ],
  "metodo_pagamento": "PIX",
  "parcelas": 1
}
```

**Resposta de Sucesso (200)**:
```json
{
  "valor_total": 3048.89
}
```

**Resposta de Erro (422)**:
```json
{
  "error": "Mensagem de erro de validação",
  "errors": {
    "produtos": ["É necessário informar pelo menos um produto."],
    "metodo_pagamento": ["O método de pagamento deve ser PIX ou CARTAO_CREDITO."]
  }
}
```

**Validações**:
- `produtos`: array obrigatório com pelo menos 1 item
- `produtos.*.nome`: string obrigatória
- `produtos.*.valor`: número obrigatório, mínimo 0
- `produtos.*.quantidade`: inteiro obrigatório, mínimo 1
- `metodo_pagamento`: string obrigatória, valores: `PIX` ou `CARTAO_CREDITO`
- `parcelas`: inteiro obrigatório, mínimo 1, máximo 12

## 🛡️ Rate Limiting

A API implementa rate limiting para proteger contra abuso e garantir estabilidade:

### Limites Configurados

#### Endpoints de Autenticação (`/api/auth/*`)
- **Limite:** 5 requisições por minuto por IP
- **Aplicado em:** `/auth/register`, `/auth/login`
- **Motivo:** Prevenção de ataques de força bruta e criação excessiva de contas

#### Endpoints Protegidos (Autenticados)
- **Limite:** 60 requisições por minuto por usuário
- **Aplicado em:** Todas as rotas com `auth:sanctum`
- **Identificação:** Baseado no ID do usuário autenticado (fallback para IP se não autenticado)

### Respostas de Rate Limit

Quando o limite é excedido, a API retorna:

**Status:** `429 Too Many Requests`

**Headers:**
```
X-RateLimit-Limit: 5
X-RateLimit-Remaining: 0
Retry-After: 60
```

**Body:**
```json
{
  "message": "Too Many Attempts."
}
```

### Como Funciona

O rate limiting é baseado em:
- **IP do cliente** para endpoints públicos (autenticação)
- **ID do usuário** para endpoints protegidos (melhor granularidade)
- Período de **1 minuto** para reset dos contadores

Os limites podem ser ajustados em `bootstrap/app.php` na seção `withRateLimiting()`.

## 🔒 Sanitização de Dados

A API implementa sanitização automática de dados para prevenir ataques e garantir integridade:

### Sanitizações Aplicadas

#### Strings (Nomes, Textos)
- **Remoção de tags HTML/XML** (prevenção XSS)
- **Conversão de caracteres especiais** para entidades HTML
- **Remoção de caracteres de controle** e não imprimíveis
- **Normalização de espaços** (múltiplos espaços → espaço único)
- **Trim** (remoção de espaços no início e fim)
- **Limitação de tamanho** conforme regras de validação

#### Emails
- **Trim** de espaços
- **Conversão para lowercase** (normalização)

#### Valores Numéricos
- **Limpeza de formatação** (remoção de espaços, caracteres não numéricos)
- **Conversão de vírgula para ponto** (suporte a formato brasileiro)
- **Garantia de valores não negativos** quando aplicável

#### Arrays de Produtos
- Sanitização individual de cada campo do produto
- Validação de estrutura antes do processamento

### Quando a Sanitização Ocorre

A sanitização acontece automaticamente no método `prepareForValidation()` dos FormRequests, **antes** da validação ser executada. Isso garante que:

1. Dados maliciosos são limpos antes de entrar no sistema
2. Validação trabalha com dados já sanitizados
3. Services e Controllers recebem dados limpos

### Campos Não Sanitizados

- **Senhas**: Mantidas intactas para preservar caracteres especiais válidos
- **Tokens**: Não são alterados durante o processamento

### Implementação

A sanitização é feita através da classe `App\Services\DataSanitizer` com métodos estáticos especializados para cada tipo de dado.

## 🌐 CORS (Cross-Origin Resource Sharing)

A API implementa validação de origem CORS para garantir segurança em requisições cross-origin.

### Configuração

As origens permitidas são configuradas através da variável de ambiente `CORS_ALLOWED_ORIGINS`:

```env
CORS_ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5173,https://seu-dominio.com
```

**Formato:** Lista de URLs separadas por vírgula (sem espaços)

### Comportamento

#### Requisições com Origin Header
- **Validação:** A origem é verificada contra a lista de permitidas
- **Bloqueio:** Requisições de origens não permitidas retornam `403 Forbidden`
- **Permissão:** Apenas origens configuradas podem acessar a API

#### Requisições sem Origin Header
- **Permitidas:** Requisições sem Origin header são permitidas (mesmo domínio, proxy, ferramentas de teste)
- **Caso de uso:** Proxy do Vite, requisições server-side, Postman, curl

### Ambientes

#### Desenvolvimento (`local`, `development`)
- Se `CORS_ALLOWED_ORIGINS` estiver vazio, todas as origens são permitidas
- Avisos são logados quando origem não permitida tenta acessar

#### Produção
- **Obrigatório:** `CORS_ALLOWED_ORIGINS` deve estar configurado
- **Bloqueio:** Sem configuração, todas as requisições CORS são bloqueadas

### Exemplo de Configuração

```env
# Desenvolvimento local
CORS_ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5173

# Staging
CORS_ALLOWED_ORIGINS=https://staging.seudominio.com

# Produção
CORS_ALLOWED_ORIGINS=https://seudominio.com,https://www.seudominio.com
```

### Respostas de Erro

Quando uma origem não permitida tenta acessar:

**Status:** `403 Forbidden`

**Body:**
```json
{
  "message": "CORS: Origem não permitida."
}
```

### Arquivos de Configuração

- **Middleware:** `app/Http/Middleware/ValidateOrigin.php`
- **Config:** `config/cors.php`
- **Bootstrap:** `bootstrap/app.php` (registro do middleware)

## 💰 Regras de Negócio

### PIX

- **Desconto**: 10% sobre o subtotal
- **Fórmula**: `subtotal * 0.90`

### Cartão de Crédito

- **Juros por Parcela**:
  - 1x: 0% (sem juros)
  - 2x a 6x: 5% ao mês (juros compostos)
  - 7x a 12x: 10% ao mês (juros compostos)

- **Fórmula**: `subtotal * (1 + taxa_juros) ^ parcelas`

**Exemplos**:
- R$ 1000 em 3x: `1000 * (1.05 ^ 3) = R$ 1.157,63`
- R$ 1000 em 10x: `1000 * (1.10 ^ 10) = R$ 2.593,74`

## 🧪 Testes

### Executar Todos os Testes

```bash
docker exec carrinho-compra-simples-backend php artisan test
```

Ou sem Docker:
```bash
php artisan test
```

### Executar Apenas Testes Unitários

```bash
docker exec carrinho-compra-simples-backend php artisan test --testsuite=Unit
```

### Executar Apenas Testes de Integração

```bash
docker exec carrinho-compra-simples-backend php artisan test --testsuite=Feature
```

### Executar Teste Específico

```bash
docker exec carrinho-compra-simples-backend php artisan test tests/Unit/PaymentCalculators/PixCalculatorTest.php
```

### Estrutura de Testes

#### Unit Tests
Testam componentes isolados:

- **`PixCalculatorTest`**: Testes da calculadora PIX
  - Verifica desconto de 10%
  - Testa diferentes valores de subtotal
  
- **`CreditCardCalculatorTest`**: Testes da calculadora de cartão
  - Testa cálculo sem juros (1x)
  - Testa juros de 5% (2x a 6x)
  - Testa juros de 10% (7x a 12x)
  - Valida fórmulas de juros compostos

- **`PaymentMethodTest`**: Testes do enum
  - Verifica valores válidos
  - Testa conversão de strings

- **`CheckoutServiceTest`**: Testes do service (com mocks)
  - Testa orquestração do checkout
  - Verifica integração com repository
  - Valida seleção da calculadora correta

#### Feature Tests
Testam o fluxo completo:

- **`CheckoutControllerTest`**: Testa o endpoint completo
  - Validações de entrada
  - Cálculos corretos para PIX
  - Cálculos corretos para Cartão em diferentes parcelas
  - Persistência no banco
  - Respostas HTTP corretas
  - Tratamento de erros

## 📊 Cobertura de Código

### Pré-requisitos

A extensão **PCOV** é necessária para gerar relatórios de cobertura. Ela já está configurada no Dockerfile.

**Importante**: Se o PCOV não estiver instalado, reconstrua o container:
```bash
docker-compose build backend
docker-compose up -d
```

### Comandos para Verificar Cobertura

#### 1. Cobertura Básica (Terminal)

```bash
docker exec carrinho-compra-simples-backend php artisan test --coverage
```

Mostra um resumo da cobertura no terminal.

#### 2. Cobertura com Relatório HTML (Recomendado)

```bash
docker exec carrinho-compra-simples-backend php artisan test --coverage --coverage-html=coverage
```

Gera um relatório HTML na pasta `api/coverage/` que você pode abrir no navegador.

**Para acessar**: Abra `api/coverage/index.html` no navegador para ver detalhes linha por linha.

#### 3. Cobertura com Percentual Mínimo

```bash
docker exec carrinho-compra-simples-backend php artisan test --coverage --min=80
```

Falha se a cobertura for menor que 80%.

#### 4. Cobertura Detalhada (Texto + HTML)

```bash
docker exec carrinho-compra-simples-backend php artisan test --coverage --coverage-text --coverage-html=coverage
```

### Interpretando os Resultados

#### Resumo no Terminal

```
Code Coverage Report Summary:
  Classes: 85.00% (17/20)
  Methods: 90.00% (45/50)
  Lines:   88.00% (220/250)
```

- **Classes**: Percentual de classes testadas
- **Methods**: Percentual de métodos testados
- **Lines**: Percentual de linhas de código executadas

#### Relatório HTML

O relatório HTML mostra:
- ✅ **Verde**: Código coberto por testes
- ❌ **Vermelho**: Código não coberto
- ⚠️ **Amarelo**: Código parcialmente coberto

### Meta de Cobertura Recomendada

- **Mínimo**: 70% de cobertura
- **Bom**: 80% de cobertura
- **Excelente**: 90%+ de cobertura

### Excluindo Arquivos da Cobertura

Alguns arquivos são automaticamente excluídos (configurados no `phpunit.xml`):
- Providers
- Middleware
- Arquivos de configuração

### Dicas

1. **Foque em testar lógica de negócio**: Controllers, Services, Calculadoras
2. **Ignore arquivos de configuração**: Providers e Middleware geralmente não precisam de testes unitários
3. **Use relatórios HTML**: Eles ajudam a identificar exatamente quais linhas não estão cobertas
4. **Mantenha testes atualizados**: Atualize testes ao adicionar novas funcionalidades

## 🔧 Configuração

### Variáveis de Ambiente

O projeto usa arquivo `.env` para configuração. Principais variáveis:

```env
APP_NAME="Carrinho Compra Simples"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### Banco de Dados

Por padrão, o projeto usa SQLite para facilitar desenvolvimento. Para produção, altere no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=carrinho_compra_simples
DB_USERNAME=root
DB_PASSWORD=
```

## 🔭 Laravel Telescope

O projeto utiliza o **Laravel Telescope** para debug e monitoramento durante o desenvolvimento.

**Acesso:** `http://localhost:8000/telescope`

O Telescope fornece informações sobre requisições HTTP, queries, jobs, exceções, logs e muito mais.

### ⚡ Otimizações de Performance

O Telescope está **desabilitado por padrão** para melhorar a performance da aplicação. Os watchers mais pesados foram desabilitados:

- ✅ **Habilitados por padrão**: Exception, Job, Schedule, Log (apenas errors)
- ❌ **Desabilitados por padrão**: Request, Query, Cache, Model, Event, View

**Para habilitar quando necessário para debug:**

```env
# No arquivo .env
TELESCOPE_ENABLED=true

# Ou habilitar watchers específicos
TELESCOPE_REQUEST_WATCHER=true
TELESCOPE_QUERY_WATCHER=true
```

**Notas importantes:**

- ⚠️ Habilitar o Telescope impacta a performance (grava dados no banco a cada requisição)
- ⚠️ Configure apenas em ambiente de desenvolvimento (`local` ou `development`)
- ⚠️ O filtro do Telescope está configurado para registrar apenas erros e falhas quando desabilitado
- ⚠️ Acesso restrito via `app/Policies/TelescopePolicy.php`

## 📝 Scripts Disponíveis

```bash
# Executar testes
php artisan test

# Executar testes com cobertura
php artisan test --coverage

# Executar migrations
php artisan migrate

# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Limpar entradas antigas do Telescope
php artisan telescope:prune
```

## 🤝 Integração com Frontend

A API foi desenvolvida para se integrar com o frontend Vue.js. O frontend faz requisições POST para `/api/checkout/calculate` e recebe o valor total calculado.

**Exemplo de Requisição do Frontend**:
```javascript
const response = await fetch('/api/checkout/calculate', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify({
    produtos: cartItems.map(item => ({
      nome: item.name,
      valor: item.price,
      quantidade: item.quantity
    })),
    metodo_pagamento: 'PIX',
    parcelas: 1
  })
});
```

## ⚠️ Troubleshooting

### Erro ao executar testes

**Problema**: Testes não executam ou falham.

**Solução**:
1. Verifique se todas as dependências estão instaladas: `composer install`
2. Execute migrations: `php artisan migrate`
3. Verifique configuração do banco de dados
4. Para Docker, reconstrua o container

### Cálculos incorretos

**Problema**: Valores calculados não batem com o esperado.

**Solução**:
1. Verifique os logs: `storage/logs/laravel.log`
2. Execute testes unitários para verificar calculadoras
3. Confirme que está usando a versão correta do PHP (8.2+)
4. Verifique regras de negócio no código

### Erro 500 no endpoint

**Problema**: API retorna erro 500.

**Solução**:
1. Ative debug no `.env`: `APP_DEBUG=true`
2. Verifique logs em `storage/logs/laravel.log`
3. Verifique se banco de dados está acessível
4. Execute `php artisan config:clear`

## 📄 Licença

Este projeto está sob a licença MIT.
