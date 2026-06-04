import api from './api'
import type { ApiResponse, Purchase, StorePurchasePayload } from '@/types'

export const purchaseService = {
  async list(): Promise<Purchase[]> {
    const { data } = await api.get<ApiResponse<Purchase[]>>('/compras')
    return data.data
  },

  async create(payload: StorePurchasePayload): Promise<Purchase> {
    const { data } = await api.post<ApiResponse<Purchase>>('/compras', payload)
    return data.data
  },
}
