<template>
  <aside class="w-full md:w-96 lg:w-[500px] min-h-screen bg-base-100 md:rounded-l-2xl shadow-2xl flex flex-col relative z-50">
    <!-- Header -->
    <div class="flex items-start justify-between p-6 border-b border-base-300 relative">
      <div class="flex-1 pr-4">
        <h2 class="text-xl md:text-2xl font-semibold text-base-content">Meu Carrinho</h2>
      </div>
      <div class="flex items-center gap-2 md:gap-4 flex-shrink-0">
        <button 
          class="btn btn-sm btn-circle btn-ghost text-base-content/70 hover:text-base-content" 
          @click.stop="$emit('close')"
        >
          ✕
        </button>
      </div>
    </div>

    <!-- Lista de Itens (área scrollável) -->
    <div class="flex-1 overflow-y-auto p-6" v-if="cartItems.length > 0">
      <!-- Cabeçalho da Tabela (desktop) -->
      <div class="hidden md:grid grid-cols-12 gap-4 pb-4 mb-4 border-b border-base-300">
        <div class="col-span-6">
          <span class="text-xs font-semibold text-base-content/60 uppercase tracking-wide">Item</span>
        </div>
        <div class="col-span-2">
          <span class="text-xs font-semibold text-base-content/60 uppercase tracking-wide">Qtde.</span>
        </div>
        <div class="col-span-4 text-right">
          <span class="text-xs font-semibold text-base-content/60 uppercase tracking-wide">Preço</span>
        </div>
      </div>

      <!-- Itens do Carrinho -->
      <div class="space-y-6">
        <div 
          v-for="item in cartItems" 
          :key="item.id"
          class="grid grid-cols-1 md:grid-cols-12 gap-4 pb-6 border-b border-base-300 last:border-0"
        >
          <!-- Item: Imagem + Nome + Atributos -->
          <div class="col-span-1 md:col-span-6">
            <div class="flex gap-4">
              <!-- Imagem do Produto -->
              <div class="flex-shrink-0 w-20 h-20 bg-base-200 rounded-lg flex items-center justify-center overflow-hidden">
                <span v-if="!item.imageUrl" class="text-3xl">{{ item.image || '📦' }}</span>
                <img v-else :src="item.imageUrl" :alt="item.name" class="w-full h-full object-cover" />
              </div>
              
              <!-- Informações do Produto -->
              <div class="flex-1 min-w-0">
                <p v-if="item.brand" class="text-xs font-bold text-base-content uppercase tracking-wide mb-1">
                  {{ item.brand }}
                </p>
                <h3 class="text-sm font-medium text-base-content mb-2 line-clamp-2">
                  {{ item.name }}
                </h3>
                <!-- Atributos -->
                <div class="space-y-1 mb-2" v-if="item.color || item.size">
                  <p v-if="item.color" class="text-xs text-base-content/70">Color: {{ item.color }}</p>
                  <p v-if="item.size" class="text-xs text-base-content/70">Size: {{ item.size }}</p>
                </div>
                <button
                  class="text-xs text-base-content/50 hover:text-base-content/70 transition-colors"
                  @click.stop="$emit('updateQty', item.id, 0)"
                >
                  Remover
                </button>
              </div>
            </div>
          </div>
          <!-- Quantity -->
          <div class="col-span-1 md:col-span-2">
            <div class="flex items-center gap-2">
              <button
                class="w-8 h-8 rounded border border-base-300 hover:bg-base-200 flex items-center justify-center text-base-content/70 hover:text-base-content transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                @click.stop="$emit('updateQty', item.id, Math.max(1, item.quantity - 1))"
                :disabled="item.quantity <= 1"
              >
                <span class="text-sm">−</span>
              </button>
              <span class="text-sm font-medium text-base-content w-8 text-center">
                {{ item.quantity }}
              </span>
              <button
                class="w-8 h-8 rounded border border-base-300 hover:bg-base-200 flex items-center justify-center text-base-content/70 hover:text-base-content transition-colors"
                @click.stop="$emit('updateQty', item.id, item.quantity + 1)"
              >
                <span class="text-sm">+</span>
              </button>
            </div>
          </div>

          <!-- Price -->
          <div class="col-span-1 md:col-span-4 text-left md:text-right">
            <p class="text-sm font-semibold text-base-content">
              R$ {{ (item.price * item.quantity).toFixed(2) }}
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Carrinho Vazio -->
    <div v-else class="flex flex-col items-center justify-center h-64 p-6">
      <div class="text-6xl mb-4">🛒</div>
      <p class="text-base-content/70 text-center">Seu carrinho está vazio</p>
    </div>

    <!-- Rodapé (fixo no bottom) -->
    <div class="sticky bottom-0 bg-base-100 border-t border-base-300 p-6 space-y-6">
      <div v-if="cartItems.length > 0" class="space-y-4">
        <!-- Seleção de Método de Pagamento -->
        <div class="form-control">
          <label class="label py-1.5 px-0">
            <span class="label-text font-medium text-xs text-base-content/70 uppercase tracking-wide">Método de Pagamento</span>
          </label>
          <div class="relative">
            <select 
              class="w-full px-4 py-3 pr-10 text-sm bg-base-100 border border-base-300 rounded-lg text-base-content focus:border-primary focus:outline-none focus:ring-0 appearance-none cursor-pointer hover:border-base-content/20 transition-colors"
              :value="paymentMethod"
              @change="handlePaymentMethodChange($event.target.value)"
            >
              <option value="PIX">PIX</option>
              <option value="CARTAO_CREDITO">Cartão de Crédito</option>
            </select>
            <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-base-content/50 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>

        <!-- Seleção de Parcelas -->
        <div class="form-control" v-if="paymentMethod === 'CARTAO_CREDITO'">
          <label class="label py-1.5 px-0">
            <span class="label-text font-medium text-xs text-base-content/70 uppercase tracking-wide">Parcelas</span>
          </label>
          <div class="relative">
            <select 
              class="w-full px-4 py-3 pr-10 text-sm bg-base-100 border border-base-300 rounded-lg text-base-content focus:border-primary focus:outline-none focus:ring-0 appearance-none cursor-pointer hover:border-base-content/20 transition-colors"
              :value="installments"
              @change="handleInstallmentsChange(parseInt($event.target.value))"
            >
              <option v-for="i in 12" :key="i" :value="i">
                {{ i }}x sem juros
              </option>
            </select>
            <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-base-content/50 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>

        <!-- Order Summary -->
        <div class="space-y-3 pt-4 border-t border-base-300">
          <div class="flex justify-between text-sm text-base-content/70">
            <span>Subtotal:</span>
            <span class="font-semibold text-base-content">R$ {{ subtotal.toFixed(2) }}</span>
          </div>
          <div v-if="discount > 0" class="flex justify-between text-sm text-success">
            <span>Discount:</span>
            <span class="font-semibold">- R$ {{ discount.toFixed(2) }}</span>
          </div>
          <div class="divider my-2"></div>
          <div class="flex justify-between items-center">
            <span class="text-lg font-bold text-base-content">Total:</span>
            <span v-if="calculatedTotal !== null" class="text-2xl font-bold text-primary">
              R$ {{ total.toFixed(2) }}
            </span>
            <span v-else-if="isLoading" class="loading loading-spinner loading-sm"></span>
            <span v-else class="text-2xl font-bold text-primary">
              R$ {{ total.toFixed(2) }}
            </span>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="space-y-3 pt-2">
          <button
            class="btn btn-ghost w-full text-base-content/70 hover:text-base-content"
            @click.stop="$emit('close')"
          >
            Continuar comprando
          </button>
          <button
            class="btn btn-primary w-full rounded-lg text-white font-medium"
            :disabled="cartItems.length === 0 || isLoading"
            @click.stop="$emit('checkout')"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            Finalizar Compra
          </button>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed, nextTick } from 'vue'

