# Frontend - Carrinho Compra Simples

Frontend desenvolvido com Vue 3 + Vite, usando Tailwind CSS e DaisyUI para estilização. Design minimalista e clean com suporte a temas dark/light.

## 📦 Dependências

- **Vue 3**: Framework JavaScript reativo
- **Vite**: Build tool moderna e rápida
- **Tailwind CSS**: Framework CSS utility-first
- **DaisyUI**: Componentes Tailwind CSS prontos
- **Axios**: Cliente HTTP para requisições à API
- **PostCSS**: Processador CSS
- **Autoprefixer**: Adiciona prefixos de navegador automaticamente

## 🚀 Instalação e Execução

### Sem Docker (Local)

#### Instalar Dependências

```bash
npm install
```

#### Executar em Modo Desenvolvimento

```bash
npm run dev
```

Após executar o comando, o servidor de desenvolvimento será iniciado e você verá uma mensagem similar a:

```
  VITE v5.1.6  ready in 500 ms

  ➜  Local:   http://localhost:5173/
  ➜  Network: http://192.168.x.x:5173/
```

#### Acessar a Aplicação

- **URL Local**: `http://localhost:5173/`
- **URL Network**: O endereço IP da sua máquina na rede (mostrado no terminal)

### Com Docker

#### Primeira Vez ou Após Adicionar Dependências

Se você acabou de adicionar novas dependências (como Tailwind CSS e DaisyUI) ou é a primeira vez executando:

```bash
# Parar os containers
docker-compose down

# Reconstruir o frontend (instala as novas dependências)
docker-compose build frontend

# Subir os containers
docker-compose up -d
```

#### Se o Container Já Está Rodando

Se você adicionou novas dependências e o container já estava rodando, você tem duas opções:

**Opção 1: Instalar dependências dentro do container (Rápido)**
```bash
docker exec carrinho-compra-simples-frontend npm install
```

**Opção 2: Reconstruir o container (Recomendado)**
```bash
docker-compose down
docker-compose build frontend
docker-compose up -d
```

#### Executar o Projeto

```bash
# Subir todos os serviços (backend + frontend)
docker-compose up -d

# Ou apenas o frontend
docker-compose up frontend
```

Acesse em: `http://localhost:5173/`

## 🎨 Design e Interface

### Design Minimalista

O projeto possui um design clean e minimalista inspirado em layouts modernos de e-commerce:

- **Paleta de cores neutras**: Tons de cinza com destaque em azul (primary)
- **Espaçamento generoso**: Padding e gaps generosos para melhor legibilidade
- **Tipografia elegante**: Hierarquia tipográfica clara com `font-semibold` nos títulos
- **Sombras sutis**: Efeitos de elevação discretos
- **Animações suaves**: Transições de hover e interações

### Componentes Principais

1. **Navbar**: Barra superior com logo, seletor de tema e botão do carrinho
2. **Grid de Produtos**: Cards minimalistas com imagens e informações
3. **CartSidebar**: Sidebar lateral direita (drawer) com layout de tabela limpo

## 🎨 DaisyUI e Temas

### Temas Disponíveis

O projeto está configurado com dois temas que se adaptam automaticamente:

- **🧁 Cupcake**: Tema claro padrão (cores suaves e amigáveis)
- **🌙 Dark**: Tema escuro (modo escuro moderno)

### Seletor de Tema

O aplicativo possui um seletor de tema integrado na navbar, ao lado do botão "Meu Carrinho":

- **Toggle Switch**: Alterna entre Cupcake (desligado) e Dark (ligado)
- **Persistência**: Sua escolha é salva no `localStorage`
- **Carregamento Automático**: O tema escolhido é restaurado ao recarregar a página
- **Aplicação Global**: Todos os componentes respondem automaticamente ao tema selecionado

### Cores Adaptativas

O layout utiliza classes do DaisyUI que respondem ao tema:

- `bg-base-100`: Fundo principal (branco no claro, escuro no dark)
- `bg-base-200`: Fundo secundário
- `text-base-content`: Texto principal (escuro no claro, claro no dark)
- `border-base-300`: Bordas adaptativas
- `text-base-content/70`: Texto secundário com opacidade

### Verificação de Instalação

Para verificar se o DaisyUI está funcionando corretamente:

