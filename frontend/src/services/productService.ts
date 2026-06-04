import api from './api'
import type { ApiResponse, Product } from '@/types'

export const productService = {
  async list(): Promise<Product[]> {
    const { data } = await api.get<ApiResponse<Product[]>>('/produtos')
    return data.data
  },

  async create(payload: { nome: string; preco_venda: number }): Promise<Product> {
    const { data } = await api.post<ApiResponse<Product>>('/produtos', payload)
    return data.data
  },
}
