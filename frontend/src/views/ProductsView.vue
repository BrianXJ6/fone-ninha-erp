<script setup lang="ts">
import { ref, onMounted } from 'vue'
import BaseCard from '@/components/BaseCard.vue'
import BaseButton from '@/components/BaseButton.vue'
import BaseInput from '@/components/BaseInput.vue'
import { productService } from '@/services/productService'
import { useNotification } from '@/composables/useNotification'
import { useApiError } from '@/composables/useApiError'
import type { Product } from '@/types'

const { success, error: notifyError } = useNotification()
const { extractMessage } = useApiError()

const products = ref<Product[]>([])
const loading = ref(false)
const saving = ref(false)

const form = ref({ nome: '', preco_venda: '' })
const formErrors = ref<Record<string, string>>({})

async function loadProducts(): Promise<void> {
  loading.value = true
  try {
    products.value = await productService.list()
  } catch (err) {
    notifyError(extractMessage(err))
  } finally {
    loading.value = false
  }
}

async function handleSubmit(): Promise<void> {
  formErrors.value = {}

  if (!form.value.nome || form.value.nome.length < 3) {
    formErrors.value.nome = 'Nome deve ter ao menos 3 caracteres.'
  }
  if (!form.value.preco_venda || Number(form.value.preco_venda) <= 0) {
    formErrors.value.preco_venda = 'Preço deve ser maior que zero.'
  }
  if (Object.keys(formErrors.value).length) return

  saving.value = true
  try {
    const created = await productService.create({
      nome: form.value.nome,
      preco_venda: Number(form.value.preco_venda),
    })
    products.value.push(created)
    form.value = { nome: '', preco_venda: '' }
    success('Produto cadastrado com sucesso!')
  } catch (err) {
    notifyError(extractMessage(err))
  } finally {
    saving.value = false
  }
}

const formatCurrency = (v: number) =>
  v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })

onMounted(loadProducts)
</script>

<template>
  <div class="space-y-6">
    <BaseCard title="Cadastrar Produto">
      <form class="grid grid-cols-1 sm:grid-cols-3 gap-4" @submit.prevent="handleSubmit">
        <BaseInput
          v-model="form.nome"
          label="Nome do Produto"
          placeholder="Ex: Notebook Dell"
          :error="formErrors.nome"
          required
        />
        <BaseInput
          v-model="form.preco_venda"
          label="Preço de Venda (R$)"
          type="number"
          placeholder="0.00"
          :error="formErrors.preco_venda"
          required
        />
        <div class="flex items-end">
          <BaseButton type="submit" :loading="saving" class="w-full sm:w-auto">
            Cadastrar
          </BaseButton>
        </div>
      </form>
    </BaseCard>

    <BaseCard title="Lista de Produtos">
      <div v-if="loading" class="text-center py-8 text-gray-400">Carregando...</div>
      <div v-else-if="products.length === 0" class="text-center py-8 text-gray-400">
        Nenhum produto cadastrado ainda.
      </div>
      <div v-else class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="border-b border-gray-200 text-left">
              <th class="pb-3 font-semibold text-gray-600">#</th>
              <th class="pb-3 font-semibold text-gray-600">Nome</th>
              <th class="pb-3 font-semibold text-gray-600 text-right">Custo Médio</th>
              <th class="pb-3 font-semibold text-gray-600 text-right">Preço de Venda</th>
              <th class="pb-3 font-semibold text-gray-600 text-right">Estoque</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="product in products"
              :key="product.id"
              class="border-b border-gray-100 hover:bg-gray-50 transition-colors"
            >
              <td class="py-3 text-gray-400">{{ product.id }}</td>
              <td class="py-3 font-medium text-gray-800">{{ product.nome }}</td>
              <td class="py-3 text-right text-gray-600">{{ formatCurrency(product.custo_medio) }}</td>
              <td class="py-3 text-right text-indigo-600 font-medium">{{ formatCurrency(product.preco_venda) }}</td>
              <td class="py-3 text-right">
                <span
                  class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold"
                  :class="product.estoque_atual > 0
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-600'"
                >
                  {{ product.estoque_atual }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </BaseCard>
  </div>
</template>
