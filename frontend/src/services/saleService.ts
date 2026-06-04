import api from './api'
import type { ApiResponse, Sale, StoreSalePayload } from '@/types'

export const saleService = {
  async list(): Promise<Sale[]> {
    const { data } = await api.get<ApiResponse<Sale[]>>('/vendas')
    return data.data
  },

  async create(payload: StoreSalePayload): Promise<Sale> {
    const { data } = await api.post<ApiResponse<Sale>>('/vendas', payload)
    return data.data
  },

  async cancel(id: number): Promise<Sale> {
    const { data } = await api.patch<ApiResponse<Sale>>(`/vendas/${id}/cancelar`)
    return data.data
  },
}