1. Acesse `http://localhost:5173/`
2. Você deve ver:
   - ✅ Layout minimalista com cards de produtos
   - ✅ Seletor de tema na navbar
   - ✅ As cores mudando automaticamente quando você alterna entre temas
   - ✅ Sidebar do carrinho com design clean

### Componentes Disponíveis

O DaisyUI oferece uma grande variedade de componentes prontos:

- **Botões**: `btn`, `btn-primary`, `btn-secondary`, `btn-success`, `btn-error`, etc.
- **Alertas**: `alert`, `alert-success`, `alert-error`, `alert-warning`, `alert-info`
- **Cards**: `card`, `card-body`, `card-title`, `card-actions`
- **Inputs**: `input`, `input-primary`, `input-bordered`, `input-ghost`
- **Select**: `select`, `select-primary`, `select-bordered` (customizado com SVG)
- **Badges**: `badge`, `badge-primary`, `badge-secondary`
- **Toggles**: `toggle`, `toggle-primary`
- **Drawers**: `drawer`, `drawer-side`, `drawer-content` (para sidebar)
- E muito mais!

### Documentação

Consulte a documentação completa do DaisyUI em: https://daisyui.com/

## 📁 Estrutura do Projeto

```
frontend/
├── src/
│   ├── components/           # Componentes Vue
│   │   └── CartSidebar.vue   # Sidebar do carrinho (drawer lateral)
│   ├── views/                # Views/Vistas
│   │   └── Checkout.vue      # Página principal com produtos e carrinho
│   ├── App.vue               # Componente raiz (gerencia temas)
│   ├── main.js               # Ponto de entrada
│   └── style.css             # Estilos globais (Tailwind directives)
├── index.html                # HTML principal (data-theme="cupcake")
├── vite.config.js           # Configuração do Vite
├── tailwind.config.js        # Configuração do Tailwind CSS e DaisyUI
├── postcss.config.js         # Configuração do PostCSS
└── package.json
```

## 🛒 Sidebar do Carrinho (CartSidebar)

A sidebar do carrinho possui um design minimalista inspirado em layouts modernos:

### Características

- **Layout de Tabela**: Visualização limpa dos itens em formato de tabela
- **Colunas**: Item (imagem + nome + atributos), Quantidade, Preço
- **Controles de Quantidade**: Botões +/− para ajustar quantidades
- **Seleção de Pagamento**: Dropdown para escolher método (PIX ou Cartão)
- **Parcelas**: Opções de parcelamento quando cartão é selecionado
- **Resumo do Pedido**: Subtotal, desconto (se houver) e total destacado
- **Responsivo**: Cobre tela toda em mobile, sidebar fixa em desktop

### Funcionalidades

- Adicionar/remover itens
- Ajustar quantidades
- Selecionar método de pagamento
- Calcular total automaticamente ao alterar pagamento/parcelas
- Checkout seguro com cálculo via API

## 🔧 Configurações

### Tailwind CSS

O arquivo `tailwind.config.js` está configurado para:

- Escanear todos os arquivos `.vue`, `.js`, `.ts` na pasta `src`
- Incluir o plugin do DaisyUI
- Temas disponíveis: **cupcake** (padrão) e **dark**
- Tema escuro: `darkTheme: "dark"`

### PostCSS

Configurado para processar Tailwind CSS e Autoprefixer automaticamente.

### Vite

Configurado com:

- Proxy para `/api` apontando para `http://localhost:8000`
- Porta padrão: `5173`
- Host: `0.0.0.0` (para Docker)

### Temas (data-theme)

O atributo `data-theme` é usado no elemento `<html>` para aplicar o tema:

- **Padrão**: `data-theme="cupcake"` (definido no `index.html`)
- **Alternância**: Gerenciada pelo `App.vue` via JavaScript
- **Persistência**: Salvo no `localStorage` do navegador
- **Aplicação**: Todos os componentes usam classes adaptativas do DaisyUI

## 📱 Responsividade

O layout é totalmente responsivo:

- **Mobile**: Sidebar do carrinho cobre toda a tela
- **Tablet**: Sidebar com largura fixa (`md:w-96`)
- **Desktop**: Sidebar maior (`lg:w-[500px]`) e grid de produtos otimizado
- **Breakpoints**: Utiliza sistema de grid do Tailwind (sm, md, lg, xl)

