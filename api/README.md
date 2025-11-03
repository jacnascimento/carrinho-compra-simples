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

### POST /api/checkout/calculate

Calcula o valor total do checkout aplicando descontos e juros conforme o método de pagamento.

**URL**: `/api/checkout/calculate`

**Método**: `POST`

**Headers**:
```
Content-Type: application/json
Accept: application/json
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

⚠️ **Nota:** Configurado para funcionar apenas em ambiente de desenvolvimento. Acesso restrito via `app/Policies/TelescopePolicy.php`.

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
