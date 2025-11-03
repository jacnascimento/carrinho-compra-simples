<template>
  <div class="drawer drawer-end min-h-screen bg-base-200">
    <input 
      id="cart-drawer" 
      type="checkbox" 
      class="drawer-toggle" 
      v-model="isDrawerOpen"
    />
    
    <!-- Conteúdo Principal -->
    <div class="drawer-content flex flex-col min-h-screen">
      <!-- Navbar Minimalista -->
      <div class="navbar bg-base-100 shadow-sm border-b border-base-300 px-6 py-4">
        <div class="flex-1">
          <button 
            class="btn btn-ghost text-base-content hover:text-base-content/80 text-xl font-semibold tracking-tight px-2" 
            @click="$router ? $router.back() : window.history.back()"
          >
            🛒 Carrinho Compra Simples
          </button>
        </div>
        <div class="flex-none flex items-center gap-3">
          <!-- Seletor de Tema -->
          <div class="hidden sm:flex items-center bg-base-100 rounded-lg px-4 py-2.5 border border-base-300 shadow-md hover:shadow-lg transition-all duration-200 hover:border-primary/30">
            <label class="label cursor-pointer gap-3 py-0">
              <span class="label-text text-base text-base-content font-semibold">🌙</span>
              <input 
                type="checkbox" 
                class="toggle toggle-primary" 
                :checked="isDarkTheme"
                @change="$emit('toggle-theme')"
              />
              <span class="label-text text-base text-base-content font-semibold">🧁</span>
            </label>
          </div>
          
          <!-- Botão Meu Carrinho -->
          <button 
            class="btn btn-ghost text-base-content/70 hover:text-base-content relative gap-2 px-4"
            @click="isDrawerOpen = true"
          >
            <span class="text-lg">🛒</span>
            <span class="text-sm font-medium hidden sm:inline">Meu Carrinho</span>
            <span 
              v-if="cartItems.length > 0"
              class="badge badge-primary badge-sm"
            >
              {{ cartItems.length }}
            </span>
          </button>
        </div>
      </div>

      <!-- Conteúdo da Página -->
      <div class="container mx-auto px-4 md:px-6 py-8 md:py-12 flex-1 max-w-7xl">
        <!-- Header Minimalista -->
        <div class="mb-8 md:mb-12">
          <p class="text-xs uppercase text-base-content/50 tracking-wider mb-2">Produtos</p>
          <h1 class="text-3xl md:text-4xl font-semibold text-base-content mb-2">Loja da Jac</h1>
        </div>

        <!-- Grid de Produtos Minimalista -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          <div
            v-for="product in products"
            :key="product.id"
            class="card bg-base-100 shadow-sm hover:shadow-xl transition-all duration-300 rounded-lg border border-base-300 overflow-hidden group"
          >
            <figure class="h-64 bg-base-200 flex items-center justify-center overflow-hidden">
              <span class="text-6xl transition-transform duration-300 group-hover:scale-110">{{ product.image || '📦' }}</span>
            </figure>
            <div class="card-body p-6">
              <h2 class="card-title text-base font-semibold text-base-content line-clamp-2 mb-2 min-h-[3rem]">
                {{ product.name }}
              </h2>
              <p class="text-2xl font-bold text-primary mb-4">
                R$ {{ product.price.toFixed(2) }}
              </p>
              <div class="card-actions justify-end">
                <button
                  class="btn btn-primary w-full rounded-lg font-medium"
                  @click="addToCart(product)"
                >
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Mensagem quando não há produtos -->
        <div v-if="products.length === 0" class="text-center py-16 md:py-24">
          <div class="bg-base-100 rounded-lg shadow-sm p-12 max-w-md mx-auto border border-base-300">
            <p class="text-base-content/70 text-lg">No products available</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar do Carrinho -->
    <div class="drawer-side">
      <label for="cart-drawer" class="drawer-overlay" @click="isDrawerOpen = false"></label>
      <CartSidebar
        :cart-items="cartItems"
        :shipping="shipping"
        :discount="discount"
        :payment-method="paymentMethod"
        :installments="installments"
        :is-loading="isLoading"
        :calculated-total="calculatedTotal"
        @close="isDrawerOpen = false"
        @update-qty="handleUpdateQuantity"
        @update:payment-method="paymentMethod = $event"
        @update:installments="installments = $event"
        @checkout="(event) => calculateTotal(event?.auto || false)"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, computed, nextTick } from 'vue'
import CartSidebar from '../components/CartSidebar.vue'
import { postWithRetry } from '../utils/api.js'

// Props do tema
const props = defineProps({
  isDarkTheme: {
    type: Boolean,
    default: false
  }
})