## 🧪 Testando

### Testes Básicos

1. Execute `npm run dev` ou `docker-compose up`
2. Acesse `http://localhost:5173/`
3. Verifique se:
   - ✅ Layout minimalista carregado
   - ✅ Cards de produtos aparecem
   - ✅ Seletor de tema na navbar funciona
   - ✅ Botão "Meu Carrinho" abre a sidebar
   - ✅ Tema persiste após recarregar a página

### Testes Funcionais

1. **Carrinho**:
   - Adicione produtos ao carrinho
   - Ajuste quantidades usando +/−
   - Remova itens

2. **Pagamento**:
   - Selecione método de pagamento (PIX ou Cartão)
   - Teste parcelamento no cartão
   - Verifique cálculo automático do total

3. **Temas**:
   - Alterne entre temas claro e escuro
   - Verifique se todas as cores se adaptam
   - Recarregue a página e confirme persistência

4. **Responsividade**:
   - Teste em diferentes tamanhos de tela
   - Verifique comportamento da sidebar em mobile
   - Confirme grid de produtos em diferentes resoluções

## 📝 Scripts Disponíveis

- `npm run dev`: Inicia servidor de desenvolvimento
- `npm run build`: Cria build de produção
- `npm run preview`: Preview do build de produção

## 🔌 Integração com API

O frontend se comunica com a API backend através dos endpoints:

- **POST** `/api/checkout/calculate`: Calcula o valor total do checkout com descontos/juros

### Retry Logic

O frontend implementa **retry automático** com exponential backoff para requisições falhadas:

- **Máximo de tentativas**: 3 (total de 4 requisições)
- **Delay inicial**: 1 segundo
- **Delay máximo**: 5 segundos
- **Backoff**: Delay dobra a cada tentativa (1s → 2s → 4s)

**Erros que acionam retry:**
- Erros de rede (sem resposta do servidor)
- Erros 429 (Too Many Requests - rate limiting)
- Erros 500-504 (erros de servidor)
- Erros 408 (Request Timeout)

**Implementação:**
As requisições usam `postWithRetry()` de `src/utils/api.js`, que automaticamente tenta novamente em caso de falha retryable.

### Formato da Requisição

```json
{
  "produtos": [
    {
      "nome": "Nome do Produto",
      "valor": 100.00,
      "quantidade": 2
    }
  ],
  "metodo_pagamento": "PIX" | "CARTAO_CREDITO",
  "parcelas": 1
}
```

### Formato da Resposta

```json
{
  "valor_total": 190.00
}
```

## ⚠️ Troubleshooting

### Estilos não aparecem ou DaisyUI não funciona

**Problema**: Adicionei novas dependências mas os estilos não funcionam.

**Solução**: Instale as dependências dentro do container:

```bash
docker exec carrinho-compra-simples-frontend npm install
```

Ou reconstrua o container:

```bash
docker-compose build frontend
docker-compose up -d
```

### Tema não está sendo aplicado

**Problema**: O tema não muda ou não persiste.

**Solução**: 
1. Verifique se o `index.html` tem `data-theme="cupcake"` no elemento `<html>`
2. Limpe o cache do navegador (Ctrl+Shift+R ou Cmd+Shift+R)
3. Verifique o console do navegador para erros JavaScript
4. Confirme que as classes usam variáveis do DaisyUI (`bg-base-*`, `text-base-content`, etc.)

### Erro ao instalar dependências

**Problema**: `npm install` falha.

**Solução**:
1. Delete `node_modules` e `package-lock.json`
2. Execute `npm install` novamente
3. Se estiver usando Docker, reconstrua: `docker-compose build frontend`

### Sidebar não abre

**Problema**: O drawer do carrinho não aparece ao clicar no botão.

**Solução**:
1. Verifique se o `drawer-toggle` está corretamente vinculado com `v-model`
2. Confirme que o `drawer-side` está presente no template
3. Verifique o console do navegador para erros

### API não responde

**Problema**: Requisições para `/api/*` falham.

**Solução**:
1. Verifique se o backend está rodando na porta 8000
2. Confirme o proxy no `vite.config.js`
3. Teste a API diretamente: `curl http://localhost:8000/api/checkout/calculate`

## 📄 Licença

Este projeto está sob a licença MIT.
