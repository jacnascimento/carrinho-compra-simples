<template>
  <div id="app" class="min-h-screen bg-base-200">
    <!-- Página de Checkout como padrão -->
    <Checkout 
      :is-dark-theme="isDarkTheme"
      @toggle-theme="toggleTheme"
    />
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import Checkout from './views/Checkout.vue'

export default {
  name: 'App',
  components: {
    Checkout
  },
  setup() {
    // Gerenciamento de tema
    const currentTheme = ref('cupcake')
    const isDarkTheme = ref(false)

    // Função para aplicar tema
    const applyTheme = (theme) => {
      const htmlElement = document.documentElement
      htmlElement.setAttribute('data-theme', theme)
      currentTheme.value = theme
      isDarkTheme.value = theme === 'dark'
      // Salvar no localStorage para persistência
      localStorage.setItem('theme', theme)
    }

    // Função para alternar tema
    const toggleTheme = () => {
      const newTheme = currentTheme.value === 'cupcake' ? 'dark' : 'cupcake'
      applyTheme(newTheme)
    }

    // Carregar tema salvo ou usar padrão
    onMounted(() => {
      const savedTheme = localStorage.getItem('theme') || 'cupcake'
      applyTheme(savedTheme)
    })

    return {
      isDarkTheme,
      toggleTheme
    }
  }
}
</script>
