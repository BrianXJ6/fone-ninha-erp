<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import BaseCard from '@/components/BaseCard.vue'
import BaseButton from '@/components/BaseButton.vue'
import BaseInput from '@/components/BaseInput.vue'
import BaseSelect from '@/components/BaseSelect.vue'
import { productService } from '@/services/productService'
import { purchaseService } from '@/services/purchaseService'
import { useNotification } from '@/composables/useNotification'
import { useApiError } from '@/composables/useApiError'
import type { Product, Purchase, PurchaseItemInput } from '@/types'

const { success, error: notifyError } = useNotification()
const { extractMessage } = useApiError()

const products = ref<Product[]>([])
const purchases = ref<Purchase[]>([])
const loading = ref(false)
const saving = ref(false)

const fornecedor = ref('')
const items = ref<PurchaseItemInput[]>([emptyItem()])

function emptyItem(): PurchaseItemInput {
  return { id: null, quantidade: 1, preco_unitario: 0 }
}

const productOptions = computed(() =>
  products.value.map((p) => ({
    value: p.id,
    label: `${p.nome} (estoque: ${p.estoque_atual})`,
  })),
)

const totalPreview = computed(() =>
  items.value.reduce((sum, i) => sum + i.quantidade * i.preco_unitario, 0),
)

function addItem(): void {
  items.value.push(emptyItem())
}

function removeItem(idx: number): void {
  if (items.value.length > 1) items.value.splice(idx, 1)
}

async function handleSubmit(): Promise<void> {
  if (!fornecedor.value.trim()) {
    notifyError('Informe o fornecedor.')
    return
  }
  if (items.value.some((i) => !i.id || i.quantidade < 1 || i.preco_unitario <= 0)) {
    notifyError('Preencha todos os itens corretamente.')
    return
  }

  saving.value = true
  try {
    const purchase = await purchaseService.create({
      fornecedor: fornecedor.value,
      produtos: items.value.map((i) => ({
        id: i.id as number,
        quantidade: i.quantidade,
        preco_unitario: i.preco_unitario,
      })),
    })
    purchases.value.unshift(purchase)
    fornecedor.value = ''
    items.value = [emptyItem()]
    success('Compra registrada com sucesso!')

    // Refresh products to update stock/custo_medio
    products.value = await productService.list()
  } catch (err) {
    notifyError(extractMessage(err))
  } finally {
    saving.value = false
  }
}

async function loadData(): Promise<void> {
  loading.value = true
  try {
    ;[products.value, purchases.value] = await Promise.all([
      productService.list(),
      purchaseService.list(),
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
    <BaseCard title="Registrar Compra">
      <form class="space-y-4" @submit.prevent="handleSubmit">
        <BaseInput
          v-model="fornecedor"
          label="Fornecedor"
          placeholder="Nome do fornecedor"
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
              label="Preço Unitário (R$)"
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

        <div class="flex items-center justify-between pt-2 border-t border-gray-100">
          <span class="text-sm text-gray-600">
            Total estimado:
            <strong class="text-gray-900">{{ formatCurrency(totalPreview) }}</strong>
          </span>
          <BaseButton type="submit" :loading="saving">Confirmar Compra</BaseButton>
        </div>
      </form>
    </BaseCard>

    <BaseCard title="Histórico de Compras">
      <div v-if="loading" class="text-center py-8 text-gray-400">Carregando...</div>
      <div v-else-if="purchases.length === 0" class="text-center py-8 text-gray-400">
        Nenhuma compra registrada ainda.
      </div>
      <div v-else class="space-y-4">
        <div
          v-for="purchase in purchases"
          :key="purchase.id"
          class="border border-gray-200 rounded-lg p-4"
        >
          <div class="flex justify-between items-start mb-3">
            <div>
              <p class="font-semibold text-gray-800">{{ purchase.fornecedor }}</p>
              <p class="text-xs text-gray-400">{{ purchase.criado_em }}</p>
            </div>
            <span class="font-bold text-indigo-600">{{ formatCurrency(purchase.total) }}</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-xs">
              <thead>
                <tr class="text-gray-500 border-b border-gray-100">
                  <th class="pb-1 text-left font-medium">Produto</th>
                  <th class="pb-1 text-right font-medium">Qtd</th>
                  <th class="pb-1 text-right font-medium">Preço Unit.</th>
                  <th class="pb-1 text-right font-medium">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(item, i) in purchase.itens" :key="i" class="border-b border-gray-50">
                  <td class="py-1 text-gray-700">{{ item.produto?.nome }}</td>
                  <td class="py-1 text-right">{{ item.quantidade }}</td>
                  <td class="py-1 text-right">{{ formatCurrency(item.preco_unitario) }}</td>
                  <td class="py-1 text-right font-medium">{{ formatCurrency(item.subtotal) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </BaseCard>
  </div>
</template>
