<script setup lang="ts">
import { RouterLink, useRoute } from 'vue-router'

const route = useRoute()

const links = [
  { to: '/produtos', label: 'Produtos' },
  { to: '/compras', label: 'Compras' },
  { to: '/vendas', label: 'Vendas' },
]
</script>

<template>
  <nav class="bg-indigo-700 text-white shadow-md">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-6">
      <span class="font-bold text-lg tracking-tight">ERP Estoque</span>
      <div class="flex gap-2">
        <RouterLink
          v-for="link in links"
          :key="link.to"
          :to="link.to"
          class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors"
          :class="route.path.startsWith(link.to)
            ? 'bg-white/20 text-white'
            : 'text-indigo-200 hover:bg-white/10 hover:text-white'"
        >
          {{ link.label }}
        </RouterLink>
      </div>
    </div>
  </nav>
</template>
