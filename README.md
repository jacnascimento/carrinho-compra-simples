# 🛒 Carrinho de Compras Simples

Projeto de estudos desenvolvido para praticar conceitos de desenvolvimento web full-stack, arquitetura de software e boas práticas de programação.

## 📋 Sobre o Projeto

Sistema simples de carrinho de compras que permite calcular o valor total de uma compra considerando diferentes métodos de pagamento (PIX e Cartão de Crédito). 

**Frontend**: Vue.js 3 + Tailwind CSS + DaisyUI  
**Backend**: Laravel 12 (PHP 8.2)  
**Infraestrutura**: Docker Compose

## 🚀 Início Rápido

### Com Docker (Recomendado)

```bash
docker-compose up --build
```

- Frontend: http://localhost:5173
- Backend API: http://localhost:8000

### Sem Docker

Consulte os READMEs específicos de cada módulo:
- [Backend (API)](./api/README.md)
- [Frontend](./frontend/README.md)

## 📁 Estrutura do Projeto

```
carrinho-compras-simples/
├── api/          # Backend Laravel - API REST
├── frontend/     # Frontend Vue.js 3
└── docker-compose.yml
```

## 📚 Documentação Detalhada

Para informações completas sobre instalação, configuração e uso:

- **[Backend/API](./api/README.md)** - Documentação completa da API Laravel
- **[Frontend](./frontend/README.md)** - Documentação completa do frontend Vue.js

## ✨ Funcionalidades

- Adicionar produtos ao carrinho
- Seleção de método de pagamento (PIX ou Cartão de Crédito)
- Cálculo automático com descontos e juros
- Interface responsiva com tema claro/escuro
- Testes automatizados com cobertura de código

## 📝 Licença

Este é um projeto de estudos e está disponível para fins educacionais.