const props = defineProps({
  cartItems: {
    type: Array,
    default: () => []
  },
  shipping: {
    type: Number,
    default: 0
  },
  discount: {
    type: Number,
    default: 0
  },
  paymentMethod: {
    type: String,
    default: 'PIX'
  },
  installments: {
    type: Number,
    default: 1
  },
  isLoading: {
    type: Boolean,
    default: false
  },
  calculatedTotal: {
    type: Number,
    default: null
  }
})

const emit = defineEmits(['close', 'updateQty', 'checkout', 'update:paymentMethod', 'update:installments'])

const subtotal = computed(() => {
  return props.cartItems.reduce((sum, item) => {
    return sum + (item.price * item.quantity)
  }, 0)
})

const total = computed(() => {
  // Se houver valor calculado pela API, usar ele; senão usar cálculo local
  if (props.calculatedTotal !== null) {
    return props.calculatedTotal
  }
  return subtotal.value + props.shipping - props.discount
})

const handlePaymentMethodChange = async (value) => {
  emit('update:paymentMethod', value)
  // Aguardar o próximo tick para garantir que o valor foi atualizado no componente pai
  await nextTick()
  // Chamar checkout automaticamente se houver itens no carrinho
  if (props.cartItems.length > 0) {
    emit('checkout', { auto: true })
  }
}

const handleInstallmentsChange = async (value) => {
  emit('update:installments', value)
  // Aguardar o próximo tick para garantir que o valor foi atualizado no componente pai
  await nextTick()
  // Chamar checkout automaticamente se houver itens no carrinho
  if (props.cartItems.length > 0) {
    emit('checkout', { auto: true })
  }
}
</script>
