export interface Product {
  id: number
  nome: string
  preco_venda: number
  custo_medio: number
  estoque_atual: number
  criado_em: string
}

export interface PurchaseItem {
  produto: Product
  quantidade: number
  preco_unitario: number
  subtotal: number
}

export interface Purchase {
  id: number
  fornecedor: string
  total: number
  itens: PurchaseItem[]
  criado_em: string
}

export interface SaleItem {
  produto: Product
  quantidade: number
  preco_unitario: number
  custo_medio_snapshot: number
  subtotal: number
  lucro_item: number
}

export interface Sale {
  id: number
  cliente: string
  total: number
  lucro: number
  status: 'ativa' | 'cancelada'
  itens: SaleItem[]
  criado_em: string
}

export interface ApiResponse<T> {
  data: T
}

export interface ApiError {
  message: string
  errors?: Record<string, string[]>
}

export interface PurchaseItemInput {
  id: number | null
  quantidade: number
  preco_unitario: number
}

export interface StorePurchasePayload {
  fornecedor: string
  produtos: PurchaseItemInput[]
}

export interface SaleItemInput {
  id: number | null
  quantidade: number
  preco_unitario: number
}

export interface StoreSalePayload {
  cliente: string
  produtos: SaleItemInput[]
}
