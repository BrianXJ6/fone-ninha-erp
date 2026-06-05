<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import BaseCard from '@/components/BaseCard.vue'
import BaseButton from '@/components/BaseButton.vue'
import BaseInput from '@/components/BaseInput.vue'
import BaseSelect from '@/components/BaseSelect.vue'
import { productService } from '@/services/productService'
import { saleService } from '@/services/saleService'
import { useNotification } from '@/composables/useNotification'
import { useApiError } from '@/composables/useApiError'
import type { Product, Sale, SaleItemInput } from '@/types'

const { success, error: notifyError } = useNotification()
const { extractMessage } = useApiError()

const products = ref<Product[]>([])
const sales = ref<Sale[]>([])
const loading = ref(false)
const saving = ref(false)
const cancelling = ref<number | null>(null)

const cliente = ref('')
const items = ref<SaleItemInput[]>([emptyItem()])

function emptyItem(): SaleItemInput {
  return { id: null, quantidade: 1, preco_unitario: 0 }
}

const productOptions = computed(() =>
  products.value
    .filter((p) => p.estoque_atual > 0)
    .map((p) => ({
      value: p.id,
      label: `${p.nome} (estoque: ${p.estoque_atual})`,
    })),
)

const totalPreview = computed(() =>
  items.value.reduce((sum, i) => sum + i.quantidade * i.preco_unitario, 0),
)

const profitPreview = computed(() =>
  items.value.reduce((sum, i) => {
    const product = products.value.find((p) => p.id === i.id)
    if (!product) return sum
    return sum + (i.preco_unitario - product.custo_medio) * i.quantidade
  }, 0),
)

function addItem(): void {
  items.value.push(emptyItem())
}

function removeItem(idx: number): void {
  if (items.value.length > 1) items.value.splice(idx, 1)
}

async function handleSubmit(): Promise<void> {
  if (!cliente.value.trim()) {
    notifyError('Informe o nome do cliente.')
    return
  }
  if (items.value.some((i) => !i.id || i.quantidade < 1 || i.preco_unitario <= 0)) {
    notifyError('Preencha todos os itens corretamente.')
    return
  }

  saving.value = true
  try {
    const sale = await saleService.create({
      cliente: cliente.value,
      produtos: items.value.map((i) => ({
        id: i.id as number,
        quantidade: i.quantidade,
        preco_unitario: i.preco_unitario,
      })),
    })
    sales.value.unshift(sale)
    cliente.value = ''
    items.value = [emptyItem()]
    success(`Venda registrada! Total: ${formatCurrency(sale.total)} | Lucro: ${formatCurrency(sale.lucro)}`)

    products.value = await productService.list()
  } catch (err) {
    notifyError(extractMessage(err))
  } finally {
    saving.value = false
  }
}

async function handleCancel(saleId: number): Promise<void> {
  cancelling.value = saleId
  try {
    const updated = await saleService.cancel(saleId)
    const idx = sales.value.findIndex((s) => s.id === saleId)
    if (idx !== -1) sales.value[idx] = updated

    success('Venda cancelada. Estoque revertido.')
    products.value = await productService.list()
  } catch (err) {
    notifyError(extractMessage(err))
  } finally {
    cancelling.value = null
  }
}

async function loadData(): Promise<void> {
  loading.value = true
  try {
    ;[products.value, sales.value] = await Promise.all([
      productService.list(),
      saleService.list(),
    ])
  } catch (err) {
    notifyError(extractMessage(err))
  } finally {
    loading.value = false
  }
}

const formatCurrency = (v: number) =>
  v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' })

onMounted(loadData)
</script>