// Emit para alternar tema
const emit = defineEmits(['toggle-theme'])

// Estado do drawer
const isDrawerOpen = ref(false)

// Produtos disponíveis
const products = ref([
  { id: 1, name: 'Notebook Dell Inspiron 15', price: 2999.99, image: '💻' },
  { id: 2, name: 'Mouse Logitech MX Master 3', price: 89.90, image: '🖱️' },
  { id: 3, name: 'Teclado Mecânico RGB', price: 349.99, image: '⌨️' },
  { id: 4, name: 'Monitor LG UltraWide 29"', price: 1299.99, image: '🖥️' },
  { id: 5, name: 'Headset HyperX Cloud II', price: 459.99, image: '🎧' },
  { id: 6, name: 'Webcam Logitech C920', price: 299.99, image: '📹' },
  { id: 7, name: 'Mousepad RGB Grande', price: 79.90, image: '🖱️' },
  { id: 8, name: 'Hub USB-C 7 Portas', price: 129.99, image: '🔌' }
])

// Carrinho
const cartItems = ref([])

// Configurações de frete e desconto
const shipping = ref(0)
const discount = ref(0)

// Método de pagamento e parcelas
const paymentMethod = ref('PIX')
const installments = ref(1)

// Estado de loading
const isLoading = ref(false)

// Valor total calculado pela API
const calculatedTotal = ref(null)

// Adicionar produto ao carrinho
const addToCart = async (product) => {
  const existingItem = cartItems.value.find(item => item.id === product.id)
  
  if (existingItem) {
    existingItem.quantity += 1
  } else {
    cartItems.value.push({
      ...product,
      quantity: 1
    })
  }

  // Abrir o drawer automaticamente
  isDrawerOpen.value = true

  // Aguardar o próximo tick para garantir que o carrinho foi atualizado
  await nextTick()
  
  // Chamar cálculo do total automaticamente
  await calculateTotal(true)
}

// Atualizar quantidade do item
const handleUpdateQuantity = async (productId, newQuantity) => {
  if (newQuantity <= 0) {
    // Remover item se quantidade for 0
    cartItems.value = cartItems.value.filter(item => item.id !== productId)
  } else {
    // Atualizar quantidade
    const item = cartItems.value.find(item => item.id === productId)
    if (item) {
      item.quantity = newQuantity
    }
  }
  
  // Se o carrinho ficou vazio, resetar o valor calculado
  if (cartItems.value.length === 0) {
    calculatedTotal.value = null
    return
  }
  
  // Aguardar o próximo tick para garantir que o carrinho foi atualizado
  await nextTick()
  
  // Chamar cálculo do total automaticamente
  await calculateTotal(true)
}

// Calcular valor total (auto = true para chamadas automáticas ao alterar pagamento/parcelas)
const calculateTotal = async (auto = false) => {
  if (cartItems.value.length === 0) {
    if (!auto) {
      alert('Seu carrinho está vazio!')
    }
    return
  }

  // Limpar valor antigo e mostrar loading imediatamente
  calculatedTotal.value = null
  isLoading.value = true

  try {
    // Preparar payload no formato esperado pela API
    const payload = {
      produtos: cartItems.value.map(item => ({
        nome: item.name,
        valor: item.price,
        quantidade: item.quantity
      })),
      metodo_pagamento: paymentMethod.value,
      parcelas: installments.value
    }

    // Chamar endpoint de checkout com retry automático
    const response = await postWithRetry('/api/checkout/calculate', payload, {}, {
      maxRetries: 3,
      initialDelay: 1000, // 1 segundo
      maxDelay: 5000, // máximo 5 segundos
      backoffMultiplier: 2 // dobra o delay a cada tentativa
    })

    const data = await response.json()

    if (!response.ok) {
      throw new Error(data.error || 'Erro ao processar checkout')
    }

    // Atualizar o valor total calculado
    calculatedTotal.value = data.valor_total

    // Se for chamada manual (não automática), exibir alert e limpar carrinho
    if (!auto) {
      alert(`✅ Checkout realizado com sucesso!\n\nValor Total: R$ ${data.valor_total.toFixed(2)}\n\nMétodo: ${paymentMethod.value === 'PIX' ? 'PIX' : `Cartão de Crédito ${installments.value}x`}`)
      
      // Limpar carrinho após sucesso
      cartItems.value = []
      isDrawerOpen.value = false
      calculatedTotal.value = null
    }

  } catch (error) {
    console.error('Erro no checkout:', error)
    if (!auto) {
      alert(`❌ Erro ao finalizar compra: ${error.message}`)
    }
    calculatedTotal.value = null
  } finally {
    isLoading.value = false
  }
}
</script>