<template>
  <div class="space-y-6">
    <BaseCard title="Registrar Venda">
      <form class="space-y-4" @submit.prevent="handleSubmit">
        <BaseInput
          v-model="cliente"
          label="Nome do Cliente"
          placeholder="Ex: João da Silva"
          required
        />

        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-sm font-medium text-gray-700">Produtos</span>
            <BaseButton variant="secondary" @click="addItem">+ Adicionar item</BaseButton>
          </div>

          <div
            v-for="(item, idx) in items"
            :key="idx"
            class="grid grid-cols-1 sm:grid-cols-4 gap-3 p-3 bg-gray-50 rounded-lg"
          >
            <BaseSelect
              v-model="item.id"
              label="Produto"
              :options="productOptions"
              placeholder="Selecione produto..."
              required
            />
            <BaseInput
              v-model="item.quantidade"
              label="Quantidade"
              type="number"
              placeholder="1"
              required
            />
            <BaseInput
              v-model="item.preco_unitario"
              label="Preço de Venda (R$)"
              type="number"
              placeholder="0.00"
              required
            />
            <div class="flex items-end">
              <BaseButton
                variant="danger"
                :disabled="items.length === 1"
                class="w-full"
                @click="removeItem(idx)"
              >
                Remover
              </BaseButton>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-4 p-4 bg-indigo-50 rounded-lg border border-indigo-100">
          <div>
            <p class="text-xs text-indigo-500 font-medium uppercase tracking-wide">Total Estimado</p>
            <p class="text-xl font-bold text-indigo-700">{{ formatCurrency(totalPreview) }}</p>
          </div>
          <div>
            <p class="text-xs font-medium uppercase tracking-wide"
              :class="profitPreview >= 0 ? 'text-green-500' : 'text-red-500'">
              Lucro Estimado
            </p>
            <p class="text-xl font-bold" :class="profitPreview >= 0 ? 'text-green-600' : 'text-red-600'">
              {{ formatCurrency(profitPreview) }}
            </p>
          </div>
        </div>

        <div class="flex justify-end pt-2 border-t border-gray-100">
          <BaseButton type="submit" :loading="saving">Confirmar Venda</BaseButton>
        </div>
      </form>
    </BaseCard>

    <BaseCard title="Histórico de Vendas">
      <div v-if="loading" class="text-center py-8 text-gray-400">Carregando...</div>
      <div v-else-if="sales.length === 0" class="text-center py-8 text-gray-400">
        Nenhuma venda registrada ainda.
      </div>
      <div v-else class="space-y-4">
        <div
          v-for="sale in sales"
          :key="sale.id"
          class="border rounded-lg p-4 transition-colors"
          :class="sale.status === 'cancelada' ? 'border-red-200 bg-red-50' : 'border-gray-200'"
        >
          <div class="flex justify-between items-start mb-3 flex-wrap gap-2">
            <div>
              <p class="font-semibold text-gray-800">{{ sale.cliente }}</p>
              <p class="text-xs text-gray-400">{{ sale.criado_em }}</p>
            </div>
            <div class="flex items-center gap-3">
              <div class="text-right">
                <p class="text-sm font-bold text-indigo-600">{{ formatCurrency(sale.total) }}</p>
                <p class="text-xs" :class="sale.lucro >= 0 ? 'text-green-600' : 'text-red-600'">
                  Lucro: {{ formatCurrency(sale.lucro) }}
                </p>
              </div>
              <span
                class="px-2 py-0.5 rounded-full text-xs font-semibold"
                :class="sale.status === 'ativa'
                  ? 'bg-green-100 text-green-700'
                  : 'bg-red-100 text-red-600'"
              >
                {{ sale.status }}
              </span>
              <BaseButton
                v-if="sale.status === 'ativa'"
                variant="danger"
                :loading="cancelling === sale.id"
                @click="handleCancel(sale.id)"
              >
                Cancelar
              </BaseButton>
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-xs">
              <thead>
                <tr class="text-gray-500 border-b border-gray-100">
                  <th class="pb-1 text-left font-medium">Produto</th>
                  <th class="pb-1 text-right font-medium">Qtd</th>
                  <th class="pb-1 text-right font-medium">Preço Unit.</th>
                  <th class="pb-1 text-right font-medium">Custo (snap.)</th>
                  <th class="pb-1 text-right font-medium">Subtotal</th>
                  <th class="pb-1 text-right font-medium">Lucro</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, i) in sale.itens" :key="i" class="border-b border-gray-50">
                  <td class="py-1 text-gray-700">{{ item.produto?.nome }}</td>
                  <td class="py-1 text-right">{{ item.quantidade }}</td>
                  <td class="py-1 text-right">{{ formatCurrency(item.preco_unitario) }}</td>
                  <td class="py-1 text-right text-gray-400">{{ formatCurrency(item.custo_medio_snapshot) }}</td>
                  <td class="py-1 text-right font-medium">{{ formatCurrency(item.subtotal) }}</td>
                  <td class="py-1 text-right font-semibold"
                    :class="item.lucro_item >= 0 ? 'text-green-600' : 'text-red-600'">
                    {{ formatCurrency(item.lucro_item) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </BaseCard>
  </div>
</template>
